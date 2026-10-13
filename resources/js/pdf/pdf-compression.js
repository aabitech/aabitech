/**
 * AabiTech PDF Compression Engine
 *
 * Pipeline:
 *
 *   Input PDF
 *       ↓
 *   QPDF structural optimization
 *       ↓
 *   QPDF image optimization
 *       ↓
 *   Browser JPEG image optimization
 *       ↓
 *   Output validation
 *       ↓
 *   Compare with original
 *       ↓
 *   Return smallest valid PDF
 *
 * Browser image optimization currently supports:
 * - JPEG/DCT image objects
 * - JPEG quality
 * - maximum image resolution
 * - grayscale
 *
 * It deliberately does NOT rasterize PDF pages.
 */

import {
    optimizePdfImages,
    disposePdfImageOptimizer,
} from './pdf-image-optimizer';

const DEFAULT_TIMEOUT_MS = 120_000;

let qpdfModulePromise = null;
let qpdfRuntime = null;
let disposed = false;

let nextOperationId = 0;
const activeOperations = new Map();

const STRUCTURAL_PROFILES = {
    light: {
        compressionLevel: 6,
        recompressFlate: false,
        objectStreams: true,
    },

    balanced: {
        compressionLevel: 6,
        recompressFlate: true,
        objectStreams: true,
    },

    maximum: {
        compressionLevel: 9,
        recompressFlate: true,
        objectStreams: true,
    },
};

const IMAGE_PROFILES = {
    light: {
        jpegQuality: 90,
    },

    balanced: {
        jpegQuality: 80,
    },

    maximum: {
        jpegQuality: 65,
    },
};

const IMAGE_OPTIMIZATION_THRESHOLDS = {
    minWidth: 256,
    minHeight: 256,
    minArea: 65_536,
};

async function normalizeInputBuffer(input) {
    if (!input) {
        throw new Error(
            'No PDF input was provided.',
        );
    }

    if (input instanceof ArrayBuffer) {
        return input.slice(0);
    }

    if (
        typeof Blob !== 'undefined' &&
        input instanceof Blob
    ) {
        return await input.arrayBuffer();
    }

    if (ArrayBuffer.isView(input)) {
        return new Uint8Array(
            input.buffer,
            input.byteOffset,
            input.byteLength,
        ).slice().buffer;
    }

    throw new TypeError(
        'PDF compression input must be a File, Blob, ArrayBuffer, or typed array.',
    );
}

function toUint8Array(value) {
    if (!value) {
        return null;
    }

    if (value instanceof Uint8Array) {
        return value.slice();
    }

    if (value instanceof ArrayBuffer) {
        return new Uint8Array(
            value.slice(0),
        );
    }

    if (ArrayBuffer.isView(value)) {
        return new Uint8Array(
            value.buffer.slice(
                value.byteOffset,
                value.byteOffset +
                value.byteLength,
            ),
        );
    }

    return null;
}

function hasPdfHeader(bytes) {
    return Boolean(
        bytes &&
        bytes.length >= 5 &&
        bytes[0] === 0x25 &&
        bytes[1] === 0x50 &&
        bytes[2] === 0x44 &&
        bytes[3] === 0x46 &&
        bytes[4] === 0x2d,
    );
}

function hasPdfEof(bytes) {
    if (
        !bytes ||
        bytes.length < 5
    ) {
        return false;
    }

    const start =
        Math.max(
            0,
            bytes.length - 1024,
        );

    let text;

    try {
        text =
            new TextDecoder(
                'latin1',
            ).decode(
                bytes.subarray(start),
            );
    } catch {
        return false;
    }

    return text.includes(
        '%%EOF',
    );
}

function validatePdfBytes(
    bytes,
    label = 'PDF',
) {
    if (!(bytes instanceof Uint8Array)) {
        throw new Error(
            `${label} output is not valid binary data.`,
        );
    }

    if (bytes.byteLength < 100) {
        throw new Error(
            `${label} output is unexpectedly small.`,
        );
    }

    if (!hasPdfHeader(bytes)) {
        throw new Error(
            `${label} output does not contain a valid PDF header.`,
        );
    }

    if (!hasPdfEof(bytes)) {
        throw new Error(
            `${label} output is missing a valid PDF EOF marker.`,
        );
    }

    return true;
}

function resolveStructuralProfile(
    settings = {},
) {
    const mode =
        String(
            settings.mode ||
            'balanced',
        ).toLowerCase();

    if (mode === 'light') {
        return STRUCTURAL_PROFILES.light;
    }

    if (mode === 'maximum') {
        return STRUCTURAL_PROFILES.maximum;
    }

    return STRUCTURAL_PROFILES.balanced;
}

function resolveImageQuality(
    settings = {},
) {
    const mode =
        String(
            settings.mode ||
            'balanced',
        ).toLowerCase();

    if (mode === 'custom') {
        const quality =
            Number(
                settings.jpegQuality,
            );

        if (
            Number.isFinite(
                quality,
            )
        ) {
            return Math.min(
                100,
                Math.max(
                    1,
                    Math.round(
                        quality,
                    ),
                ),
            );
        }
    }

    if (mode === 'light') {
        return IMAGE_PROFILES.light.jpegQuality;
    }

    if (mode === 'maximum') {
        return IMAGE_PROFILES.maximum.jpegQuality;
    }

    return IMAGE_PROFILES.balanced.jpegQuality;
}

function getQpdfArguments(
    settings = {},
) {
    const structural =
        resolveStructuralProfile(
            settings,
        );

    const jpegQuality =
        resolveImageQuality(
            settings,
        );

    const args = [
        '--compress-streams=y',
        '--decode-level=generalized',
        `--compression-level=${structural.compressionLevel}`,
    ];

    if (
        structural.recompressFlate
    ) {
        args.push(
            '--recompress-flate',
        );
    }

    if (
        structural.objectStreams
    ) {
        args.push(
            '--object-streams=generate',
        );
    }

    /**
     * QPDF image optimization.
     *
     * This handles non-JPEG image streams that can safely be converted
     * to JPEG and reduced in size.
     */
    args.push(
        '--optimize-images',
        `--jpeg-quality=${jpegQuality}`,
        '--oi-min-width=128',
        '--oi-min-height=128',
        '--oi-min-area=16384',
    );

    if (
        settings.removeMetadata
    ) {
        args.push(
            '--remove-info',
            '--remove-metadata',
        );
    }

    args.push(
        '/input.pdf',
        '/output.pdf',
    );

    return args;
}

async function getQpdfRuntime() {
    if (disposed) {
        throw new Error(
            'The PDF compression engine has been disposed.',
        );
    }

    if (qpdfRuntime) {
        return qpdfRuntime;
    }

    if (!qpdfModulePromise) {
        qpdfModulePromise =
            import('@wasm-zoo/qpdf');
    }

    const module =
        await qpdfModulePromise;

    if (
        !module ||
        typeof module.load !==
        'function'
    ) {
        throw new Error(
            'The QPDF WebAssembly module could not be initialized.',
        );
    }

    qpdfRuntime =
        await module.load();

    if (
        !qpdfRuntime ||
        typeof qpdfRuntime.exec !==
        'function'
    ) {
        throw new Error(
            'The QPDF WebAssembly runtime is unavailable.',
        );
    }

    return qpdfRuntime;
}

function extractOutput(result) {
    if (!result) {
        return null;
    }

    if (
        Array.isArray(
            result.files,
        )
    ) {
        const outputFile =
            result.files.find(
                (file) =>
                    file &&
                    file.name ===
                    '/output.pdf',
            );

        if (outputFile) {
            return toUint8Array(
                outputFile.data,
            );
        }

        const fallback =
            result.files.find(
                (file) =>
                    typeof file?.name ===
                    'string' &&
                    file.name.endsWith(
                        '/output.pdf',
                    ),
            );

        if (fallback) {
            return toUint8Array(
                fallback.data,
            );
        }
    }

    if (result.output) {
        return toUint8Array(
            result.output,
        );
    }

    if (result.buffer) {
        return toUint8Array(
            result.buffer,
        );
    }

    return null;
}

function calculateStatistics(
    originalBytes,
    outputBytes,
) {
    const originalSize =
        originalBytes?.byteLength ||
        0;

    const outputSize =
        outputBytes?.byteLength ||
        0;

    if (
        !originalSize ||
        !outputSize
    ) {
        return {
            originalBytes:
                originalSize,

            compressedBytes:
                outputSize,

            savedBytes: 0,

            savedPercent: 0,

            ratio: 1,

            reduced: false,
        };
    }

    const savedBytes =
        Math.max(
            0,
            originalSize -
            outputSize,
        );

    const savedPercent =
        savedBytes > 0
            ? (
                savedBytes /
                originalSize
            ) * 100
            : 0;

    return {
        originalBytes:
            originalSize,

        compressedBytes:
            outputSize,

        savedBytes,

        savedPercent:
            Number(
                savedPercent.toFixed(
                    2,
                ),
            ),

        ratio:
            Number(
                (
                    outputSize /
                    originalSize
                ).toFixed(4),
            ),

        reduced:
            outputSize <
            originalSize,
    };
}

function chooseSmallerPdf(
    originalBytes,
    optimizedBytes,
) {
    if (
        !optimizedBytes ||
        optimizedBytes.byteLength >=
        originalBytes.byteLength
    ) {
        return {
            output:
                originalBytes.slice(),

            usedOriginal: true,
        };
    }

    return {
        output:
            optimizedBytes,

        usedOriginal: false,
    };
}

function resolveTimeout(
    settings = {},
) {
    const value =
        Number(
            settings.timeoutMs,
        );

    if (
        !Number.isFinite(value)
    ) {
        return DEFAULT_TIMEOUT_MS;
    }

    return Math.min(
        600_000,
        Math.max(
            10_000,
            Math.round(
                value,
            ),
        ),
    );
}

function createOperation() {
    const operationId =
        `pdf-compression-${++nextOperationId}`;

    let cancelled = false;

    const operation = {
        operationId,

        get cancelled() {
            return cancelled;
        },

        cancel() {
            cancelled = true;
        },
    };

    activeOperations.set(
        operationId,
        operation,
    );

    return operation;
}

function assertNotCancelled(
    operation,
) {
    if (
        operation?.cancelled
    ) {
        throw new DOMException(
            'PDF compression was cancelled.',
            'AbortError',
        );
    }
}

async function withTimeout(
    promise,
    timeoutMs,
    operation,
) {
    let timer = null;

    const timeoutPromise =
        new Promise(
            (_, reject) => {
                timer =
                    setTimeout(
                        () => {
                            reject(
                                new Error(
                                    'PDF compression timed out.',
                                ),
                            );
                        },
                        timeoutMs,
                    );
            },
        );

    try {
        assertNotCancelled(
            operation,
        );

        return await Promise.race([
            promise,
            timeoutPromise,
        ]);
    } finally {
        if (
            timer !== null
        ) {
            clearTimeout(
                timer,
            );
        }
    }
}

/**
 * QPDF structural/image pass.
 */
async function compressWithQpdf(
    input,
    settings,
    operation,
) {
    assertNotCancelled(
        operation,
    );

    const inputBuffer =
        await normalizeInputBuffer(
            input,
        );

    const inputBytes =
        new Uint8Array(
            inputBuffer,
        );

    validatePdfBytes(
        inputBytes,
        'Input PDF',
    );

    const qpdf =
        await getQpdfRuntime();

    assertNotCancelled(
        operation,
    );

    const args =
        getQpdfArguments(
            settings,
        );

    const result =
        await withTimeout(
            qpdf.exec(
                args,
                {
                    files: [
                        {
                            name:
                                '/input.pdf',

                            data:
                                inputBytes,
                        },
                    ],

                    outputs: [
                        '/output.pdf',
                    ],

                    onLog(message) {
                        if (
                            operation?.cancelled
                        ) {
                            return;
                        }

                        if (
                            typeof settings.onLog ===
                            'function'
                        ) {
                            settings.onLog(
                                message,
                            );
                        }
                    },
                },
            ),
            resolveTimeout(
                settings,
            ),
            operation,
        );

    assertNotCancelled(
        operation,
    );

    if (
        typeof result?.exitCode ===
            'number' &&
        result.exitCode !== 0
    ) {
        const stderr =
            typeof result.stderr ===
            'string'
                ? result.stderr.trim()
                : '';

        throw new Error(
            stderr
                ? `QPDF compression failed: ${stderr}`
                : `QPDF compression failed with exit code ${result.exitCode}.`,
        );
    }

    const qpdfOutput =
        extractOutput(
            result,
        );

    if (!qpdfOutput) {
        throw new Error(
            'The compression engine returned an empty PDF.',
        );
    }

    validatePdfBytes(
        qpdfOutput,
        'QPDF output',
    );

    /**
     * Phase 3:
     *
     * Browser image optimization starts from the ORIGINAL PDF rather
     * than QPDF output. This is deliberate.
     *
     * QPDF may rewrite object numbers when it writes the optimized
     * document. QPDF JSON update operations must use object numbers
     * matching the PDF they were generated from.
     *
     * Therefore the browser image pass owns its own original-PDF JSON
     * representation.
     */
    let browserImageOutput =
        null;

    let imageResult = null;

    const imageSettings = {
        ...settings,

        jpegQuality:
            resolveImageQuality(
                settings,
            ),

        maxImageResolution:
            Number(
                settings.maxImageResolution,
            ) || 0,

        grayscale:
            Boolean(
                settings.grayscale,
            ),

        minImageWidth:
            IMAGE_OPTIMIZATION_THRESHOLDS.minWidth,

        minImageHeight:
            IMAGE_OPTIMIZATION_THRESHOLDS.minHeight,

        minImageArea:
            IMAGE_OPTIMIZATION_THRESHOLDS.minArea,

        isCancelled() {
            return Boolean(
                operation?.cancelled,
            );
        },

        onProgress(progress) {
            if (
                typeof settings.onImageProgress ===
                'function'
            ) {
                settings.onImageProgress(
                    progress,
                );
            }
        },

        onImageError(
            error,
            candidate,
        ) {
            if (
                typeof settings.onImageError ===
                'function'
            ) {
                settings.onImageError(
                    error,
                    candidate,
                );
            }
        },
    };

    /**
     * Only invoke the browser image layer if one of its meaningful
     * controls is enabled.
     */
    const browserImageRequested =
        Boolean(
            settings.grayscale,
        ) ||
        Number(
            settings.maxImageResolution,
        ) > 0 ||
        Number(
            imageSettings.jpegQuality,
        ) < 100;

    if (
        browserImageRequested
    ) {
        try {
            imageResult =
                await optimizePdfImages(
                    inputBytes,
                    imageSettings,
                );

            assertNotCancelled(
                operation,
            );

            if (
                imageResult?.changed &&
                imageResult.output
            ) {
                const candidate =
                    toUint8Array(
                        imageResult.output,
                    );

                if (candidate) {
                    try {
                        validatePdfBytes(
                            candidate,
                            'Browser image optimized PDF',
                        );

                        browserImageOutput =
                            candidate;
                    } catch {
                        /**
                         * A failed browser-image reconstruction must
                         * never invalidate the original QPDF result.
                         */
                        browserImageOutput =
                            null;
                    }
                }
            }
        } catch (error) {
            if (
                error?.name ===
                'AbortError'
            ) {
                throw error;
            }

            /**
             * Browser image optimization is an enhancement layer.
             * QPDF output remains the safe fallback.
             */
            if (
                typeof settings.onImageEngineError ===
                'function'
            ) {
                settings.onImageEngineError(
                    error,
                );
            }
        }
    }

    /**
     * Select the smallest valid result among:
     *
     * 1. original
     * 2. QPDF result
     * 3. browser image result
     */
    const candidates = [
        {
            output:
                inputBytes,

            engine:
                'original',
        },

        {
            output:
                qpdfOutput,

            engine:
                'qpdf',
        },
    ];

    if (
        browserImageOutput
    ) {
        candidates.push({
            output:
                browserImageOutput,

            engine:
                'browser-image',
        });
    }

    let selected =
        candidates[0];

    for (
        const candidate of candidates.slice(1)
    ) {
        if (
            candidate.output.byteLength <
            selected.output.byteLength
        ) {
            selected =
                candidate;
        }
    }

    const statistics =
        calculateStatistics(
            inputBytes,
            selected.output,
        );

    return {
        output:
            selected.output,

        usedOriginal:
            selected.engine ===
            'original',

        engine:
            selected.engine,

        statistics,

        qpdfResult:
            result,

        structuralOptimization:
            selected.engine !==
            'original',

        qpdfImageOptimization:
            selected.engine ===
            'qpdf',

        browserImageOptimization:
            selected.engine ===
            'browser-image',

        imageOptimization:
            imageResult || null,

        dpiOptimizationApplied:
            Boolean(
                settings.maxImageResolution,
            ) &&
            selected.engine ===
            'browser-image',

        resolutionOptimizationApplied:
            Boolean(
                settings.maxImageResolution,
            ) &&
            selected.engine ===
            'browser-image',

        grayscaleApplied:
            Boolean(
                settings.grayscale,
            ) &&
            selected.engine ===
            'browser-image',

        targetSizeReached:
            false,

        targetSizeApproximate:
            false,

        settings: {
            mode:
                settings.mode ||
                'balanced',

            preset:
                settings.preset ||
                null,

            jpegQuality:
                resolveImageQuality(
                    settings,
                ),

            maxImageResolution:
                Number(
                    settings.maxImageResolution,
                ) || 0,

            grayscale:
                Boolean(
                    settings.grayscale,
                ),

            removeMetadata:
                Boolean(
                    settings.removeMetadata,
                ),
        },
    };
}

export function compressPdf(
    input,
    settings = {},
) {
    const operation =
        createOperation();

    const promise =
        (async () => {
            try {
                return await compressWithQpdf(
                    input,
                    settings,
                    operation,
                );
            } finally {
                activeOperations.delete(
                    operation.operationId,
                );
            }
        })();

    return {
        operationId:
            operation.operationId,

        promise,

        cancel() {
            operation.cancel();
        },
    };
}

export function cancelCompression(
    operationId,
) {
    const operation =
        activeOperations.get(
            operationId,
        );

    if (!operation) {
        return false;
    }

    operation.cancel();

    return true;
}

export function isCompressionActive(
    operationId,
) {
    return Boolean(
        operationId &&
        activeOperations.has(
            operationId,
        ),
    );
}

export function disposePdfCompression() {
    disposed = true;

    for (
        const operation of
        activeOperations.values()
    ) {
        operation.cancel();
    }

    activeOperations.clear();

    disposePdfImageOptimizer();

    if (
        qpdfRuntime &&
        typeof qpdfRuntime.dispose ===
        'function'
    ) {
        try {
            qpdfRuntime.dispose();
        } catch {
            // Ignore disposal failures.
        }
    }

    qpdfRuntime = null;
    qpdfModulePromise = null;
}

export function getActiveCompressionCount() {
    return activeOperations.size;
}

export function getCompressionCapabilities() {
    return {
        engine:
            'qpdf-wasm',

        structuralOptimization:
            true,

        qpdfImageOptimization:
            true,

        browserImageOptimization:
            true,

        browserImageFormats: [
            'jpeg',
        ],

        browserImageFeatures: {
            jpegQuality:
                true,

            maxImageResolution:
                true,

            grayscale:
                true,

            dpiAwarePlacement:
                false,
        },

        dpiResizing:
            false,

        maxResolution:
            true,

        grayscale:
            true,

        targetSize:
            false,

        originalFallback:
            true,
    };
}

if (
    typeof window !==
    'undefined'
) {
    window.AabiPdfCompression = {
        compressPdf,
        cancelCompression,
        isCompressionActive,
        disposePdfCompression,
        getActiveCompressionCount,
        getCompressionCapabilities,
    };
}

export default {
    compressPdf,
    cancelCompression,
    isCompressionActive,
    disposePdfCompression,
    getActiveCompressionCount,
    getCompressionCapabilities,
};