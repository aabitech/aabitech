
/**
 * AabiTech PDF Compressor Vite entry.
 *
 * This entry intentionally keeps the PDF compressor isolated from
 * the main application bundle.
 *
 * PDF.js, qpdf/WASM and compression workers remain lazy/heavy assets
 * wherever their individual modules support lazy loading.
 */

import './pdf/pdf-compat';
import './pdf/pdfjs';
import './pdf/pdf-compression';
import './pdf/pdf-compressor-controller';

