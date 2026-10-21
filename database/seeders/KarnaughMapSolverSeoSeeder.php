<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class KarnaughMapSolverSeoSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'student-tools')->first()
            ?? Category::where('slug', 'calculators')->first();

        if (! $category) {
            throw new RuntimeException('Neither Student Tools nor Calculators category was found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'karnaugh-map-solver'],
            [
                'category_id' => $category->id,
                'name' => 'Karnaugh Map (K-Map) Solver & Boolean Logic Simplifier',
                'short_description' => 'Simplify 2, 3, 4, and 5-variable Karnaugh maps online. Find minimal SOP and POS Boolean expressions, visualize Gray-coded wrap-around groups, inspect Quine–McCluskey prime implicant tables, detect static hazards, and export Verilog, VHDL, Python, or LaTeX.',
                'description' => <<<'HTML'
<p>The <strong>Karnaugh Map (K-Map) Solver &amp; Boolean Logic Simplifier</strong> is an interactive digital logic workspace for students, educators, and hardware engineers. Build and simplify 2-variable, 3-variable, 4-variable, and 5-variable Karnaugh maps using direct cell painting, minterm and maxterm index lists, interactive truth tables, or algebraic Boolean expressions.</p>

<p>Switch between <strong>Sum of Products (SOP)</strong> and <strong>Product of Sums (POS)</strong> modes with full support for <strong>Don't-Care (<code>X</code>)</strong> conditions. The solver highlights color-coded prime implicant loops—including top-to-bottom, left-to-right, four-corner torus wraps, and 5-variable dual-plane 3D adjacencies—and explains exactly which variables are eliminated in every group.</p>

<p>Beyond final answers, the studio includes a step-by-step <strong>Quine–McCluskey</strong> tabulation walkthrough, a prime implicant coverage chart distinguishing essential from non-essential groups, a static timing hazard detector with consensus term recommendations, a two-level gate network summary, and ready-to-copy code exports in <strong>Verilog</strong>, <strong>VHDL</strong>, <strong>Python</strong>, and <strong>LaTeX</strong>.</p>
HTML,
                'icon' => null,
                'meta_title' => 'Karnaugh Map Solver (2–5 Variables, SOP & POS) | AabiTech',
                'meta_description' => 'Solve 2, 3, 4, and 5-variable Karnaugh Maps (K-Map) online with AabiTech. Get simplified SOP & POS expressions, visual groupings, and Quine-McCluskey steps.',
                'og_image' => null,
                'sort_order' => 36,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_karnaugh_map_solver' => [
                'heading' => 'What Is a Karnaugh Map (K-Map) Solver?',
                'content' => <<<'HTML'
<p>A <strong>Karnaugh map (K-Map) solver</strong> is a digital logic simplification tool used to reduce complex Boolean algebra expressions and truth tables into minimal two-level logic forms. Introduced by Maurice Karnaugh in 1953 as a refinement of Edward Veitch's chart, a Karnaugh map arranges truth-table combinations in a two-dimensional grid where adjacent cells differ by only a single bit.</p>

<p>In digital electronics, computer architecture, and discrete mathematics courses, minimizing a Boolean function reduces the number of logic gates and gate inputs (literals) required to build a combinational circuit. Fewer gates generally mean lower propagation delay, smaller silicon area, and simpler breadboard or FPGA wiring.</p>

<p>This online K-Map studio combines visual loop grouping with an exact <strong>Quine–McCluskey</strong> and minimum-cost cover engine. Instead of showing only a final equation, it illustrates how each prime implicant group is formed on the Gray-coded grid, which input variables change state inside the loop, and why those variables cancel out algebraically.</p>
HTML,
                'sort_order' => 10,
                'status' => true,
            ],

            'how_kmap_minimization_works' => [
                'heading' => 'How Gray Code Adjacency and Loop Grouping Simplify Boolean Logic',
                'content' => <<<'HTML'
<p>Karnaugh maps rely on the algebraic identity <code>AB + AB' = A(B + B') = A(1) = A</code>. Whenever two minterms share every variable except one—which appears uncomplemented in one cell and complemented in the other—that changing variable can be eliminated.</p>

<p>To make single-bit differences visually adjacent, K-Map row and column headers are ordered in <strong>Gray code</strong> (<code>00</code>, <code>01</code>, <code>11</code>, <code>10</code>) rather than standard binary order (<code>00</code>, <code>01</code>, <code>10</code>, <code>11</code>). Because of this ordering, any two cells that share a horizontal or vertical edge—including cells on opposite outer edges that wrap around like a torus—differ by exactly one variable:</p>

<ul>
<li><strong>Singleton (1 cell):</strong> Covers <code>2<sup>0</sup> = 1</code> cell. Eliminates 0 variables and retains all <code>n</code> literals.</li>
<li><strong>Pair (2 cells):</strong> Covers <code>2<sup>1</sup> = 2</code> adjacent cells. Eliminates 1 variable that changes between <code>0</code> and <code>1</code>.</li>
<li><strong>Quad (4 cells):</strong> Covers <code>2<sup>2</sup> = 4</code> adjacent cells in a <code>1×4</code>, <code>4×1</code>, or <code>2×2</code> rectangle (including the four outer corners of a 4-variable map). Eliminates 2 variables.</li>
<li><strong>Octet (8 cells):</strong> Covers <code>2<sup>3</sup> = 8</code> adjacent cells. Eliminates 3 variables.</li>
<li><strong>Hexadecad (16 cells):</strong> Covers <code>2<sup>4</sup> = 16</code> cells, eliminating 4 variables (reducing a 4-variable map to a constant <code>1</code> in SOP or <code>0</code> in POS).</li>
</ul>

<p>When you click or hover over any prime implicant badge in the studio, the corresponding cells on the K-Map and rows in the truth table highlight together, showing outer loop borders and wrap-around edges clearly.</p>
HTML,
                'sort_order' => 20,
                'status' => true,
            ],

            'sop_vs_pos_and_dont_cares' => [
                'heading' => 'Sum of Products (SOP), Product of Sums (POS), and Don\'t-Care (X) Conditions',
                'content' => <<<'HTML'
<p>Combinational logic circuits are commonly expressed in one of two canonical or minimal two-level forms, both of which are computed simultaneously by this solver:</p>

<ul>
<li><strong>Sum of Products (SOP / Minterm Mode):</strong> Targets truth-table rows where the output is <code>1</code> (minterms, denoted <code>&Sigma;m</code>). Each group forms an <strong>AND</strong> product term where a <code>1</code> bit represents an uncomplemented variable (<code>A</code>) and a <code>0</code> bit represents a complemented variable (<code>A'</code>). All product terms are combined with an <strong>OR</strong> gate (AND-OR or two-level NAND-NAND logic).</li>
<li><strong>Product of Sums (POS / Maxterm Mode):</strong> Targets truth-table rows where the output is <code>0</code> (maxterms, denoted <code>&Pi;M</code>). Each group of <code>0</code>s forms an <strong>OR</strong> sum clause where a <code>0</code> bit represents an uncomplemented variable (<code>A</code>) and a <code>1</code> bit represents a complemented variable (<code>A'</code>). All sum clauses are multiplied with an <strong>AND</strong> gate (OR-AND or two-level NOR-NOR logic).</li>
</ul>

<p>In many real-world digital systems—such as a <strong>BCD to 7-segment display decoder</strong> where binary inputs <code>1010</code> through <code>1111</code> (decimal 10–15) never occur in valid Binary-Coded Decimal—certain input combinations are <strong>Don't-Care conditions (<code>X</code>)</strong>. The solver automatically treats each <code>X</code> cell as <code>1</code> (in SOP) or <code>0</code> (in POS) only when doing so enlarges a prime implicant loop and reduces literals; otherwise, it leaves the Don't-Care cell uncovered so no extra gates are added.</p>
HTML,
                'sort_order' => 30,
                'status' => true,
            ],

            'two_to_five_variable_kmaps' => [
                'heading' => 'Working with 2, 3, 4, and 5-Variable Karnaugh Maps',
                'content' => <<<'HTML'
<p>You can switch the variable count between 2 and 5 variables at any time and customize variable identifiers (for example, <code>A, B, C, D</code> or <code>W, X, Y, Z</code> or sensor names like <code>S1, S2, S3</code>):</p>

<ul>
<li><strong>2-Variable K-Map (2×2 Grid, 4 Cells):</strong> Rows represent variable <code>A</code> (<code>0, 1</code>) and columns represent variable <code>B</code> (<code>0, 1</code>), covering minterms <code>m0</code> through <code>m3</code>.</li>
<li><strong>3-Variable K-Map (2×4 Grid, 8 Cells):</strong> Rows represent <code>A</code> (<code>0, 1</code>) and columns represent Gray-coded <code>BC</code> (<code>00, 01, 11, 10</code>), covering minterms <code>m0</code> through <code>m7</code>. Left and right edges wrap around (for example, <code>m0</code> is adjacent to <code>m2</code>, and <code>m4</code> is adjacent to <code>m6</code>).</li>
<li><strong>4-Variable K-Map (4×4 Grid, 16 Cells):</strong> Rows represent Gray-coded <code>AB</code> (<code>00, 01, 11, 10</code>) and columns represent Gray-coded <code>CD</code> (<code>00, 01, 11, 10</code>), covering <code>m0</code> through <code>m15</code>. Top and bottom edges wrap, left and right edges wrap, and all four corners (<code>m0, m2, m8, m10</code>) form a valid 4-cell Quad.</li>
<li><strong>5-Variable K-Map (Dual 4×4 Overlay Planes, 32 Cells):</strong> Rendered as two side-by-side 4×4 planes: Plane <code>A = 0</code> (<code>m0–m15</code>) and Plane <code>A = 1</code> (<code>m16–m31</code>). Cells in identical row and column positions across the two planes (such as <code>m0</code> and <code>m16</code>, or <code>m15</code> and <code>m31</code>) are adjacent in the 5th dimension and can combine into 3D groups that eliminate variable <code>A</code>.</li>
</ul>
HTML,
                'sort_order' => 40,
                'status' => true,
            ],

            'quine_mccluskey_and_prime_implicants' => [
                'heading' => 'Step-by-Step Quine–McCluskey Tabulation and Essential Prime Implicants',
                'content' => <<<'HTML'
<p>While visual K-Map inspection works well on paper for 3 or 4 variables, it is easy to miss wrap-around groups or choose a non-minimal cover when several overlapping loops exist. Under the hood, this tool runs a complete <strong>Quine–McCluskey (tabular minimization) algorithm</strong> paired with an exact branch-and-bound minimum-literal cover solver.</p>

<p>Open the <strong>Prime Implicant Chart</strong> tab to inspect the tabular stages:</p>

<ul>
<li><strong><code>k</code>-Cube Combination Stages:</strong> Shows how individual binary minterms (0-cubes) are grouped by the number of <code>1</code> bits and iteratively combined into 1-cubes (pairs), 2-cubes (quads), 3-cubes (octets), and higher-order implicants by replacing single-bit differences with a dash (<code>-</code>).</li>
<li><strong>Essential Prime Implicants (EPIs):</strong> A prime implicant is marked <em>Essential</em> if it covers at least one required minterm (or maxterm) that no other prime implicant covers. Essential prime implicants must be included in every minimal solution.</li>
<li><strong>Minimum-Cost Cover Selection:</strong> When cyclic or overlapping non-essential prime implicants remain after EPIs are selected, the solver evaluates candidate covers to minimize the total number of product/sum terms first and the total literal count second.</li>
</ul>
HTML,
                'sort_order' => 50,
                'status' => true,
            ],

            'static_hazards_and_consensus_terms' => [
                'heading' => 'Detecting Static Timing Hazards and Consensus Terms in Digital Circuits',
                'content' => <<<'HTML'
<p>A <strong>minimal</strong> Boolean expression is not always <strong>glitch-free</strong> in physical hardware. Because physical NOT, AND, and OR gates have non-zero propagation delays, when an input variable changes state (for example, transitioning between two adjacent minterms <code>m<sub>i</sub></code> and <code>m<sub>j</sub></code> that differ by 1 bit), one product term may turn OFF slightly before another product term turns ON.</p>

<p>If those two adjacent active cells are covered by <em>separate, non-overlapping</em> prime implicant loops rather than a single shared loop, the circuit can experience a momentary false output pulse known as a <strong>static-1 hazard</strong> (in SOP) or <strong>static-0 hazard</strong> (in POS).</p>

<p>The <strong>Static Hazards &amp; Gates</strong> tab automatically scans all adjacent target pairs (Hamming distance 1) across the K-Map. If any adjacent pair lacks a shared selected loop, the tool flags the transition and identifies the redundant <strong>consensus prime implicant</strong> you can add to bridge the two loops and eliminate the timing glitch.</p>
HTML,
                'sort_order' => 60,
                'status' => true,
            ],

            'truth_table_and_boolean_expression_input' => [
                'heading' => 'Syncing Truth Tables, Minterm Lists, and Boolean Algebraic Expressions',
                'content' => <<<'HTML'
<p>Homework problems, lab manuals, and hardware specifications describe logic functions in different ways. The studio keeps four input methods synchronized in real time so you can enter a problem in whichever format you have and immediately read the others:</p>

<ul>
<li><strong>Interactive K-Map Grid &amp; Paint Brush:</strong> Click cells directly to cycle through <code>0 &rarr; 1 &rarr; X</code>, or select a dedicated <code>Paint 1</code>, <code>Paint 0</code>, or <code>Paint X</code> brush for rapid entry. Each cell displays its decimal minterm index (<code>m0..m31</code>) and Gray-code binary coordinates.</li>
<li><strong>Minterm &amp; Don't-Care Lists:</strong> Enter comma-separated indices or ranges such as <code>0, 2, 5-7, 8, 10</code> and Don't-Care indices such as <code>10-15</code>.</li>
<li><strong>Boolean Expression Parser:</strong> Type an unminimized or canonical algebraic expression using apostrophe notation (<code>A'B + BC'</code>), boolean operator symbols (<code>!A &amp; B | C</code>, <code>~A * B</code>, <code>A ^ B</code>), word operators (<code>NOT A AND B OR C</code>), or parenthesized POS expressions (<code>(A + B)(C' + D)</code>) to populate the truth table and K-Map automatically.</li>
<li><strong>Synchronized Truth Table:</strong> Toggle output values (<code>0</code>, <code>1</code>, <code>X</code>) row by row in the binary truth table and see which prime implicants cover each minterm.</li>
</ul>
HTML,
                'sort_order' => 70,
                'status' => true,
            ],

            'hdl_and_latex_code_generation' => [
                'heading' => 'Exporting Minimal Logic to Verilog, VHDL, Python, LaTeX, and CSV',
                'content' => <<<'HTML'
<p>Once your K-Map is simplified, open the <strong>HDL / LaTeX Export</strong> tab to generate clean, copy-ready code for lab reports, simulation testbenches, or FPGA synthesis:</p>

<ul>
<li><strong>Verilog HDL:</strong> Generates a synthesizable <code>module kmap_logic</code> with continuous <code>assign F = ...;</code> dataflow syntax using your custom input wire names.</li>
<li><strong>VHDL:</strong> Generates a complete IEEE <code>STD_LOGIC_1164</code> entity and behavioral architecture assignment.</li>
<li><strong>Python Function:</strong> Generates a type-annotated Python function <code>evaluate_kmap(...)</code> for quick software verification or automated grading scripts.</li>
<li><strong>LaTeX Equation &amp; Array:</strong> Generates a LaTeX <code>equation</code> block alongside an <code>array</code> environment representing the Gray-coded K-Map grid for direct inclusion in academic papers and lab write-ups.</li>
<li><strong>Truth Table CSV Download:</strong> Exports the complete binary truth table with custom variable columns, minterm labels, and output states as a <code>.csv</code> file.</li>
</ul>
HTML,
                'sort_order' => 80,
                'status' => true,
            ],

            'browser_local_processing_and_workflow' => [
                'heading' => 'Solve K-Maps Locally in Your Browser for Lab Work and Exam Prep',
                'content' => <<<'HTML'
<p>All Boolean expression parsing, Quine–McCluskey prime implicant generation, hazard detection, and HDL code formatting execute locally in your browser using JavaScript. Your truth tables, expressions, and homework presets are processed immediately without round-trips to an external solver server.</p>

<p>If you are learning digital logic design for the first time, use the built-in <strong>Exam &amp; Lab Presets</strong> bar at the top of the workspace to load classic examples—including the <em>4-Corners Wrap Quad</em>, <em>BCD 7-Segment Decoder (Segment a)</em> with Don't Cares, <em>3-Bit Majority Voter</em>, <em>Consensus &amp; Static Hazard Demo</em>, <em>POS Maxterm Grouping</em>, and the <em>5-Variable Dual Plane</em> map.</p>

<p>For additional student and developer utilities on AabiTech, explore our <a href="/tools/cgpa-to-percentage-converter">CGPA to Percentage Converter</a> for academic grading scales, <a href="/tools/json-formatter">JSON Formatter</a> for inspecting structured data, or <a href="/tools/regex-tester">Regex Tester</a> for validating pattern expressions.</p>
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
                'question' => 'What is a Karnaugh map (K-Map) used for?',
                'answer' => 'A Karnaugh map (K-Map) is a graphical method used in digital logic design and Boolean algebra to simplify truth tables and Boolean expressions into minimal Sum of Products (SOP) or Product of Sums (POS) forms without requiring manual algebraic theorems.',
                'sort_order' => 10,
            ],
            [
                'question' => 'Why are Karnaugh map rows and columns numbered 00, 01, 11, 10 instead of 00, 01, 10, 11?',
                'answer' => 'Karnaugh maps use Gray code ordering (00, 01, 11, 10) so that any two physically adjacent cells—horizontally, vertically, or wrapped around opposite edges—differ by only one bit. That single-bit difference is what allows the changing variable to be eliminated when adjacent cells are grouped together.',
                'sort_order' => 20,
            ],
            [
                'question' => 'What group sizes are allowed in a Karnaugh map?',
                'answer' => 'Valid K-Map groups must be rectangular (in Gray-code space, including wrap-around edges) and contain a power-of-two number of cells: 1 (Singleton), 2 (Pair), 4 (Quad), 8 (Octet), 16 (Hexadecad), or 32 cells. Groups of 3, 5, 6, or diagonal cells are not valid.',
                'sort_order' => 30,
            ],
            [
                'question' => 'How many variables does each K-Map group size eliminate?',
                'answer' => 'A group of 2^k adjacent cells eliminates exactly k variables and keeps n - k literals (where n is the total number of variables). A Pair (2 cells) eliminates 1 variable, a Quad (4 cells) eliminates 2 variables, an Octet (8 cells) eliminates 3 variables, and a 16-cell group eliminates 4 variables.',
                'sort_order' => 40,
            ],
            [
                'question' => 'What is the difference between SOP and POS in a Karnaugh map?',
                'answer' => 'Sum of Products (SOP) groups the 1s (minterms) on the K-Map to create AND product terms combined with OR (such as AB + C\'D). Product of Sums (POS) groups the 0s (maxterms) on the K-Map to create OR sum clauses combined with AND, such as (A + B)(C\' + D), where a 0 bit is uncomplemented and a 1 bit is complemented.',
                'sort_order' => 50,
            ],
            [
                'question' => 'How do Don\'t-Care (X) cells work in K-Map simplification?',
                'answer' => 'Don\'t-Care (X) conditions represent input combinations that never occur or whose output does not matter (such as binary codes 10–15 in a 4-bit BCD circuit). You may include an X cell in a group if it helps form a larger power-of-two loop, but you are never required to cover an X cell on its own.',
                'sort_order' => 60,
            ],
            [
                'question' => 'How does a 5-variable Karnaugh map work?',
                'answer' => 'A 5-variable K-Map (32 cells) is represented as two 4x4 planes side by side: one for A = 0 (minterms m0–m15) and one for A = 1 (minterms m16–m31). In addition to standard horizontal, vertical, and wrap-around adjacency within each plane, cells at the same row and column position in both planes (such as m0 and m16) are adjacent across the two planes.',
                'sort_order' => 70,
            ],
            [
                'question' => 'What is an Essential Prime Implicant (EPI)?',
                'answer' => 'A prime implicant is a maximally sized valid K-Map group that cannot be doubled inside a larger group. It becomes an Essential Prime Implicant (EPI) if it covers at least one required minterm (or maxterm) that no other prime implicant covers. Every minimal cover must include all essential prime implicants.',
                'sort_order' => 80,
            ],
            [
                'question' => 'What is a static hazard in a Karnaugh map and how do you fix it?',
                'answer' => 'A static hazard is a momentary output glitch that can occur when two adjacent active cells (differing by 1 bit) are covered by separate, non-overlapping K-Map groups. Adding a redundant consensus term that bridges the two adjacent cells eliminates the single-bit transition hazard.',
                'sort_order' => 90,
            ],
            [
                'question' => 'Can I enter a Boolean expression or export Verilog and VHDL code?',
                'answer' => 'Yes. You can type a Boolean expression (such as A\'B + CD or !A & B | C) to populate the K-Map and truth table automatically, and export the minimized expression as synthesizable Verilog, VHDL, Python, LaTeX, or a CSV truth table.',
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