
/**
 * AabiTech PDF Compressor
 *
 * Alpine controller for the PDF Compressor Volt workspace.
 *
 * Responsibilities:
 * - File validation.
 * - Drag/drop handling.
 * - PDF analysis.
 * - Compression settings.
 * - Compression worker communication.
 * - Output validation.
 * - Result statistics.
 * - Download handling.
 *
 * No Livewire state is required.
 */

import {
    compressPdf,
    cancelCompression,
} from './pdf-compression.js';

const MAX_FILE_SIZE = 100 * 1024 * 1024;
const PDF_SIGNATURE = '%PDF-';

const PRESETS = {
    email: {
        label: 'Email Attachment',
        mode: 'balanced',
        dpi: 120,
        jpegQuality: 70,
        maxResolution: 1800,
        grayscale: false,
        removeMetadata: true,
    },

    web: {
        label: 'Web Upload',
        mode: 'balanced',
        dpi: 120,
        jpegQuality: 70,
        maxResolution: 1800,
        grayscale: false,
        removeMetadata: true,
    },

    print: {
        label: 'Print Quality',
        mode: 'light',
        dpi: 300,
        jpegQuality: 90,
        maxResolution: 3000,
        grayscale: false,
        removeMetadata: false,
    },

    screen: {
        label: 'Screen Reading',
        mode: 'balanced',
        dpi: 150,
        jpegQuality: 80,
        maxResolution: 2400,
        grayscale: false,
        removeMetadata: true,
    },

    scanned: {
        label: 'Scanned Document',
        mode: 'maximum',
        dpi: 150,
        jpegQuality: 70,
        maxResolution: 1800,
        grayscale: false,
        removeMetadata: true,
    },

    photo: {
        label: 'Photo-heavy PDF',
        mode: 'balanced',
        dpi: 150,
        jpegQuality: 75,
        maxResolution: 2400,
        grayscale: false,
        removeMetadata: true,
    },

    text: {
        label: 'Text-heavy PDF',
        mode: 'light',
        dpi: 150,
        jpegQuality: 85,
        maxResolution: 2400,
        grayscale: false,
        removeMetadata: true,
    },
};

const MODE_LABELS = {
    light: 'Light',
    balanced: 'Balanced',
    maximum: 'Maximum',
    custom: 'Custom',
    target: 'Target Size',
};

function isPdfName(name) {
    return /\.pdf$/i.test(String(name || '').trim());
}

function normalizeError(error, fallback = 'Something went wrong.') {
    if (error instanceof Error) {
        return error;
    }

    if (typeof error === 'string' && error.trim()) {
        return new Error(error);
    }

    if (error && typeof error === 'object') {
        const normalized = new Error(
            error.message ||
            error.error ||
            fallback
        );

        if (error.code) {
            normalized.code = error.code;
        }

        return normalized;
    }

    return new Error(fallback);
}

async function hasPdfSignature(file) {
    const blob = file.slice(0, 1024);
    const buffer = await blob.arrayBuffer();

    const bytes = new Uint8Array(buffer);

    const signatureBytes = new TextEncoder().encode(PDF_SIGNATURE);

    if (bytes.length < signatureBytes.length) {
        return false;
    }

    for (let index = 0; index < signatureBytes.length; index += 1) {
        if (bytes[index] !== signatureBytes[index]) {
            return false;
        }
    }

    return true;
}

function getNestedValue(object, paths) {
    for (const path of paths) {
        let current = object;

        for (const key of path) {
            if (
                current === null ||
                current === undefined
            ) {
                current = undefined;
                break;
            }

            current = current[key];
        }

        if (
            current !== undefined &&
            current !== null
        ) {
            return current;
        }
    }

    return undefined;
}

function numericValue(value) {
    if (typeof value === 'number') {
        return Number.isFinite(value)
            ? value
            : null;
    }

    if (typeof value === 'string') {
        const parsed = Number(value);

        return Number.isFinite(parsed)
            ? parsed
            : null;
    }

    return null;
}

function featureCount(analysis, key) {
    const value = getNestedValue(analysis, [
        ['features', key, 'count'],
        ['features', key],
        [key, 'count'],
        [key],
    ]);

    if (Array.isArray(value)) {
        return value.length;
    }

    if (value && typeof value === 'object') {
        if (typeof value.count === 'number') {
            return value.count;
        }

        if (Array.isArray(value.items)) {
            return value.items.length;
        }

        if (Array.isArray(value.list)) {
            return value.list.length;
        }
    }

    return numericValue(value);
}

function getPageCount(analysis) {
    const value = getNestedValue(analysis, [
        ['pages', 'total'],
        ['pages', 'count'],
        ['pageCount'],
        ['metadata', 'pageCount'],
    ]);

    return numericValue(value);
}

function normalizeWarnings(analysis) {
    const warnings =
        analysis?.warnings ||
        analysis?.warningList ||
        [];

    if (Array.isArray(warnings)) {
        return warnings;
    }

    if (typeof warnings === 'string') {
        return [warnings];
    }

    if (warnings && typeof warnings === 'object') {
        return Object.values(warnings);
    }

    return [];
}

function warningText(warning) {
    if (typeof warning === 'string') {
        return warning;
    }

    if (warning && typeof warning === 'object') {
        return (
            warning.message ||
            warning.text ||
            warning.description ||
            'This PDF contains a feature that may need safer compression.'
        );
    }

    return String(warning);
}

function extractAnalysisType(analysis) {
    return (
        analysis?.classification?.label ||
        analysis?.classification?.type ||
        analysis?.documentType ||
        analysis?.type ||
        'PDF document'
    );
}

function extractRecommendation(analysis) {
    return (
        analysis?.recommendation?.label ||
        analysis?.recommendation?.mode ||
        analysis?.recommendation?.message ||
        analysis?.recommendedCompression ||
        ''
    );
}

function extractEstimatedSavings(analysis) {
    const value = getNestedValue(analysis, [
        ['estimatedSavings', 'percent'],
        ['estimatedSavingsPercent'],
        ['savings', 'percent'],
        ['estimatedReduction'],
    ]);

    return numericValue(value);
}

function extractComposition(analysis) {
    const composition =
        analysis?.composition ||
        analysis?.contentBreakdown ||
        analysis?.breakdown ||
        {};

    const images = numericValue(
        composition.images ??
        composition.image ??
        composition.imagesPercent
    );

    const text = numericValue(
        composition.text ??
        composition.textPercent
    );

    const fonts = numericValue(
        composition.fonts ??
        composition.fontsPercent
    );

    const other = numericValue(
        composition.other ??
        composition.otherPercent
    );

    return {
        images,
        text,
        fonts,
        other,
    };
}

function formatBytes(bytes) {
    const value = Number(bytes);

    if (!Number.isFinite(value) || value < 0) {
        return '—';
    }

    if (value < 1024) {
        return `${value} B`;
    }

    if (value < 1024 * 1024) {
        return `${(value / 1024).toFixed(1)} KB`;
    }

    if (value < 1024 * 1024 * 1024) {
        return `${(value / (1024 * 1024)).toFixed(2)} MB`;
    }

    return `${(value / (1024 * 1024 * 1024)).toFixed(2)} GB`;
}

function formatPercent(value) {
    const number = numericValue(value);

    if (number === null) {
        return '—';
    }

    return `${number.toFixed(
        number % 1 === 0 ? 0 : 1
    )}%`;
}

function outputBufferFromResult(result) {
    if (!result) {
        return null;
    }

    /*
     * The AabiTech compression API returns:
     *
     * {
     *     output: Uint8Array,
     *     usedOriginal: boolean,
     *     statistics: object,
     *     qpdfResult: object
     * }
     *
     * Prefer the explicit `output` property first.
     */
    if (result.output instanceof ArrayBuffer) {
        return result.output;
    }

    if (ArrayBuffer.isView(result.output)) {
        return result.output.buffer.slice(
            result.output.byteOffset,
            result.output.byteOffset +
                result.output.byteLength
        );
    }

    /*
     * Support a raw ArrayBuffer result.
     */
    if (result instanceof ArrayBuffer) {
        return result;
    }

    /*
     * Support a raw typed-array/DataView result.
     */
    if (ArrayBuffer.isView(result)) {
        return result.buffer.slice(
            result.byteOffset,
            result.byteOffset +
                result.byteLength
        );
    }

    /*
     * Backward compatibility with an older result contract where
     * the output buffer itself was exposed as `buffer`.
     */
    if (result.buffer instanceof ArrayBuffer) {
        return result.buffer;
    }

    if (ArrayBuffer.isView(result.buffer)) {
        return result.buffer.buffer.slice(
            result.buffer.byteOffset,
            result.buffer.byteOffset +
                result.buffer.byteLength
        );
    }

    return null;
}

async function waitForAnalyzer(timeout = 10000) {
    const started = Date.now();

    while (
        Date.now() - started < timeout
    ) {
        if (
            window.aabiPdfAnalyzer &&
            typeof window.aabiPdfAnalyzer.analyzePdf === 'function'
        ) {
            return window.aabiPdfAnalyzer;
        }

        await new Promise((resolve) => {
            window.setTimeout(resolve, 50);
        });
    }

    throw new Error(
        'PDF analysis module could not be loaded. Please refresh the page and try again.'
    );
}

export function aabiPdfCompressor() {
    return {
        /* -------------------------------------------------------------
         * Lifecycle
         * ------------------------------------------------------------- */

        initialized: false,

        init() {
            this.initialized = true;

            this.revokeResultUrl();
        },

        destroy() {
            this.cancelCompression();

            this.revokeResultUrl();
        },

        /* -------------------------------------------------------------
         * File state
         * ------------------------------------------------------------- */

        file: null,
        fileName: '',
        fileSize: 0,

        hasFile: false,

        dragActive: false,

        validationError: '',

        /* -------------------------------------------------------------
         * Analysis state
         * ------------------------------------------------------------- */

        analysis: null,

        analysisStatus: 'idle',

        analysisError: '',

        analysisRequestId: 0,

        /* -------------------------------------------------------------
         * Compression settings
         * ------------------------------------------------------------- */

        compressionMode: 'balanced',

        preset: 'web',

        advancedOpen: false,

        dpi: '150',

        jpegQuality: '80',

        maxResolution: '2400',

        grayscale: false,

        removeMetadata: false,

        targetSize: '',

        /* -------------------------------------------------------------
         * Compression state
         * ------------------------------------------------------------- */

        compressionStarted: false,

        compressionProgress: 0,

        compressionStatus: 'idle',

        compressionStage: '',

        compressionMessage: '',

        compressionError: '',

        compressionOperationId: null,

        compressionRequestId: 0,

        /* -------------------------------------------------------------
         * Output validation state
         * ------------------------------------------------------------- */

        outputValidationStatus: 'idle',

        outputValidationMessage: '',

        outputValidation: null,

        /* -------------------------------------------------------------
         * Result state
         * ------------------------------------------------------------- */

        result: null,

        resultUrl: '',

        resultFileName: '',

        hasResult: false,

        alreadyOptimized: false,

        /* -------------------------------------------------------------
         * Getters
         * ------------------------------------------------------------- */

        get selectedModeLabel() {
            return MODE_LABELS[this.compressionMode] || 'Balanced';
        },

        get selectedPresetLabel() {
            return (
                PRESETS[this.preset]?.label ||
                'Web Upload'
            );
        },

        get analysisWarnings() {
            return normalizeWarnings(this.analysis);
        },

        get hasAnalysisWarnings() {
            return this.analysisWarnings.length > 0;
        },

        get analysisPageCount() {
            return getPageCount(this.analysis);
        },

        get analysisDocumentType() {
            return extractAnalysisType(this.analysis);
        },

        get analysisRecommendation() {
            return extractRecommendation(this.analysis);
        },

        get estimatedSavingsPercent() {
            return extractEstimatedSavings(this.analysis);
        },

        get composition() {
            return extractComposition(this.analysis);
        },

        get canCompress() {
            return (
                this.hasFile &&
                this.analysisStatus === 'complete' &&
                !this.compressionStarted &&
                this.compressionStatus !== 'validating' &&
                this.isTargetSizeValid()
            );
        },

        get compressionButtonLabel() {
            if (this.compressionStarted) {
                return 'Compressing…';
            }

            return 'Compress PDF';
        },

        get resultSavedBytes() {
            const original = numericValue(
                this.result?.originalSize
            );

            const compressed = numericValue(
                this.result?.compressedSize
            );

            if (
                original === null ||
                compressed === null
            ) {
                return null;
            }

            return Math.max(0, original - compressed);
        },

        get resultReductionPercent() {
            const original = numericValue(
                this.result?.originalSize
            );

            const compressed = numericValue(
                this.result?.compressedSize
            );

            if (
                original === null ||
                compressed === null ||
                original <= 0
            ) {
                return null;
            }

            return (
                ((original - compressed) / original) *
                100
            );
        },

        /* -------------------------------------------------------------
         * Formatting
         * ------------------------------------------------------------- */

        formatFileSize(bytes) {
            return formatBytes(bytes);
        },

        formatPercent(value) {
            return formatPercent(value);
        },

        formatEstimatedSavings() {
            const value = this.estimatedSavingsPercent;

            if (value === null) {
                return 'Analysis complete';
            }

            if (value <= 0) {
                return 'Little size reduction expected';
            }

            return `Estimated savings: ${formatPercent(value)}`;
        },

        /* -------------------------------------------------------------
         * File handling
         * ------------------------------------------------------------- */

        openFilePicker() {
            this.$refs.fileInput?.click();
        },

        async handleFileInput(event) {
            const files = event?.target?.files;

            await this.handleFiles(files);

            /*
             * Reset the input so selecting the same file again
             * triggers a change event.
             */
            if (event?.target) {
                event.target.value = '';
            }
        },

        async handleDrop(event) {
            event.preventDefault();

            this.dragActive = false;

            await this.handleFiles(
                event?.dataTransfer?.files
            );
        },

        handleDragOver(event) {
            event.preventDefault();

            this.dragActive = true;
        },

        handleDragLeave() {
            this.dragActive = false;
        },

        async handleFiles(fileList) {
            if (!fileList || fileList.length === 0) {
                return;
            }

            if (fileList.length > 1) {
                this.validationError =
                    'Please select one PDF at a time. Batch compression is planned for a future version.';

                return;
            }

            await this.setFile(fileList[0]);
        },

        async setFile(file) {
            this.resetCompressionState();

            this.validationError = '';

            if (!(file instanceof File)) {
                this.validationError =
                    'Please select a valid PDF file.';

                return;
            }

            if (!isPdfName(file.name)) {
                this.validationError =
                    'Only PDF files are supported.';

                return;
            }

            if (file.size <= 0) {
                this.validationError =
                    'The selected PDF is empty.';

                return;
            }

            if (file.size > MAX_FILE_SIZE) {
                this.validationError =
                    `The PDF is larger than the 100 MB limit. Selected file: ${formatBytes(file.size)}.`;

                return;
            }

            const mimeType = String(
                file.type || ''
            ).toLowerCase();

            if (
                mimeType &&
                mimeType !== 'application/pdf'
            ) {
                this.validationError =
                    'The selected file does not appear to be a PDF.';

                return;
            }

            try {
                const validSignature =
                    await hasPdfSignature(file);

                if (!validSignature) {
                    this.validationError =
                        'The selected file does not contain a valid PDF signature.';

                    return;
                }
            } catch {
                this.validationError =
                    'The PDF could not be inspected. Please try another file.';

                return;
            }

            this.file = file;
            this.fileName = file.name;
            this.fileSize = file.size;
            this.hasFile = true;

            await this.analyzeSelectedPdf();
        },

        /* -------------------------------------------------------------
         * Analysis
         * ------------------------------------------------------------- */

        async analyzeSelectedPdf() {
            if (!this.file) {
                return;
            }

            const requestId =
                ++this.analysisRequestId;

            this.analysisStatus = 'analyzing';
            this.analysisError = '';
            this.analysis = null;

            try {
                const analyzer =
                    await waitForAnalyzer();

                const analysis =
                    await analyzer.analyzePdf(this.file);

                if (
                    requestId !==
                    this.analysisRequestId
                ) {
                    return;
                }

                this.analysis = analysis;
                this.analysisStatus = 'complete';

                this.applyAnalysisRecommendation();
            } catch (error) {
                if (
                    requestId !==
                    this.analysisRequestId
                ) {
                    return;
                }

                const normalized =
                    normalizeError(
                        error,
                        'The PDF could not be analyzed.'
                    );

                this.analysisStatus = 'error';

                this.analysisError =
                    normalized.message;
            }
        },

        applyAnalysisRecommendation() {
            const recommendation =
                String(
                    this.analysis?.recommendation?.mode ||
                    this.analysis?.recommendedCompression ||
                    this.analysis?.classification?.recommendedMode ||
                    ''
                ).toLowerCase();

            if (
                recommendation === 'light' ||
                recommendation === 'balanced' ||
                recommendation === 'maximum'
            ) {
                this.compressionMode =
                    recommendation;
            }
        },

        /* -------------------------------------------------------------
         * Analysis display helpers
         * ------------------------------------------------------------- */

        formatWarning(warning) {
            return warningText(warning);
        },

        /* -------------------------------------------------------------
         * Presets
         * ------------------------------------------------------------- */

        selectPreset(name) {
            if (!PRESETS[name]) {
                return;
            }

            const preset = PRESETS[name];

            this.preset = name;

            this.compressionMode =
                preset.mode;

            this.dpi =
                String(preset.dpi);

            this.jpegQuality =
                String(preset.jpegQuality);

            this.maxResolution =
                String(preset.maxResolution);

            this.grayscale =
                Boolean(preset.grayscale);

            this.removeMetadata =
                Boolean(preset.removeMetadata);

            if (
                this.compressionMode !==
                'target'
            ) {
                this.targetSize = '';
            }
        },

        setCompressionMode(mode) {
            if (!MODE_LABELS[mode]) {
                return;
            }

            this.compressionMode = mode;

            if (mode !== 'target') {
                this.targetSize = '';
            }

            if (
                mode === 'light' ||
                mode === 'balanced' ||
                mode === 'maximum'
            ) {
                this.preset = '';
            }
        },

        /* -------------------------------------------------------------
         * Target-size validation
         * ------------------------------------------------------------- */

        isTargetSizeValid() {
            if (
                this.compressionMode !==
                'target'
            ) {
                return true;
            }

            const target =
                Number(this.targetSize);

            if (
                !Number.isFinite(target) ||
                target <= 0
            ) {
                return false;
            }

            const targetBytes =
                target * 1024 * 1024;

            return (
                targetBytes <
                this.fileSize
            );
        },

        targetSizeError() {
            if (
                this.compressionMode !==
                'target'
            ) {
                return '';
            }

            if (!this.targetSize) {
                return 'Enter a target size.';
            }

            const target =
                Number(this.targetSize);

            if (
                !Number.isFinite(target) ||
                target <= 0
            ) {
                return 'Enter a valid target size.';
            }

            if (
                target * 1024 * 1024 >=
                this.fileSize
            ) {
                return 'Target size must be smaller than the original PDF.';
            }

            if (
                target * 1024 * 1024 <
                1024
            ) {
                return 'Target size is too small for a valid PDF.';
            }

            return '';
        },

        /* -------------------------------------------------------------
         * Settings
         * ------------------------------------------------------------- */

        buildCompressionSettings() {
            const settings = {
                mode: this.compressionMode,

                preset: this.preset || null,

                dpi: Number(this.dpi),

                jpegQuality:
                    Number(this.jpegQuality),

                maxImageResolution:
                    Number(this.maxResolution),

                grayscale:
                    Boolean(this.grayscale),

                removeMetadata:
                    Boolean(this.removeMetadata),

                targetSizeBytes:
                    null,
            };

            if (
                this.compressionMode ===
                'target'
            ) {
                settings.targetSizeBytes =
                    Math.round(
                        Number(this.targetSize) *
                        1024 *
                        1024
                    );
            }

            return settings;
        },

        /* -------------------------------------------------------------
         * Compression
         * ------------------------------------------------------------- */

        async compressSelectedPdf() {
            if (!this.file) {
                this.compressionError =
                    'Please select a PDF first.';

                return;
            }

            if (
                this.analysisStatus !==
                'complete'
            ) {
                this.compressionError =
                    'Please wait until PDF analysis is complete.';

                return;
            }

            if (
                !this.isTargetSizeValid()
            ) {
                this.compressionError =
                    this.targetSizeError();

                return;
            }

            if (this.compressionStarted) {
                return;
            }

            const requestId =
                ++this.compressionRequestId;

            this.clearResult();

            this.compressionStarted = true;
            this.compressionProgress = 3;
            this.compressionStatus = 'running';
            this.compressionStage =
                'Preparing';
            this.compressionMessage =
                'Preparing your PDF for compression…';
            this.compressionError = '';

            this.outputValidationStatus =
                'idle';

            this.outputValidationMessage = '';
            this.outputValidation = null;

            try {
                const operation =
                    compressPdf(
                        this.file,
                        this.buildCompressionSettings(),
                        {
                            onProgress: (event) => {
                                if (
                                    requestId !==
                                    this.compressionRequestId
                                ) {
                                    return;
                                }

                                this.updateCompressionProgress(
                                    event
                                );
                            },
                        }
                    );

                this.compressionOperationId =
                    operation.operationId;

                const result =
                    await operation.promise;

                if (
                    requestId !==
                    this.compressionRequestId
                ) {
                    return;
                }

                await this.handleCompressionResult(
                    result,
                    requestId
                );
            } catch (error) {
                if (
                    requestId !==
                    this.compressionRequestId
                ) {
                    return;
                }

                const normalized =
                    normalizeError(
                        error,
                        'PDF compression failed.'
                    );

                if (
                    normalized.code ===
                    'COMPRESSION_CANCELLED'
                ) {
                    this.compressionStatus =
                        'cancelled';

                    this.compressionMessage =
                        'Compression cancelled.';
                } else {
                    this.compressionStatus =
                        'error';

                    this.compressionError =
                        normalized.message;
                }
            } finally {
                if (
                    requestId ===
                    this.compressionRequestId
                ) {
                    this.compressionStarted =
                        false;

                    this.compressionOperationId =
                        null;
                }
            }
        },

        updateCompressionProgress(event) {
            const workerProgress =
                Number(event?.progress);

            if (
                Number.isFinite(workerProgress)
            ) {
                /*
                 * Reserve the final portion of the progress
                 * indicator for output validation.
                 */
                this.compressionProgress =
                    Math.min(
                        88,
                        Math.max(
                            3,
                            workerProgress
                        )
                    );
            }

            this.compressionStage =
                event?.stage ||
                'Compressing';

            this.compressionMessage =
                event?.message ||
                'Optimizing PDF structure and content…';
        },

        async handleCompressionResult(
            workerResult,
            requestId
        ) {
            const outputBuffer =
                outputBufferFromResult(
                    workerResult
                );

            if (!outputBuffer) {
                throw new Error(
                    'The compression engine returned an empty PDF.'
                );
            }

            this.compressionStatus =
                'validating';

            this.compressionProgress = 92;

            this.compressionStage =
                'Validating';

            this.compressionMessage =
                'Checking the generated PDF…';

            this.outputValidationStatus =
                'validating';

            this.outputValidationMessage =
                'Checking the generated PDF…';

            const validation =
                await this.validatePdfOutput(
                    outputBuffer,
                    this.analysis
                );

            if (
                requestId !==
                this.compressionRequestId
            ) {
                return;
            }

            this.outputValidation =
                validation;

            if (!validation.valid) {
                this.outputValidationStatus =
                    'invalid';

                this.outputValidationMessage =
                    validation.message ||
                    'The generated PDF failed validation.';

                this.compressionStatus =
                    'validation_failed';

                this.compressionError =
                    validation.message ||
                    'The generated PDF failed validation.';

                return;
            }

            this.outputValidationStatus =
                'valid';

            this.outputValidationMessage =
                validation.message ||
                'The generated PDF passed validation.';

            this.compressionProgress = 99;

            const compressedSize =
                outputBuffer.byteLength;

            const originalSize =
                this.fileSize;

            /*
             * A compressor must never present a larger file
             * as an optimization.
             */
            if (
                compressedSize >=
                originalSize
            ) {
                this.alreadyOptimized = true;

                this.hasResult = false;

                this.result = {
                    originalSize,
                    compressedSize,
                    savedBytes: 0,
                    reductionPercent: 0,
                    outputSmaller: false,
                    engine:
                        workerResult?.engine ||
                        'qpdf',
                    version:
                        workerResult?.version ||
                        null,
                    validation,
                };

                this.compressionStatus =
                    'already_optimized';

                this.compressionProgress =
                    100;

                this.compressionStage =
                    'Complete';

                this.compressionMessage =
                    'This PDF is already well optimized for the selected settings.';

                return;
            }

            this.alreadyOptimized = false;

            this.result = {
                originalSize,
                compressedSize,
                savedBytes:
                    originalSize -
                    compressedSize,
                reductionPercent:
                    (
                        (
                            originalSize -
                            compressedSize
                        ) /
                        originalSize
                    ) *
                    100,
                outputSmaller: true,
                engine:
                    workerResult?.engine ||
                    'qpdf',
                version:
                    workerResult?.version ||
                    null,
                validation,
                stats:
                    workerResult?.stats ||
                    {},
            };

            this.resultFileName =
                this.makeResultFileName();

            this.revokeResultUrl();

            this.resultUrl =
                URL.createObjectURL(
                    new Blob(
                        [outputBuffer],
                        {
                            type:
                                'application/pdf',
                        }
                    )
                );

            this.hasResult = true;

            this.compressionProgress = 100;

            this.compressionStatus =
                'success';

            this.compressionStage =
                'Complete';

            this.compressionMessage =
                'PDF compressed successfully.';
        },

        /* -------------------------------------------------------------
         * Output validation — 6E
         * ------------------------------------------------------------- */

        async validatePdfOutput(
            outputBuffer,
            originalAnalysis
        ) {
            const bytes =
                new Uint8Array(
                    outputBuffer
                );

            /*
             * Basic PDF signature validation.
             */
            if (
                bytes.length < 5
            ) {
                return {
                    valid: false,
                    level: 'basic',
                    message:
                        'The generated file is empty or incomplete.',
                };
            }

            const signature =
                new TextDecoder(
                    'ascii'
                ).decode(
                    bytes.slice(0, 5)
                );

            if (signature !== PDF_SIGNATURE) {
                return {
                    valid: false,
                    level: 'basic',
                    message:
                        'The compression engine did not return a valid PDF file.',
                };
            }

            /*
             * Full PDF.js parsing.
             */
            try {
                const analyzer =
                    await waitForAnalyzer();

                this.outputValidationMessage =
                    'Parsing the generated PDF…';

                this.compressionProgress = 95;

                const outputBlob =
                    new Blob(
                        [outputBuffer],
                        {
                            type:
                                'application/pdf',
                        }
                    );

                const outputAnalysis =
                    await analyzer.analyzePdf(
                        outputBlob
                    );

                const originalPages =
                    getPageCount(
                        originalAnalysis
                    );

                const outputPages =
                    getPageCount(
                        outputAnalysis
                    );

                if (
                    originalPages !== null &&
                    outputPages !== null &&
                    originalPages !==
                    outputPages
                ) {
                    return {
                        valid: false,
                        level: 'full',
                        message:
                            `The generated PDF has ${outputPages} pages, but the original has ${originalPages}. The result was not offered for download.`,
                        originalPageCount:
                            originalPages,
                        outputPageCount:
                            outputPages,
                    };
                }

                const featureKeys = [
                    'forms',
                    'annotations',
                    'bookmarks',
                    'attachments',
                    'outlines',
                ];

                const featureChecks = {};

                for (const key of featureKeys) {
                    const originalCount =
                        featureCount(
                            originalAnalysis,
                            key
                        );

                    const outputCount =
                        featureCount(
                            outputAnalysis,
                            key
                        );

                    if (
                        originalCount !==
                        null &&
                        outputCount !==
                        null
                    ) {
                        featureChecks[key] = {
                            original:
                                originalCount,
                            output:
                                outputCount,
                            preserved:
                                outputCount >=
                                originalCount,
                        };

                        if (
                            outputCount <
                            originalCount
                        ) {
                            return {
                                valid: false,
                                level: 'full',
                                message:
                                    `The generated PDF did not preserve all detected ${key}. The result was not offered for download.`,
                                originalPageCount:
                                    originalPages,
                                outputPageCount:
                                    outputPages,
                                featureChecks,
                            };
                        }
                    }
                }

                const originalSignatures =
                    featureCount(
                        originalAnalysis,
                        'signatures'
                    );

                const outputSignatures =
                    featureCount(
                        outputAnalysis,
                        'signatures'
                    );

                const warnings = [];

                /*
                 * A rewritten PDF should not be advertised as
                 * cryptographically preserving an existing signature.
                 */
                if (
                    originalSignatures !==
                        null &&
                    originalSignatures > 0
                ) {
                    warnings.push(
                        'This PDF contains digital signature information. Rewriting a signed PDF can invalidate its cryptographic signature.'
                    );
                }

                return {
                    valid: true,
                    level: 'full',
                    message:
                        'The generated PDF passed structural validation.',
                    originalPageCount:
                        originalPages,
                    outputPageCount:
                        outputPages,
                    featureChecks,
                    warnings,
                    outputAnalysis,
                };
            } catch (error) {
                /*
                 * Do not silently offer an unparsed PDF for download.
                 * Signature-only validation is deliberately insufficient
                 * for the final 6E result.
                 */
                const normalized =
                    normalizeError(
                        error,
                        'The generated PDF could not be parsed for validation.'
                    );

                return {
                    valid: false,
                    level: 'basic',
                    message:
                        normalized.message ||
                        'The generated PDF could not be fully validated.',
                };
            }
        },

        /* -------------------------------------------------------------
         * Cancellation
         * ------------------------------------------------------------- */

        cancelCompression() {
            /*
             * Invalidate any current async result first.
             */
            this.compressionRequestId += 1;

            const operationId =
                this.compressionOperationId;

            if (operationId) {
                cancelCompression(
                    operationId
                );
            }

            this.compressionOperationId =
                null;

            this.compressionStarted =
                false;

            this.compressionStatus =
                'cancelled';

            this.compressionStage =
                'Cancelled';

            this.compressionMessage =
                'Compression cancelled.';

            this.compressionProgress = 0;

            this.outputValidationStatus =
                'idle';

            this.outputValidationMessage =
                '';
        },

        /* -------------------------------------------------------------
         * Results
         * ------------------------------------------------------------- */

        makeResultFileName() {
            const original =
                this.fileName ||
                'document.pdf';

            return original.replace(
                /\.pdf$/i,
                '-compressed.pdf'
            );
        },

        downloadResult() {
            if (
                !this.hasResult ||
                !this.resultUrl ||
                this.outputValidationStatus !==
                    'valid'
            ) {
                return;
            }

            const link =
                document.createElement('a');

            link.href =
                this.resultUrl;

            link.download =
                this.resultFileName ||
                'compressed.pdf';

            link.rel = 'noopener';

            document.body.appendChild(link);

            link.click();

            link.remove();
        },

        retryCompression() {
            if (!this.file) {
                return;
            }

            this.clearResult();

            this.compressionError = '';

            this.outputValidationStatus =
                'idle';

            this.outputValidationMessage =
                '';

            this.compressSelectedPdf();
        },

        clearResult() {
            this.revokeResultUrl();

            this.result = null;

            this.resultUrl = '';

            this.resultFileName = '';

            this.hasResult = false;

            this.alreadyOptimized = false;

            this.outputValidation =
                null;
        },

        revokeResultUrl() {
            if (this.resultUrl) {
                try {
                    URL.revokeObjectURL(
                        this.resultUrl
                    );
                } catch {
                    // Ignore invalid/revoked object URLs.
                }
            }

            this.resultUrl = '';
        },

        /* -------------------------------------------------------------
         * State reset
         * ------------------------------------------------------------- */

        resetCompressionState() {
            this.compressionRequestId += 1;

            if (
                this.compressionOperationId
            ) {
                cancelCompression(
                    this.compressionOperationId
                );
            }

            this.compressionStarted =
                false;

            this.compressionProgress = 0;

            this.compressionStatus =
                'idle';

            this.compressionStage = '';

            this.compressionMessage = '';

            this.compressionError = '';

            this.compressionOperationId =
                null;

            this.clearResult();

            this.outputValidationStatus =
                'idle';

            this.outputValidationMessage =
                '';

            this.outputValidation =
                null;
        },

        reset() {
            this.analysisRequestId += 1;

            this.compressionRequestId += 1;

            if (
                this.compressionOperationId
            ) {
                cancelCompression(
                    this.compressionOperationId
                );
            }

            this.revokeResultUrl();

            this.file = null;
            this.fileName = '';
            this.fileSize = 0;

            this.hasFile = false;

            this.dragActive = false;

            this.validationError = '';

            this.analysis = null;

            this.analysisStatus =
                'idle';

            this.analysisError = '';

            this.compressionStarted =
                false;

            this.compressionProgress = 0;

            this.compressionStatus =
                'idle';

            this.compressionStage = '';

            this.compressionMessage = '';

            this.compressionError = '';

            this.compressionOperationId =
                null;

            this.outputValidationStatus =
                'idle';

            this.outputValidationMessage =
                '';

            this.outputValidation =
                null;

            this.result = null;

            this.resultUrl = '';

            this.resultFileName = '';

            this.hasResult = false;

            this.alreadyOptimized = false;

            this.preset = 'web';

            this.compressionMode =
                'balanced';

            this.advancedOpen = false;

            this.dpi = '150';

            this.jpegQuality = '80';

            this.maxResolution =
                '2400';

            this.grayscale = false;

            this.removeMetadata = false;

            this.targetSize = '';
        },
    };
}

/* ------------------------------------------------------------------
 * Alpine registration
 *
 * We support BOTH:
 *
 *   x-data="aabiPdfCompressor"
 *
 * and the global fallback:
 *
 *   window.aabiPdfCompressor
 *
 * This prevents load-order problems between Vite, Alpine and Livewire.
 * ------------------------------------------------------------------ */

if (typeof window !== 'undefined') {
    window.aabiPdfCompressor =
        aabiPdfCompressor;
}

function registerWithAlpine() {
    if (
        typeof window === 'undefined' ||
        !window.Alpine ||
        typeof window.Alpine.data !== 'function'
    ) {
        return;
    }

    try {
        window.Alpine.data(
            'aabiPdfCompressor',
            aabiPdfCompressor
        );
    } catch {
        /*
         * Alpine may already have registered the component.
         * The global function remains available as fallback.
         */
    }
}

if (typeof document !== 'undefined') {
    document.addEventListener(
        'alpine:init',
        registerWithAlpine,
        {
            once: true,
        }
    );

    /*
     * Handles the case where Alpine initialized before
     * this Vite entry was loaded.
     */
    if (window.Alpine) {
        registerWithAlpine();
    }
}