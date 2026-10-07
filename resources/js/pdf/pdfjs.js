import './pdf-compat';

let pdfjsPromise = null;


/**
 * Load the compatibility-oriented PDF.js build.
 *
 * The legacy build is intentionally used here instead of the
 * default build because PDF.js 6.x uses newer JavaScript APIs
 * such as Map.prototype.getOrInsertComputed().
 *
 * Keeping this isolated behind loadPdfJs() also means PDF.js
 * remains lazy-loaded.
 */
async function loadPdfJs() {
    if (!pdfjsPromise) {
        pdfjsPromise = (async () => {
            try {
                const pdfjsLib = await import(
                    'pdfjs-dist/legacy/build/pdf.mjs'
                );

                const workerUrl = (
                    await import(
                        'pdfjs-dist/legacy/build/pdf.worker.min.mjs?url'
                    )
                ).default;

                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    workerUrl;

                return pdfjsLib;

            } catch (error) {
                console.error(
                    '[AabiTech PDF] Failed to load legacy PDF.js:',
                    error
                );

                pdfjsPromise = null;

                throw error;
            }
        })();
    }

    return pdfjsPromise;
}


async function readPdfSource(file) {
    if (file instanceof ArrayBuffer) {
        return file;
    }

    if (file instanceof Uint8Array) {
        return file;
    }

    if (
        file &&
        typeof file.arrayBuffer === 'function'
    ) {
        return await file.arrayBuffer();
    }

    throw new TypeError(
        'The PDF analyzer received an unsupported input.'
    );
}


async function inspectPages(pdf, pageNumbers, pdfjsLib) {
    const results = [];

    for (const pageNumber of pageNumbers) {
        try {
            const page = await pdf.getPage(pageNumber);

            let textLength = 0;
            let imageCount = 0;
            let operatorCount = 0;

            /*
             * Text extraction is deliberately best-effort.
             *
             * A malformed/unusual font must not make the entire
             * PDF analysis fail.
             */
            try {
                const textContent =
                    await page.getTextContent();

                for (
                    const item of textContent.items || []
                ) {
                    if (
                        typeof item.str === 'string'
                    ) {
                        textLength +=
                            item.str.trim().length;
                    }
                }
            } catch (error) {
                console.warn(
                    `[AabiTech PDF] Text extraction failed on page ${pageNumber}:`,
                    error
                );
            }


            /*
             * Operator inspection is also best-effort.
             */
            try {
                const operatorList =
                    await page.getOperatorList();

                operatorCount =
                    operatorList.fnArray?.length || 0;

                const OPS = pdfjsLib.OPS || {};

                const imageOps = new Set(
                    [
                        OPS.paintImageMaskXObject,
                        OPS.paintImageMaskXObjectRepeat,
                        OPS.paintImageXObject,
                        OPS.paintInlineImageXObject,
                        OPS.paintImageXObjectRepeat,
                        OPS.paintSolidColorImageMask,
                    ].filter(
                        value =>
                            typeof value === 'number'
                    )
                );

                for (
                    const operator
                    of operatorList.fnArray || []
                ) {
                    if (imageOps.has(operator)) {
                        imageCount++;
                    }
                }

            } catch (error) {
                console.warn(
                    `[AabiTech PDF] Operator inspection failed on page ${pageNumber}:`,
                    error
                );
            }


            results.push({
                pageNumber,
                textLength,
                imageCount,
                operatorCount,
            });

            page.cleanup?.();

        } catch (error) {
            console.warn(
                `[AabiTech PDF] Page ${pageNumber} could not be inspected:`,
                error
            );

            results.push({
                pageNumber,
                textLength: 0,
                imageCount: 0,
                operatorCount: 0,
            });
        }
    }

    return results;
}


function classifyDocument(pageResults) {
    const totalText =
        pageResults.reduce(
            (sum, page) =>
                sum + page.textLength,
            0
        );

    const totalImages =
        pageResults.reduce(
            (sum, page) =>
                sum + page.imageCount,
            0
        );

    const totalOperators =
        pageResults.reduce(
            (sum, page) =>
                sum + page.operatorCount,
            0
        );


    if (
        totalText > 5000 &&
        totalImages <= 2
    ) {
        return 'text-heavy';
    }


    if (
        totalImages >= 8 &&
        totalText < 5000
    ) {
        return 'image-heavy';
    }


    if (
        totalImages >= 4 &&
        totalText >= 1000
    ) {
        return 'mixed';
    }


    if (
        totalOperators > 0 &&
        totalImages === 0
    ) {
        return 'vector-heavy';
    }


    if (
        totalImages > 0 &&
        totalText < 500
    ) {
        return 'scanned';
    }


    return 'mixed';
}


function recommendationFor(type) {
    switch (type) {
        case 'text-heavy':
            return 'Light compression is recommended because this PDF is primarily text and structural optimization should provide the safest reduction.';

        case 'image-heavy':
            return 'Balanced compression is recommended because images appear to make up a significant part of this PDF.';

        case 'scanned':
            return 'Balanced or Scan compression is recommended because this document appears to contain primarily scanned or image content.';

        case 'vector-heavy':
            return 'Light compression is recommended to preserve vector graphics and document fidelity.';

        default:
            return 'Balanced compression is recommended as a good quality-to-size starting point.';
    }
}


function buildWarnings(pdf, metadata, documentType) {
    const warnings = [];


    if (pdf?.isPureXfa) {
        warnings.push({
            type: 'xfa',
            message:
                'This PDF contains XFA content. Aggressive rewriting may affect advanced form behavior.',
        });
    }


    if (
        metadata?.info?.IsAcroFormPresent
    ) {
        warnings.push({
            type: 'forms',
            message:
                'This PDF contains interactive form fields. Safer compression settings are recommended.',
        });
    }


    if (documentType === 'scanned') {
        warnings.push({
            type: 'scanned',
            message:
                'This PDF appears to contain scanned or image content. Image optimization may affect visual quality.',
        });
    }


    return warnings;
}


async function analyzePdf(file) {
    const pdfjsLib =
        await loadPdfJs();

    let pdf = null;

    try {
        const source =
            await readPdfSource(file);


        const loadingTask =
            pdfjsLib.getDocument({
                data: source,

                useWorkerFetch: true,

                isEvalSupported: true,
            });


        pdf =
            await loadingTask.promise;


        const metadata =
            await pdf.getMetadata().catch(
                () => ({
                    info: {},
                    metadata: null,
                })
            );


        const pageCount =
            pdf.numPages || 0;


        /*
         * Representative pages:
         *
         * first
         * middle
         * last
         *
         * This keeps analysis lightweight while still
         * giving us enough information for classification.
         */
        const pageNumbers = [];


        if (pageCount > 0) {
            pageNumbers.push(1);
        }


        if (pageCount > 2) {
            pageNumbers.push(
                Math.ceil(pageCount / 2)
            );
        }


        if (pageCount > 1) {
            pageNumbers.push(pageCount);
        }


        const uniquePages =
            [...new Set(pageNumbers)];


        const pageResults =
            await inspectPages(
                pdf,
                uniquePages,
                pdfjsLib
            );


        const documentType =
            classifyDocument(
                pageResults
            );


        const warnings =
            buildWarnings(
                pdf,
                metadata,
                documentType
            );


        return {
            pageCount,

            pages: {
                total: pageCount,
                inspected:
                    pageResults.length,
            },

            file: {
                size:
                    file?.size ||
                    source.byteLength ||
                    0,

                name:
                    file?.name ||
                    'PDF document',
            },

            metadata: {
                info:
                    metadata?.info || {},

                metadata:
                    metadata?.metadata || null,
            },

            document: {
                type: documentType,

                label:
                    documentType
                        .replace(/-/g, ' ')
                        .replace(
                            /\b\w/g,
                            char =>
                                char.toUpperCase()
                        ),

                recommendation:
                    recommendationFor(
                        documentType
                    ),
            },

            samples: pageResults,

            warnings,

            estimatedSavings: null,

            features: {
                forms: Boolean(
                    metadata?.info
                        ?.IsAcroFormPresent
                ),

                signatures: false,

                annotations: false,

                attachments: false,

                outline: false,
            },

            engine: {
                name: 'PDF.js',

                version:
                    pdfjsLib.version ||
                    'unknown',
            },
        };

    } catch (error) {
        console.error(
            '[AabiTech PDF] PDF analysis failed:',
            error
        );

        throw error;

    } finally {
        try {
            await pdf?.cleanup?.();
        } catch {
            // Ignore cleanup errors.
        }

        try {
            await pdf?.destroy?.();
        } catch {
            // Ignore cleanup errors.
        }
    }
}


/*
 * Public browser API.
 *
 * The Alpine controller uses this object rather than
 * importing PDF.js directly.
 */
window.aabiPdfAnalyzer = {
    analyzePdf,
    loadPdfJs,
    version: '6.x',
};


export {
    analyzePdf,
    loadPdfJs,
};