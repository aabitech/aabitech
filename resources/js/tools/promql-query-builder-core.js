/** Pure, dependency-free PromQL helpers. These rules are advisory, not a replacement for Prometheus evaluation. */
export const PROMQL_TEMPLATES = [
  { id: 'http-rate', name: 'HTTP request rate', category: 'HTTP', query: 'sum by (job) (rate(http_requests_total[5m]))', description: 'Requests per second, grouped by job.' },
  { id: 'http-errors', name: 'HTTP 5xx error ratio', category: 'HTTP', query: 'sum(rate(http_requests_total{status=~"5.."}[5m])) / clamp_min(sum(rate(http_requests_total[5m])), 1)', description: 'Approximate fraction of requests with a 5xx status. Adjust the status label to match your instrumentation.' },
  { id: 'http-latency', name: 'HTTP p95 latency (histogram)', category: 'HTTP', query: 'histogram_quantile(0.95, sum by (le, job) (rate(http_request_duration_seconds_bucket[5m])))', description: '95th percentile from a classic histogram; metric and labels must match your instrumentation.' },
  { id: 'cpu', name: 'CPU usage by instance', category: 'Infrastructure', query: '100 * (1 - avg by (instance) (rate(node_cpu_seconds_total{mode="idle"}[5m])))', description: 'Approximate non-idle CPU percentage per instance.' },
  { id: 'memory', name: 'Memory utilization', category: 'Infrastructure', query: '100 * (1 - node_memory_MemAvailable_bytes / node_memory_MemTotal_bytes)', description: 'Memory utilization percentage for Node Exporter metrics.' },
  { id: 'disk', name: 'Disk utilization', category: 'Infrastructure', query: '100 * (1 - node_filesystem_avail_bytes{fstype!~"tmpfs|overlay"} / node_filesystem_size_bytes{fstype!~"tmpfs|overlay"})', description: 'Filesystem utilization; review mountpoint and device exclusions for your environment.' },
  { id: 'up', name: 'Targets that are down', category: 'Health', query: 'up == 0', description: 'Returns targets whose most recent scrape indicates they are down.' },
  { id: 'restarts', name: 'Container restarts', category: 'Kubernetes', query: 'increase(kube_pod_container_status_restarts_total[15m]) > 0', description: 'Containers with an increase in restart count during the last 15 minutes.' },
  { id: 'memory-k8s', name: 'Kubernetes container memory', category: 'Kubernetes', query: 'sum by (namespace, pod) (container_memory_working_set_bytes{container!="", image!=""})', description: 'Working-set memory grouped by namespace and pod.' },
  { id: 'alerts', name: 'Firing alerts', category: 'Health', query: 'ALERTS{alertstate="firing"}', description: 'Lists currently firing alert series, when the ALERTS metric is available.' },
  { id: 'throughput', name: 'Counter increase over one hour', category: 'Counters', query: 'sum by (job) (increase(my_counter_total[1h]))', description: 'Estimated counter increase over one hour, grouped by job. Replace the example metric.' },
  { id: 'topk', name: 'Top 5 series by value', category: 'General', query: 'topk(5, my_metric)', description: 'Returns the five highest-valued series for the selected metric.' },
];

export const FUNCTIONS = [
  { value: 'rate', label: 'rate()', kind: 'Range function', description: 'Calculates the per-second average rate of increase of a counter over a range. Usually apply it before aggregation.' },
  { value: 'irate', label: 'irate()', kind: 'Range function', description: 'Calculates an instant per-second rate from the last two samples in a range; useful for volatile counters, but noisier.' },
  { value: 'increase', label: 'increase()', kind: 'Range function', description: 'Estimates the total counter increase over a range, extrapolated to the range boundaries.' },
  { value: 'sum', label: 'sum()', kind: 'Aggregation', description: 'Adds values across series, optionally grouping with by(...) or without(...).' },
  { value: 'avg', label: 'avg()', kind: 'Aggregation', description: 'Calculates the average across series, optionally grouped by labels.' },
  { value: 'min', label: 'min()', kind: 'Aggregation', description: 'Returns the minimum value across series, optionally grouped by labels.' },
  { value: 'max', label: 'max()', kind: 'Aggregation', description: 'Returns the maximum value across series, optionally grouped by labels.' },
  { value: 'count', label: 'count()', kind: 'Aggregation', description: 'Counts input series, optionally grouped by labels.' },
  { value: 'histogram_quantile', label: 'histogram_quantile()', kind: 'Histogram', description: 'Estimates a quantile from histogram buckets. Classic histograms usually require preserving the le label during aggregation.' },
  { value: 'quantile', label: 'quantile()', kind: 'Aggregation', description: 'Calculates a quantile across series; it is not the same as histogram_quantile().' },
  { value: 'abs', label: 'abs()', kind: 'Math', description: 'Returns the absolute value of each sample.' },
  { value: 'clamp_min', label: 'clamp_min()', kind: 'Math', description: 'Limits each sample to a minimum value.' },
  { value: 'delta', label: 'delta()', kind: 'Range function', description: 'Calculates the difference between the first and last samples in a range; typically for gauges.' },
  { value: 'deriv', label: 'deriv()', kind: 'Range function', description: 'Estimates the per-second derivative of a gauge using simple linear regression.' },
  { value: 'changes', label: 'changes()', kind: 'Range function', description: 'Counts how many times a series value changed during a range.' },
  { value: 'predict_linear', label: 'predict_linear()', kind: 'Forecasting', description: 'Predicts a gauge value a given number of seconds into the future using linear regression.' },
];

export function buildQuery({ metric = 'http_requests_total', matchers = [], functionName = 'rate', range = '5m', aggregation = 'sum', groupBy = '', useFunction = true, useAggregation = true } = {}) {
  const safeMetric = String(metric).trim();
  if (!safeMetric) return '';
  const validMetric = /^[a-zA-Z_:][a-zA-Z0-9_:]*$/.test(safeMetric);
  if (!validMetric) return '';
  const cleanedMatchers = matchers.filter(m => m && /^[a-zA-Z_][a-zA-Z0-9_]*$/.test(m.label || '') && ['=', '!=', '=~', '!~'].includes(m.operator) && String(m.value ?? '').length > 0);
  const selector = `${safeMetric}${cleanedMatchers.length ? `{${cleanedMatchers.map(m => `${m.label}${m.operator}${JSON.stringify(String(m.value))}`).join(', ')}}` : ''}`;
  const safeRange = /^(\d+(?:ms|s|m|h|d|w|y))+$/.test(String(range).replace(/\s/g, '')) ? String(range).replace(/\s/g, '') : '5m';
  let expression = useFunction ? `${functionName}(${selector}[${safeRange}])` : selector;
  if (useAggregation) {
    const validGroup = groupBy.split(',').map(s => s.trim()).filter(s => /^[a-zA-Z_][a-zA-Z0-9_]*$/.test(s));
    const group = validGroup.length ? ` by (${[...new Set(validGroup)].join(', ')})` : '';
    if (!['sum', 'avg', 'min', 'max', 'count', 'group', 'stddev', 'stdvar', 'topk', 'bottomk', 'quantile', 'count_values'].includes(aggregation)) aggregation = 'sum';
    expression = `${aggregation}${group} (${expression})`;
  }
  return expression;
}

export function explainQuery(query) {
  const q = String(query || '').trim();
  if (!q) return { summary: 'Enter a PromQL expression to see an explanation.', parts: [], warnings: [] };
  const parts = [];
  const functionMatches = [...q.matchAll(/\b([a-zA-Z_][a-zA-Z0-9_]*)\s*\(/g)];
  for (const match of functionMatches) {
    const fn = FUNCTIONS.find(item => item.value === match[1]);
    if (fn) parts.push({ title: fn.label, detail: fn.description });
    else if (['by', 'without', 'on', 'ignoring', 'group_left', 'group_right', 'bool', 'offset'].includes(match[1])) parts.push({ title: match[1], detail: `PromQL modifier or grouping syntax: ${match[1]}.` });
  }
  const selector = q.match(/([a-zA-Z_:][a-zA-Z0-9_:]*)(\{[^}]*\})?/);
  if (selector) parts.unshift({ title: 'Metric selector', detail: `Selects the ${selector[1]} metric${selector[2] ? ` with label matchers ${selector[2]}` : ' without explicit label filters'}. Confirm the metric and labels exist in your Prometheus data.` });
  const ranges = [...q.matchAll(/\[([^\]]+)\]/g)].map(m => m[1]);
  ranges.forEach(range => parts.push({ title: `Range: ${range}`, detail: `The expression looks back over a ${range} range. The best window depends on scrape interval, traffic and the use case.` }));
  const aggregation = q.match(/\b(sum|avg|min|max|count|group|stddev|stdvar|topk|bottomk|quantile|count_values)\s*(?:by\s*\(([^)]*)\)|without\s*\(([^)]*)\))?/);
  if (aggregation) parts.push({ title: `Aggregation: ${aggregation[1]}()`, detail: aggregation[2] ? `Groups or aggregates series by ${aggregation[2]}.` : aggregation[3] ? `Aggregates series while excluding labels ${aggregation[3]}.` : 'Aggregates input series. Check whether label dimensions should be retained.' });
  const warnings = lintQuery(q);
  const summary = parts.length ? `This expression selects metric data and applies ${parts.length - 1} recognized operation or modifier${parts.length === 2 ? '' : 's'}. This is a static explanation; actual results depend on your Prometheus metrics and evaluation time.` : 'This expression could not be confidently summarized by the built-in explainer. It may still be valid PromQL; use syntax validation or consult your Prometheus environment.';
  return { summary, parts, warnings };
}

export function lintQuery(query) {
  const q = String(query || '').trim();
  const warnings = [];
  if (!q) return [{ severity: 'info', title: 'Empty query', message: 'Enter a query or start from a template.' }];
  if (/\b(sum|avg|max|min|count)\s*\(\s*rate\s*\(/i.test(q)) {
    // This is the preferred order for counter-rate aggregation; no warning.
  }
  if (/\brate\s*\(\s*(?:sum|avg|max|min)\s*\(/i.test(q)) warnings.push({ severity: 'warning', title: 'Check rate/aggregation order', message: 'For counters, rate() is usually applied to each series before aggregation so resets can be detected per series.' });
  if (/histogram_quantile\s*\(/i.test(q) && !/\ble\b/.test(q)) warnings.push({ severity: 'warning', title: 'Check histogram bucket label', message: 'Classic histogram quantiles normally need the le bucket label preserved, for example sum by (le, job) (rate(metric_bucket[5m])). Native histograms differ.' });
  if (/\{\s*\}/.test(q)) warnings.push({ severity: 'warning', title: 'Empty label selector', message: 'An empty label selector may be invalid or unnecessarily broad. Add a metric or meaningful label matcher.' });
  if (/=~\s*"\.\*"|=~\s*"\.\+"/.test(q)) warnings.push({ severity: 'info', title: 'Broad regex matcher', message: 'This regular expression may match many label values. Consider whether a narrower selector is appropriate.' });
  if (/\b(sum|avg|max|min|count)\s*\([^)]*\)\s*(?:\*|\/|\+|-)/i.test(q) && !/\b(on|ignoring|group_left|group_right)\b/.test(q)) warnings.push({ severity: 'info', title: 'Check vector matching', message: 'Binary operations between vectors match on labels by default. Verify that both sides have compatible label sets.' });
  if (/\b(irate|rate|increase)\s*\([^\]]*\[\s*(?:[0-9]+s|[0-9]+m)\s*\]/i.test(q)) warnings.push({ severity: 'info', title: 'Review range window', message: 'Short rate windows can be noisy or lack enough samples, depending on scrape interval. Choose a window appropriate for your data.' });
  if (/\bmetric_name\b|\bmy_metric\b|\bmy_counter_total\b/.test(q)) warnings.push({ severity: 'info', title: 'Example metric detected', message: 'Replace the example metric with a real metric name from your Prometheus server.' });
  return warnings;
}

export function formatQuery(query) {
  // Intentionally conservative: preserve expression semantics and only normalize whitespace around common operators.
  return String(query || '').trim().replace(/\s*,\s*/g, ', ').replace(/\s*(=~|!~|!=|=)\s*/g, '$1').replace(/[ \t]+/g, ' ');
}

export function buildAlertRule({ alertName = 'HighErrorRate', metric = 'http_requests_total', threshold = '0.05', window = '5m', groupBy = 'job', description = 'The HTTP error ratio is above the configured threshold.' } = {}) {
  const safeName = /^[A-Za-z_][A-Za-z0-9_]*$/.test(alertName) ? alertName : 'HighErrorRate';
  const safeMetric = /^[a-zA-Z_:][a-zA-Z0-9_:]*$/.test(metric) ? metric : 'http_requests_total';
  const numericThreshold = Number(threshold);
  const safeThreshold = Number.isFinite(numericThreshold) && numericThreshold >= 0 && numericThreshold <= 1 ? String(numericThreshold) : '0.05';
  const safeWindow = /^(\d+(?:ms|s|m|h|d|w|y))+$/.test(window) ? window : '5m';
  const groups = groupBy.split(',').map(s => s.trim()).filter(s => /^[a-zA-Z_][a-zA-Z0-9_]*$/.test(s));
  const group = groups.length ? ` by (${[...new Set(groups)].join(', ')})` : '';
  const expr = `sum${group} (rate(${safeMetric}{status=~"5.."}[${safeWindow}])) / clamp_min(sum${group} (rate(${safeMetric}[${safeWindow}])), 1) > ${safeThreshold}`;
  const safeDescription = String(description).replace(/[\r\n]+/g, ' ').replace(/"/g, '\\"').slice(0, 500);
  return `groups:\n  - name: aabitech-generated-alerts\n    rules:\n      - alert: ${safeName}\n        expr: ${expr}\n        for: ${safeWindow}\n        labels:\n          severity: warning\n        annotations:\n          summary: "${safeName}"\n          description: "${safeDescription}"`;
}
