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
                'short_description' => 'Convert Bootstrap 4 and Bootstrap 5 HTML classes to Tailwind CSS v3 and v4 utilities online for free. Includes React JSX className export, responsive grid diagnostics, spacing scale mappings, and a sandboxed live preview.',
                'description' => '<p>The <strong>Bootstrap to Tailwind Converter Online</strong> helps frontend developers, React and Next.js engineers, and Laravel teams migrate HTML markup from <strong>Bootstrap 4 or Bootstrap 5 to Tailwind CSS v3 and v4</strong> utilities. Paste your Bootstrap snippet or test one of the built-in component presets, select your target framework version, and inspect the converted Tailwind code in real time.</p>
<p>Unlike basic find-and-replace scripts that silently drop unrecognized classes, AabiTech’s client-side engine categorizes every detected class into <strong>Exact mappings</strong> (1:1 utility matches like <code>d-flex</code> &rarr; <code>flex</code> and <code>mb-3</code> &rarr; <code>mb-4</code>), <strong>Approximations</strong> (responsive 12-column grids, containers, buttons, cards, alerts, and theme colors), and <strong>Unsupported classes</strong> (interactive JavaScript widgets preserved for manual refactoring).</p>
<p>Working with modern component frameworks? Toggle <strong>React / JSX mode (<code>className</code>)</strong> in the toolbar to automatically transform <code>class</code> and <code>for</code> attributes into JSX-ready <code>className</code> and <code>htmlFor</code> syntax. You can also format minified markup before conversion using our <a href="/tools/html-beautifier">HTML Beautifier</a> or inline your converted Tailwind templates for email campaigns with the <a href="/tools/tailwind-css-to-email-safe-inline-style-converter">Tailwind CSS to Email-Safe Inline Style Converter</a>.</p>
<p>Every conversion runs <strong>100% locally in your browser</strong> with zero signup, no watermarks, and no server uploads—keeping proprietary client templates and internal application markup private on your device.</p>',
                'icon' => null,
                'meta_title' => 'Bootstrap to Tailwind Converter Online Free | AabiTech',
                'meta_description' => 'Convert Bootstrap 4 & 5 HTML classes to Tailwind CSS v3 & v4 online free. Instant browser converter with React className toggle, live preview & diagnostics.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => true,
                'is_popular' => true,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_bootstrap_to_tailwind_converter' => [
                'heading' => 'What Is a Bootstrap to Tailwind CSS Converter?',
                'content' => '<p>A <strong>Bootstrap to Tailwind CSS converter</strong> is a browser-based developer utility that translates component-oriented Bootstrap 4 and Bootstrap 5 classes inside HTML or JSX markup into utility-first Tailwind CSS classes. When refactoring a legacy stylesheet or migrating a multi-page web application to Tailwind CSS v3 or v4, manually looking up hundreds of spacing, flexbox, grid, and typography equivalents takes hours of repetitive work.</p>
<p>This free online migration tool automates the mechanical class translation while giving you a transparent <strong>Conversion Diagnostics</strong> report. It maps layout containers, 12-column responsive grids (<code>row</code>, <code>col-md-6</code>), logical and physical spacing scales (<code>m-*</code>, <code>p-*</code>, <code>ms-*</code>, <code>pe-*</code>), flexbox alignment, typography (<code>fs-1</code>&ndash;<code>fs-6</code>, <code>fw-bold</code>), and common UI primitives (<code>btn</code>, <code>badge</code>, <code>card</code>, <code>alert</code>, <code>form-control</code>) directly in your browser.</p>',
                'sort_order' => 10,
            ],

            'how_to_convert_bootstrap_to_tailwind' => [
                'heading' => 'How to Convert Bootstrap HTML to Tailwind CSS Online',
                'content' => '<ol>
<li><strong>Paste your Bootstrap HTML or load a component preset:</strong> Copy your Bootstrap 4 or Bootstrap 5 markup into the left input editor, or click one of the six preset pills (<em>Responsive Grid</em>, <em>Pricing Card</em>, <em>Flexbox Navbar</em>, <em>Alert Banner</em>, <em>Login Form</em>, or <em>Data Table</em>). Need to clean up minified code first? Click <strong>Format HTML</strong> or use our standalone <a href="/tools/html-beautifier">HTML Beautifier</a>.</li>
<li><strong>Select your Bootstrap source and Tailwind target versions:</strong> Choose <strong>Bootstrap 4</strong> (for physical <code>ml-*</code> / <code>mr-*</code> directional classes) or <strong>Bootstrap 5</strong> (for logical <code>ms-*</code> / <code>me-*</code> utilities and <code>g-*</code> gutters), then select <strong>Tailwind CSS 3</strong> or <strong>Tailwind CSS 4</strong>.</li>
<li><strong>Toggle React / JSX (<code>className</code>) mode if needed:</strong> Migrating a React, Next.js, or Astro component? Switch on <strong>React / JSX mode</strong> to output <code>className</code> and <code>htmlFor</code> attributes automatically.</li>
<li><strong>Audit the Conversion Diagnostics panel:</strong> Filter detected classes by <em>Exact</em>, <em>Approximate</em>, or <em>Unsupported</em> to verify how grid gutters, responsive breakpoints, and component classes were handled.</li>
<li><strong>Preview across viewports and export:</strong> Open the <strong>Live Responsive Preview</strong> tab to inspect your layout at Mobile (<code>375px</code>), Tablet (<code>768px</code>), and Desktop widths, then click <strong>Copy output</strong> or <strong>Download .html / .jsx</strong>.</li>
</ol>',
                'sort_order' => 20,
            ],

            'bootstrap_spacing_to_tailwind_spacing' => [
                'heading' => 'Bootstrap Spacing Scale vs. Tailwind CSS Spacing Scale (0–5 Reference Table)',
                'content' => '<p>One of the most common pitfalls when migrating from Bootstrap to Tailwind CSS is assuming that class numbers match 1:1. Bootstrap uses a <code>0&ndash;5</code> spacing scale derived from a <code>1rem</code> (<code>16px</code>) base spacer variable, whereas Tailwind CSS uses a linear numeric scale where <code>1</code> unit equals <code>0.25rem</code> (<code>4px</code>).</p>
<p>For example, Bootstrap’s <code>mb-3</code> sets a bottom margin of <code>1rem</code> (<code>16px</code>), which converts to <code>mb-4</code> in Tailwind CSS—not <code>mb-3</code> (<code>12px</code>). Use the reference table below to verify margin (<code>m-*</code>), padding (<code>p-*</code>), and gap (<code>g-*</code> / <code>gap-*</code>) conversions:</p>
<div class="overflow-x-auto my-4">
<table>
<thead>
<tr>
<th>Bootstrap 4 / 5 Class</th>
<th>Multiplier (<code>$spacer</code>)</th>
<th>Computed Size (rem / px)</th>
<th>Tailwind CSS v3 / v4 Equivalent</th>
<th>Mapping Confidence</th>
</tr>
</thead>
<tbody>
<tr><td><code>m-0</code> / <code>p-0</code></td><td><code>0</code></td><td><code>0rem</code> (<code>0px</code>)</td><td><code>m-0</code> / <code>p-0</code></td><td>Exact</td></tr>
<tr><td><code>m-1</code> / <code>p-1</code></td><td><code>0.25x</code></td><td><code>0.25rem</code> (<code>4px</code>)</td><td><code>m-1</code> / <code>p-1</code></td><td>Exact</td></tr>
<tr><td><code>m-2</code> / <code>p-2</code></td><td><code>0.5x</code></td><td><code>0.5rem</code> (<code>8px</code>)</td><td><code>m-2</code> / <code>p-2</code></td><td>Exact</td></tr>
<tr><td><code>m-3</code> / <code>p-3</code></td><td><code>1.0x</code></td><td><code>1.0rem</code> (<code>16px</code>)</td><td><code>m-4</code> / <code>p-4</code></td><td>Exact</td></tr>
<tr><td><code>m-4</code> / <code>p-4</code></td><td><code>1.5x</code></td><td><code>1.5rem</code> (<code>24px</code>)</td><td><code>m-6</code> / <code>p-6</code></td><td>Exact</td></tr>
<tr><td><code>m-5</code> / <code>p-5</code></td><td><code>3.0x</code></td><td><code>3.0rem</code> (<code>48px</code>)</td><td><code>m-12</code> / <code>p-12</code></td><td>Exact</td></tr>
<tr><td><code>ms-3</code> / <code>me-3</code> (BS5)</td><td><code>1.0x</code></td><td><code>1.0rem</code> (<code>16px</code>)</td><td><code>ms-4</code> / <code>me-4</code></td><td>Exact</td></tr>
<tr><td><code>ml-3</code> / <code>mr-3</code> (BS4)</td><td><code>1.0x</code></td><td><code>1.0rem</code> (<code>16px</code>)</td><td><code>ml-4</code> / <code>mr-4</code></td><td>Exact</td></tr>
<tr><td><code>g-3</code> / <code>gx-3</code> / <code>gy-3</code></td><td><code>1.0x</code></td><td><code>1.0rem</code> (<code>16px</code>)</td><td><code>gap-4</code> / <code>gap-x-4</code> / <code>gap-y-4</code></td><td>Approximate</td></tr>
</tbody>
</table>
</div>',
                'sort_order' => 30,
            ],

            'bootstrap_grid_to_tailwind' => [
                'heading' => 'Converting Bootstrap Grid Rows, Columns & Breakpoints to Tailwind CSS',
                'content' => '<p>Bootstrap layouts rely on a 12-column flexbox grid structured around <code>.container</code>, <code>.row</code>, and fractional column classes such as <code>.col-12</code>, <code>.col-md-6</code>, and <code>.col-lg-4</code>. When translating these into Tailwind CSS utilities, the converter maps:</p>
<ul>
<li><strong><code>.container</code></strong> &rarr; <code>mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl</code></li>
<li><strong><code>.row</code></strong> &rarr; <code>flex flex-wrap -mx-3</code> (preserving negative horizontal margins for column gutters)</li>
<li><strong><code>.col-md-6</code></strong> &rarr; <code>md:w-1/2 md:flex-none px-3</code> (translating 6/12 columns into a 50% fractional width with horizontal gutter padding)</li>
</ul>
<h3>Bootstrap 5 vs. Tailwind CSS Responsive Breakpoints Comparison</h3>
<p>Both frameworks use mobile-first <code>min-width</code> media queries, and their prefix names match from <code>sm</code> through <code>xl</code> (with Bootstrap 5’s <code>xxl</code> mapping to Tailwind’s <code>2xl</code>). However, their default pixel thresholds differ slightly at the small, large, and extra-large breakpoints:</p>
<div class="overflow-x-auto my-4">
<table>
<thead>
<tr>
<th>Breakpoint Tier</th>
<th>Bootstrap 5 Prefix &amp; Min-Width</th>
<th>Tailwind CSS Prefix &amp; Min-Width</th>
<th>Bootstrap <code>.container</code> Max-Width</th>
<th>Converted Tailwind Utility</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Default (Mobile)</strong></td><td>None (<code>&lt;576px</code>)</td><td>None (<code>&lt;640px</code>)</td><td><code>100%</code></td><td><code>w-full px-4 mx-auto</code></td></tr>
<tr><td><strong>Small</strong></td><td><code>sm</code> (<code>&ge;576px</code>)</td><td><code>sm:</code> (<code>&ge;640px</code>)</td><td><code>540px</code></td><td><code>sm:max-w-xl</code> (<code>576px</code>)</td></tr>
<tr><td><strong>Medium</strong></td><td><code>md</code> (<code>&ge;768px</code>)</td><td><code>md:</code> (<code>&ge;768px</code>)</td><td><code>720px</code></td><td><code>md:max-w-3xl</code> (<code>768px</code>)</td></tr>
<tr><td><strong>Large</strong></td><td><code>lg</code> (<code>&ge;992px</code>)</td><td><code>lg:</code> (<code>&ge;1024px</code>)</td><td><code>960px</code></td><td><code>lg:max-w-5xl</code> (<code>1024px</code>)</td></tr>
<tr><td><strong>Extra Large</strong></td><td><code>xl</code> (<code>&ge;1200px</code>)</td><td><code>xl:</code> (<code>&ge;1280px</code>)</td><td><code>1140px</code></td><td><code>xl:max-w-7xl</code> (<code>1280px</code>)</td></tr>
<tr><td><strong>2X Large</strong></td><td><code>xxl</code> (<code>&ge;1400px</code>)</td><td><code>2xl:</code> (<code>&ge;1536px</code>)</td><td><code>1320px</code></td><td><code>2xl:max-w-screen-2xl</code></td></tr>
</tbody>
</table>
</div>
<p>If you are refactoring a component from scratch rather than preserving legacy markup structure, consider replacing <code>.row</code> and <code>.col-*</code> wrappers with native Tailwind CSS Grid utilities such as <code>grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6</code>.</p>',
                'sort_order' => 40,
            ],

            'bootstrap_4_vs_bootstrap_5_migration' => [
                'heading' => 'Bootstrap 4 vs. Bootstrap 5 to Tailwind CSS v3 & v4 Migration',
                'content' => '<p>Migrating legacy stylesheets requires accounting for version differences in both your source Bootstrap markup and your target Tailwind CSS setup:</p>
<ul>
<li><strong>Bootstrap 4 vs. Bootstrap 5 Source Markup:</strong> Bootstrap 5 replaced physical horizontal direction classes (<code>ml-*</code>, <code>mr-*</code>, <code>pl-*</code>, <code>pr-*</code>, <code>text-left</code>, <code>text-right</code>, <code>float-left</code>, <code>float-right</code>, <code>border-left</code>, <code>rounded-right</code>) with RTL-ready logical properties (<code>ms-*</code>, <code>me-*</code>, <code>ps-*</code>, <code>pe-*</code>, <code>text-start</code>, <code>text-end</code>, <code>float-start</code>, <code>float-end</code>, <code>border-start</code>, <code>rounded-end</code>). Bootstrap 5 also added the <code>xxl</code> (<code>1400px</code>) breakpoint and <code>g-*</code> grid gutter utilities. Selecting the matching source version in our converter ensures both physical and logical classes are mapped accurately.</li>
<li><strong>Tailwind CSS v3 vs. Tailwind CSS v4 Target Output:</strong> Tailwind CSS v4 introduces a CSS-first configuration engine powered by Lightning CSS (using <code>@import "tailwindcss";</code> and <code>@theme</code> blocks instead of <code>tailwind.config.js</code>) and updates gradient utilities such as <code>bg-gradient-to-b</code> to <code>bg-linear-to-b</code>. Selecting <strong>Tailwind CSS 4</strong> in the target dropdown adapts gradient utilities and breakpoint diagnostics for v4 projects. Need custom multi-stop gradients for your Tailwind theme? Generate them visually with our <a href="/tools/css-gradient-generator">CSS Gradient Generator</a>.</li>
</ul>
<h3>Typography &amp; Font Size Scale Equivalents (<code>h1</code>&ndash;<code>h6</code> and <code>fs-1</code>&ndash;<code>fs-6</code>)</h3>
<p>Because Tailwind’s Preflight reset removes default heading sizes and margins, Bootstrap’s <code>.h1</code>&ndash;<code>.h6</code>, <code>.fs-1</code>&ndash;<code>.fs-6</code>, and <code>.display-1</code>&ndash;<code>.display-6</code> classes are mapped to composite Tailwind font-size, font-weight, and line-height utilities:</p>
<div class="overflow-x-auto my-4">
<table>
<thead>
<tr>
<th>Bootstrap Typography Class</th>
<th>Default Bootstrap Size</th>
<th>Tailwind CSS Equivalent Output</th>
</tr>
</thead>
<tbody>
<tr><td><code>fs-1</code> / <code>h1</code></td><td><code>2.5rem</code> (<code>40px</code>)</td><td><code>text-4xl font-semibold leading-tight</code></td></tr>
<tr><td><code>fs-2</code> / <code>h2</code></td><td><code>2.0rem</code> (<code>32px</code>)</td><td><code>text-3xl font-semibold leading-tight</code></td></tr>
<tr><td><code>fs-3</code> / <code>h3</code></td><td><code>1.75rem</code> (<code>28px</code>)</td><td><code>text-2xl font-semibold leading-snug</code></td></tr>
<tr><td><code>fs-4</code> / <code>h4</code></td><td><code>1.5rem</code> (<code>24px</code>)</td><td><code>text-xl font-semibold leading-snug</code></td></tr>
<tr><td><code>fs-5</code> / <code>h5</code></td><td><code>1.25rem</code> (<code>20px</code>)</td><td><code>text-lg font-medium leading-normal</code></td></tr>
<tr><td><code>fs-6</code> / <code>h6</code></td><td><code>1.0rem</code> (<code>16px</code>)</td><td><code>text-base font-medium leading-normal</code></td></tr>
</tbody>
</table>
</div>',
                'sort_order' => 50,
            ],

            'unsupported_bootstrap_classes' => [
                'heading' => 'Handling Bootstrap Component Classes & React / Laravel Migrations',
                'content' => '<p>Bootstrap is a component framework, whereas Tailwind CSS is a utility-first toolkit. To speed up your workflow, AabiTech’s converter translates common structural UI classes—including <code>.btn</code>, <code>.btn-primary</code>, <code>.badge</code>, <code>.card</code>, <code>.card-body</code>, <code>.alert</code>, <code>.form-control</code>, and <code>.table</code>—into clean composite Tailwind utilities and marks them as <strong>Approximate</strong> so you can fine-tune their colors and radii.</p>
<p>Interactive JavaScript-driven Bootstrap components (such as <code>.modal</code>, <code>.dropdown-menu</code>, <code>.accordion</code>, <code>.offcanvas</code>, and <code>.carousel</code>) rely on Popper.js and <code>data-bs-toggle</code> attributes that cannot be replaced by CSS classes alone. When detected, the converter preserves those class names and flags them under <strong>Need manual review</strong> so your DOM hooks never break silently.</p>
<ul>
<li><strong>For React, Next.js &amp; Astro Projects:</strong> Enable the <strong>React / JSX (<code>className</code>)</strong> toggle in the converter header to export JSX-compatible markup, then pair your converted layout with headless primitives like Headless UI, Radix UI, or shadcn/ui.</li>
<li><strong>For Laravel Blade &amp; Full-Stack PHP Projects:</strong> Extract repeated button, card, and input utility strings into reusable Blade components (<code>&lt;x-button&gt;</code>, <code>&lt;x-card&gt;</code>) or Tailwind component libraries like Flowbite and daisyUI. If you are modernizing a legacy Laravel application alongside your frontend upgrade, check out our <a href="/tools/sql-to-laravel-migration-converter">SQL to Laravel Migration Converter</a> and <a href="/tools/laravel-env-validator-diff-checker">Laravel .env Validator &amp; Diff Checker</a>.</li>
</ul>',
                'sort_order' => 60,
            ],

            'browser_local_conversion_privacy' => [
                'heading' => '100% Client-Side Browser Conversion & Code Privacy',
                'content' => '<p>AabiTech’s Bootstrap to Tailwind converter parses your DOM nodes and maps CSS classes <strong>entirely inside your web browser</strong> using client-side JavaScript. Your pasted HTML templates, React components, and proprietary client layouts are never uploaded to an AabiTech conversion server.</p>
<p>The live responsive preview runs inside a sandboxed <code>&lt;iframe&gt;</code> that strips executable <code>&lt;script&gt;</code> tags and inline event handlers before rendering with the Tailwind CSS CDN. Always review converted markup and test responsive behavior against your production build pipeline before deploying.</p>',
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
                'question' => 'How do I convert Bootstrap to Tailwind CSS online for free?',
                'answer' => 'Paste your Bootstrap 4 or Bootstrap 5 HTML into AabiTech’s converter, select your source Bootstrap version and target Tailwind CSS version (v3 or v4), optionally enable React JSX (className) mode, and copy or download the converted Tailwind markup. The tool is completely free, requires no signup, and processes your code locally in your browser.',
            ],
            [
                'question' => 'How does the Bootstrap 1 to 5 spacing scale convert to Tailwind CSS?',
                'answer' => 'Bootstrap’s 0–5 spacing scale is based on a 1rem (16px) root unit, while Tailwind CSS uses a numeric scale where 1 unit equals 0.25rem (4px). Under default settings: Bootstrap 0 maps to Tailwind 0 (0px), Bootstrap 1 (0.25rem) maps to Tailwind 1, Bootstrap 2 (0.5rem) maps to Tailwind 2, Bootstrap 3 (1rem) maps to Tailwind 4, Bootstrap 4 (1.5rem) maps to Tailwind 6, and Bootstrap 5 (3rem) maps to Tailwind 12.',
            ],
            [
                'question' => 'Can I convert Bootstrap HTML class attributes to React JSX className?',
                'answer' => 'Yes. Click the React / JSX mode toggle in the top toolbar to switch the output from standard HTML (class and for attributes) to JSX-compatible syntax (className and htmlFor attributes), ready to paste into React, Next.js, or Astro components.',
            ],
            [
                'question' => 'Does this Bootstrap to Tailwind converter support Bootstrap 4 and Bootstrap 5?',
                'answer' => 'Yes. Selecting Bootstrap 4 maps legacy physical direction classes (such as ml-*, mr-*, pl-*, pr-*, text-left, and float-right), while selecting Bootstrap 5 maps modern logical properties (ms-*, me-*, ps-*, pe-*, text-start, and float-end), g-* grid gutters, and the xxl (1400px) breakpoint.',
            ],
            [
                'question' => 'Does the converter support both Tailwind CSS v3 and Tailwind CSS v4?',
                'answer' => 'Yes. You can switch between Tailwind CSS 3 and Tailwind CSS 4 in the target dropdown. Selecting Tailwind CSS 4 adapts gradient utilities (such as bg-linear-to-b) and provides Tailwind v4 @theme diagnostic guidance.',
            ],
            [
                'question' => 'Can the converter migrate Bootstrap grid containers, rows, and columns?',
                'answer' => 'Yes. The converter translates .container into responsive max-width and auto-margin utilities, .row into flex flex-wrap -mx-3, and 12-column classes like .col-md-6 into fractional widths (md:w-1/2 md:flex-none px-3). Because Bootstrap gutters and breakpoint thresholds differ slightly from Tailwind defaults, grid mappings are marked as Approximate in the diagnostics panel so you can verify your layout in the live preview.',
            ],
            [
                'question' => 'How are Bootstrap component classes like btn, card, badge, and modal handled?',
                'answer' => 'Common UI classes such as btn, btn-primary, badge, card, card-body, alert, form-control, and table are automatically translated into composite Tailwind CSS utility approximations. Interactive JavaScript-dependent components (like modal, dropdown, accordion, and navbar-collapse) are preserved and flagged under Need manual review so you can replace them with Headless UI, Flowbite, or daisyUI.',
            ],
            [
                'question' => 'Can I use Bootstrap and Tailwind CSS together in the same project during migration?',
                'answer' => 'You can during an incremental migration, but running Bootstrap’s Reboot and Tailwind’s Preflight CSS resets simultaneously often causes base typography and border conflicts. If both frameworks must coexist temporarily, disable Tailwind Preflight or configure a custom class prefix until you can remove the Bootstrap stylesheet completely.',
            ],
            [
                'question' => 'Does the converter preserve IDs, ARIA attributes, and data attributes?',
                'answer' => 'Yes. The DOM parser preserves your HTML structure along with id, role, aria-*, data-*, href, and style attributes while deduplicating converted utility classes. Only executable elements (such as script, iframe, object, and embed) are stripped inside the sandboxed live preview for security.',
            ],
            [
                'question' => 'Is my HTML code uploaded to a server during conversion?',
                'answer' => 'No. All HTML parsing and Bootstrap-to-Tailwind class mapping happen 100% locally in your browser using JavaScript. Your source code is never sent to an AabiTech conversion endpoint.',
            ],
        ];

        // Remove outdated FAQ entries not in the updated list so duplicates do not accumulate
        ToolFaq::where('tool_id', $tool->id)
            ->whereNotIn('question', array_column($faqs, 'question'))
            ->delete();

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