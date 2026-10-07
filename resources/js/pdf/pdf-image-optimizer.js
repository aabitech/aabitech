/**
 * AabiTech PDF Compressor
 *
 * Browser-side image optimization through:
 *   1. qpdf JSON v2 inspection
 *   2. Browser JPEG decode/resize/grayscale
 *   3. qpdf JSON v2 reconstruction
 *   4. qpdf validation
 *
 * Important:
 * - This module is deliberately conservative.
 * - It only modifies directly represented JPEG image streams.
 * - Images using masks / soft masks are skipped.
 * - Existing PDF structure is otherwise preserved.
 *
 * qpdf JSON v2 uses:
 *
 * qpdfJson.qpdf[1]
 *   -> objects dictionary
 *
 * Stream object:
 *
 * {
 *     "stream": {
 *         "dict": { ... },
 *         "data": "base64..."
 *     }
 * }
 */

import {
    exportQpdfJson,
    importQpdfJson,
    checkPdf,
} from './pdf-qpdf-json';


// -----------------------------------------------------------------------------
// Constants
// -----------------------------------------------------------------------------

const DEFAULTS = Object.freeze({
    jpegQuality: 80,
    maxImageResolution: 2400,

    minWidth: 256,
    minHeight: 256,
    minArea: 65536,

    timeoutMs: 120000,
});

const MAX_REASONABLE_DIMENSION = 50000;


// -----------------------------------------------------------------------------
// Worker
// -----------------------------------------------------------------------------

let worker = null;
let requestSequence = 0;

const pendingRequests = new Map();


function getWorker() {
    if (worker) {
        return worker;
    }

    worker = new Worker(
        new URL('./workers/pdf-image.worker.js', import.meta.url),
        {
            type: 'module',
        }
    );

    worker.addEventListener('message', handleWorkerMessage);

    worker.addEventListener('error', handleWorkerError);

    return worker;
}


function handleWorkerMessage(event) {
    const message = event.data;

    if (!message || !message.id) {
        return;
    }

    const pending = pendingRequests.get(message.id);

    if (!pending) {
        return;
    }

    pendingRequests.delete(message.id);

    if (pending.timeoutId) {
        clearTimeout(pending.timeoutId);
    }

    if (message.ok) {
        pending.resolve(message.result);
        return;
    }

    pending.reject(
        createWorkerError(
            message.error?.message ||
                message.error ||
                'Image optimization worker failed.',
            message.error
        )
    );
}


function handleWorkerError(event) {
    const error =
        event?.error ||
        new Error(
            event?.message ||
                'PDF image optimization worker failed unexpectedly.'
        );

    for (const [id, pending] of pendingRequests.entries()) {
        pendingRequests.delete(id);

        if (pending.timeoutId) {
            clearTimeout(pending.timeoutId);
        }

        pending.reject(error);
    }

    worker = null;
}


function createWorkerError(message, details = null) {
    const error = new Error(String(message));

    error.name = 'PdfImageOptimizationError';

    if (details) {
        error.details = details;
    }

    return error;
}


function terminateWorker() {
    if (!worker) {
        return;
    }

    try {
        worker.terminate();
    } catch {
        // Ignore worker termination errors.
    }

    worker = null;
}


function optimizeImageInWorker(payload) {
    const id = `pdf-image-${++requestSequence}`;

    return new Promise((resolve, reject) => {
        const timeoutId = setTimeout(() => {
            pendingRequests.delete(id);

            reject(
                new Error(
                    'Image optimization timed out. The original PDF will be preserved.'
                )
            );

            terminateWorker();
        }, DEFAULTS.timeoutMs);

        pendingRequests.set(id, {
            resolve,
            reject,
            timeoutId,
        });

        try {
            getWorker().postMessage(
                {
                    id,
                    ...payload,
                },
                payload?.buffer instanceof ArrayBuffer
                    ? [payload.buffer]
                    : []
            );
        } catch (error) {
            clearTimeout(timeoutId);
            pendingRequests.delete(id);

            reject(error);
        }
    });
}


// -----------------------------------------------------------------------------
// Generic helpers
// -----------------------------------------------------------------------------

function isPlainObject(value) {
    return (
        value !== null &&
        typeof value === 'object' &&
        !Array.isArray(value)
    );
}


function isObjectReference(value) {
    return (
        typeof value === 'string' &&
        /^(\d+)\s+(\d+)\s+R$/.test(value.trim())
    );
}


function normalizeName(value) {
    if (typeof value !== 'string') {
        return null;
    }

    return value.startsWith('/') ? value : `/${value}`;
}


function getPdfName(dict, key) {
    if (!isPlainObject(dict)) {
        return null;
    }

    const value = dict[key];

    if (typeof value !== 'string') {
        return null;
    }

    if (isObjectReference(value)) {
        return null;
    }

    return normalizeName(value);
}


function getPdfNumber(dict, key) {
    if (!isPlainObject(dict)) {
        return null;
    }

    const value = dict[key];

    if (
        typeof value !== 'number' ||
        !Number.isFinite(value)
    ) {
        return null;
    }

    return value;
}


function getPdfBoolean(dict, key) {
    if (!isPlainObject(dict)) {
        return null;
    }

    const value = dict[key];

    return typeof value === 'boolean'
        ? value
        : null;
}


function getPdfArray(dict, key) {
    if (!isPlainObject(dict)) {
        return null;
    }

    return Array.isArray(dict[key])
        ? dict[key]
        : null;
}


// -----------------------------------------------------------------------------
// Filter handling
// -----------------------------------------------------------------------------

/**
 * qpdf represents /Filter as either:
 *
 * "/DCTDecode"
 *
 * or:
 *
 * [
 *     "/ASCII85Decode",
 *     "/DCTDecode"
 * ]
 *
 * We only support the exact cases that can safely be handed to the browser
 * JPEG decoder.
 */
function getFilterNames(dict) {
    if (!isPlainObject(dict)) {
        return [];
    }

    const value = dict['/Filter'];

    if (typeof value === 'string') {
        if (isObjectReference(value)) {
            return [];
        }

        return [normalizeName(value)].filter(Boolean);
    }

    if (Array.isArray(value)) {
        return value
            .filter((item) => typeof item === 'string')
            .filter((item) => !isObjectReference(item))
            .map(normalizeName)
            .filter(Boolean);
    }

    return [];
}


function isDirectJpegFilter(filters) {
    if (!Array.isArray(filters)) {
        return false;
    }

    /*
     * Browser-side replacement requires the stream data to already be
     * directly JPEG encoded.
     *
     * We intentionally do NOT attempt to decode arbitrary filter chains.
     */
    return (
        filters.length === 1 &&
        filters[0] === '/DCTDecode'
    );
}


// -----------------------------------------------------------------------------
// Color space handling
// -----------------------------------------------------------------------------

function getDirectColorSpace(dict) {
    if (!isPlainObject(dict)) {
        return null;
    }

    const value = dict['/ColorSpace'];

    if (typeof value === 'string') {
        if (isObjectReference(value)) {
            return null;
        }

        return normalizeName(value);
    }

    return null;
}


function isSupportedColorSpace(colorSpace) {
    return (
        colorSpace === '/DeviceRGB' ||
        colorSpace === '/DeviceGray'
    );
}


// -----------------------------------------------------------------------------
// Image candidate inspection
// -----------------------------------------------------------------------------

function inspectImageObject(objectKey, objectValue, settings) {
    if (!objectValue || !isPlainObject(objectValue)) {
        return {
            supported: false,
            reason: 'Object is not a PDF object dictionary.',
        };
    }

    const stream = objectValue.stream;

    if (!isPlainObject(stream)) {
        return {
            supported: false,
            reason: 'Object is not a stream.',
        };
    }

    const dict = stream.dict;

    if (!isPlainObject(dict)) {
        return {
            supported: false,
            reason: 'Stream dictionary is missing.',
        };
    }

    const subtype = getPdfName(dict, '/Subtype');

    if (subtype !== '/Image') {
        return {
            supported: false,
            reason: 'Stream is not an image.',
        };
    }

    /*
     * These are deliberately skipped.
     *
     * Re-encoding an image independently from its mask can change the
     * relationship between the image and transparency mask.
     */
    if (
        Object.prototype.hasOwnProperty.call(dict, '/SMask') ||
        Object.prototype.hasOwnProperty.call(dict, '/Mask')
    ) {
        return {
            supported: false,
            reason: 'Image uses a mask or soft mask.',
        };
    }

    const width = getPdfNumber(dict, '/Width');
    const height = getPdfNumber(dict, '/Height');

    if (
        width === null ||
        height === null ||
        !Number.isInteger(width) ||
        !Number.isInteger(height) ||
        width <= 0 ||
        height <= 0 ||
        width > MAX_REASONABLE_DIMENSION ||
        height > MAX_REASONABLE_DIMENSION
    ) {
        return {
            supported: false,
            reason: 'Image dimensions are not safely supported.',
        };
    }

    const area = width * height;

    if (
        width < settings.minWidth &&
        height < settings.minHeight
    ) {
        return {
            supported: false,
            reason: 'Image is below the minimum dimensions.',
        };
    }

    if (area < settings.minArea) {
        return {
            supported: false,
            reason: 'Image is below the minimum area.',
        };
    }

    const bitsPerComponent =
        getPdfNumber(dict, '/BitsPerComponent');

    if (bitsPerComponent !== 8) {
        return {
            supported: false,
            reason: 'Only 8-bit image data is supported.',
        };
    }

    const colorSpace = getDirectColorSpace(dict);

    if (!isSupportedColorSpace(colorSpace)) {
        return {
            supported: false,
            reason: 'Image color space is not directly supported.',
        };
    }

    const filters = getFilterNames(dict);

    if (!isDirectJpegFilter(filters)) {
        return {
            supported: false,
            reason: 'Image is not directly JPEG encoded.',
        };
    }

    const data = stream.data;

    if (
        typeof data !== 'string' ||
        data.length < 8
    ) {
        return {
            supported: false,
            reason: 'Inline image stream data is missing.',
        };
    }

    /*
     * qpdf JSON stream data is base64 encoded.
     */
    return {
        supported: true,
        objectKey,
        objectValue,
        stream,
        dict,
        width,
        height,
        area,
        bitsPerComponent,
        colorSpace,
        filters,
        data,
    };
}


// -----------------------------------------------------------------------------
// Base64 helpers
// -----------------------------------------------------------------------------

function base64ToUint8Array(value) {
    if (typeof value !== 'string') {
        throw new TypeError(
            'Expected base64 encoded stream data.'
        );
    }

    const normalized = value
        .replace(/\s+/g, '');

    if (!normalized) {
        return new Uint8Array(0);
    }

    const binary = atob(normalized);

    const bytes = new Uint8Array(binary.length);

    for (let index = 0; index < binary.length; index++) {
        bytes[index] = binary.charCodeAt(index);
    }

    return bytes;
}


function uint8ArrayToBase64(bytes) {
    if (!(bytes instanceof Uint8Array)) {
        bytes = new Uint8Array(bytes);
    }

    /*
     * Avoid Function.apply on large arrays.
     *
     * This keeps stack usage bounded for large PDF images.
     */
    const chunkSize = 0x8000;

    let binary = '';

    for (
        let offset = 0;
        offset < bytes.length;
        offset += chunkSize
    ) {
        const chunk = bytes.subarray(
            offset,
            Math.min(offset + chunkSize, bytes.length)
        );

        binary += String.fromCharCode(...chunk);
    }

    return btoa(binary);
}


// -----------------------------------------------------------------------------
// Dictionary manipulation
// -----------------------------------------------------------------------------

function updateImageDictionary(
    dict,
    {
        width,
        height,
        colorSpace,
        filter,
    }
) {
    const nextDict = {
        ...dict,
    };

    /*
     * Width/height are updated because browser-side resizing can change
     * the pixel dimensions.
     */
    nextDict['/Width'] = width;
    nextDict['/Height'] = height;

    /*
     * The browser encoder always produces 8-bit JPEG.
     */
    nextDict['/BitsPerComponent'] = 8;

    /*
     * Browser JPEG output is DeviceRGB.
     *
     * This is intentional even when the source is DeviceGray. The generated
     * JPEG is a valid RGB JPEG and the PDF dictionary must match the stream.
     */
    nextDict['/ColorSpace'] = colorSpace;

    /*
     * Browser output is directly JPEG encoded.
     */
    nextDict['/Filter'] = filter;

    /*
     * JPEG generated by the browser does not require DecodeParms.
     */
    delete nextDict['/DecodeParms'];

    /*
     * qpdf manages /Length itself when reconstructing from JSON.
     */
    delete nextDict['/Length'];

    return nextDict;
}


// -----------------------------------------------------------------------------
// JSON validation
// -----------------------------------------------------------------------------

function getQpdfObjectsDictionary(qpdfJson) {
    if (!isPlainObject(qpdfJson)) {
        return null;
    }

    if (!Array.isArray(qpdfJson.qpdf)) {
        return null;
    }

    if (qpdfJson.qpdf.length < 2) {
        return null;
    }

    const objects = qpdfJson.qpdf[1];

    return isPlainObject(objects)
        ? objects
        : null;
}


function validateQpdfJson(qpdfJson) {
    const objects = getQpdfObjectsDictionary(qpdfJson);

    if (!objects) {
        throw new Error(
            'The qpdf JSON document does not contain a valid objects dictionary.'
        );
    }

    return objects;
}


// -----------------------------------------------------------------------------
// Settings
// -----------------------------------------------------------------------------

function normalizeSettings(settings = {}) {
    const jpegQuality = Number(
        settings.jpegQuality ??
            DEFAULTS.jpegQuality
    );

    const maxImageResolution = Number(
        settings.maxImageResolution ??
            DEFAULTS.maxImageResolution
    );

    const minWidth = Number(
        settings.minWidth ??
            DEFAULTS.minWidth
    );

    const minHeight = Number(
        settings.minHeight ??
            DEFAULTS.minHeight
    );

    const minArea = Number(
        settings.minArea ??
            DEFAULTS.minArea
    );

    return {
        jpegQuality: Math.min(
            100,
            Math.max(
                1,
                Number.isFinite(jpegQuality)
                    ? jpegQuality
                    : DEFAULTS.jpegQuality
            )
        ),

        maxImageResolution:
            Number.isFinite(maxImageResolution) &&
            maxImageResolution > 0
                ? Math.floor(maxImageResolution)
                : 0,

        minWidth:
            Number.isFinite(minWidth) &&
            minWidth > 0
                ? Math.floor(minWidth)
                : DEFAULTS.minWidth,

        minHeight:
            Number.isFinite(minHeight) &&
            minHeight > 0
                ? Math.floor(minHeight)
                : DEFAULTS.minHeight,

        minArea:
            Number.isFinite(minArea) &&
            minArea > 0
                ? Math.floor(minArea)
                : DEFAULTS.minArea,
    };
}


// -----------------------------------------------------------------------------
// Candidate processing
// -----------------------------------------------------------------------------

async function processImageCandidate(
    candidate,
    settings
) {
    const sourceBytes = base64ToUint8Array(
        candidate.data
    );

    if (!sourceBytes.byteLength) {
        return {
            changed: false,
            reason: 'Empty image stream.',
        };
    }

    /*
     * Browser image decoder works on the actual JPEG bytes.
     */
    const result = await optimizeImageInWorker({
        buffer: sourceBytes.buffer,
        width: candidate.width,
        height: candidate.height,
        colorSpace: candidate.colorSpace,
        jpegQuality: settings.jpegQuality,
        maxImageResolution: settings.maxImageResolution,
    });

    if (!result || !result.buffer) {
        return {
            changed: false,
            reason: 'Worker returned no image data.',
        };
    }

    const optimizedBytes = new Uint8Array(
        result.buffer
    );

    /*
     * Never replace an image with an equal or larger image.
     */
    if (
        optimizedBytes.byteLength >=
        sourceBytes.byteLength
    ) {
        return {
            changed: false,
            reason: 'Optimized JPEG was not smaller.',
            bytesBefore: sourceBytes.byteLength,
            bytesAfter: sourceBytes.byteLength,
            widthBefore: candidate.width,
            heightBefore: candidate.height,
            widthAfter: candidate.width,
            heightAfter: candidate.height,
        };
    }

    const width =
        Number.isInteger(result.width) &&
        result.width > 0
            ? result.width
            : candidate.width;

    const height =
        Number.isInteger(result.height) &&
        result.height > 0
            ? result.height
            : candidate.height;

    const nextColorSpace = '/DeviceRGB';

    const nextDict = updateImageDictionary(
        candidate.dict,
        {
            width,
            height,
            colorSpace: nextColorSpace,
            filter: '/DCTDecode',
        }
    );

    candidate.stream.dict = nextDict;

    candidate.stream.data =
        uint8ArrayToBase64(optimizedBytes);

    return {
        changed: true,
        bytesBefore: sourceBytes.byteLength,
        bytesAfter: optimizedBytes.byteLength,
        widthBefore: candidate.width,
        heightBefore: candidate.height,
        widthAfter: width,
        heightAfter: height,
    };
}


// -----------------------------------------------------------------------------
// Public optimizer
// -----------------------------------------------------------------------------

/**
 * Optimize eligible JPEG images inside a PDF.
 *
 * @param {File|Blob|ArrayBuffer|Uint8Array|TypedArray|DataView} input
 * @param {Object} settings
 *
 * @returns {Promise<Object>}
 */
export async function optimizePdfImages(
    input,
    settings = {}
) {
    const normalizedSettings =
        normalizeSettings(settings);

    const startedAt = performance.now();

    const originalBytes =
        await normalizeInputBytes(input);

    const originalSize =
        originalBytes.byteLength;

    if (!originalSize) {
        throw new Error(
            'Cannot optimize an empty PDF.'
        );
    }

    let qpdfJson;

    try {
        qpdfJson = await exportQpdfJson(
            originalBytes,
            {
                streamData: 'inline',
            }
        );
    } catch (error) {
        console.error(
            '[AabiTech PDF Image Optimizer] qpdf JSON export failed:',
            error
        );

        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound: 0,
            imagesEligible: 0,
            imagesProcessed: 0,
            imagesChanged: 0,

            imageBytesBefore: 0,
            imageBytesAfter: 0,
            imageBytesSaved: 0,

            validationPassed: true,

            skipped: true,
            reason:
                'PDF could not be represented safely as qpdf JSON.',
            
            durationMs:
                performance.now() - startedAt,
        };
    }

    let objects;

    try {
        objects = validateQpdfJson(qpdfJson);
    } catch (error) {
        console.error(
            '[AabiTech PDF Image Optimizer] Invalid qpdf JSON:',
            error
        );

        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound: 0,
            imagesEligible: 0,
            imagesProcessed: 0,
            imagesChanged: 0,

            imageBytesBefore: 0,
            imageBytesAfter: 0,
            imageBytesSaved: 0,

            validationPassed: true,

            skipped: true,
            reason:
                'The PDF JSON structure was not safely recognized.',

            durationMs:
                performance.now() - startedAt,
        };
    }

    let imagesFound = 0;
    let imagesEligible = 0;
    let imagesProcessed = 0;
    let imagesChanged = 0;

    let imageBytesBefore = 0;
    let imageBytesAfter = 0;

    const imageErrors = [];
    const imageSkips = [];

    /*
     * Work directly against the JSON representation.
     *
     * qpdf JSON v2's second qpdf element is the object dictionary.
     */
    for (const [objectKey, objectValue] of Object.entries(objects)) {
        if (
            objectKey === 'trailer' ||
            !objectKey.startsWith('obj:')
        ) {
            continue;
        }

        const inspection = inspectImageObject(
            objectKey,
            objectValue,
            normalizedSettings
        );

        if (
            !inspection.supported &&
            inspection.reason === 'Stream is not an image.'
        ) {
            continue;
        }

        if (
            !inspection.supported
        ) {
            /*
             * Only count actual image objects here.
             */
            const possibleStream =
                objectValue?.stream;

            const possibleDict =
                possibleStream?.dict;

            if (
                isPlainObject(possibleDict) &&
                getPdfName(
                    possibleDict,
                    '/Subtype'
                ) === '/Image'
            ) {
                imagesFound++;

                imageSkips.push({
                    objectKey,
                    reason: inspection.reason,
                });
            }

            continue;
        }

        imagesFound++;
        imagesEligible++;

        const candidate = {
            objectKey,
            objectValue,

            stream: inspection.stream,
            dict: inspection.dict,

            width: inspection.width,
            height: inspection.height,

            colorSpace: inspection.colorSpace,

            data: inspection.data,
        };

        imagesProcessed++;

        try {
            const result =
                await processImageCandidate(
                    candidate,
                    normalizedSettings
                );

            if (result.changed) {
                imagesChanged++;

                imageBytesBefore +=
                    result.bytesBefore;

                imageBytesAfter +=
                    result.bytesAfter;
            } else {
                imageSkips.push({
                    objectKey,
                    reason:
                        result.reason ||
                        'Image was not changed.',
                });
            }
        } catch (error) {
            imageErrors.push({
                objectKey,
                message:
                    error?.message ||
                    'Image optimization failed.',
            });

            console.warn(
                '[AabiTech PDF Image Optimizer] Skipping image:',
                objectKey,
                error
            );
        }
    }

    /*
     * Nothing changed.
     *
     * Avoid unnecessary qpdf JSON reconstruction.
     */
    if (!imagesChanged) {
        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound,
            imagesEligible,
            imagesProcessed,
            imagesChanged,

            imageBytesBefore,
            imageBytesAfter,
            imageBytesSaved:
                Math.max(
                    0,
                    imageBytesBefore -
                        imageBytesAfter
                ),

            validationPassed: true,

            skipped: false,
            reason:
                imagesEligible === 0
                    ? 'No eligible JPEG images were found.'
                    : 'No image became smaller after optimization.',

            imageErrors,
            imageSkips,

            durationMs:
                performance.now() - startedAt,
        };
    }

    let output;

    try {
        output = await importQpdfJson(
            qpdfJson,
            {
                validate: true,
            }
        );
    } catch (error) {
        console.error(
            '[AabiTech PDF Image Optimizer] qpdf JSON reconstruction failed:',
            error
        );

        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound,
            imagesEligible,
            imagesProcessed,
            imagesChanged,

            imageBytesBefore,
            imageBytesAfter,
            imageBytesSaved:
                Math.max(
                    0,
                    imageBytesBefore -
                        imageBytesAfter
                ),

            validationPassed: false,

            skipped: true,

            reason:
                'The optimized PDF could not be reconstructed safely.',

            imageErrors,
            imageSkips,

            durationMs:
                performance.now() - startedAt,
        };
    }

    const outputBytes =
        normalizeOutputBytes(output);

    /*
     * Never return a larger PDF from the image stage.
     */
    if (
        outputBytes.byteLength >=
        originalSize
    ) {
        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound,
            imagesEligible,
            imagesProcessed,
            imagesChanged,

            imageBytesBefore,
            imageBytesAfter,
            imageBytesSaved:
                Math.max(
                    0,
                    imageBytesBefore -
                        imageBytesAfter
                ),

            validationPassed: true,

            skipped: false,

            reason:
                'Image optimization did not reduce the overall PDF size.',

            imageErrors,
            imageSkips,

            durationMs:
                performance.now() - startedAt,
        };
    }

    /*
     * Explicit qpdf validation.
     *
     * importQpdfJson can already request validation, but we validate the
     * actual final byte output as an additional safety boundary.
     */
    let validationPassed = false;

    try {
        validationPassed =
            await checkPdf(outputBytes);
    } catch (error) {
        console.error(
            '[AabiTech PDF Image Optimizer] Final PDF validation failed:',
            error
        );

        validationPassed = false;
    }

    if (!validationPassed) {
        return {
            output: originalBytes,
            changed: false,

            originalSize,
            outputSize: originalSize,

            bytesSaved: 0,
            savingsPercent: 0,

            imagesFound,
            imagesEligible,
            imagesProcessed,
            imagesChanged,

            imageBytesBefore,
            imageBytesAfter,
            imageBytesSaved:
                Math.max(
                    0,
                    imageBytesBefore -
                        imageBytesAfter
                ),

            validationPassed: false,

            skipped: true,

            reason:
                'The optimized PDF failed qpdf validation.',

            imageErrors,
            imageSkips,

            durationMs:
                performance.now() - startedAt,
        };
    }

    const bytesSaved =
        originalSize -
        outputBytes.byteLength;

    const savingsPercent =
        originalSize > 0
            ? (bytesSaved / originalSize) * 100
            : 0;

    return {
        output: outputBytes,
        changed: true,

        originalSize,
        outputSize:
            outputBytes.byteLength,

        bytesSaved:
            Math.max(0, bytesSaved),

        savingsPercent:
            Math.max(0, savingsPercent),

        imagesFound,
        imagesEligible,
        imagesProcessed,
        imagesChanged,

        imageBytesBefore,
        imageBytesAfter,

        imageBytesSaved:
            Math.max(
                0,
                imageBytesBefore -
                    imageBytesAfter
            ),

        validationPassed: true,

        skipped: false,

        reason:
            'Eligible JPEG images were optimized successfully.',

        imageErrors,
        imageSkips,

        durationMs:
            performance.now() - startedAt,
    };
}


// -----------------------------------------------------------------------------
// Input/output normalization
// -----------------------------------------------------------------------------

async function normalizeInputBytes(input) {
    if (
        input instanceof Uint8Array
    ) {
        return new Uint8Array(
            input.buffer.slice(
                input.byteOffset,
                input.byteOffset +
                    input.byteLength
            )
        );
    }

    if (
        input instanceof ArrayBuffer
    ) {
        return new Uint8Array(input);
    }

    if (
        typeof ArrayBuffer !== 'undefined' &&
        ArrayBuffer.isView(input)
    ) {
        return new Uint8Array(
            input.buffer.slice(
                input.byteOffset,
                input.byteOffset +
                    input.byteLength
            )
        );
    }

    if (
        typeof Blob !== 'undefined' &&
        input instanceof Blob
    ) {
        return new Uint8Array(
            await input.arrayBuffer()
        );
    }

    throw new TypeError(
        'PDF image optimizer input must be a File, Blob, ArrayBuffer, or typed array.'
    );
}


function normalizeOutputBytes(output) {
    if (
        output instanceof Uint8Array
    ) {
        return output;
    }

    if (
        output instanceof ArrayBuffer
    ) {
        return new Uint8Array(output);
    }

    if (
        typeof ArrayBuffer !== 'undefined' &&
        ArrayBuffer.isView(output)
    ) {
        return new Uint8Array(
            output.buffer,
            output.byteOffset,
            output.byteLength
        );
    }

    /*
     * qpdf wrapper results may expose the output through:
     *
     * { output: Uint8Array }
     * { buffer: Uint8Array }
     * { files: [{ data: Uint8Array }] }
     */
    if (output?.output) {
        return normalizeOutputBytes(
            output.output
        );
    }

    if (output?.buffer) {
        return normalizeOutputBytes(
            output.buffer
        );
    }

    if (
        Array.isArray(output?.files) &&
        output.files.length > 0
    ) {
        return normalizeOutputBytes(
            output.files[0].data
        );
    }

    throw new TypeError(
        'Unable to normalize qpdf output bytes.'
    );
}


// -----------------------------------------------------------------------------
// Public worker lifecycle helper
// -----------------------------------------------------------------------------

export function disposePdfImageOptimizer() {
    for (const [id, pending] of pendingRequests.entries()) {
        pendingRequests.delete(id);

        if (pending.timeoutId) {
            clearTimeout(pending.timeoutId);
        }

        pending.reject(
            new Error(
                'PDF image optimization was cancelled.'
            )
        );
    }

    terminateWorker();
}


// -----------------------------------------------------------------------------
// Diagnostics
// -----------------------------------------------------------------------------

export function getPdfImageOptimizerCapabilities() {
    return {
        qpdfJsonVersion: 2,

        supportsJpegOptimization: true,

        supportsResize: true,

        supportsGrayscale:
            true,

        supportedColorSpaces: [
            '/DeviceRGB',
            '/DeviceGray',
        ],

        supportedFilters: [
            '/DCTDecode',
        ],

        skipsMaskedImages: true,

        validatesOutput: true,

        requiresInlineStreamData: true,

        maxImageDimension:
            MAX_REASONABLE_DIMENSION,
    };
}