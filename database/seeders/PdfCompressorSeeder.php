<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class PdfCompressorSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'pdf')->first();

        if (! $category) {
            throw new RuntimeException('PDF category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'pdf-compressor'],
            [
                'category_id' => $category->id,
                'name' => 'PDF Compressor',
                'short_description' => 'Compress PDF files to reduce their size for sharing, uploading, and storage while balancing file size and document quality.',
                'description' => '<p>PDF Compressor is an online tool for reducing the file size of PDF documents. Compressing a PDF can make large documents easier to share, upload, download, and store while retaining as much of the original document quality as the selected compression approach allows.</p><p>PDF files can contain text, images, fonts, vector graphics, metadata, and other resources. The amount of size reduction depends on the contents of the document and the compression settings used.</p><p>For important documents, review the compressed PDF before using or submitting it to make sure that text, images, links, forms, and other required document features remain suitable for your purpose.</p>',
                'icon' => null,
                'meta_title' => 'PDF Compressor – Reduce PDF File Size Online | AabiTech',
                'meta_description' => 'Compress PDF files and reduce their size for easier sharing, uploading, and storage while balancing file size and document quality.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_pdf_compressor' => [
                'heading' => 'What Is a PDF Compressor?',
                'content' => '<p>A PDF compressor is a tool that reduces the file size of a PDF document by optimizing or compressing resources contained within the file. These resources can include images, fonts, metadata, and other document data.</p><p>Reducing PDF file size can be useful when a document is too large to send by email, upload to a website, attach to an online application, or store efficiently.</p><p>The amount of compression possible depends on the contents of the PDF. A document containing high-resolution images may have more opportunities for size reduction than a mostly text-based PDF.</p>',
                'sort_order' => 10,
                'status' => true,
            ],

            'how_to_compress_pdf' => [
                'heading' => 'How to Compress a PDF',
                'content' => '<p>Compressing a PDF generally involves selecting the PDF document, applying an appropriate compression process or compression level, and obtaining the resulting smaller PDF.</p><ol><li>Select the PDF file you want to compress.</li><li>Apply the available PDF compression settings.</li><li>Process the document to create a compressed version.</li><li>Check the resulting file size.</li><li>Open and review the compressed PDF to verify its readability and important document elements.</li></ol><p>The best compression setting depends on the purpose of the document. A document intended for high-quality printing may require different settings from one intended primarily for online sharing.</p>',
                'sort_order' => 20,
                'status' => true,
            ],

            'how_pdf_compression_reduces_file_size' => [
                'heading' => 'How PDF Compression Reduces File Size',
                'content' => '<p>PDF files can contain many different types of data. Compression can reduce the amount of storage required by optimizing resources and, depending on the method, reducing the size or quality of embedded content.</p><p>Images are often an important factor in the size of image-heavy PDFs. High-resolution photographs and scanned pages can contribute significantly more data than simple text or vector content.</p><p>Other document resources, including fonts, metadata, duplicated objects, and internal PDF structures, can also contribute to file size. The exact reduction depends on how the original PDF was created and what content it contains.</p>',
                'sort_order' => 30,
                'status' => true,
            ],

            'pdf_compression_and_document_quality' => [
                'heading' => 'PDF Compression and Document Quality',
                'content' => '<p>PDF compression involves a trade-off between file size and document quality in situations where content is reduced or re-encoded. More aggressive compression can produce a smaller file but may also reduce image detail or visual quality.</p><p>Text-based PDF content can behave differently from photographic or scanned content. A PDF containing mostly text may already be relatively efficient, while a document containing large high-resolution images may have more opportunities for compression.</p><p>Always review an important compressed document before sharing or submitting it, particularly when image clarity, print quality, or other document features are important.</p>',
                'sort_order' => 40,
                'status' => true,
            ],

            'compress_pdf_without_losing_quality' => [
                'heading' => 'How to Compress PDF Without Losing Quality',
                'content' => '<p>When reducing PDF size, the goal is often to achieve meaningful file-size reduction while preserving the readability and visual quality needed for the document&rsquo;s purpose.</p><p>There is no single compression setting that guarantees identical quality for every PDF. A text document, scanned document, presentation, and image-heavy portfolio can respond differently to the same compression approach.</p><p>For documents that require high visual quality, use a moderate compression approach and inspect the output. For routine online sharing, a smaller file may be more important than retaining maximum image resolution.</p>',
                'sort_order' => 50,
                'status' => true,
            ],

            'compress_large_pdf_files' => [
                'heading' => 'Compress Large PDF Files',
                'content' => '<p>Large PDF files are often created when documents contain high-resolution photographs, scanned pages, graphics, or other embedded resources. Compressing these documents can make them easier to manage and share.</p><p>Before compressing a large PDF, consider what is making the document large. A PDF with hundreds of scanned pages may behave differently from a PDF containing a few large photographs.</p><p>After compression, compare the new file size and inspect the document to make sure the reduction has not affected information that is important to your use case.</p>',
                'sort_order' => 60,
                'status' => true,
            ],

            'compress_scanned_and_image_heavy_pdfs' => [
                'heading' => 'Compress Scanned and Image-Heavy PDFs',
                'content' => '<p>Scanned PDFs and image-heavy documents can contain many raster images, making them significantly larger than simple text-based documents. These files can therefore be particularly relevant when looking for ways to reduce PDF size.</p><p>Compression of scanned documents may involve reducing image data or optimizing how images are stored within the PDF. The resulting visual quality depends on the original scan and the compression method.</p><p>If a scanned document contains small text, diagrams, signatures, or important visual details, inspect the compressed output carefully to ensure that the information remains readable.</p>',
                'sort_order' => 70,
                'status' => true,
            ],

            'pdf_compression_for_email_and_uploads' => [
                'heading' => 'PDF Compression for Email and Upload Limits',
                'content' => '<p>Reducing PDF file size is useful when a document needs to meet an email attachment limit or an upload restriction imposed by a website, application, form, or document-management system.</p><p>A smaller PDF can also be faster to transfer and can require less storage. If a service specifies a maximum file size, check the service&rsquo;s current requirements and compress the PDF enough to meet that limit.</p><p>If the document remains too large after compression, consider whether unnecessary pages, oversized images, or other content can be removed using an appropriate PDF editing workflow.</p>',
                'sort_order' => 80,
                'status' => true,
            ],

            'lossless_vs_lossy_pdf_compression' => [
                'heading' => 'Lossless vs Lossy PDF Compression',
                'content' => '<p>Lossless and lossy compression describe two broad approaches to reducing digital data. Lossless methods preserve the underlying information so that it can be reconstructed without the same type of data loss associated with lossy compression.</p><p>Lossy approaches can achieve greater size reductions by removing or simplifying some information, which may affect image or visual quality.</p><p>The practical difference matters when compressing PDFs because a document intended for printing or archival use may require different quality considerations from a document intended for quick online sharing.</p>',
                'sort_order' => 90,
                'status' => true,
            ],

            'why_some_pdfs_compress_more_than_others' => [
                'heading' => 'Why Some PDFs Compress More Than Others',
                'content' => '<p>Not every PDF contains the same type or amount of compressible data. A small text document may see little reduction, while a PDF containing large photographs or scanned pages may have substantially more data that can be optimized.</p><p>The original software used to create the PDF, image resolution, embedded resources, fonts, metadata, and existing compression can all influence the final file size.</p><p>For this reason, there is no universal percentage of size reduction that applies to every PDF. The best way to evaluate compression is to compare the original and resulting file sizes and review the output quality.</p>',
                'sort_order' => 100,
                'status' => true,
            ],

            'choose_right_pdf_compression_level' => [
                'heading' => 'How to Choose the Right PDF Compression Level',
                'content' => '<p>The appropriate PDF compression level depends on what you intend to do with the document. A document used for professional printing may need higher image quality, while a document intended for email or online viewing may prioritize a smaller file size.</p><ul><li><strong>High quality:</strong> Useful when preserving visual detail is important.</li><li><strong>Balanced compression:</strong> Suitable when you need a practical compromise between file size and quality.</li><li><strong>Smaller file size:</strong> Useful when meeting strict upload or sharing limits is the priority.</li></ul><p>After selecting a compression level, inspect the resulting PDF rather than judging the result from file size alone.</p>',
                'sort_order' => 110,
                'status' => true,
            ],

            'compressed_pdf_vs_original_pdf' => [
                'heading' => 'Compressed PDF vs Original PDF',
                'content' => '<p>A compressed PDF is a reduced-size version of the original document. Depending on the compression process, the two files may differ in image quality, internal resources, or other document data while retaining the main document content.</p><p>Before replacing an original PDF, keep in mind that the compressed version may not be appropriate for every purpose. High-quality printing, archival storage, legal documentation, or other sensitive workflows may require preservation of the original file.</p><p>For everyday sharing, uploading, and storage, a properly compressed PDF can provide a more convenient file size while remaining suitable for the intended use.</p>',
                'sort_order' => 120,
                'status' => true,
            ],
        ];

        foreach ($sections as $sectionKey => $section) {
            ToolSeoSection::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'section_key' => $sectionKey,
                ],
                [
                    'heading' => $section['heading'],
                    'content' => $section['content'],
                    'sort_order' => $section['sort_order'],
                    'status' => $section['status'],
                ]
            );
        }

        $faqs = [
            [
                'question' => 'What is a PDF compressor?',
                'answer' => 'A PDF compressor is a tool that reduces the file size of a PDF by optimizing or compressing data contained in the document, such as images and other embedded resources.',
                'sort_order' => 10,
            ],
            [
                'question' => 'How do I compress a PDF?',
                'answer' => 'Select the PDF you want to compress, choose an appropriate compression setting if available, process the document, and review the resulting smaller PDF before using or sharing it.',
                'sort_order' => 20,
            ],
            [
                'question' => 'How can I reduce PDF file size?',
                'answer' => 'You can reduce PDF file size by compressing the document and optimizing resources such as embedded images and other data. The amount of reduction depends on the contents and structure of the original PDF.',
                'sort_order' => 30,
            ],
            [
                'question' => 'Can I compress a PDF online?',
                'answer' => 'Yes. An online PDF compressor can be used to reduce the size of a PDF without requiring a traditional desktop PDF application. The available features and processing method depend on the particular tool.',
                'sort_order' => 40,
            ],
            [
                'question' => 'Can I compress a PDF without losing quality?',
                'answer' => 'PDF size can sometimes be reduced while preserving most of the document quality, but there is no universal guarantee of identical quality. The result depends on the PDF content and compression method.',
                'sort_order' => 50,
            ],
            [
                'question' => 'What happens when a PDF is compressed?',
                'answer' => 'Compression reduces the amount of data stored in the PDF or optimizes its internal resources. Depending on the method, image quality or other document characteristics may change.',
                'sort_order' => 60,
            ],
            [
                'question' => 'Why is my PDF file so large?',
                'answer' => 'Large PDFs can result from high-resolution images, scanned pages, embedded fonts, graphics, duplicated resources, metadata, or other document content. Image-heavy and scanned PDFs can be especially large.',
                'sort_order' => 70,
            ],
            [
                'question' => 'How do I compress a large PDF?',
                'answer' => 'Use a PDF compressor with an appropriate compression setting and then compare the resulting file size and quality. Large image-heavy or scanned PDFs may provide more opportunities for size reduction.',
                'sort_order' => 80,
            ],
            [
                'question' => 'Can I compress a scanned PDF?',
                'answer' => 'Yes. Scanned PDFs can often benefit from compression because their pages may contain large raster images. Review the compressed document carefully to ensure small text and important details remain readable.',
                'sort_order' => 90,
            ],
            [
                'question' => 'Can I compress an image-heavy PDF?',
                'answer' => 'Yes. Image-heavy PDFs can contain substantial amounts of image data, making them suitable candidates for PDF compression. The amount of reduction depends on the original image resolution and compression characteristics.',
                'sort_order' => 100,
            ],
            [
                'question' => 'Can I compress a PDF for email?',
                'answer' => 'Yes. Compressing a PDF can reduce its attachment size and make it easier to send by email. If an email provider has a specific attachment limit, check that requirement and make sure the resulting file meets it.',
                'sort_order' => 110,
            ],
            [
                'question' => 'Can I reduce a PDF to 1MB?',
                'answer' => 'It may be possible for some PDFs, but whether a document can reach 1MB depends on its pages, images, content, and original file size. Aggressive compression may affect quality, so the output should be reviewed.',
                'sort_order' => 120,
            ],
            [
                'question' => 'Can I reduce a PDF to 500KB?',
                'answer' => 'Some PDFs can be reduced to 500KB, while others may not be able to reach that size without significant quality or content changes. The achievable size depends on the document itself.',
                'sort_order' => 130,
            ],
            [
                'question' => 'What is the difference between lossless and lossy PDF compression?',
                'answer' => 'Lossless compression preserves the underlying information so it can be reconstructed without the same type of data loss associated with lossy compression. Lossy compression can produce smaller files by removing or simplifying some information.',
                'sort_order' => 140,
            ],
            [
                'question' => 'Does PDF compression reduce image quality?',
                'answer' => 'It can, particularly when compression reduces or re-encodes image data. The effect depends on the compression method and settings, as well as the original images contained in the PDF.',
                'sort_order' => 150,
            ],
            [
                'question' => 'Why do some PDFs compress more than others?',
                'answer' => 'PDFs contain different types of content and may already use different compression methods. A scanned or image-heavy PDF may have more compressible data than a simple text-based PDF.',
                'sort_order' => 160,
            ],
            [
                'question' => 'What compression level should I use?',
                'answer' => 'Choose a compression level based on your purpose. Use higher quality when visual detail is important and stronger compression when reducing file size is the main priority. Always review the compressed result.',
                'sort_order' => 170,
            ],
            [
                'question' => 'Can compressing a PDF affect text quality?',
                'answer' => 'It can depend on how the PDF is processed. Text-based content may behave differently from scanned text represented as images. Always check the compressed PDF for readability, especially when it contains small text.',
                'sort_order' => 180,
            ],
            [
                'question' => 'Can PDF compression affect links, forms, or other document features?',
                'answer' => 'It can depend on the compression and processing method. Important PDFs containing links, forms, annotations, signatures, or other interactive features should be reviewed after compression to ensure the required features remain available.',
                'sort_order' => 190,
            ],
            [
                'question' => 'Is a compressed PDF still usable like the original?',
                'answer' => 'In many cases, yes. A properly compressed PDF can remain suitable for viewing, sharing, and uploading. However, important documents should always be checked after compression to confirm that their required content and features remain intact.',
                'sort_order' => 200,
            ],
        ];

        foreach ($faqs as $faq) {
            ToolFaq::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'question' => $faq['question'],
                ],
                [
                    'answer' => $faq['answer'],
                    'sort_order' => $faq['sort_order'],
                ]
            );
        }
    }
}