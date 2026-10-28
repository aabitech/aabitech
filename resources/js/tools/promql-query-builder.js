import { basicSetup } from 'codemirror';
import { EditorState } from '@codemirror/state';
import { EditorView } from '@codemirror/view';
import { PromQLExtension } from '@prometheus-io/codemirror-promql';
import { PROMQL_TEMPLATES, FUNCTIONS, buildQuery, explainQuery, lintQuery, formatQuery, buildAlertRule } from './promql-query-builder-core.js';

window.promqlQueryBuilder = function promqlQueryBuilder() {
  return {
    activeTab: 'build',
    query: 'sum by (job) (rate(http_requests_total[5m]))',
    metric: 'http_requests_total',
    functionName: 'rate',
    range: '5m',
    aggregation: 'sum',
    groupBy: 'job',
    useFunction: true,
    useAggregation: true,
    matchers: [{ id: 1, label: 'status', operator: '=~', value: '2..|3..' }],
    nextMatcherId: 2,
    templates: PROMQL_TEMPLATES,
    functions: FUNCTIONS,
    templateSearch: '',
    selectedCategory: 'All',
    alertName: 'HighErrorRate',
    alertMetric: 'http_requests_total',
    alertThreshold: '0.05',
    alertWindow: '5m',
    alertGroupBy: 'job',
    alertDescription: 'The HTTP error ratio is above the configured threshold.',
    alertYaml: '',
    copied: false,
    statusMessage: '',
    statusType: 'info',
    editor: null,
    editorSyncing: false,
    editorError: '',
    init() {
      this.$nextTick(() => this.mountEditor());
      this.$watch('metric', () => this.updateFromBuilder());
      this.$watch('functionName', () => this.updateFromBuilder());
      this.$watch('range', () => this.updateFromBuilder());
      this.$watch('aggregation', () => this.updateFromBuilder());
      this.$watch('groupBy', () => this.updateFromBuilder());
      this.$watch('useFunction', () => this.updateFromBuilder());
      this.$watch('useAggregation', () => this.updateFromBuilder());
      this.$watch('matchers', () => this.updateFromBuilder());
    },
    mountEditor() {
      const host = this.$root.querySelector('[data-promql-editor]');
      if (!host || this.editor) return;
      try {
        const extension = new PromQLExtension().activateLinter(true).activateCompletion(true);
        const state = EditorState.create({
          doc: this.query,
          extensions: [basicSetup, extension.asExtension(), EditorView.updateListener.of(update => {
            if (update.docChanged && !this.editorSyncing) {
              this.query = update.state.doc.toString();
              this.statusMessage = '';
            }
          }), EditorView.lineWrapping, EditorView.theme({
            '&': { fontSize: '13px', minHeight: '220px' },
            '.cm-scroller': { fontFamily: 'ui-monospace, SFMono-Regular, Menlo, monospace', lineHeight: '1.65' },
            '.cm-gutters': { backgroundColor: 'transparent', borderRight: '1px solid #e2e8f0' },
            '&.cm-focused': { outline: '2px solid transparent' },
          })],
        });
        this.editor = new EditorView({ state, parent: host });
      } catch (error) {
        this.editorError = 'The enhanced editor could not load. You can still use the query text field below.';
        console.error('[AabiTech PromQL] Editor initialization failed:', error);
      }
    },
    syncEditor() {
      if (!this.editor) return;
      const current = this.editor.state.doc.toString();
      if (current === this.query) return;
      this.editorSyncing = true;
      this.editor.dispatch({ changes: { from: 0, to: current.length, insert: this.query } });
      this.editorSyncing = false;
    },
    updateFromBuilder() {
      if (!this.metric || !/^[a-zA-Z_:][a-zA-Z0-9_:]*$/.test(this.metric.trim())) return;
      const generated = buildQuery({
        metric: this.metric, matchers: this.matchers, functionName: this.functionName,
        range: this.range, aggregation: this.aggregation, groupBy: this.groupBy,
        useFunction: this.useFunction, useAggregation: this.useAggregation,
      });
      if (generated) {
        this.query = generated;
        this.syncEditor();
      }
    },
    addMatcher() {
      this.matchers.push({ id: this.nextMatcherId++, label: 'job', operator: '=', value: 'api' });
    },
    removeMatcher(id) { this.matchers = this.matchers.filter(m => m.id !== id); },
    loadTemplate(template) {
      this.query = template.query;
      this.metric = (template.query.match(/[a-zA-Z_:][a-zA-Z0-9_:]*/) || ['http_requests_total'])[0];
      this.syncEditor();
      this.statusMessage = `Loaded template: ${template.name}`;
      this.statusType = 'success';
      this.activeTab = 'explain';
    },
    get categories() { return ['All', ...new Set(this.templates.map(t => t.category))]; },
    get filteredTemplates() {
      const search = this.templateSearch.toLowerCase().trim();
      return this.templates.filter(t => (this.selectedCategory === 'All' || t.category === this.selectedCategory) && (!search || `${t.name} ${t.query} ${t.description} ${t.category}`.toLowerCase().includes(search)));
    },
    get explanation() { return explainQuery(this.query); },
    get diagnostics() { return lintQuery(this.query); },
    get syntaxStatus() {
      if (!this.query.trim()) return { label: 'Waiting for query', type: 'info' };
      if (this.editorError) return { label: 'Basic checks only', type: 'warning' };
      // The CodeMirror parser is the syntax authority; local rules are explicitly advisory.
      return { label: 'Review parser diagnostics in editor', type: 'info' };
    },
    format() { this.query = formatQuery(this.query); this.syncEditor(); this.notify('Query whitespace normalized.', 'success'); },
    async copyText(text, label = 'Query') {
      try {
        if (!navigator.clipboard?.writeText) throw new Error('Clipboard API unavailable');
        await navigator.clipboard.writeText(text);
        this.notify(`${label} copied to clipboard.`, 'success');
      } catch (error) {
        this.notify('Clipboard access was blocked. Select the text and copy it manually.', 'error');
      }
    },
    generateAlert() {
      this.alertYaml = buildAlertRule({ alertName: this.alertName, metric: this.alertMetric, threshold: this.alertThreshold, window: this.alertWindow, groupBy: this.alertGroupBy, description: this.alertDescription });
    },
    useCurrentQueryInAlert() {
      this.alertYaml = `# Review and adapt this expression before deploying it.\n# Source query:\n# ${this.query.replace(/\n/g, '\n# ')}\n\n# Add this expression to a Prometheus rule group after validating metric names and labels.`;
      this.activeTab = 'alerts';
    },
    reset() {
      this.query = 'sum by (job) (rate(http_requests_total[5m]))';
      this.metric = 'http_requests_total'; this.functionName = 'rate'; this.range = '5m';
      this.aggregation = 'sum'; this.groupBy = 'job'; this.useFunction = true; this.useAggregation = true;
      this.matchers = [{ id: this.nextMatcherId++, label: 'status', operator: '=~', value: '2..|3..' }];
      this.syncEditor(); this.notify('Builder reset to the default example.', 'success');
    },
    notify(message, type = 'info') { this.statusMessage = message; this.statusType = type; },
    destroy() { if (this.editor) { this.editor.destroy(); this.editor = null; } },
  };
};
