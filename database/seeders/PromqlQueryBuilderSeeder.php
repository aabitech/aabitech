<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class PromqlQueryBuilderSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'developer-tools')->first();

        if (! $category) {
            throw new RuntimeException('Developer Tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'promql-query-builder'],
            [
                'category_id' => $category->id,
                'name' => 'PromQL Query Builder & Explainer',
                'short_description' => 'Build Prometheus queries, explore common PromQL examples, explain query components, and review syntax diagnostics and common pitfalls in one browser-based workspace.',
                'description' => '<p>The PromQL Query Builder &amp; Explainer helps developers and observability teams create Prometheus Query Language (PromQL) expressions, understand common query patterns, and review expressions before using them in Prometheus or Grafana.</p><p>Build queries from metric names, label matchers, range functions, aggregation and grouping options. Start from templates for HTTP request rates, error ratios, latency histograms, CPU, memory, Kubernetes restarts and other common monitoring tasks. You can also inspect a query with a plain-language explanation and rule-based checks for selected PromQL pitfalls.</p><p>The editor provides browser-side PromQL syntax highlighting, autocomplete and parser diagnostics. The explainer and lint checks are static helpers: they cannot verify that your metric names exist, execute a query, inspect live time-series data or guarantee that an alert is correct for your environment. Review every generated expression against your own instrumentation and Prometheus version before deployment.</p>',
                'icon' => null,
                'meta_title' => 'PromQL Query Builder & Explainer Online | AabiTech',
                'meta_description' => 'Build PromQL queries, explain Prometheus expressions, explore monitoring templates, and review syntax diagnostics and common query pitfalls online.',
                'og_image' => null,
                'sort_order' => 39,
                'is_featured' => true,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_promql_query_builder' => [
                'heading' => 'What Is a PromQL Query Builder?',
                'content' => <<<'HTML'
<p>A PromQL query builder is a tool for creating expressions in Prometheus Query Language, the query language used to select and calculate values from Prometheus time-series metrics. It can help developers construct metric selectors, label matchers, range functions and aggregations without assembling every expression from memory.</p>
<p>AabiTech combines a visual query builder with a PromQL editor, reusable examples, a query explainer and selected rule-based diagnostics. It is intended as a practical companion to Prometheus documentation and your monitoring environment, not a replacement for testing queries against real data.</p>
HTML,
                'sort_order' => 10,
            ],
            'how_to_build_promql_query' => [
                'heading' => 'How to Build a PromQL Query',
                'content' => <<<'HTML'
<ol><li>Enter a metric name that is available in your Prometheus server.</li><li>Add label matchers such as <code>job="api"</code> or <code>status=~"5.."</code> to select the relevant series.</li><li>Choose a range function such as <code>rate()</code> when working with a counter over a time window.</li><li>Select an aggregation such as <code>sum</code> and specify grouping labels when needed.</li><li>Review the generated PromQL, read its explanation and check parser diagnostics.</li><li>Run the query in your own Prometheus or Grafana environment and verify the returned series.</li></ol>
<p>Metric names, labels and suitable range windows depend on your instrumentation, scrape interval and monitoring goal.</p>
HTML,
                'sort_order' => 20,
            ],
            'promql_query_explainer' => [
                'heading' => 'Explain a PromQL Query in Plain English',
                'content' => <<<'HTML'
<p>The explainer identifies recognized metric selectors, functions, aggregation patterns and range windows, then describes their usual purpose in plain language. This is useful when reviewing a query written by a teammate, learning PromQL syntax or understanding a monitoring dashboard.</p>
<p>Explanations are static and pattern-based. Complex nested expressions, experimental functions, newer language features and environment-specific semantics may not be described completely. A readable explanation does not prove that a query is valid for your metric data or produces the intended result.</p>
HTML,
                'sort_order' => 30,
            ],
            'promql_syntax_validation_and_linting' => [
                'heading' => 'PromQL Syntax Validation and Common Pitfalls',
                'content' => <<<'HTML'
<p>The editor integrates a PromQL language extension for syntax highlighting, autocomplete and parser diagnostics. Additional static checks flag selected patterns, including potentially incorrect rate/aggregation order, classic histogram queries that may not preserve the <code>le</code> label, broad regular-expression matchers and example metric names.</p>
<p>Static checks are advisory. Some flagged patterns may be intentional, and a query with no warnings can still be incorrect, expensive or incompatible with the labels in your environment. For definitive validation, use a Prometheus server with the same version and relevant data as production.</p>
HTML,
                'sort_order' => 40,
            ],
            'promql_rate_increase_irate' => [
                'heading' => 'Using rate(), increase() and irate()',
                'content' => <<<'HTML'
<p><code>rate()</code> estimates the per-second average rate of increase of a counter over a range and is commonly used for request rates. <code>increase()</code> estimates the total increase over a range. <code>irate()</code> calculates an instant rate from the last two samples and can be more volatile.</p>
<p>For counters, apply <code>rate()</code> or <code>increase()</code> to each series before aggregating so counter resets can be handled per series. Choose a range that provides enough samples for your scrape interval and desired responsiveness.</p>
HTML,
                'sort_order' => 50,
            ],
            'promql_aggregation_and_grouping' => [
                'heading' => 'PromQL Aggregation and Grouping Labels',
                'content' => <<<'HTML'
<p>Aggregators such as <code>sum</code>, <code>avg</code>, <code>min</code>, <code>max</code> and <code>count</code> combine values across input series. The <code>by(...)</code> modifier retains the specified label dimensions, while <code>without(...)</code> aggregates while excluding the named labels.</p>
<p>Choose grouping labels based on the question you need to answer. Grouping by high-cardinality labels can produce many output series, while removing important dimensions may hide differences between services, instances or endpoints.</p>
HTML,
                'sort_order' => 60,
            ],
            'promql_histogram_quantile_examples' => [
                'heading' => 'PromQL Histogram Quantile Queries',
                'content' => <<<'HTML'
<p>For classic Prometheus histograms, <code>histogram_quantile()</code> commonly operates on bucket rates while preserving the <code>le</code> bucket label. A typical p95 pattern is <code>histogram_quantile(0.95, sum by (le, job) (rate(http_request_duration_seconds_bucket[5m])))</code>.</p>
<p>Replace the example metric and grouping labels with the ones your application exposes. Native histograms have different query considerations, so do not assume that every histogram metric uses classic bucket series.</p>
HTML,
                'sort_order' => 70,
            ],
            'promql_query_templates' => [
                'heading' => 'Prometheus Query Examples and Templates',
                'content' => <<<'HTML'
<p>The template library includes common patterns for HTTP request rates, 5xx error ratios, histogram latency percentiles, CPU and memory utilization, filesystem usage, unavailable scrape targets, Kubernetes container restarts, firing alerts and top-valued series.</p>
<p>Templates are starting points, not universal drop-in queries. For example, an HTTP error query assumes an appropriate status label, while Node Exporter and Kubernetes examples assume their respective exporters and metric names are present. Adapt selectors and exclusions to your own environment.</p>
HTML,
                'sort_order' => 80,
            ],
            'promql_alert_rule_generator' => [
                'heading' => 'Generate Prometheus Alert Rule YAML',
                'content' => <<<'HTML'
<p>The alert helper generates a draft YAML rule for a common HTTP 5xx error-ratio scenario. You can set the alert name, metric, threshold, evaluation window, grouping labels and description, then copy the draft for review.</p>
<p>The output is a template and is not automatically validated against your metric schema, Prometheus version or alerting policy. Confirm that the status label and counter semantics are correct, test the expression, validate the YAML and review the alert's behavior before deploying it.</p>
HTML,
                'sort_order' => 90,
            ],
            'promql_vector_matching_and_labels' => [
                'heading' => 'Vector Matching, Labels and Query Results',
                'content' => <<<'HTML'
<p>PromQL binary operations between instant vectors match series using their labels unless modifiers such as <code>on(...)</code>, <code>ignoring(...)</code>, <code>group_left</code> or <code>group_right</code> change the matching behavior. Unexpected label sets can lead to empty results or many-to-many matching errors.</p>
<p>A static browser tool cannot inspect your actual label sets. When a query returns no data or a vector-matching error, compare the labels on both sides of the expression in Prometheus, then adjust the matching modifiers only when the intended relationship is clear.</p>
HTML,
                'sort_order' => 100,
            ],
            'promql_privacy_and_limitations' => [
                'heading' => 'Browser Processing, Privacy and Limitations',
                'content' => <<<'HTML'
<p>The builder, static explanations and local diagnostics operate in the browser. The tool does not need a Prometheus connection to construct a query and does not execute the expression against a monitoring server.</p>
<p>The PromQL editor's core language features are configured for offline use; remote metric autocomplete is not enabled. As with any website, normal page requests and hosting infrastructure may process standard connection data. Do not paste credentials, tokens or confidential query information into any online tool unless you are comfortable with the site's applicable privacy terms.</p>
HTML,
                'sort_order' => 110,
            ],
            'promql_troubleshooting_common_errors' => [
                'heading' => 'Troubleshooting Common PromQL Problems',
                'content' => <<<'HTML'
<ul><li><strong>No data:</strong> verify the metric name, label values, time range and scrape status.</li><li><strong>Unexpected aggregation:</strong> review <code>by</code> and <code>without</code> labels and check whether important dimensions were removed.</li><li><strong>Counter rate looks wrong:</strong> apply <code>rate()</code> before aggregation and use a suitable range window.</li><li><strong>Histogram percentile is incorrect:</strong> check the metric type and preserve <code>le</code> for classic histograms.</li><li><strong>Many-to-many matching error:</strong> inspect the labels on both sides of a binary vector operation.</li><li><strong>Slow query:</strong> narrow selectors where possible and review range duration, series cardinality and aggregation choices.</li></ul>
<p>These checks guide investigation; the actual cause must be confirmed against the target Prometheus environment.</p>
HTML,
                'sort_order' => 120,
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
            ['question' => 'What is PromQL?', 'answer' => 'PromQL is Prometheus Query Language, used to select, transform and aggregate time-series metrics stored in Prometheus.', 'sort_order' => 10],
            ['question' => 'Can I build PromQL queries without knowing the syntax?', 'answer' => 'Yes. Use the visual builder to select a metric, label matchers, range function, time window and aggregation. Review the generated expression before using it.', 'sort_order' => 20],
            ['question' => 'Can this tool explain an existing PromQL query?', 'answer' => 'Yes. Paste or edit an expression in the editor and open Explain & lint. The built-in explainer describes recognized selectors, functions, aggregations and range windows; complex expressions may need manual review.', 'sort_order' => 30],
            ['question' => 'Does the tool validate PromQL syntax?', 'answer' => 'The integrated PromQL editor provides syntax highlighting, autocomplete and parser diagnostics. You should still test the expression against the Prometheus version used in your environment.', 'sort_order' => 40],
            ['question' => 'Does the query builder connect to my Prometheus server?', 'answer' => 'No. The current tool builds and reviews expressions in the browser but does not execute queries, inspect live metrics or retrieve remote metric metadata.', 'sort_order' => 50],
            ['question' => 'Why does a valid PromQL query return no data?', 'answer' => 'The metric may not exist, labels may not match, the selected time range may contain no samples, or the target may not be scraped. Run the query in your own Prometheus UI and inspect the available series.', 'sort_order' => 60],
            ['question' => 'What is the difference between rate() and increase()?', 'answer' => 'rate() estimates a counter’s average per-second increase over a range, while increase() estimates the total increase over that range. Both account for counter resets and extrapolate to range boundaries.', 'sort_order' => 70],
            ['question' => 'When should I use irate() instead of rate()?', 'answer' => 'irate() calculates a rate from the last two samples in the range and can be useful for highly volatile counters, but it is noisier. rate() is generally preferred for alerting and stable trends.', 'sort_order' => 80],
            ['question' => 'Why should rate() usually come before sum()?', 'answer' => 'Applying rate() to each counter series first allows Prometheus to detect resets per series. Aggregating counters first can hide resets and produce misleading rates.', 'sort_order' => 90],
            ['question' => 'How do I write a p95 latency query in PromQL?', 'answer' => 'For a classic histogram, a common pattern is histogram_quantile(0.95, sum by (le, job) (rate(http_request_duration_seconds_bucket[5m]))). Replace the example metric and grouping labels with those used by your instrumentation.', 'sort_order' => 100],
            ['question' => 'What does the le label mean in histogram queries?', 'answer' => 'In classic Prometheus histograms, le identifies the upper bound of a bucket. It is normally retained during aggregation for histogram_quantile() to calculate a quantile.', 'sort_order' => 110],
            ['question' => 'What does sum by (job) do?', 'answer' => 'It aggregates input series while retaining separate output groups for each job label value. Other labels are not retained unless included in the grouping.', 'sort_order' => 120],
            ['question' => 'What causes a many-to-many matching error?', 'answer' => 'A binary operation between vectors has matching label sets that do not satisfy the required one-to-one or explicitly allowed many-to-one relationship. Inspect both sides and use matching modifiers only when the relationship is appropriate.', 'sort_order' => 130],
            ['question' => 'Can I generate Prometheus alert rules?', 'answer' => 'Yes. The alert helper generates a draft YAML rule for a common HTTP 5xx error ratio. Review metric names, label assumptions, threshold, duration and YAML compatibility before deploying it.', 'sort_order' => 140],
            ['question' => 'Are the query templates guaranteed to work in my environment?', 'answer' => 'No. Templates assume common exporter metrics and label conventions. Replace example metrics and labels and verify the result against your own instrumentation.', 'sort_order' => 150],
            ['question' => 'Does the tool send my queries to an AI service?', 'answer' => 'No AI service is required for the builder, built-in explanations or rule-based checks. The current tool does not execute queries against a remote Prometheus server.', 'sort_order' => 160],
            ['question' => 'Can this tool tell me whether a metric exists?', 'answer' => 'No. The current tool does not connect to your Prometheus server or retrieve metric metadata. Check the metric in your Prometheus UI or query API.', 'sort_order' => 170],
            ['question' => 'How do I make a PromQL query faster?', 'answer' => 'Use selectors that narrow the relevant series, avoid unnecessary high-cardinality grouping, choose reasonable range windows and inspect query cost in your Prometheus environment. The tool cannot benchmark your live query.', 'sort_order' => 180],
            ['question' => 'Is PromQL the same as SQL?', 'answer' => 'No. SQL is primarily used for relational data, while PromQL evaluates time-series metrics and supports instant vectors, range vectors, label matching, time windows and vector operations.', 'sort_order' => 190],
            ['question' => 'Can beginners learn PromQL with this tool?', 'answer' => 'Yes. Start from a template, change one component at a time, read the explanation and compare the output with Prometheus documentation. Validate examples against real data to understand their behavior.', 'sort_order' => 200],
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
                    'status' => true,
                ]
            );
        }
    }
}
