<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class TerraformStateVisualizerSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::whereIn('slug', [
            'developer-tools',
            'devops-tools',
            'web-developer-tools',
            'code-converters',
            'utilities',
        ])->first() ?? Category::first();

        if (! $category) {
            throw new RuntimeException('Developer Tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'terraform-opentofu-state-visualizer'],
            [
                'category_id' => $category->id,
                'name' => 'Terraform & OpenTofu State Visualizer',
                'short_description' => 'Visualize Terraform (.tfstate) and OpenTofu state files online into interactive architecture diagrams, dependency graphs, Mermaid.js code, and Draw.io XML—100% client-side with automatic secret masking.',
                'description' => '<p>The Terraform &amp; OpenTofu State Visualizer converts raw <code>terraform.tfstate</code>, <code>tofu.tfstate</code>, and <code>terraform show -json</code> files into an interactive cloud architecture and dependency graph directly in your browser.</p><p>Inspect managed resources, data sources, nested modules, and upstream <code>depends_on</code> relationships across AWS, Azure, Google Cloud (GCP), Kubernetes, and Cloudflare without spinning up Docker containers or fighting unreadable Graphviz DOT files.</p><p>Engineered for strict DevOps security, this visualizer executes <strong>100% client-side</strong> in your browser memory. Your state file is never uploaded to any server, sensitive attributes (passwords, API tokens, private keys) are automatically redacted, and you can export sanitized state files, SVG diagrams, Mermaid.js flowcharts, or Draw.io XML architectures in one click.</p>',
                'icon' => null,
                'meta_title' => 'Terraform & OpenTofu State Visualizer Online (100% Client-Side) | AabiTech',
                'meta_description' => 'Free online Terraform and OpenTofu state visualizer. Convert .tfstate and show -json files into interactive dependency graphs, Mermaid.js, and Draw.io diagrams 100% offline in your browser.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => true,
                'is_popular' => true,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_terraform_opentofu_state_visualizer' => [
                'heading' => 'What Is a Terraform & OpenTofu State Visualizer?',
                'content' => '<p>A Terraform and OpenTofu state visualizer is an interactive Infrastructure-as-Code (IaC) inspection tool that parses your deployment state JSON and maps every provisioned cloud resource, module, and dependency into a clear topological architecture diagram.</p><p>When managing complex cloud environments across AWS, Microsoft Azure, Google Cloud Platform (GCP), or Kubernetes, raw <code>.tfstate</code> files quickly grow into thousands of lines of nested JSON. Reading these files manually to trace why a subnet, security group, or IAM role is blocking a teardown is slow and error-prone.</p><p>By rendering your state file visually, platform engineers, SREs, and DevOps teams can audit resource hierarchies, isolate blast radiuses before running <code>terraform apply</code> or <code>tofu destroy</code>, and generate up-to-date infrastructure documentation automatically.</p>',
                'sort_order' => 10,
                'status' => true,
            ],

            'how_to_visualize_tfstate_and_show_json' => [
                'heading' => 'How to Visualize Terraform and OpenTofu State Files Online',
                'content' => '<p>You can generate an interactive infrastructure diagram from either a raw state file or a CLI JSON export in four simple steps:</p><ol><li><strong>Export Your State JSON:</strong> Locate your local <code>terraform.tfstate</code> / <code>tofu.tfstate</code> file, pull remote state using <code>terraform state pull &gt; state.tfstate</code>, or export a clean representation using <code>terraform show -json &gt; state.json</code> (or <code>tofu show -json &gt; state.json</code>).</li><li><strong>Load Into the Client-Side Sandbox:</strong> Drag and drop your file into the visualizer workspace above, or paste the raw JSON payload directly. You can even turn off your Wi-Fi before dropping the file to verify zero network transmission.</li><li><strong>Filter &amp; Inspect Dependencies:</strong> Use the module selector, search bar, and data-source toggle to isolate specific microservices or VPC tiers. Click any resource node to inspect its live attributes and upstream <code>depends_on</code> edges.</li><li><strong>Export for Documentation or PRs:</strong> Export your visual graph as a scalable SVG image, copy the generated <strong>Mermaid.js</strong> markdown for GitHub Pull Requests, download a <strong>Draw.io (<code>.drawio</code>)</strong> XML file, or download a secret-scrubbed <code>.tfstate</code> file for safe team debugging.</li></ol>',
                'sort_order' => 20,
                'status' => true,
            ],

            'client_side_security_and_secret_masking' => [
                'heading' => '100% Client-Side Security & Automatic Secret Sanitization',
                'content' => '<p>In production DevOps workflows, a <code>.tfstate</code> file is one of the most sensitive artifacts in your organization. Even when you mark variables as <code>sensitive = true</code> in HCL, Terraform and OpenTofu store plaintext database master passwords, TLS private keys, OAuth client secrets, and cloud API tokens inside the state JSON.</p><p>Uploading a production state file to a server-based web application violates cloud security compliance (SOC2, ISO 27001, HIPAA). That is why this visualizer is built as a <strong>zero-backend, browser-only sandbox</strong>:</p><ul><li><strong>Zero Network Uploads:</strong> File parsing utilizes the native browser <code>FileReader</code> API and in-memory JavaScript execution. Your state payload never crosses the network or touches a server database.</li><li><strong>Offline Mode Verification:</strong> Once this page loads, you can disconnect from the internet completely and analyze your production state files in an air-gapped browser session.</li><li><strong>Auto-Redacted Attribute Inspector:</strong> Sensitive keys matching patterns such as <code>password</code>, <code>secret_key</code>, <code>private_key</code>, <code>access_token</code>, and <code>client_secret</code> are automatically blurred in the UI.</li><li><strong>One-Click State Sanitizer:</strong> Need to share a broken state file with a colleague or open a GitHub issue? Use the <em>Download Scrubbed .tfstate</em> feature to replace all sensitive string values with <code>REDACTED</code> placeholders while preserving the exact structural graph.</li></ul>',
                'sort_order' => 30,
                'status' => true,
            ],

            'opentofu_state_and_encryption_support' => [
                'heading' => 'First-Class OpenTofu Support & v1.7+ State Encryption Handling',
                'content' => '<p>As engineering organizations migrate to <strong>OpenTofu</strong> alongside HashiCorp Terraform, tooling compatibility is essential. This visualizer natively supports both Terraform state v4 schemas and OpenTofu state outputs.</p><p>One of OpenTofu\'s flagship security features (introduced in OpenTofu v1.7+) is native <strong>client-side state and plan encryption</strong> using AES-GCM and key providers such as PBKDF2, AWS KMS, GCP KMS, and OpenBao. If you drop an encrypted <code>tofu.tfstate</code> file directly into the tool, the parser automatically detects the <code>encryption</code> metadata block and guides you on exporting a decrypted JSON stream locally via <code>tofu show -json</code> so you can visualize your resources without exposing your encryption passphrase.</p>',
                'sort_order' => 40,
                'status' => true,
            ],

            'why_better_than_terraform_graph_dot' => [
                'heading' => 'Why Use an Interactive Visualizer Instead of "terraform graph"?',
                'content' => '<p>Both Terraform and OpenTofu ship with a built-in CLI command: <code>terraform graph</code> (or <code>tofu graph</code>). However, DevOps engineers rarely use it for real-world debugging because it outputs raw Graphviz DOT syntax that becomes unreadable "spaghetti" once a project exceeds 20 resources.</p><p>Comparing native CLI graphing against an interactive state visualizer highlights key workflow improvements:</p><ul><li><strong>No Graphviz Binary Required:</strong> You do not need to install local Graphviz packages or pipe CLI output through <code>dot -Tsvg &gt; graph.svg</code>.</li><li><strong>Collapsed Resource Instances:</strong> When you use <code>count</code> or <code>for_each</code> to provision 10 subnets or 50 IAM policies, raw DOT graphs draw 50 overlapping boxes. Our visualizer intelligently groups multi-instance resources into a single clean card with an instance multiplier badge (e.g., <code>×3</code>).</li><li><strong>Live Attribute Inspection:</strong> Static SVG outputs from Graphviz only show resource names. In our interactive canvas, clicking any node opens a side panel showing CIDR blocks, ARNs, instance sizes, regions, and upstream dependencies.</li><li><strong>Module Isolation:</strong> Instead of staring at a monolithic diagram of 300 nodes, you can filter the canvas down to a single child module (such as <code>module.vpc</code> or <code>module.eks</code>) in real time.</li></ul>',
                'sort_order' => 50,
                'status' => true,
            ],

            'understanding_tfstate_v4_schema' => [
                'heading' => 'Understanding the Terraform & OpenTofu .tfstate v4 JSON Structure',
                'content' => '<p>Modern Terraform (v0.12 through v1.9+) and OpenTofu state files use <strong>State Format Version 4</strong>. Understanding how this JSON schema is structured helps when debugging state drift or performing manual state surgery:</p><ul><li><strong><code>version</code> &amp; <code>terraform_version</code>:</strong> Defines the schema version (usually <code>4</code>) and the binary version that last mutated the state.</li><li><strong><code>serial</code> &amp; <code>lineage</code>:</strong> The <code>lineage</code> is a unique UUID assigned when a state is first initialized, while <code>serial</code> is a monotonically increasing integer incremented on every state write to prevent concurrent state corruption.</li><li><strong><code>resources[]</code> Array:</strong> Each object inside the resources array represents a resource block (e.g., <code>aws_eks_cluster.production</code>), containing its <code>module</code> path, <code>mode</code> (<code>managed</code> vs <code>data</code>), <code>type</code>, <code>name</code>, and provider configuration.</li><li><strong><code>instances[]</code> &amp; <code>dependencies[]</code>:</strong> Inside each resource, the <code>instances</code> array holds the actual cloud attributes (IDs, ARNs, endpoints) and the explicit <code>dependencies</code> array that powers our topological graph engine.</li></ul>',
                'sort_order' => 60,
                'status' => true,
            ],

            'export_to_mermaid_and_drawio' => [
                'heading' => 'Convert Terraform State to Mermaid.js and Draw.io Diagrams',
                'content' => '<p>Keeping cloud architecture diagrams synchronized with actual production infrastructure is a notorious challenge. Diagrams drawn manually in Visio or Lucidchart become outdated the moment an engineer merges a new Pull Request.</p><p>This tool bridges the gap between live infrastructure state and engineering documentation through two automated export pipelines:</p><ol><li><strong>Terraform State to Mermaid.js:</strong> Switch to the <em>Mermaid / Draw.io</em> tab to generate clean <code>flowchart LR</code> Markdown syntax. Paste this code block directly into a GitHub Pull Request description, GitLab Merge Request, Notion page, or Backstage developer portal—GitHub renders the Mermaid diagram natively with zero external plugins.</li><li><strong>Terraform State to Draw.io (<code>.drawio</code> XML):</strong> Click <em>Export Draw.io</em> to download a standards-compliant <code>mxGraphModel</code> XML file pre-populated with your exact resource coordinates, provider color accents, and orthogonal dependency arrows. Open the file in diagrams.net (Draw.io) to add custom annotations for stakeholder presentations or security audits.</li></ol>',
                'sort_order' => 70,
                'status' => true,
            ],

            'debugging_blast_radius_and_circular_dependencies' => [
                'heading' => 'Auditing Blast Radius, State Drift, and Dependency Chains',
                'content' => '<p>Before running destructive state commands like <code>terraform state rm</code>, <code>terraform state mv</code>, or targeted applies (<code>terraform apply -target=...</code>), engineers must understand the downstream blast radius of a resource.</p><p>By selecting any node on the canvas, all connected dependency curves highlight in bright cyan. Upstream nodes (left) represent foundational infrastructure that the selected resource relies upon (such as a VPC or KMS key), while downstream nodes (right) represent dependent services (such as EKS node groups, RDS databases, or Kubernetes ingresses) that will be impacted or recreated if the upstream resource forces replacement.</p>',
                'sort_order' => 80,
                'status' => true,
            ],

            'multi_cloud_provider_support' => [
                'heading' => 'Multi-Cloud Provider Recognition (AWS, Azure, GCP, Kubernetes)',
                'content' => '<p>Modern platform engineering rarely lives in a single cloud. A single state file frequently provisions an AWS VPC and EKS cluster, configures Kubernetes deployments and Helm releases inside that cluster, and registers DNS records on Cloudflare.</p><p>Our parser automatically classifies resource prefixes and applies visual color-coding across major cloud and SaaS providers:</p><ul><li><strong>Amazon Web Services (<code>aws_*</code>):</strong> VPCs, Subnets, Security Groups, EKS, RDS, S3, IAM, Lambda (Amber accent).</li><li><strong>Microsoft Azure (<code>azurerm_*</code>, <code>azuread_*</code>):</strong> Resource Groups, VNets, AKS Clusters, Key Vaults, Storage Accounts (Sky Blue accent).</li><li><strong>Google Cloud Platform (<code>google_*</code>):</strong> Compute Networks, GKE Clusters, Cloud SQL, BigQuery, GCS Buckets (Emerald accent).</li><li><strong>Kubernetes &amp; Helm (<code>kubernetes_*</code>, <code>helm_*</code>):</strong> Ingresses, Deployments, ConfigMaps, Secrets, Namespaces (Cyan accent).</li><li><strong>Cloudflare &amp; Core Providers (<code>cloudflare_*</code>, <code>random_*</code>, <code>tls_*</code>, <code>null_*</code>):</strong> DNS records, WAF rules, and utility resources.</li></ul>',
                'sort_order' => 90,
                'status' => true,
            ],

            'cli_cheat_sheet_for_state_inspection' => [
                'heading' => 'Essential Terraform & OpenTofu State CLI Commands Cheat Sheet',
                'content' => '<p>Pair this online visualizer with these non-destructive CLI commands when auditing remote backends (S3, GCS, Azure Blob, Terraform Cloud, or GitLab Managed State):</p><ul><li><code>terraform state pull &gt; state.tfstate</code> — Downloads the current remote state to a local JSON file without modifying infrastructure.</li><li><code>tofu show -json &gt; state.json</code> — Exports the current state (or a saved plan file) in standardized machine-readable JSON format, automatically handling client-side decryption if configured.</li><li><code>terraform state list</code> — Lists all resource addresses tracked in the current state file.</li><li><code>terraform plan -out=tfplan &amp;&amp; terraform show -json tfplan &gt; plan.json</code> — Exports an execution plan into JSON so you can inspect proposed state values prior to applying changes.</li></ul>',
                'sort_order' => 100,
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
                'question' => 'Is it safe to open my production .tfstate file in this online visualizer?',
                'answer' => 'Yes. This tool is engineered as a 100% client-side browser application. Your .tfstate or JSON file is parsed locally in your browser memory using JavaScript and never uploaded to any external server. You can verify this by loading the page, disconnecting your Wi-Fi or internet connection, and dropping your state file into the workspace.',
                'sort_order' => 10,
            ],
            [
                'question' => 'Does this visualizer support both Terraform and OpenTofu state files?',
                'answer' => 'Yes. It supports raw state files (terraform.tfstate and tofu.tfstate) as well as JSON outputs generated via "terraform show -json" and "tofu show -json" across Terraform v0.12 through v1.9+ and OpenTofu v1.6 through v1.8+.',
                'sort_order' => 20,
            ],
            [
                'question' => 'How does the tool protect passwords, API keys, and secrets inside my state file?',
                'answer' => 'The attribute inspector automatically scans JSON keys for sensitive patterns (such as password, secret, token, private_key, client_secret, and access_key) and masks their values by default. You can also click "Download Scrubbed .tfstate" to export a sanitized copy of your state file with all sensitive values replaced by REDACTED placeholders.',
                'sort_order' => 30,
            ],
            [
                'question' => 'How do I visualize an OpenTofu v1.7+ encrypted state file?',
                'answer' => 'If you use OpenTofu client-side state encryption (AES-GCM), the raw .tfstate file on disk is encrypted. Run "tofu show -json > decrypted-state.json" in your terminal so OpenTofu decrypts the payload locally in memory, then drop that JSON file into the visualizer.',
                'sort_order' => 40,
            ],
            [
                'question' => 'How do I export a remote Terraform state from AWS S3, GCS, or Terraform Cloud to visualize it?',
                'answer' => 'In your initialized project directory, run "terraform state pull > state.tfstate" (or "tofu state pull > state.tfstate"). This safely downloads a read-only copy of your remote state JSON to your machine, which you can then drag and drop into the visualizer.',
                'sort_order' => 50,
            ],
            [
                'question' => 'Can I convert a Terraform state file into a Mermaid.js diagram for GitHub Pull Requests?',
                'answer' => 'Yes. Once your state file is loaded, click the "Mermaid / Draw.io" tab or open the Export menu and select "Copy Mermaid.js for PR". You can paste the generated Mermaid flowchart markdown directly into any GitHub Pull Request, GitLab Merge Request, or Notion document.',
                'sort_order' => 60,
            ],
            [
                'question' => 'Can I export my Terraform architecture diagram to Draw.io (diagrams.net)?',
                'answer' => 'Yes. Open the "Export / Sanitize" dropdown and click "Export Draw.io (.drawio)". This downloads an XML diagram file containing all your resource nodes, provider colors, and dependency connectors, ready to be edited in Draw.io or diagrams.net.',
                'sort_order' => 70,
            ],
            [
                'question' => 'How is this different from the built-in "terraform graph" command?',
                'answer' => 'The "terraform graph" CLI command outputs raw Graphviz DOT code that requires installing Graphviz locally and often renders unreadable overlapping boxes on large projects. This visualizer runs instantly in your browser, groups multi-instance count/for_each resources into clean cards, color-codes cloud providers, lets you filter by module, and lets you inspect resource attributes interactively.',
                'sort_order' => 80,
            ],
            [
                'question' => 'How does the visualizer handle resources created with "count" or "for_each"?',
                'answer' => 'Instead of cluttering your diagram with dozens of identical boxes for each index or key, the parser consolidates instances of the same resource block into a single node and displays an instance multiplier badge (such as ×3) while preserving all dependency links.',
                'sort_order' => 90,
            ],
            [
                'question' => 'Can I filter the dependency graph by specific Terraform modules?',
                'answer' => 'Yes. The top filter bar automatically extracts every root and child module (such as module.vpc, module.eks, or module.database) from your state file. Selecting a module isolates its resources and recalculates the graph layout automatically.',
                'sort_order' => 100,
            ],
            [
                'question' => 'Can I hide data sources (data.*) to focus only on managed resources?',
                'answer' => 'Yes. Uncheck the "Data Sources" toggle in the filter bar to hide read-only data blocks (such as data.aws_caller_identity or data.aws_iam_policy_document) and declutter your architecture diagram.',
                'sort_order' => 110,
            ],
            [
                'question' => 'What cloud providers are supported in the diagram?',
                'answer' => 'The visualizer parses any Terraform or OpenTofu provider and includes built-in visual styling and badges for AWS (aws_*), Microsoft Azure (azurerm_*, azuread_*), Google Cloud (google_*), Kubernetes (kubernetes_*), Helm (helm_*), and Cloudflare (cloudflare_*).',
                'sort_order' => 120,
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