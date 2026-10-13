/**
 * AabiTech PDF Compressor
 *
 * Post-compression PDF validation.
 *
 * This module deliberately does NOT perform compression.
 * It verifies that the generated PDF can be reopened by PDF.js
 * and that critical document properties were preserved.
 */

import { loadPdfJs } from './pdfjs';

const PDF_SIGNATURE = '%PDF-';
const MAX_SIGNATURE_BYTES = 1024;

function toUint8Array(value) {
    if (value instanceof Uint8Array) {
        return value;
    }

    if (value instanceof ArrayBuffer) {
        return new Uint8Array(value);
    }

    if (ArrayBuffer.isView(value)) {
        return new Uint8Array(
            value.buffer,
            value.byteOffset,
            value.byteLength
        );
    }

    throw new TypeError(
        'PDF validation requires an ArrayBuffer or Uint8Array.'
    );
}

function hasPdfSignature(bytes) {
    const length = Math.min(
        bytes.byteLength,
        MAX_SIGNATURE_BYTES
    );

    if (length < PDF_SIGNATURE.length) {
        return false;
    }

    const signatureBytes = new TextDecoder().decode(
        bytes.subarray(0, length)
    );

    return signatureBytes.startsWith(PDF_SIGNATURE);
}

function normalizeExpectedPages(value) {
    const pages = Number(value);

    if (!Number.isInteger(pages) || pages < 1) {
        return null;
    }

    return pages;
}

function buildRepresentativePages(totalPages) {
    if (totalPages <= 1) {
        return [1];
    }

    if (totalPages <= 5) {
        return Array.from(
            { length: totalPages },
            (_, index) => index + 1
        );
    }

    const candidates = [
        1,
        2,
        Math.ceil(totalPages / 2),
        totalPages - 1,
        totalPages,
    ];

    return [...new Set(
        candidates.filter(
            pageNumber =>
                pageNumber >= 1 &&
                pageNumber <= totalPages
        )
    )];
}

async function safeCall(callback, fallback = null) {
    try {
        return await callback();
    } catch {
        return fallback;
    }
}

async function validatePdfDocument(pdf, expectedPages) {
    const pageCount = Number(pdf.numPages);

    if (!Number.isInteger(pageCount) || pageCount < 1) {
        throw new Error(
            'The generated PDF does not contain a valid page structure.'
        );
    }

    if (
        expectedPages !== null &&
        pageCount !== expectedPages
    ) {
        throw new Error(
            `The generated PDF contains ${pageCount} pages, but the original PDF contains ${expectedPages} pages.`
        );
    }

    const representativePages =
        buildRepresentativePages(pageCount);

    const pageResults = [];

    for (const pageNumber of representativePages) {
        const page = await pdf.getPage(pageNumber);

        if (!page) {
            throw new Error(
                `PDF page ${pageNumber} could not be opened.`
            );
        }

        let textItemCount = null;

        try {
            const textContent =
                await page.getTextContent();

            textItemCount = Array.isArray(
                textContent?.items
            )
                ? textContent.items.length
                : 0;
        } catch {
            /*
             * Text extraction can legitimately fail for unusual
             * fonts/encoding while the PDF itself remains readable.
             *
             * Do not reject the entire document solely for this.
             */
        }

        pageResults.push({
            page: pageNumber,
            opened: true,
            textItemCount,
        });

        page.cleanup();
    }

    return {
        pageCount,
        representativePages,
        pageResults,
    };
}

/**
 * Validate a compressed PDF.
 *
 * @param {ArrayBuffer|Uint8Array} value
 * @param {object} options
 * @returns {Promise<object>}
 */
export async function validatePdfOutput(
    value,
    options = {}
) {
    const bytes = toUint8Array(value);

    if (!bytes.byteLength) {
        throw new Error(
            'The compression engine returned an empty PDF.'
        );
    }

    if (!hasPdfSignature(bytes)) {
        throw new Error(
            'The compression engine did not return a valid PDF file.'
        );
    }

    const expectedPages =
        normalizeExpectedPages(
            options.expectedPages
        );

    const pdfjsLib = await loadPdfJs();

    let loadingTask = null;
    let pdf = null;

    try {
        /*
         * Copy the bytes before giving them to PDF.js.
         * This prevents accidental mutation of the caller's buffer.
         */
        const pdfData = new Uint8Array(bytes);

        loadingTask = pdfjsLib.getDocument({
            data: pdfData,
            useWorkerFetch: false,
            isEvalSupported: true,
        });

        pdf = await loadingTask.promise;

        const structure =
            await validatePdfDocument(
                pdf,
                expectedPages
            );

        const metadata = await safeCall(
            () => pdf.getMetadata(),
            null
        );

        const outline = await safeCall(
            () => pdf.getOutline(),
            null
        );

        const signatures = await safeCall(
            () => pdf.getSignatures(),
            null
        );

        const fieldObjects = await safeCall(
            () => pdf.getFieldObjects(),
            null
        );

        const attachments = await safeCall(
            () => pdf.getAttachments(),
            null
        );

        const markInfo = await safeCall(
            () => pdf.getMarkInfo(),
            null
        );

        return {
            valid: true,

            bytes: bytes.byteLength,

            pages: {
                total: structure.pageCount,
                expected: expectedPages,
                preserved:
                    expectedPages === null ||
                    structure.pageCount === expectedPages,
            },

            representativePages:
                structure.representativePages,

            pageResults:
                structure.pageResults,

            features: {
                hasMetadata: Boolean(
                    metadata?.info ||
                    metadata?.metadata
                ),

                hasOutline:
                    Array.isArray(outline) &&
                    outline.length > 0,

                hasSignatures:
                    Array.isArray(signatures) &&
                    signatures.length > 0,

                hasForms:
                    Boolean(fieldObjects),

                hasAttachments:
                    Boolean(attachments),

                markInfo:
                    markInfo || null,
            },

            metadata: metadata?.info || null,
        };
    } catch (error) {
        const message =
            error?.message ||
            'The generated PDF could not be validated.';

        const validationError =
            new Error(message);

        validationError.code =
            'PDF_OUTPUT_VALIDATION_FAILED';

        throw validationError;
    } finally {
        if (pdf) {
            try {
                await pdf.destroy();
            } catch {
                // Cleanup must never mask the validation result.
            }
        }

        if (loadingTask) {
            try {
                await loadingTask.destroy();
            } catch {
                // Cleanup must never mask the validation result.
            }
        }
    }
}