<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class BootstrapToTailwindConverterSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'developer-tools')->first();

        if (! $category) {
            throw new RuntimeException('Developer Tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'bootstrap-to-tailwind-converter'],
            [
                'category_id' => $category->id,
                'name' => 'Bootstrap to Tailwind Converter Online',
                'short_description' => 'Convert Bootstrap 4 and Bootstrap 5 HTML classes to Tailwind CSS utilities online. Review responsive grid mappings, spacing conversions, and unsupported classes directly in your browser.',
                'description' => '<p>The Bootstrap to Tailwind Converter helps developers migrate HTML markup from Bootstrap 4 or Bootstrap 5 to Tailwind CSS utilities. Paste your HTML, select the framework versions, and review the converted markup as you work.</p>
<p>Use this online Bootstrap to Tailwind converter to map common display, flexbox, spacing, typography, color, border, sizing, and grid utilities. The converter preserves unrelated classes and HTML attributes while reporting mappings that may need manual review.</p>
<p>Bootstrap components and Tailwind utilities do not always have identical behavior or styling. Component classes, theme-dependent colors, responsive breakpoints, and grid gutters may require adjustments. Review the conversion diagnostics and test the resulting HTML in your project before using it in production.</p>
<p>Conversion takes place in your browser. Your pasted HTML is not intentionally submitted to an AabiTech server for conversion. This utility focuses on class migration and does not provide a complete Bootstrap JavaScript migration or guarantee pixel-identical output.</p>',
                'icon' => null,
                'meta_title' => 'Bootstrap to Tailwind Converter Online Free | AabiTech',
                'meta_description' => 'Convert Bootstrap 4 and 5 HTML to Tailwind CSS online. Map utility classes, migrate responsive grids, and review unsupported classes privately in your browser.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_bootstrap_to_tailwind_converter' => [
                'heading' => 'What Is a Bootstrap to Tailwind Converter?',
                'content' => '<p>A Bootstrap to Tailwind converter is a developer utility that helps translate Bootstrap CSS classes in HTML markup into equivalent or approximate Tailwind CSS utility classes. It can reduce repetitive work when migrating an existing interface from Bootstrap to Tailwind.</p>
<p>Depending on the markup, conversion may involve spacing, display, flexbox, typography, borders, colors, sizing, responsive columns, and layout utilities. Some mappings are straightforward, while others depend on the original theme, framework version, or surrounding HTML.</p>',
                'sort_order' => 10,
            ],

            'how_to_convert_bootstrap_to_tailwind' => [
                'heading' => 'How to Convert Bootstrap HTML to Tailwind CSS',
                'content' => '<ol>
<li>Paste your Bootstrap HTML into the input editor.</li>
<li>Select Bootstrap 4 or Bootstrap 5 to identify the source framework.</li>
<li>Select Tailwind CSS 3 or Tailwind CSS 4 as your target framework.</li>
<li>Review the converted HTML generated in real time.</li>
<li>Inspect exact, approximate, and unsupported class mappings in the diagnostics panel.</li>
<li>Copy the converted HTML and test it with your project stylesheet and configuration.</li>
</ol>
<p>The tool is designed for HTML snippets and class migration. Complex components and JavaScript-dependent behavior may need manual implementation in the target application.</p>',
                'sort_order' => 20,
            ],

            'bootstrap_4_vs_bootstrap_5_migration' => [
                'heading' => 'Bootstrap 4 vs Bootstrap 5 to Tailwind Migration',
                'content' => '<p>Bootstrap 4 and Bootstrap 5 share many utility naming conventions, but some utilities differ between versions. Bootstrap 5 introduced logical-direction utilities such as start and end variants, and removed its dependency on jQuery for Bootstrap JavaScript components.</p>
<p>Choose the source version that matches your existing markup. A version selector helps identify the intended source framework, but it does not automatically resolve every version-specific difference. Check directional spacing, responsive breakpoints, component behavior, and custom theme values during migration.</p>',
                'sort_order' => 30,
            ],

            'bootstrap_spacing_to_tailwind_spacing' => [
                'heading' => 'Bootstrap Spacing Scale to Tailwind Spacing Scale',
                'content' => '<p>Bootstrap and Tailwind use different default spacing scales. For example, Bootstrap spacing utility <code>mb-3</code> normally represents a bottom margin of 1rem, which corresponds to Tailwind <code>mb-4</code> under the default Tailwind spacing scale.</p>
<p>Other mappings depend on the selected source version and target configuration. Custom Bootstrap spacing variables and custom Tailwind themes may change the expected result. Review the generated class and verify the rendered spacing in your application.</p>',
                'sort_order' => 40,
            ],

            'bootstrap_grid_to_tailwind' => [
                'heading' => 'Converting Bootstrap Rows and Columns to Tailwind',
                'content' => '<p>Bootstrap layouts commonly use containers, rows, and columns such as <code>container</code>, <code>row</code>, and <code>col-md-6</code>. Tailwind supports flexbox and CSS Grid utilities, but it does not automatically reproduce every Bootstrap grid behavior.</p>
<p>Grid migration must account for column widths, gutter padding, negative row margins, nested columns, responsive breakpoints, and the surrounding layout. The converter provides a starting point, while the generated diagnostics identify mappings that require additional verification.</p>',
                'sort_order' => 50,
            ],

            'unsupported_bootstrap_classes' => [
                'heading' => 'Handling Unsupported Bootstrap Classes',
                'content' => '<p>Bootstrap component classes such as <code>btn</code>, <code>card</code>, <code>modal</code>, and <code>navbar</code> may rely on framework styles, component structure, JavaScript behavior, or theme variables. They cannot always be replaced with a single Tailwind utility.</p>
<p>When a class has no verified mapping, it should remain visible in the output and be reported for review rather than silently removed. Developers can then choose appropriate Tailwind utilities, reusable application components, or JavaScript alternatives based on the original component behavior.</p>',
                'sort_order' => 60,
            ],

            'browser_local_conversion_privacy' => [
                'heading' => 'Browser-Based HTML Conversion',
                'content' => '<p>The converter performs its class-mapping operations in the browser, without intentionally uploading the pasted HTML to an AabiTech conversion endpoint. This is useful when working with private snippets or proprietary interface markup.</p>
<p>Browser-local conversion does not make the output automatically safe to execute. Review HTML before inserting it into an application, and do not treat this converter as a general-purpose HTML sanitizer. Always test migrated markup before deploying it.</p>',
                'sort_order' => 70,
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
                    'status' => true,
                ]
            );
        }

        $faqs = [
            [
                'question' => 'How do I convert Bootstrap to Tailwind CSS online?',
                'answer' => 'Paste your Bootstrap HTML into the converter, select Bootstrap 4 or Bootstrap 5 and your target Tailwind version, then review and copy the converted HTML. Check the diagnostics before using the result in your project.',
            ],
            [
                'question' => 'Does this Bootstrap to Tailwind converter support Bootstrap 4 and Bootstrap 5?',
                'answer' => 'Yes. The interface provides Bootstrap 4 and Bootstrap 5 source-version selectors. However, the initial conversion engine supports a defined set of common utility classes, and some version-specific or component classes may require manual review.',
            ],
            [
                'question' => 'Can the converter migrate Bootstrap grid columns?',
                'answer' => 'It can generate starting mappings for common Bootstrap container, row, and column classes. Grid conversions are approximate because gutters, nested columns, responsive breakpoints, and layout behavior may differ from the original Bootstrap implementation.',
            ],
            [
                'question' => 'Are Bootstrap component classes converted automatically?',
                'answer' => 'Not all component classes have direct Tailwind equivalents. Buttons, cards, navigation bars, modals, dropdowns, and other components may require multiple utilities or application-specific components. Unsupported classes should be reviewed rather than assumed to have migrated successfully.',
            ],
            [
                'question' => 'Does the converter preserve HTML attributes?',
                'answer' => 'The conversion engine is designed to preserve HTML structure and unrelated attributes, including IDs, ARIA attributes, and data attributes. The V1 implementation removes script, iframe, object, and embed elements, so it should not be treated as a lossless full-document converter.',
            ],
            [
                'question' => 'Is my HTML uploaded to a server during conversion?',
                'answer' => 'The conversion engine processes the pasted markup locally in your browser and does not intentionally send it to an AabiTech conversion endpoint. Normal website requests and browser extensions or other software remain outside the conversion engine’s control.',
            ],
            [
                'question' => 'Does converted HTML look exactly the same as the Bootstrap version?',
                'answer' => 'Not necessarily. Tailwind and Bootstrap have different default styles, spacing scales, breakpoints, theme colors, and component behavior. Review approximate mappings and test the output with your target Tailwind configuration.',
            ],
            [
                'question' => 'Does the converter support Tailwind CSS 3 and Tailwind CSS 4?',
                'answer' => 'The interface offers both target-version selections. The initial mapping engine does not fully inspect or adapt to custom Tailwind configuration files, and selecting a version does not guarantee that every generated class matches your project’s configuration.',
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
                    'status' => true,
                ]
            );
        }
    }
}