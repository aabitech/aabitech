/**
 * AabiTech PDF QPDF JSON Bridge
 *
 * Provides a small browser-side abstraction around @wasm-zoo/qpdf for:
 * - exporting a complete QPDF JSON representation
 * - updating an existing PDF from modified QPDF JSON
 *
 * QPDF JSON v2 is used because it provides bidirectional PDF <-> JSON
 * conversion and allows individual PDF stream objects to be modified.
 */

let qpdfModulePromise = null;
let qpdfRuntime = null;
let disposed = false;

const DEFAULT_TIMEOUT_MS = 120_000;

async function getQpdfRuntime() {
    if (disposed) {
        throw new Error(
            'The QPDF JSON bridge has been disposed.',
        );
    }

    if (qpdfRuntime) {
        return qpdfRuntime;
    }

    if (!qpdfModulePromise) {
        qpdfModulePromise = import('@wasm-zoo/qpdf');
    }

    const module = await qpdfModulePromise;

    if (!module || typeof module.load !== 'function') {
        throw new Error(
            'The QPDF WebAssembly module could not be loaded.',
        );
    }

    qpdfRuntime = await module.load();

    if (!qpdfRuntime || typeof qpdfRuntime.exec !== 'function') {
        throw new Error(
            'The QPDF WebAssembly runtime is unavailable.',
        );
    }

    return qpdfRuntime;
}

function normalizeBytes(value) {
    if (!value) {
        return null;
    }

    if (value instanceof Uint8Array) {
        return value.slice();
    }

    if (value instanceof ArrayBuffer) {
        return new Uint8Array(value.slice(0));
    }

    if (ArrayBuffer.isView(value)) {
        return new Uint8Array(
            value.buffer.slice(
                value.byteOffset,
                value.byteOffset + value.byteLength,
            ),
        );
    }

    return null;
}

async function normalizeInput(input) {
    if (input instanceof ArrayBuffer) {
        return input.slice(0);
    }

    if (ArrayBuffer.isView(input)) {
        return input.buffer.slice(
            input.byteOffset,
            input.byteOffset + input.byteLength,
        );
    }

    if (
        typeof Blob !== 'undefined' &&
        input instanceof Blob
    ) {
        return await input.arrayBuffer();
    }

    throw new TypeError(
        'QPDF JSON input must be a Blob, ArrayBuffer, or typed array.',
    );
}

function extractFile(result, expectedName) {
    if (!result || !Array.isArray(result.files)) {
        return null;
    }

    const exact = result.files.find(
        (file) => file?.name === expectedName,
    );

    if (exact) {
        return normalizeBytes(exact.data);
    }

    const fallback = result.files.find(
        (file) =>
            typeof file?.name === 'string' &&
            file.name.endsWith(expectedName),
    );

    return fallback
        ? normalizeBytes(fallback.data)
        : null;
}

function assertQpdfSuccess(result, operation) {
    if (!result) {
        throw new Error(
            `${operation} returned no result.`,
        );
    }

    if (
        typeof result.exitCode === 'number' &&
        result.exitCode !== 0
    ) {
        const stderr =
            typeof result.stderr === 'string'
                ? result.stderr.trim()
                : '';

        throw new Error(
            stderr
                ? `QPDF ${operation} failed: ${stderr}`
                : `QPDF ${operation} failed with exit code ${result.exitCode}.`,
        );
    }
}

function withTimeout(promise, timeoutMs) {
    let timer = null;

    const timeoutPromise = new Promise((_, reject) => {
        timer = setTimeout(() => {
            reject(
                new Error(
                    'QPDF JSON processing timed out.',
                ),
            );
        }, timeoutMs);
    });

    return Promise.race([
        promise,
        timeoutPromise,
    ]).finally(() => {
        if (timer !== null) {
            clearTimeout(timer);
        }
    });
}

async function execute(args, files, outputs, settings = {}) {
    const qpdf = await getQpdfRuntime();

    const timeoutMs = Number.isFinite(Number(settings.timeoutMs))
        ? Math.max(
            10_000,
            Math.min(
                600_000,
                Math.round(Number(settings.timeoutMs)),
            ),
        )
        : DEFAULT_TIMEOUT_MS;

    const result = await withTimeout(
        qpdf.exec(
            args,
            {
                files,
                outputs,

                onLog(message) {
                    if (
                        typeof settings.onLog === 'function' &&
                        typeof message === 'string'
                    ) {
                        settings.onLog(message);
                    }
                },
            },
        ),
        timeoutMs,
    );

    assertQpdfSuccess(result, 'JSON operation');

    return result;
}

/**
 * Export a complete QPDF JSON v2 representation.
 *
 * --json-output provides:
 * - JSON version 2
 * - inline stream data
 * - a complete representation suitable for reconstruction
 *
 * --decode-level=none is intentional.
 *
 * We need the original encoded image streams so JPEG objects can be
 * passed directly to browser image decoders.
 */
export async function exportQpdfJson(
    input,
    settings = {},
) {
    const inputBuffer = await normalizeInput(input);

    const result = await execute(
        [
            '--json-output=2',
            '--json-stream-data=inline',
            '--decode-level=none',
            '/input.pdf',
            '/input.json',
        ],
        [
            {
                name: '/input.pdf',
                data: new Uint8Array(inputBuffer),
            },
        ],
        [
            '/input.json',
        ],
        settings,
    );

    const jsonBytes = extractFile(
        result,
        '/input.json',
    );

    if (!jsonBytes) {
        throw new Error(
            'QPDF did not return its JSON representation.',
        );
    }

    const jsonText = new TextDecoder('utf-8').decode(
        jsonBytes,
    );

    let json;

    try {
        json = JSON.parse(jsonText);
    } catch (error) {
        throw new Error(
            `QPDF returned invalid JSON: ${error.message}`,
        );
    }

    if (
        !json ||
        !Array.isArray(json.qpdf) ||
        json.qpdf.length < 2
    ) {
        throw new Error(
            'The QPDF JSON representation is incomplete.',
        );
    }

    return json;
}

/**
 * Reconstruct a PDF from a complete QPDF JSON representation.
 */
export async function importQpdfJson(
    qpdfJson,
    settings = {},
) {
    if (
        !qpdfJson ||
        typeof qpdfJson !== 'object'
    ) {
        throw new TypeError(
            'A valid QPDF JSON object is required.',
        );
    }

    const jsonText = JSON.stringify(qpdfJson);

    const jsonBytes = new TextEncoder().encode(
        jsonText,
    );

    const result = await execute(
        [
            '--json-input',
            '/input.json',
            '/output.pdf',
        ],
        [
            {
                name: '/input.json',
                data: jsonBytes,
            },
        ],
        [
            '/output.pdf',
        ],
        settings,
    );

    const output = extractFile(
        result,
        '/output.pdf',
    );

    if (!output) {
        throw new Error(
            'QPDF did not return the reconstructed PDF.',
        );
    }

    return output;
}

/**
 * Validate a reconstructed PDF through QPDF itself.
 *
 * This does not replace PDF.js validation. It is an additional
 * structural safety check.
 */
export async function checkPdf(
    input,
    settings = {},
) {
    const inputBuffer = await normalizeInput(input);

    const result = await execute(
        [
            '--check',
            '/input.pdf',
        ],
        [
            {
                name: '/input.pdf',
                data: new Uint8Array(inputBuffer),
            },
        ],
        [],
        settings,
    );

    return {
        valid:
            result.exitCode === 0 ||
            result.exitCode === undefined,

        result,
    };
}

export function disposeQpdfJson() {
    disposed = true;

    if (
        qpdfRuntime &&
        typeof qpdfRuntime.dispose === 'function'
    ) {
        try {
            qpdfRuntime.dispose();
        } catch {
            // Disposal must never break application teardown.
        }
    }

    qpdfRuntime = null;
    qpdfModulePromise = null;
}

export default {
    exportQpdfJson,
    importQpdfJson,
    checkPdf,
    disposeQpdfJson,
};
