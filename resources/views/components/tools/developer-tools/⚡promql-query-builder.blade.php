<?php

use Livewire\Component;

new class extends Component {
    // Interactive behavior is handled by the Alpine workspace and its JavaScript module.
};

?>

<div
    class="promql-tool relative space-y-6 rounded-2xl border border-slate-200/80 bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 p-4 text-slate-900 shadow-sm sm:p-6 dark:border-zinc-800/90 dark:from-zinc-950 dark:via-zinc-900/90 dark:to-zinc-950 dark:text-zinc-100"
    x-data="promqlQueryBuilder()"
    @keydown.escape.window="statusMessage = ''"
>
@assets
    <style>
        .promql-tool [x-cloak] {
            display: none !important;
        }

        /* Primary Workspace Navigation Tabs */
        .promql-tool .pq-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid transparent;
            border-radius: 0.65rem;
            padding: 0.5rem 0.9rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: rgb(71 85 105);
            background: transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .promql-tool .pq-tab:hover:not(.is-active) {
            background: rgb(255 255 255 / 0.85);
            color: rgb(15 23 42);
        }
        .dark .promql-tool .pq-tab {
            color: rgb(161 161 170);
        }
        .dark .promql-tool .pq-tab:hover:not(.is-active) {
            background: rgb(39 39 42 / 0.85);
            color: rgb(244 244 245);
        }
        .promql-tool .pq-tab.is-active {
            background: rgb(79 70 229);
            border-color: rgb(79 70 229);
            color: rgb(255 255 255);
            box-shadow: 0 1px 2px 0 rgb(79 70 229 / 0.25);
        }

        /* Secondary Category Filter Pills */
        .promql-tool .pq-pill {
            display: inline-flex;
            align-items: center;
            border: 1px solid rgb(226 232 240);
            border-radius: 9999px;
            padding: 0.3rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgb(71 85 105);
            background: rgb(248 250 252);
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .promql-tool .pq-pill:hover:not(.is-active) {
            border-color: rgb(199 210 254);
            background: rgb(238 242 255 / 0.6);
            color: rgb(67 56 202);
        }
        .dark .promql-tool .pq-pill {
            border-color: rgb(63 63 70);
            background: rgb(24 24 27);
            color: rgb(161 161 170);
        }
        .dark .promql-tool .pq-pill:hover:not(.is-active) {
            border-color: rgb(99 102 241 / 0.5);
            color: rgb(199 210 254);
        }
        .promql-tool .pq-pill.is-active {
            background: rgb(79 70 229);
            border-color: rgb(79 70 229);
            color: rgb(255 255 255);
        }

        /* Form Inputs & Selects */
        .promql-tool .pq-field {
            width: 100%;
            min-width: 0;
            border: 1px solid rgb(203 213 225);
            border-radius: 0.65rem;
            padding: 0.55rem 0.75rem;
            background-color: rgb(255 255 255);
            color: rgb(15 23 42);
            font-size: 0.8125rem;
            line-height: 1.35rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
        }
        .dark .promql-tool .pq-field {
            border-color: rgb(63 63 70);
            background-color: rgb(9 9 11);
            color: rgb(244 244 245);
        }
        .promql-tool .pq-field::placeholder {
            color: rgb(148 163 184);
        }
        .dark .promql-tool .pq-field::placeholder {
            color: rgb(113 113 122);
        }
        .promql-tool .pq-field:focus {
            outline: none;
            border-color: rgb(99 102 241);
            box-shadow: 0 0 0 3px rgb(99 102 241 / 0.15);
        }
        .promql-tool .pq-field:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: rgb(241 245 249);
        }
        .dark .promql-tool .pq-field:disabled {
            background-color: rgb(24 24 27 / 0.6);
        }

        /* Buttons */
        .promql-tool .pq-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border-radius: 0.65rem;
            padding: 0.55rem 0.9rem;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .promql-tool .pq-btn-primary {
            background: rgb(79 70 229);
            color: rgb(255 255 255);
            border: 1px solid rgb(79 70 229);
            box-shadow: 0 1px 2px 0 rgb(79 70 229 / 0.2);
        }
        .promql-tool .pq-btn-primary:hover {
            background: rgb(67 56 202);
            border-color: rgb(67 56 202);
        }
        .promql-tool .pq-btn-secondary {
            border: 1px solid rgb(203 213 225);
            background: rgb(255 255 255);
            color: rgb(51 65 85);
        }
        .promql-tool .pq-btn-secondary:hover {
            background: rgb(248 250 252);
            border-color: rgb(148 163 184);
            color: rgb(15 23 42);
        }
        .dark .promql-tool .pq-btn-secondary {
            border-color: rgb(63 63 70);
            background: rgb(24 24 27);
            color: rgb(212 212 216);
        }
        .dark .promql-tool .pq-btn-secondary:hover {
            background: rgb(39 39 42);
            border-color: rgb(82 82 91);
            color: rgb(255 255 255);
        }

        /* Cards & Code Blocks */
        .promql-tool .pq-card {
            border: 1px solid rgb(226 232 240 / 0.9);
            border-radius: 1rem;
            padding: 1.15rem;
            min-width: 0;
            background: rgb(255 255 255);
            box-shadow: 0 1px 2px 0 rgb(15 23 42 / 0.03);
        }
        .dark .promql-tool .pq-card {
            border-color: rgb(39 39 42);
            background: rgb(24 24 27 / 0.95);
        }
        .promql-tool .pq-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        /* CodeMirror Editor Surface */
        .promql-tool .pq-editor .cm-editor {
            border: 1px solid rgb(203 213 225);
            border-radius: 0.75rem;
            overflow: hidden;
            background: rgb(255 255 255);
            min-height: 150px;
            font-size: 0.875rem;
        }
        .dark .promql-tool .pq-editor .cm-editor {
            border-color: rgb(63 63 70);
            background: rgb(9 9 11);
        }
        .promql-tool .pq-editor .cm-editor.cm-focused {
            outline: none;
            border-color: rgb(99 102 241);
            box-shadow: 0 0 0 3px rgb(99 102 241 / 0.15);
        }
        .promql-tool .pq-editor .cm-content {
            padding: 0.85rem 0;
        }
        .promql-tool .pq-editor .cm-gutters {
            padding-top: 0.85rem;
            border-right: 1px solid rgb(226 232 240);
            background: rgb(248 250 252);
        }
        .dark .promql-tool .pq-editor .cm-gutters {
            border-right-color: rgb(39 39 42);
            background: rgb(18 18 21);
        }

        /* Status Notifications */
        .promql-tool .pq-status {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.8125rem;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .promql-tool .pq-status-success {
            background: rgb(240 253 244);
            border-color: rgb(187 247 208);
            color: rgb(22 101 52);
        }
        .promql-tool .pq-status-error {
            background: rgb(254 242 242);
            border-color: rgb(254 202 202);
            color: rgb(153 27 27);
        }
        .promql-tool .pq-status-warning {
            background: rgb(255 251 235);
            border-color: rgb(253 230 138);
            color: rgb(146 64 14);
        }
        .dark .promql-tool .pq-status-success {
            background: rgb(20 83 45 / 0.35);
            border-color: rgb(22 101 52 / 0.6);
            color: rgb(187 247 208);
        }
        .dark .promql-tool .pq-status-error {
            background: rgb(127 29 29 / 0.35);
            border-color: rgb(153 27 27 / 0.6);
            color: rgb(254 202 202);
        }
        .dark .promql-tool .pq-status-warning {
            background: rgb(120 53 15 / 0.35);
            border-color: rgb(146 64 14 / 0.6);
            color: rgb(253 230 138);
        }
    </style>
    @endassets

    {{-- Top Studio Header --}}
    <header class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-xs backdrop-blur-md sm:p-5 dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="pointer-events-none absolute -top-24 -right-24 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/15" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-emerald-500/10 blur-3xl dark:bg-emerald-500/10" aria-hidden="true"></div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3.5 max-w-2xl">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 via-violet-600 to-emerald-600 text-white shadow-md shadow-indigo-500/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg dark:text-zinc-50">
                            Build, explain and troubleshoot PromQL
                        </h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Browser-based PromQL workspace
                        </span>
                    </div>
                    <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm dark:text-zinc-400">
                        Generate queries from common building blocks, explore templates, inspect explanations and review static diagnostics before using a query in Prometheus.
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <button type="button" class="pq-btn pq-btn-secondary" @click="reset()">
                    <span aria-hidden="true">↺</span>
                    <span>Reset</span>
                </button>
                <button type="button" class="pq-btn pq-btn-primary" @click="copyText(query, 'PromQL query')">
                    <span aria-hidden="true">⧉</span>
                    <span>Copy query</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Top Status Notification Banner (immediately visible on Copy / Reset / Action) --}}
    <div
        x-show="statusMessage"
        x-cloak
        x-transition.opacity.duration.150ms
        class="pq-status"
        :class="statusType === 'success' ? 'pq-status-success' : statusType === 'error' ? 'pq-status-error' : 'pq-status-warning'"
        role="status"
        aria-live="polite"
    >
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                    :class="statusType === 'success' ? 'bg-emerald-200/70 text-emerald-900 dark:bg-emerald-800/60 dark:text-emerald-100' : statusType === 'error' ? 'bg-rose-200/70 text-rose-900 dark:bg-rose-800/60 dark:text-rose-100' : 'bg-amber-200/70 text-amber-900 dark:bg-amber-800/60 dark:text-amber-100'"
                    x-text="statusType === 'success' ? '✓' : '!'"
                ></span>
                <span x-text="statusMessage"></span>
            </div>
            <button
                type="button"
                class="inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-md font-bold opacity-75 transition hover:opacity-100"
                aria-label="Dismiss message"
                @click="statusMessage = ''"
            >
                ×
            </button>
        </div>
    </div>

    {{-- Segmented Studio Navigation Bar --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div
            class="inline-flex flex-wrap gap-1.5 rounded-xl border border-slate-200/90 bg-slate-100/90 p-1.5 dark:border-zinc-800 dark:bg-zinc-900/90"
            role="tablist"
            aria-label="PromQL tool workspace"
        >
            <button
                type="button"
                role="tab"
                class="pq-tab"
                :class="activeTab === 'build' ? 'is-active' : ''"
                :aria-selected="activeTab === 'build'"
                @click="activeTab = 'build'"
            >
                <svg class="h-4 w-4 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                <span>Query builder</span>
            </button>

            <button
                type="button"
                role="tab"
                class="pq-tab"
                :class="activeTab === 'explain' ? 'is-active' : ''"
                :aria-selected="activeTab === 'explain'"
                @click="activeTab = 'explain'"
            >
                <svg class="h-4 w-4 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <span>Explain &amp; lint</span>
                <span
                    x-show="diagnostics && diagnostics.length > 0"
                    x-cloak
                    class="rounded-full px-1.5 py-0.2 text-[10px] font-bold"
                    :class="activeTab === 'explain' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300'"
                    x-text="diagnostics.length"
                ></span>
            </button>

            <button
                type="button"
                role="tab"
                class="pq-tab"
                :class="activeTab === 'templates' ? 'is-active' : ''"
                :aria-selected="activeTab === 'templates'"
                @click="activeTab = 'templates'"
            >
                <svg class="h-4 w-4 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                <span>Query templates</span>
            </button>

            <button
                type="button"
                role="tab"
                class="pq-tab"
                :class="activeTab === 'alerts' ? 'is-active' : ''"
                :aria-selected="activeTab === 'alerts'"
                @click="activeTab = 'alerts'; if (!alertYaml) generateAlert()"
            >
                <svg class="h-4 w-4 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span>Alert rule helper</span>
            </button>
        </div>

        <div class="hidden items-center gap-2 text-xs text-slate-500 xl:flex dark:text-zinc-400">
            <span class="inline-block h-2 w-2 rounded-full bg-indigo-500"></span>
            <span>Left pane configures mode &middot; Right pane stays synced with editor</span>
        </div>
    </div>

    {{-- Main Two-Column Studio Grid --}}
    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)]">

        {{-- TAB 1: VISUAL QUERY BUILDER --}}
        <section class="space-y-4" x-show="activeTab === 'build'" x-cloak aria-label="Visual query builder">
            <div class="pq-card space-y-5">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5 dark:border-zinc-800">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Build a query</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Compose metric selectors, label filters, range functions, and aggregations.</p>
                    </div>
                    <span class="rounded-md border border-indigo-200/80 bg-indigo-50/80 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300">
                        Structured inputs
                    </span>
                </div>

                {{-- Step 1: Metric Name --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="pq-metric" class="text-xs font-bold tracking-wide text-slate-700 uppercase dark:text-zinc-300">
                            1. Metric name
                        </label>
                        <span class="font-mono text-[11px] text-slate-400 dark:text-zinc-500">Time series identifier</span>
                    </div>
                    <input
                        id="pq-metric"
                        type="text"
                        class="pq-field pq-code font-medium"
                        x-model="metric"
                        placeholder="http_requests_total"
                        autocomplete="off"
                        spellcheck="false"
                    >
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-zinc-400">
                        Use a metric that exists in your Prometheus environment (e.g., <code class="font-mono text-indigo-600 dark:text-indigo-400">http_requests_total</code>, <code class="font-mono text-indigo-600 dark:text-indigo-400">node_cpu_seconds_total</code>).
                    </p>
                </div>

                {{-- Step 2: Label Matchers --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="mb-2.5 flex items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-bold tracking-wide text-slate-700 uppercase dark:text-zinc-300">
                                2. Label matchers
                            </h4>
                            <p class="text-[11px] text-slate-500 dark:text-zinc-400">Filter series by exact match (<code class="font-mono">=</code>, <code class="font-mono">!=</code>) or regex (<code class="font-mono">=~</code>, <code class="font-mono">!~</code>).</p>
                        </div>
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:border-indigo-800/70 dark:bg-indigo-950/70 dark:text-indigo-300 dark:hover:bg-indigo-900/60"
                            @click="addMatcher()"
                        >
                            <span>+ Add matcher</span>
                        </button>
                    </div>

                    <template x-if="matchers.length === 0">
                        <p class="rounded-lg border border-dashed border-slate-200 bg-white/80 p-3 text-center text-xs text-slate-500 dark:border-zinc-800 dark:bg-zinc-900/50 dark:text-zinc-400">
                            No label filters configured. Click <strong>+ Add matcher</strong> to narrow the selected series.
                        </p>
                    </template>

                    <div class="space-y-2">
                        <template x-for="matcher in matchers" :key="matcher.id">
                            <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto] items-center gap-2 rounded-lg border border-slate-200/70 bg-white p-2 dark:border-zinc-800 dark:bg-zinc-900">
                                <input
                                    class="pq-field pq-code"
                                    :aria-label="'Label name ' + matcher.id"
                                    x-model="matcher.label"
                                    placeholder="label (e.g. job)"
                                    spellcheck="false"
                                >
                                <select
                                    class="pq-field pq-code !w-auto font-bold text-indigo-600 dark:text-indigo-400"
                                    :aria-label="'Matcher operator ' + matcher.id"
                                    x-model="matcher.operator"
                                >
                                    <option value="=">=</option>
                                    <option value="!=">!=</option>
                                    <option value="=~">=~</option>
                                    <option value="!~">!~</option>
                                </select>
                                <input
                                    class="pq-field pq-code"
                                    :aria-label="'Label value ' + matcher.id"
                                    x-model="matcher.value"
                                    placeholder="value (e.g. api)"
                                >
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-transparent text-base font-bold text-slate-400 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 dark:text-zinc-500 dark:hover:border-rose-900/60 dark:hover:bg-rose-950/50 dark:hover:text-rose-400"
                                    :aria-label="'Remove matcher ' + matcher.id"
                                    title="Remove matcher"
                                    @click="removeMatcher(matcher.id)"
                                >
                                    ×
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Step 3: Range Function & Window --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold tracking-wide text-slate-700 uppercase dark:text-zinc-300">
                            <input
                                type="checkbox"
                                class="h-4 w-4 cursor-pointer rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-900"
                                x-model="useFunction"
                            >
                            <span>3. Apply range function</span>
                        </label>
                        <span
                            class="rounded px-2 py-0.5 font-mono text-[10px] font-semibold"
                            :class="useFunction ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-slate-200/70 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400'"
                            x-text="useFunction ? functionName + '(...[' + range + '])' : 'Disabled'"
                        ></span>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2" :class="!useFunction ? 'opacity-60' : ''">
                        <div>
                            <label for="pq-function" class="mb-1 block text-xs font-medium text-slate-600 dark:text-zinc-400">Range function</label>
                            <select id="pq-function" class="pq-field" x-model="functionName" :disabled="!useFunction">
                                <template x-for="fn in functions.filter(f => f.kind === 'Range function')" :key="fn.value">
                                    <option :value="fn.value" x-text="fn.label"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label for="pq-range" class="mb-1 block text-xs font-medium text-slate-600 dark:text-zinc-400">Range window</label>
                            <select id="pq-range" class="pq-field" x-model="range" :disabled="!useFunction">
                                <option value="1m">1 minute (1m)</option>
                                <option value="5m">5 minutes (5m)</option>
                                <option value="10m">10 minutes (10m)</option>
                                <option value="15m">15 minutes (15m)</option>
                                <option value="30m">30 minutes (30m)</option>
                                <option value="1h">1 hour (1h)</option>
                                <option value="6h">6 hours (6h)</option>
                                <option value="24h">24 hours (24h)</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Step 4: Aggregation Operator --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="flex items-center justify-between gap-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold tracking-wide text-slate-700 uppercase dark:text-zinc-300">
                            <input
                                type="checkbox"
                                class="h-4 w-4 cursor-pointer rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-900"
                                x-model="useAggregation"
                            >
                            <span>4. Aggregate results</span>
                        </label>
                        <span
                            class="rounded px-2 py-0.5 font-mono text-[10px] font-semibold"
                            :class="useAggregation ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200/70 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400'"
                            x-text="useAggregation ? aggregation + (groupBy ? ' by (' + groupBy + ')' : '') : 'Optional'"
                        ></span>
                    </div>

                    <div x-show="useAggregation" x-cloak class="mt-3 grid gap-3 border-t border-slate-200/70 pt-3 sm:grid-cols-2 dark:border-zinc-800">
                        <div>
                            <label for="pq-aggregation" class="mb-1 block text-xs font-medium text-slate-600 dark:text-zinc-400">Aggregation</label>
                            <select id="pq-aggregation" class="pq-field pq-code" x-model="aggregation">
                                <option value="sum">sum</option>
                                <option value="avg">avg</option>
                                <option value="min">min</option>
                                <option value="max">max</option>
                                <option value="count">count</option>
                                <option value="stddev">stddev</option>
                                <option value="stdvar">stdvar</option>
                            </select>
                        </div>
                        <div>
                            <label for="pq-groupby" class="mb-1 block text-xs font-medium text-slate-600 dark:text-zinc-400">Group by labels</label>
                            <input id="pq-groupby" class="pq-field pq-code" x-model="groupBy" placeholder="job, instance">
                            <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">Comma-separated label names.</p>
                        </div>
                    </div>
                </div>

                {{-- Builder Action Buttons --}}
                <div class="flex flex-col gap-2 sm:flex-row">
                    <button
                        type="button"
                        class="pq-btn pq-btn-secondary flex-1"
                        @click="updateFromBuilder()"
                    >
                        <span>Update editor</span>
                    </button>
                    <button
                        type="button"
                        class="pq-btn pq-btn-primary flex-1"
                        @click="updateFromBuilder(); activeTab = 'explain'"
                    >
                        <span>Generate &amp; explain query</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- TAB 2: QUERY TEMPLATES --}}
        <section class="space-y-4" x-show="activeTab === 'templates'" x-cloak aria-label="PromQL query templates">
            <div class="pq-card space-y-4">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-zinc-800">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Start from a common query</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Load curated PromQL patterns for HTTP traffic, node resources, targets, and SLOs.</p>
                    </div>
                    <span class="rounded-md bg-slate-100 px-2.5 py-0.5 font-mono text-xs font-semibold text-slate-700 dark:bg-zinc-800 dark:text-zinc-300" x-text="filteredTemplates.length + ' templates'"></span>
                </div>

                <div class="relative">
                    <input
                        type="search"
                        class="pq-field"
                        x-model="templateSearch"
                        placeholder="Search templates, metrics or use cases…"
                        aria-label="Search query templates"
                    >
                </div>

                {{-- Category Filter Pills (distinct from main tabs) --}}
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="category in categories" :key="category">
                        <button
                            type="button"
                            class="pq-pill"
                            :class="selectedCategory === category ? 'is-active' : ''"
                            @click="selectedCategory = category"
                            x-text="category"
                        ></button>
                    </template>
                </div>

                <div class="max-h-[540px] space-y-3 overflow-y-auto pr-1">
                    <template x-for="template in filteredTemplates" :key="template.id">
                        <article class="group rounded-xl border border-slate-200/90 bg-slate-50/40 p-3.5 transition hover:border-indigo-300 hover:bg-white dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:border-indigo-800/70 dark:hover:bg-zinc-900">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="template.name"></h4>
                                    <span class="mt-1 inline-block rounded bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-text="template.category"></span>
                                </div>
                                <button
                                    type="button"
                                    class="pq-btn pq-btn-secondary !px-3 !py-1.5 text-xs group-hover:border-indigo-600 group-hover:bg-indigo-600 group-hover:text-white dark:group-hover:border-indigo-500 dark:group-hover:bg-indigo-500"
                                    @click="loadTemplate(template)"
                                >
                                    Use template
                                </button>
                            </div>
                            <pre class="pq-code mt-3 overflow-x-auto rounded-lg border border-slate-200/80 bg-slate-900 p-3 text-xs leading-5 text-indigo-100 dark:border-zinc-800 dark:bg-zinc-950" x-text="template.query"></pre>
                            <p class="mt-2.5 text-xs leading-5 text-slate-600 dark:text-zinc-400" x-text="template.description"></p>
                        </article>
                    </template>

                    <div x-show="filteredTemplates.length === 0" class="rounded-xl border border-dashed border-slate-200 py-8 text-center dark:border-zinc-800">
                        <p class="text-sm font-medium text-slate-600 dark:text-zinc-400">No templates match that search.</p>
                        <button
                            type="button"
                            class="mt-2 text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                            @click="templateSearch = ''; selectedCategory = 'All'"
                        >
                            Clear search filter
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- TAB 3: EXPLAIN & LINT --}}
        <section class="space-y-4" x-show="activeTab === 'explain'" x-cloak aria-label="PromQL explanation and diagnostics">
            <div class="pq-card space-y-4">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-zinc-800">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Explain any PromQL expression</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">
                            Edit the query on the right. The explanation and static checks update from the current expression.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="pq-btn pq-btn-secondary !px-3 !py-1.5 text-xs"
                        @click="format()"
                    >
                        Normalize spacing
                    </button>
                </div>

                {{-- High-Level Summary Card --}}
                <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/50 p-3.5 text-sm leading-6 text-slate-800 dark:border-indigo-900/50 dark:bg-indigo-950/30 dark:text-zinc-200">
                    <span class="mb-1 block text-[11px] font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Expression Summary</span>
                    <p x-text="explanation.summary"></p>
                </div>

                {{-- Step-by-Step Breakdown --}}
                <div class="space-y-2.5" x-show="explanation.parts && explanation.parts.length > 0">
                    <h4 class="text-xs font-bold tracking-wide text-slate-500 uppercase dark:text-zinc-400">Component Breakdown</h4>
                    <template x-for="(part, index) in explanation.parts" :key="index">
                        <div class="rounded-xl border border-slate-200/80 border-l-4 border-l-indigo-500 bg-slate-50/50 p-3 dark:border-zinc-800 dark:border-l-indigo-400 dark:bg-zinc-950/60">
                            <h5 class="text-xs font-bold text-slate-900 dark:text-zinc-100" x-text="part.title"></h5>
                            <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-zinc-300" x-text="part.detail"></p>
                        </div>
                    </template>
                </div>

                {{-- Static Diagnostics Section --}}
                <div class="border-t border-slate-200 pt-4 dark:border-zinc-800">
                    <div class="mb-2.5 flex items-center justify-between">
                        <h4 class="text-xs font-bold tracking-wide text-slate-700 uppercase dark:text-zinc-300">Static diagnostics</h4>
                        <span
                            class="rounded-full px-2 py-0.5 text-[11px] font-semibold"
                            :class="diagnostics.length > 0 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300'"
                            x-text="diagnostics.length + ' ' + (diagnostics.length === 1 ? 'finding' : 'findings')"
                        ></span>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(diagnostic, index) in diagnostics" :key="index">
                            <div
                                class="rounded-xl border p-3.5"
                                :class="diagnostic.severity === 'warning'
                                    ? 'border-amber-200/90 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/30'
                                    : 'border-slate-200 bg-slate-50 dark:border-zinc-800 dark:bg-zinc-950/60'"
                            >
                                <div class="flex items-start gap-2.5">
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                                        :class="diagnostic.severity === 'warning'
                                            ? 'bg-amber-200/80 text-amber-900 dark:bg-amber-900/70 dark:text-amber-200'
                                            : 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'"
                                        x-text="diagnostic.severity === 'warning' ? '!' : 'i'"
                                    ></span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900 dark:text-zinc-100" x-text="diagnostic.title"></p>
                                        <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-zinc-300" x-text="diagnostic.message"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- TAB 4: ALERT RULE HELPER --}}
        <section class="space-y-4" x-show="activeTab === 'alerts'" x-cloak aria-label="Prometheus alert rule helper">
            <div class="pq-card space-y-4">
                <div class="border-b border-slate-100 pb-3 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Generate an alert-rule draft</h3>
                    <p class="mt-0.5 text-xs leading-5 text-slate-500 dark:text-zinc-400">
                        Creates a YAML rule draft for a common HTTP 5xx error ratio. Review the metric labels, expression and threshold before deployment.
                    </p>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="pq-alert-name" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Alert name</label>
                        <input id="pq-alert-name" class="pq-field pq-code" x-model="alertName">
                    </div>
                    <div>
                        <label for="pq-alert-metric" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Counter metric</label>
                        <input id="pq-alert-metric" class="pq-field pq-code" x-model="alertMetric">
                    </div>
                    <div>
                        <div class="mb-1 flex items-center justify-between">
                            <label for="pq-alert-threshold" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Error ratio threshold</label>
                            <span class="font-mono text-[11px] font-bold text-indigo-600 dark:text-indigo-400" x-text="(Number(alertThreshold || 0) * 100).toFixed(1) + '%'"></span>
                        </div>
                        <input id="pq-alert-threshold" class="pq-field pq-code" type="number" min="0" max="1" step="0.01" x-model="alertThreshold">
                        <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">0.05 means 5% error rate.</p>
                    </div>
                    <div>
                        <label for="pq-alert-window" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Evaluation window</label>
                        <select id="pq-alert-window" class="pq-field pq-code" x-model="alertWindow">
                            <option value="1m">1m</option>
                            <option value="5m">5m</option>
                            <option value="10m">10m</option>
                            <option value="15m">15m</option>
                            <option value="30m">30m</option>
                            <option value="1h">1h</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="pq-alert-group" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Group by labels</label>
                        <input id="pq-alert-group" class="pq-field pq-code" x-model="alertGroupBy" placeholder="job">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="pq-alert-description" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Alert description</label>
                        <textarea id="pq-alert-description" class="pq-field" rows="2" x-model="alertDescription"></textarea>
                    </div>
                </div>

                <button type="button" class="pq-btn pq-btn-primary w-full" @click="generateAlert()">
                    Generate YAML draft
                </button>

                <template x-if="alertYaml">
                    <div class="space-y-2.5 pt-1">
                        <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950">
                            <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-3.5 py-2">
                                <div class="flex items-center gap-1.5 font-mono text-xs text-slate-300">
                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                    <span class="ml-1.5 font-semibold">Generated rule draft (alert-rules.yml)</span>
                                </div>
                                <button
                                    type="button"
                                    class="cursor-pointer rounded-md border border-indigo-500/40 bg-indigo-500/20 px-2.5 py-1 text-xs font-semibold text-indigo-200 transition hover:bg-indigo-500/30"
                                    @click="copyText(alertYaml, 'Alert YAML')"
                                >
                                    Copy YAML
                                </button>
                            </div>
                            <pre class="pq-code max-h-96 overflow-auto p-4 text-xs leading-6 text-slate-100" x-text="alertYaml"></pre>
                        </div>

                        <p class="rounded-lg border border-amber-200/80 bg-amber-50/70 px-3 py-2 text-xs leading-5 text-amber-800 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-300">
                            This is a template, not a verified production alert. Ensure your counter's status label and series semantics match the expression; validate the YAML with your Prometheus version.
                        </p>
                    </div>
                </template>
            </div>
        </section>

        {{-- RIGHT COLUMN: ALWAYS-VISIBLE PROMQL EDITOR & QUERY REVIEW --}}
        <section class="space-y-4" aria-label="PromQL query editor and output">
            <div class="pq-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-zinc-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">PromQL editor</h3>
                            <span class="rounded bg-indigo-50 px-2 py-0.5 font-mono text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-text="(query ? query.length : 0) + ' chars'"></span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">
                            Syntax highlighting, autocomplete and parser diagnostics
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="cursor-pointer rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="format()"
                            title="Normalize spacing in editor"
                        >
                            Format
                        </button>
                        <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                            No live server connection
                        </span>
                    </div>
                </div>

                {{-- CodeMirror Mount Container --}}
                <div class="pq-editor" data-promql-editor role="region" aria-label="PromQL code editor"></div>

                <div x-show="editorError" x-cloak class="pq-status pq-status-warning" x-text="editorError"></div>

                <template x-if="editorError">
                    <textarea
                        class="pq-field pq-code"
                        rows="8"
                        x-model="query"
                        aria-label="PromQL query text fallback"
                        spellcheck="false"
                    ></textarea>
                </template>

                {{-- Editor Action Toolbar --}}
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <button type="button" class="pq-btn pq-btn-primary" @click="activeTab = 'explain'">
                        <span>Explain query</span>
                    </button>
                    <button type="button" class="pq-btn pq-btn-secondary" @click="copyText(query, 'PromQL query')">
                        <span>Copy query</span>
                    </button>
                    <button type="button" class="pq-btn pq-btn-secondary" @click="useCurrentQueryInAlert()">
                        <span>Use in alert helper</span>
                    </button>
                </div>

                <p class="text-xs leading-5 text-slate-500 dark:text-zinc-400">
                    Parser diagnostics validate syntax only. They cannot confirm that a metric or label exists, that the query returns data, or that it is efficient for your environment.
                </p>
            </div>

            {{-- Query Review Guidance Card --}}
            <div class="pq-card space-y-3.5">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Query review</h3>

                <div class="grid gap-3 sm:grid-cols-3 xl:grid-cols-1">
                    <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3 dark:border-zinc-800/80 dark:bg-zinc-950/50">
                        <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100/80 text-sm font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">✓</span>
                        <div>
                            <p class="text-xs font-bold text-slate-900 dark:text-zinc-100">Syntax feedback</p>
                            <p class="mt-0.5 text-xs leading-5 text-slate-600 dark:text-zinc-400">
                                Use the editor's parser diagnostics to spot malformed expressions before testing them against Prometheus.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3 dark:border-zinc-800/80 dark:bg-zinc-950/50">
                        <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100/80 text-sm font-bold text-amber-700 dark:bg-amber-950 dark:text-amber-300">!</span>
                        <div>
                            <p class="text-xs font-bold text-slate-900 dark:text-zinc-100">Rule-based warnings</p>
                            <p class="mt-0.5 text-xs leading-5 text-slate-600 dark:text-zinc-400">
                                Heuristics highlight common pitfalls, but a warning is not always an error and an empty warning list does not guarantee correctness.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3 dark:border-zinc-800/80 dark:bg-zinc-950/50">
                        <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100/80 text-sm font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">⌘</span>
                        <div>
                            <p class="text-xs font-bold text-slate-900 dark:text-zinc-100">Copy and adapt</p>
                            <p class="mt-0.5 text-xs leading-5 text-slate-600 dark:text-zinc-400">
                                Copy a query into Prometheus or Grafana and validate it with your actual metric names, labels, scrape interval and data.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Bottom Privacy & Local Processing Notice --}}
    <div class="flex items-start gap-3 rounded-xl border border-slate-200/90 bg-slate-50/80 p-4 text-xs leading-5 text-slate-600 sm:text-sm dark:border-zinc-800 dark:bg-zinc-900/70 dark:text-zinc-400">
        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">i</span>
        <p>
            <strong class="font-semibold text-slate-800 dark:text-zinc-200">Important:</strong>
            This workspace builds and reviews PromQL locally in your browser. It does not connect to your Prometheus server, inspect your metrics, execute queries or guarantee alert correctness. Always validate generated expressions against your own instrumentation and Prometheus version.
        </p>
    </div>
</div>