<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class RagChunkingSimulatorSeoSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'developer-tools')->first();

        if (! $category) {
            throw new RuntimeException('Developer Tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'rag-chunking-simulator'],
            [
                'category_id' => $category->id,
                'name' => 'RAG Chunking Simulator & Visualizer',
                'short_description' => 'Compare RAG text chunking strategies, visualize chunk boundaries and overlap, inspect chunk sizes, estimate token usage and embedding costs, and export chunks for retrieval-augmented generation workflows.',
                'description' => <<<'HTML'
<p>The <strong>RAG Chunking Simulator &amp; Visualizer</strong> helps you experiment with text chunking strategies used in retrieval-augmented generation (RAG) pipelines. Compare fixed-size, recursive, sentence-aware, paragraph-aware, Markdown-aware, heading-based, regex-based, and word-based splitting to understand how different approaches divide a source document into chunks.</p>

<p>Configure chunk size and overlap, inspect chunk boundaries, compare chunk counts and size statistics, review potential quality warnings, and estimate token usage and embedding costs. You can copy individual chunks or export results as JSON, JSONL, CSV, or plain text for further testing in your development workflow.</p>

<p>Use the simulator to explore how chunking choices affect document structure, repeated context, and the amount of text prepared for embedding. Token counts and embedding costs are estimates based on your configured assumptions; they are not exact model-tokenizer measurements or guaranteed provider charges.</p>
HTML,
                'icon' => null,
                'meta_title' => 'RAG Chunking Simulator & Visualizer | AabiTech',
                'meta_description' => 'Compare RAG chunking strategies, visualize chunk boundaries and overlap, inspect chunk sizes, estimate tokens and embedding costs, and export chunks locally.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_rag_chunking_simulator' => [
                'heading' => 'What Is a RAG Chunking Simulator?',
                'content' => <<<'HTML'
<p>A <strong>RAG chunking simulator</strong> is a development tool for testing how a document is divided into smaller text segments before those segments are embedded and indexed for retrieval-augmented generation. Rather than choosing chunk settings without seeing their effects, you can inspect the resulting chunks, their boundaries, their sizes, and any repeated text between neighboring chunks.</p>

<p>Chunking is an important preparation step in many RAG systems. A retrieval pipeline commonly extracts text from documents, splits that text into chunks, creates embeddings, stores the resulting vectors with associated metadata, and retrieves relevant chunks when a user submits a query. The language model then uses retrieved context to help formulate an answer.</p>

<p>This online RAG chunking visualizer makes the splitting stage easier to understand. Paste documentation, Markdown, or other text, select one or more strategies, adjust chunk size and overlap, and compare the output. You can also export chunks for evaluation in a separate application or development pipeline.</p>

<p>The simulator is intended for experimentation and learning. Its output can help you identify useful settings, but it does not replace testing retrieval relevance, answer quality, and performance against your actual documents and queries.</p>
HTML,
                'sort_order' => 10,
                'status' => true,
            ],

            'how_text_chunking_works' => [
                'heading' => 'How Text Chunking Works in a RAG Pipeline',
                'content' => <<<'HTML'
<p>Text chunking converts a longer document into smaller pieces that can be processed and retrieved individually. Each chunk may later be associated with an embedding, a document identifier, offsets, and metadata such as a page number, heading, source filename, or section.</p>

<p>A typical workflow starts with source documents such as technical documentation, knowledge-base articles, policies, Markdown files, or extracted text from reports. A splitter then creates chunks according to configured size limits and boundary rules. The resulting chunks are embedded and indexed, and a retriever searches that index when a question is asked.</p>

<p>Chunk size influences how much context each retrieved result contains. Smaller chunks may offer more focused passages, while larger chunks can preserve broader context but may introduce unrelated material into a retrieval result. Neither option is universally best: the appropriate choice depends on document structure, embedding model limits, retrieval design, and the task being evaluated.</p>

<p>Use the simulator to compare candidate chunking strategies on the same source text. Inspect the resulting boundaries and statistics before deciding which settings deserve further testing in your RAG application.</p>
HTML,
                'sort_order' => 20,
                'status' => true,
            ],

            'rag_chunking_strategies_compared' => [
                'heading' => 'RAG Chunking Strategies Compared',
                'content' => <<<'HTML'
<p>Different text splitters prioritize different boundaries. A strategy that works well for one document type may be less suitable for another, so comparing several approaches against the same source can reveal important differences.</p>

<ul>
<li><strong>Fixed-size chunking:</strong> Divides text into chunks according to a configured size and overlap. It provides a straightforward baseline for comparison.</li>
<li><strong>Recursive character splitting:</strong> Attempts to divide text using an ordered hierarchy of separators, such as paragraph breaks, newlines, and spaces, before falling back to smaller boundaries.</li>
<li><strong>Sentence-aware chunking:</strong> Attempts to group text around sentence boundaries to reduce the likelihood of cutting sentences in the middle.</li>
<li><strong>Paragraph-aware chunking:</strong> Uses paragraph boundaries as preferred splitting points, helping related sentences remain together where possible.</li>
<li><strong>Markdown-aware chunking:</strong> Uses Markdown structure, including headings and paragraph breaks, to make document sections easier to inspect.</li>
<li><strong>Heading-based splitting:</strong> Divides Markdown content around headings so sections can be examined as separate units.</li>
<li><strong>Regex-based splitting:</strong> Uses a configurable regular expression to identify preferred boundaries for a particular text format.</li>
<li><strong>Word-based chunking:</strong> Groups words into chunks according to a configured word count rather than a character count.</li>
</ul>

<p>These strategy names describe their intended boundary rules, not a guarantee that every chunk will preserve every sentence, heading, or structural element. Inspect the generated output, especially when a document contains long paragraphs, code blocks, lists, tables, or unusual formatting.</p>
HTML,
                'sort_order' => 30,
                'status' => true,
            ],

            'choosing_rag_chunk_size' => [
                'heading' => 'How to Choose a RAG Chunk Size',
                'content' => <<<'HTML'
<p>The best RAG chunk size depends on the type of content, the embedding model, the retrieval method, and how much surrounding context an answer requires. A universal chunk-size setting is unlikely to be optimal for every knowledge base.</p>

<p>Smaller chunks can help isolate concise facts and focused passages. However, they can also separate a question's answer from the explanation or heading that gives it meaning. Larger chunks may preserve more context but can contain several topics, making retrieved results less focused or consuming more of the available context window.</p>

<p>Start with a reasonable baseline, then compare several sizes using representative documents and real retrieval queries. Review chunk count, size distribution, repeated text, boundary warnings, retrieval relevance, and the quality of generated answers. Adjust the size based on observed results rather than relying only on a numerical rule of thumb.</p>

<p>Also distinguish the measurement unit. Character count, word count, and model-token count are different measurements. A character-based limit does not guarantee that a chunk fits within a model's token limit. This simulator's estimated-token mode uses a configurable character-to-token ratio, so its token values are approximations rather than exact counts from a specific tokenizer.</p>
HTML,
                'sort_order' => 40,
                'status' => true,
            ],

            'understanding_chunk_overlap' => [
                'heading' => 'What Is Chunk Overlap and How Much Should You Use?',
                'content' => <<<'HTML'
<p><strong>Chunk overlap</strong> is text repeated between neighboring chunks. For example, when one chunk ends near the middle of an explanation, repeating part of that passage at the beginning of the next chunk can help preserve context across the boundary.</p>

<p>Overlap can be useful when relevant information spans adjacent sentences or when a passage needs some surrounding context to make sense. Too much overlap, however, repeats more text across the collection. That can increase the number of embedding tokens, storage requirements, indexing work, and the chance that retrieval returns highly similar passages.</p>

<p>There is no single overlap value that is ideal for every dataset. Test a few values against your document types and retrieval queries. Check whether important context is preserved, whether chunks become unnecessarily repetitive, and whether the added overlap improves retrieval enough to justify its cost.</p>

<p>In this simulator, overlap is intended to be inspected as part of the actual generated output. Review the highlighted repeated regions and exported chunk content instead of assuming that the configured overlap value always equals the exact amount of shared text for every strategy.</p>
HTML,
                'sort_order' => 50,
                'status' => true,
            ],

            'chunk_size_statistics_and_diagnostics' => [
                'heading' => 'Analyze Chunk Sizes, Boundaries, and Quality Warnings',
                'content' => <<<'HTML'
<p>Chunk count alone is not enough to evaluate a splitting strategy. Two strategies can produce the same number of chunks while creating very different size distributions, boundary locations, and amounts of repeated context.</p>

<p>Use the comparison table to examine the number of chunks, minimum and maximum sizes, average size, size variance, overlap, and estimated embedding cost. The source boundary map helps you locate the regions assigned to each chunk, while the chunk preview lets you inspect the content and its source offsets.</p>

<p>Warnings can help identify potential problems such as chunks that are very small, chunks that exceed the configured size, headings that may be separated from their content, or boundaries that may split a sentence. Treat these warnings as review prompts rather than a definitive quality score: a boundary that looks unusual may still be appropriate for a particular dataset or retrieval task.</p>

<p>For a more complete evaluation, combine structural inspection with retrieval experiments. Measure whether the relevant passage appears among the top retrieved results, whether neighboring context is necessary, and whether the final answer is supported by the retrieved source.</p>
HTML,
                'sort_order' => 60,
                'status' => true,
            ],

            'estimated_tokens_and_embedding_cost' => [
                'heading' => 'Estimate Token Usage and Embedding Costs',
                'content' => <<<'HTML'
<p>Embedding cost is often influenced by the number of tokens submitted for embedding and the pricing of the selected provider and model. Chunk size and overlap can change the total amount of text processed, so comparing estimates can help you understand the potential cost implications of different splitting configurations.</p>

<p>This tool estimates token usage using a configurable characters-per-token ratio. That approximation is useful for rough comparisons, but tokenization varies with the language, text, punctuation, code, and tokenizer. The estimate should not be interpreted as an exact count for OpenAI, another embedding provider, or a specific model.</p>

<p>Enter a price per million tokens that matches the pricing assumption you want to evaluate. The calculator then provides an illustrative embedding-cost estimate based on its estimated token total. Actual charges can differ because of provider pricing, model choice, batching, repeated processing, retries, document changes, and other pipeline operations.</p>

<p>For production planning, validate token counts using the tokenizer supported by your chosen embedding model and check the provider's current pricing. Compare the estimated costs of candidate strategies with retrieval quality before making a final decision.</p>
HTML,
                'sort_order' => 70,
                'status' => true,
            ],

            'export_chunks_and_metadata' => [
                'heading' => 'Export Chunks as JSON, JSONL, CSV, or TXT',
                'content' => <<<'HTML'
<p>After experimenting with a chunking strategy, export the results for inspection, comparison, or use in a separate development workflow. Supported formats include JSON, JSONL, CSV, and plain text.</p>

<ul>
<li><strong>JSON:</strong> Useful when you want a structured document containing settings and chunk records.</li>
<li><strong>JSONL:</strong> Useful for pipelines that process one JSON object per line.</li>
<li><strong>CSV:</strong> Useful for reviewing chunk metadata and statistics in a spreadsheet or data-analysis workflow.</li>
<li><strong>Plain text:</strong> Useful for reading and manually inspecting the generated chunk content.</li>
</ul>

<p>Chunk records can include identifiers, source offsets, content, size information, estimated tokens, overlap information, and optional attribution fields such as source, page, and section. Metadata is useful for tracing a retrieved passage back to its originating document.</p>

<p>Offsets in this browser-based implementation use JavaScript string positions, measured in UTF-16 code units. They are not UTF-8 byte offsets. If your downstream system expects byte positions, normalized text positions, or offsets in the original document before text extraction, verify and convert the offsets as required by that pipeline.</p>
HTML,
                'sort_order' => 80,
                'status' => true,
            ],

            'browser_local_processing_and_workflow' => [
                'heading' => 'Test RAG Chunking Locally in Your Browser',
                'content' => <<<'HTML'
<p>The RAG Chunking Simulator is designed to perform its chunking operations in your browser. You can paste source text or import a supported plain-text or Markdown file, experiment with the settings, and export the resulting chunks without sending the document text to a dedicated chunking API.</p>

<p>This workflow is convenient for quick experiments with documentation, sample knowledge-base content, and text that you prefer to process locally. You can also use the included sample documents to explore the interface before testing your own material.</p>

<p>Browser-local processing describes how the tool's text-processing operation works; it is not a guarantee about every part of your computing environment. Your browser, installed extensions, device, and other software may have their own data-handling behavior. Follow your organization's policies when working with confidential or regulated documents.</p>

<p>For related text-processing tasks, you can use AabiTech's <a href="/tools/json-formatter">JSON Formatter</a> to inspect structured JSON output, <a href="/tools/word-counter">Word Counter</a> to review text length, or <a href="/tools/regex-tester">Regex Tester</a> to experiment with custom regular-expression patterns.</p>
HTML,
                'sort_order' => 90,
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
                'question' => 'What is RAG chunking?',
                'answer' => 'RAG chunking is the process of splitting source documents into smaller text segments before they are embedded and indexed for retrieval-augmented generation. Chunk boundaries, size, and overlap can affect how much context is available when relevant passages are retrieved.',
                'sort_order' => 10,
            ],
            [
                'question' => 'What does a RAG chunking simulator do?',
                'answer' => 'A RAG chunking simulator lets you test different text-splitting strategies, configure chunk size and overlap, inspect the generated chunks, compare size statistics, and export the results for further evaluation.',
                'sort_order' => 20,
            ],
            [
                'question' => 'Which chunking strategy is best for RAG?',
                'answer' => 'There is no universally best strategy. Fixed-size splitting provides a useful baseline, while recursive, sentence-aware, paragraph-aware, and Markdown-aware approaches can preserve different types of structure. Compare the output using representative documents and real retrieval queries.',
                'sort_order' => 30,
            ],
            [
                'question' => 'What is a good chunk size for a RAG application?',
                'answer' => 'The appropriate chunk size depends on the document type, embedding model, retrieval method, and amount of context needed. Test multiple sizes and evaluate retrieval relevance, context preservation, chunk distribution, and cost rather than relying on one universal setting.',
                'sort_order' => 40,
            ],
            [
                'question' => 'What is chunk overlap in a RAG pipeline?',
                'answer' => 'Chunk overlap is text shared between neighboring chunks. It can preserve context around boundaries, but too much overlap increases repeated text and can raise embedding and storage costs. Choose overlap by testing whether it improves retrieval for your documents.',
                'sort_order' => 50,
            ],
            [
                'question' => 'What is the difference between character count and token count?',
                'answer' => 'Character count measures string characters, while token count depends on the tokenizer used by a model. They are not interchangeable. This simulator estimates tokens using a configurable character-to-token ratio, so its token values are not exact model-specific counts.',
                'sort_order' => 60,
            ],
            [
                'question' => 'Can I compare multiple chunking strategies with the same document?',
                'answer' => 'Yes. Select multiple strategies to compare their chunk counts, average sizes, size variance, overlap totals, and estimated embedding costs using the same source text and configured settings.',
                'sort_order' => 70,
            ],
            [
                'question' => 'Can I export the generated RAG chunks?',
                'answer' => 'Yes. The tool supports JSON, JSONL, CSV, and plain-text exports. Exported records can include chunk identifiers, content, offsets, estimated token counts, overlap information, and optional source metadata.',
                'sort_order' => 80,
            ],
            [
                'question' => 'Does the RAG Chunking Simulator upload my source text?',
                'answer' => 'The tool is designed to process source text locally in your browser rather than sending it to a dedicated chunking API. This describes the tool’s processing behavior and does not guarantee how your browser, extensions, device, or other software handle data.',
                'sort_order' => 90,
            ],
            [
                'question' => 'Are the embedding-cost estimates exact?',
                'answer' => 'No. The cost estimate is illustrative and uses estimated token counts and the price per million tokens you enter. Exact costs depend on the selected provider, model, actual tokenizer output, current pricing, and the amount of text processed by your pipeline.',
                'sort_order' => 100,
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
