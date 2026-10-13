/**
 * AabiTech PDF Compressor
 *
 * Dedicated PDF compression worker.
 *
 * Responsibilities:
 * - Lazy qpdf-WASM initialization
 * - Structural/lossless PDF optimization
 * - Progress reporting
 * - Cooperative cancellation
 * - Output validation
 * - Real compression statistics
 *
 * Image optimization will be added in the next layer.
 */

let qpdfPromise = null;

const activeOperations = new Map();

const INPUT_PATH = '/aabitech-input.pdf';
const OUTPUT_PATH = '/aabitech-output.pdf';
const QPDF_VERSION = '12.4.2';

/**
 * Create a normalized application error.
 */
function createCompressionError(code, message, cause = null) {
    const error = new Error(message);

    error.code = code;

    if (cause) {
        error.cause = cause;
    }

    return error;
}

/**
 * Lazily initialize qpdf-WASM.
 */
async function loadQpdf() {
    if (!qpdfPromise) {
        qpdfPromise = import('@wasm-zoo/qpdf')
            .then(({ load }) => {
                sendWorkerDiagnostic(
                    'qpdf-loading',
                    'Initializing qpdf-WASM…'
                );

                return load();
            })
            .catch((error) => {
                qpdfPromise = null;

                throw createCompressionError(
                    'QPDF_LOAD_FAILED',
                    getErrorMessage(
                        error,
                        'The PDF compression engine could not be loaded.'
                    ),
                    error
                );
            });
    }

    return qpdfPromise;
}

/**
 * Safely obtain a useful error message.
 */
function getErrorMessage(error, fallback) {
    if (!error) {
        return fallback;
    }

    if (typeof error === 'string') {
        return error;
    }

    if (typeof error.message === 'string' && error.message.trim()) {
        return error.message;
    }

    if (typeof error.toString === 'function') {
        const value = error.toString();

        if (
            value &&
            value !== '[object Object]'
        ) {
            return value;
        }
    }

    return fallback;
}

/**
 * Diagnostic messages are intentionally separate from
 * operation progress messages.
 */
function sendWorkerDiagnostic(stage, message) {
    self.postMessage({
        type: 'diagnostic',
        stage,
        message,
    });
}

/**
 * Safely convert values to integers.
 */
function toInteger(value, fallback) {
    const number = Number(value);

    if (!Number.isFinite(number)) {
        return fallback;
    }

    return Math.trunc(number);
}

/**
 * Normalize compression settings.
 */
function normalizeSettings(settings = {}) {
    const mode = String(
        settings.mode || 'balanced'
    ).toLowerCase();

    const allowedModes = new Set([
        'light',
        'balanced',
        'maximum',
        'custom',
        'target',
    ]);

    const normalizedMode = allowedModes.has(mode)
        ? mode
        : 'balanced';

    const dpi = Math.min(
        600,
        Math.max(
            36,
            toInteger(settings.dpi, 150)
        )
    );

    const jpegQuality = Math.min(
        100,
        Math.max(
            1,
            toInteger(settings.jpegQuality, 80)
        )
    );

    const maxImageResolution = String(
        settings.maxImageResolution ??
        settings.maxResolution ??
        '2400'
    );

    let targetSizeBytes = null;

    if (
        settings.targetSizeBytes !== null &&
        settings.targetSizeBytes !== undefined
    ) {
        const target = Number(
            settings.targetSizeBytes
        );

        if (
            Number.isFinite(target) &&
            target > 0
        ) {
            targetSizeBytes = Math.trunc(target);
        }
    }

    return {
        mode: normalizedMode,

        preset: settings.preset
            ? String(settings.preset)
            : null,

        dpi,
        jpegQuality,
        maxImageResolution,

        grayscale: Boolean(
            settings.grayscale
        ),

        removeMetadata: Boolean(
            settings.removeMetadata
        ),

        targetSizeBytes,
    };
}

/**
 * Build qpdf CLI arguments.
 *
 * qpdf uses:
 *
 * qpdf input [options] output
 */
function buildQpdfArguments(settings) {
    const args = [
        '--compress-streams=y',
        '--decode-level=generalized',
    ];

    switch (settings.mode) {
        case 'light':
            args.push(
                '--compression-level=6',
                '--object-streams=generate'
            );
            break;

        case 'maximum':
            args.push(
                '--recompress-flate',
                '--compression-level=9',
                '--object-streams=generate'
            );
            break;

        case 'custom':
            args.push(
                '--recompress-flate',
                '--compression-level=9',
                '--object-streams=generate'
            );
            break;

        case 'target':
            /*
             * Exact target-size iteration will be implemented
             * after image optimization is available.
             */
            args.push(
                '--recompress-flate',
                '--compression-level=9',
                '--object-streams=generate'
            );
            break;

        case 'balanced':
        default:
            args.push(
                '--recompress-flate',
                '--compression-level=7',
                '--object-streams=generate'
            );
            break;
    }

    if (settings.removeMetadata) {
        args.push(
            '--remove-metadata',
            '--remove-info'
        );
    }

    return args;
}

/**
 * Send operation progress.
 */
function sendProgress(
    operationId,
    stage,
    progress,
    message
) {
    self.postMessage({
        type: 'progress',

        operationId,

        stage,

        progress: Math.max(
            0,
            Math.min(
                100,
                Math.round(progress)
            )
        ),

        message,
    });
}

/**
 * Check whether an operation has been cancelled.
 */
function isCancelled(operationId) {
    return !activeOperations.has(
        operationId
    );
}

/**
 * Validate PDF output.
 */
function validateOutputBuffer(buffer) {
    if (!(buffer instanceof ArrayBuffer)) {
        throw createCompressionError(
            'PDF_OUTPUT_INVALID',
            'The compression engine returned invalid output data.'
        );
    }

    if (buffer.byteLength < 5) {
        throw createCompressionError(
            'PDF_OUTPUT_INVALID',
            'The compressed PDF output is empty or incomplete.'
        );
    }

    const bytes = new Uint8Array(
        buffer,
        0,
        5
    );

    const signature = String.fromCharCode(
        bytes[0],
        bytes[1],
        bytes[2],
        bytes[3],
        bytes[4]
    );

    if (signature !== '%PDF-') {
        throw createCompressionError(
            'PDF_OUTPUT_INVALID',
            'The compression engine did not produce a valid PDF.'
        );
    }
}

/**
 * Build compression statistics.
 */
function buildStatistics(
    originalBytes,
    outputBytes
) {
    const originalSize =
        originalBytes.byteLength;

    const compressedSize =
        outputBytes.byteLength;

    const savedBytes = Math.max(
        0,
        originalSize - compressedSize
    );

    const reductionPercent =
        originalSize > 0
            ? (
                (
                    originalSize -
                    compressedSize
                ) /
                originalSize
            ) * 100
            : 0;

    return {
        engine: 'qpdf',

        engineVersion:
            QPDF_VERSION,

        originalBytes:
            originalSize,

        compressedBytes:
            compressedSize,

        savedBytes,

        reductionPercent:
            Number(
                reductionPercent.toFixed(2)
            ),

        outputSmaller:
            compressedSize <
            originalSize,
    };
}

/**
 * Execute one compression operation.
 */
async function compressPdf(operation) {
    const {
        operationId,
        input,
        settings: rawSettings,
    } = operation;

    /*
     * Validate operation ID.
     */
    if (!operationId) {
        throw createCompressionError(
            'PDF_OPERATION_INVALID',
            'The compression operation ID is missing.'
        );
    }

    /*
     * Validate transferred PDF data.
     */
    if (!(input instanceof ArrayBuffer)) {
        throw createCompressionError(
            'PDF_INPUT_INVALID',
            'The compression worker received invalid PDF data.'
        );
    }

    if (input.byteLength < 5) {
        throw createCompressionError(
            'PDF_INPUT_INVALID',
            'The PDF data is empty or incomplete.'
        );
    }

    const settings =
        normalizeSettings(
            rawSettings
        );

    activeOperations.set(
        operationId,
        {
            startedAt: Date.now(),
        }
    );

    try {
        sendProgress(
            operationId,
            'loading',
            5,
            'Loading the PDF compression engine…'
        );

        if (isCancelled(operationId)) {
            return;
        }

        /*
         * Load qpdf-WASM.
         */
        const qpdf =
            await loadQpdf();

        if (isCancelled(operationId)) {
            return;
        }

        sendProgress(
            operationId,
            'preparing',
            15,
            'Preparing your PDF for compression…'
        );

        const inputBytes =
            new Uint8Array(input);

        if (isCancelled(operationId)) {
            return;
        }

        const qpdfArguments =
            buildQpdfArguments(
                settings
            );

        sendProgress(
            operationId,
            'optimizing',
            30,
            'Optimizing PDF structure…'
        );

        if (isCancelled(operationId)) {
            return;
        }

        /*
         * Execute qpdf.
         *
         * @wasm-zoo/qpdf exposes the qpdf CLI through
         * an in-memory filesystem.
         */
        const result =
            await qpdf.exec(
                [
                    INPUT_PATH,
                    ...qpdfArguments,
                    OUTPUT_PATH,
                ],
                {
                    files: [
                        {
                            name:
                                INPUT_PATH,

                            data:
                                inputBytes,
                        },
                    ],

                    outputs: [
                        OUTPUT_PATH,
                    ],
                }
            );

        if (isCancelled(operationId)) {
            return;
        }

        sendProgress(
            operationId,
            'reading',
            75,
            'Reading optimized PDF…'
        );

        const outputFile =
            result?.files?.find(
                (file) =>
                    file?.name ===
                    OUTPUT_PATH
            ) ||
            result?.files?.[0];

        if (!outputFile?.data) {
            throw createCompressionError(
                'PDF_OUTPUT_MISSING',
                'The compression engine did not return an output PDF.'
            );
        }

        const outputBytes =
            outputFile.data instanceof
            Uint8Array
                ? outputFile.data
                : new Uint8Array(
                    outputFile.data
                );

        /*
         * Always create an independent ArrayBuffer.
         */
        const outputBuffer =
            outputBytes
                .slice()
                .buffer;

        validateOutputBuffer(
            outputBuffer
        );

        if (isCancelled(operationId)) {
            return;
        }

        sendProgress(
            operationId,
            'statistics',
            85,
            'Calculating compression results…'
        );

        const statistics =
            buildStatistics(
                input,
                outputBuffer
            );

        if (isCancelled(operationId)) {
            return;
        }

        sendProgress(
            operationId,
            'complete',
            100,
            statistics.outputSmaller
                ? 'PDF compression completed.'
                : 'PDF optimization completed.'
        );

        self.postMessage(
            {
                type: 'complete',

                operationId,

                buffer:
                    outputBuffer,

                statistics,
            },

            [outputBuffer]
        );
    } catch (error) {
        if (isCancelled(operationId)) {
            return;
        }

        console.error(
            '[AabiTech PDF Compressor] qpdf worker error:',
            error
        );

        self.postMessage({
            type: 'error',

            operationId,

            code:
                error?.code ||
                'PDF_COMPRESSION_FAILED',

            message:
                getErrorMessage(
                    error,
                    'Unable to compress this PDF.'
                ),
        });
    } finally {
        activeOperations.delete(
            operationId
        );
    }
}

/**
 * Worker message handler.
 */
self.addEventListener(
    'message',
    async (event) => {
        const message =
            event.data;

        if (
            !message ||
            typeof message !==
                'object'
        ) {
            return;
        }

        const {
            type,
            operationId,
        } = message;

        if (!operationId) {
            return;
        }

        /*
         * Cancellation.
         */
        if (type === 'cancel') {
            activeOperations.delete(
                operationId
            );

            self.postMessage({
                type: 'cancelled',

                operationId,

                message:
                    'PDF compression was cancelled.',
            });

            return;
        }

        /*
         * Unknown command.
         */
        if (type !== 'compress') {
            self.postMessage({
                type: 'error',

                operationId,

                code:
                    'PDF_WORKER_INVALID_MESSAGE',

                message:
                    'The PDF compression worker received an unknown command.',
            });

            return;
        }

        try {
            await compressPdf(
                message
            );
        } catch (error) {
            activeOperations.delete(
                operationId
            );

            self.postMessage({
                type: 'error',

                operationId,

                code:
                    error?.code ||
                    'PDF_COMPRESSION_FAILED',

                message:
                    getErrorMessage(
                        error,
                        'Unable to compress this PDF.'
                    ),
            });
        }
    }
);