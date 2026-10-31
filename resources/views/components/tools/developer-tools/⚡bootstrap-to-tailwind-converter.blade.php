<?php

use Livewire\Component;

new class extends Component {
    //
};

?>

<div
    x-data="bootstrapToTailwindConverter"
    x-init="convert()"
    class="bt-converter w-full space-y-2.5"
    aria-label="Bootstrap to Tailwind CSS Converter Workspace"
>
    <style>
        .bt-converter [x-cloak] { display: none !important; }
        .bt-converter .bt-toolbar { scrollbar-width: none; -ms-overflow-style: none; }
        .bt-converter .bt-toolbar::-webkit-scrollbar { display: none; }
        .bt-converter .bt-tab { transition: color .16s ease, background-color .16s ease, border-color .16s ease, box-shadow .16s ease; white-space: nowrap; }
        .bt-converter .bt-tab:hover { background: rgb(238 242 255); color: rgb(67 56 202); }
        .bt-converter .bt-tab.is-active { background: rgb(79 70 229); color: white; border-color: rgb(79 70 229); box-shadow: 0 1px 2px rgb(15 23 42 / .12); }
        .bt-converter .bt-action { transition: transform .12s ease, background-color .16s ease, border-color .16s ease, box-shadow .16s ease; white-space: nowrap; }
        .bt-converter .bt-action:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 2px 8px rgb(15 23 42 / .08); }
        .bt-converter .bt-action:active:not(:disabled) { transform: translateY(0) scale(.98); }
        .bt-converter .bt-action:focus-visible, .bt-converter .bt-tab:focus-visible { outline: 2px solid rgb(99 102 241 / .85); outline-offset: 2px; }
        .bt-converter .bt-editor-shell { position: relative; min-height: 22rem; overflow: hidden; background: #0b1220; }
        .bt-converter .bt-highlight, .bt-converter .bt-code-input { box-sizing: border-box; width: 100%; min-height: 22rem; margin: 0; padding: .85rem 1rem; border: 0; font: 13px/1.65 ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; letter-spacing: 0; tab-size: 2; white-space: pre; overflow: auto; overflow-wrap: normal; word-break: normal; }
        .bt-converter .bt-highlight { position: absolute; inset: 0; color: #e2e8f0; pointer-events: none; scrollbar-width: none; }
        .bt-converter .bt-highlight code { display: block; min-height: 100%; font: inherit; }
        .bt-converter .bt-code-input { position: relative; display: block; resize: vertical; background: transparent; color: transparent; -webkit-text-fill-color: transparent; caret-color: #f8fafc; outline: none; }
        .bt-converter .bt-code-input:focus-visible { box-shadow: inset 0 0 0 2px rgb(129 140 248 / .85); }
        .bt-converter .bt-code-input::selection { background: rgb(99 102 241 / .45); -webkit-text-fill-color: transparent; }
        .bt-converter .bt-syntax-comment { color: #94a3b8; font-style: italic; }
        .bt-converter .bt-syntax-doctype { color: #c084fc; }
        .bt-converter .bt-syntax-punctuation { color: #cbd5e1; }
        .bt-converter .bt-syntax-tag { color: #7dd3fc; }
        .bt-converter .bt-syntax-attr { color: #c4b5fd; }
        .bt-converter .bt-syntax-class { color: #86efac; }
        .bt-converter .bt-syntax-string { color: #fcd34d; }
        .bt-converter .bt-syntax-value { color: #fda4af; }
        .bt-converter .bt-editor-head { background: #111c2f; color: #f1f5f9; border-color: #263449; }
        .bt-converter .bt-editor-foot { background: #0f172a; color: #cbd5e1; border-color: #263449; }
        .bt-converter .bt-dot { display:inline-block; width:.5rem; height:.5rem; border-radius:9999px; }
        .bt-converter .bt-diagnostic { overflow-wrap: anywhere; }
        @media (prefers-reduced-motion: reduce) {
            .bt-converter .bt-tab, .bt-converter .bt-action { transition: none; }
            .bt-converter .bt-action:hover:not(:disabled) { transform: none; }
        }
        @media (max-width: 640px) {
            .bt-converter .bt-editor-shell, .bt-converter .bt-highlight, .bt-converter .bt-code-input { min-height: 18rem; }
            .bt-converter .bt-highlight, .bt-converter .bt-code-input { padding: .75rem; font-size: 12px; }
        }
    </style>

    <!-- Live region for screen-reader announcements -->
    <div class="sr-only" aria-live="polite" aria-atomic="true">
        <span x-text="copyMessage || sourceCopyMessage"></span>
    </div>

    <!-- Compact Top Header Strip: Title on Left, Version & JSX Controls in One Row on Right -->
    <header class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-gradient-to-r from-white to-indigo-50/40 px-3.5 py-2.5 lg:flex-row lg:items-center lg:justify-between dark:border-slate-800 dark:from-slate-900 dark:to-indigo-950/20">
        <div class="flex min-w-0 flex-wrap items-center gap-x-2.5 gap-y-1">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8 8-4 4 4 4m8-8 4 4-4 4M14 4l-4 16"/></svg>
            </span>
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Convert Bootstrap 4 &amp; 5 HTML to Tailwind CSS v3 &amp; v4</h2>
            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">100% Local Browser Engine</span>
            <p class="w-full text-xs text-slate-500 xl:w-auto dark:text-slate-400">Instant utility, responsive grid &amp; spacing converter with zero server uploads.</p>
        </div>

        <div class="bt-toolbar flex shrink-0 items-center gap-2 overflow-x-auto" role="group" aria-label="Framework version and JSX output settings">
            <label for="bt-bootstrap-version" class="sr-only">Bootstrap source version</label>
            <select id="bt-bootstrap-version" x-model="bootstrapVersion" @change="convert()" aria-label="Bootstrap source version" class="cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-900 shadow-xs transition hover:border-indigo-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                <option value="4">Bootstrap 4</option>
                <option value="5">Bootstrap 5</option>
            </select>

            <span class="text-xs font-bold text-slate-400" aria-hidden="true">&rarr;</span>

            <label for="bt-tailwind-version" class="sr-only">Tailwind CSS target version</label>
            <select id="bt-tailwind-version" x-model="tailwindVersion" @change="convert()" aria-label="Tailwind CSS target version" class="cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-900 shadow-xs transition hover:border-indigo-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                <option value="3">Tailwind CSS 3</option>
                <option value="4">Tailwind CSS 4</option>
            </select>

            <button
                type="button"
                @click="toggleJsxMode()"
                :aria-pressed="jsxMode.toString()"
                aria-label="Toggle React JSX className output mode"
                :class="jsxMode ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white text-slate-800 hover:border-indigo-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200'"
                class="bt-action inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-semibold shadow-xs"
            >
                <span x-text="jsxMode ? 'JSX: className' : 'HTML: class'"></span>
                <span class="rounded px-1 py-0.2 text-[10px] font-bold uppercase" :class="jsxMode ? 'bg-indigo-800 text-indigo-100' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'" x-text="jsxMode ? 'ON' : 'OFF'"></span>
            </button>
        </div>
    </header>

    <!-- Single-Row Unified Navigation Tabs & Context Action Buttons -->
    <div class="bt-toolbar flex items-center justify-between gap-2 overflow-x-auto border-b border-slate-200 pb-2 dark:border-slate-800">
        <!-- View Tabs (Left) -->
        <div class="flex shrink-0 items-center gap-1" role="tablist" aria-label="Bootstrap to Tailwind converter views">
            <button
                type="button"
                id="bt-tab-converter"
                role="tab"
                aria-controls="bt-panel-converter"
                :aria-selected="(activeTab === 'converter').toString()"
                :tabindex="activeTab === 'converter' ? 0 : -1"
                :class="activeTab === 'converter' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'"
                class="bt-tab cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-semibold"
                @click="setTab('converter')"
                @keydown.arrow-right.prevent="setTab('preview'); $el.nextElementSibling.focus()"
            >Converter</button>
            <button
                type="button"
                id="bt-tab-preview"
                role="tab"
                aria-controls="bt-panel-preview"
                :aria-selected="(activeTab === 'preview').toString()"
                :tabindex="activeTab === 'preview' ? 0 : -1"
                :class="activeTab === 'preview' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'"
                class="bt-tab cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-semibold"
                @click="setTab('preview')"
                @keydown.arrow-left.prevent="setTab('converter'); $el.previousElementSibling.focus()"
                @keydown.arrow-right.prevent="setTab('mappings'); $el.nextElementSibling.focus()"
            >Live Preview</button>
            <button
                type="button"
                id="bt-tab-mappings"
                role="tab"
                aria-controls="bt-panel-mappings"
                :aria-selected="(activeTab === 'mappings').toString()"
                :tabindex="activeTab === 'mappings' ? 0 : -1"
                :class="activeTab === 'mappings' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'"
                class="bt-tab cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-semibold"
                @click="setTab('mappings')"
                @keydown.arrow-left.prevent="setTab('preview'); $el.previousElementSibling.focus()"
            >Mapping Guide</button>
        </div>

        <!-- Converter Presets & Action Buttons (Right - Same Single Row) -->
        <div x-show="activeTab === 'converter'" class="flex shrink-0 items-center gap-1.5" role="group" aria-label="Component presets and editor actions">
            <span class="hidden text-[11px] font-semibold text-slate-500 xl:inline dark:text-slate-400">Presets:</span>
            <button type="button" @click="loadPreset('grid')" :aria-pressed="(activePreset === 'grid').toString()" :class="activePreset === 'grid' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Grid</button>
            <button type="button" @click="loadPreset('card')" :aria-pressed="(activePreset === 'card').toString()" :class="activePreset === 'card' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Card</button>
            <button type="button" @click="loadPreset('navbar')" :aria-pressed="(activePreset === 'navbar').toString()" :class="activePreset === 'navbar' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Navbar</button>
            <button type="button" @click="loadPreset('alert')" :aria-pressed="(activePreset === 'alert').toString()" :class="activePreset === 'alert' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Alert</button>
            <button type="button" @click="loadPreset('form')" :aria-pressed="(activePreset === 'form').toString()" :class="activePreset === 'form' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Form</button>
            <button type="button" @click="loadPreset('table')" :aria-pressed="(activePreset === 'table').toString()" :class="activePreset === 'table' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'" class="bt-action cursor-pointer rounded-md border px-2 py-1 text-xs font-semibold">Table</button>

            <span class="mx-0.5 h-4 w-px bg-slate-200 dark:bg-slate-700" aria-hidden="true"></span>

            <button type="button" @click="formatHtml()" :disabled="!source.trim()" class="bt-action cursor-pointer rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Format HTML</button>
            <button type="button" @click="clearAll()" class="bt-action cursor-pointer rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Reset</button>
        </div>

        <!-- Preview Viewport Buttons (Right - Same Single Row when Preview Tab Active) -->
        <div x-show="activeTab === 'preview'" x-cloak class="flex shrink-0 items-center gap-1" role="group" aria-label="Select preview viewport width">
            <span class="mr-1 hidden text-[11px] font-semibold text-slate-500 sm:inline dark:text-slate-400">Viewport:</span>
            <button type="button" @click="previewWidth = 'mobile'" :aria-pressed="(previewWidth === 'mobile').toString()" :class="previewWidth === 'mobile' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-tab cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Mobile (375px)</button>
            <button type="button" @click="previewWidth = 'tablet'" :aria-pressed="(previewWidth === 'tablet').toString()" :class="previewWidth === 'tablet' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-tab cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Tablet (768px)</button>
            <button type="button" @click="previewWidth = 'desktop'" :aria-pressed="(previewWidth === 'desktop').toString()" :class="previewWidth === 'desktop' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-tab cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Desktop (100%)</button>
        </div>

        <!-- Mapping Category Filter Buttons (Right - Same Single Row when Mappings Tab Active) -->
        <div x-show="activeTab === 'mappings'" x-cloak class="flex shrink-0 items-center gap-1" role="group" aria-label="Filter class mapping cheat sheet by category">
            <button type="button" @click="mappingCategory = 'all'" :aria-pressed="(mappingCategory === 'all').toString()" :class="mappingCategory === 'all' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">All</button>
            <button type="button" @click="mappingCategory = 'spacing'" :aria-pressed="(mappingCategory === 'spacing').toString()" :class="mappingCategory === 'spacing' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Spacing (0&ndash;5)</button>
            <button type="button" @click="mappingCategory = 'grid'" :aria-pressed="(mappingCategory === 'grid').toString()" :class="mappingCategory === 'grid' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Grid &amp; Flex</button>
            <button type="button" @click="mappingCategory = 'typography'" :aria-pressed="(mappingCategory === 'typography').toString()" :class="mappingCategory === 'typography' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Typography</button>
            <button type="button" @click="mappingCategory = 'components'" :aria-pressed="(mappingCategory === 'components').toString()" :class="mappingCategory === 'components' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-md border px-2.5 py-1 text-xs font-semibold">Components</button>
        </div>
    </div>

    <section
        id="bt-panel-converter"
        x-show="activeTab === 'converter'"
        x-cloak
        role="tabpanel"
        aria-labelledby="bt-tab-converter"
        tabindex="0"
        class="space-y-3"
    >
        <div class="grid min-w-0 grid-cols-1 gap-3.5 xl:grid-cols-2">
            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-700 bg-slate-950 shadow-sm" aria-labelledby="bt-source-label">
                <div class="bt-editor-head flex items-center justify-between gap-2 border-b px-3.5 py-2">
                    <div class="flex items-center gap-2">
                        <span class="bt-dot bg-amber-400" aria-hidden="true"></span><span class="bt-dot bg-emerald-400" aria-hidden="true"></span><span class="bt-dot bg-rose-400" aria-hidden="true"></span>
                        <label id="bt-source-label" for="bt-source" class="ml-1 text-xs font-semibold sm:text-sm">Bootstrap HTML Input</label>
                    </div>
                    <span class="text-xs text-slate-300" aria-live="off" x-text="source.length.toLocaleString() + ' chars'"></span>
                </div>
                <div class="bt-editor-shell">
                    <pre x-ref="sourceHighlight" class="bt-highlight" aria-hidden="true"><code x-html="highlightHtml(source)"></code></pre>
                    <textarea
                        id="bt-source"
                        x-ref="sourceInput"
                        x-model="source"
                        @input.debounce.120ms="convert()"
                        @scroll="syncEditorScroll($event, 'source')"
                        rows="18"
                        spellcheck="false"
                        autocomplete="off"
                        autocapitalize="off"
                        aria-label="Bootstrap HTML source code input"
                        aria-describedby="bt-source-help"
                        placeholder="Paste your Bootstrap 4 or Bootstrap 5 HTML snippet here..."
                        class="bt-code-input"
                    ></textarea>
                </div>
                <div class="bt-editor-foot flex items-center justify-between gap-2 border-t px-3.5 py-2 text-xs">
                    <span id="bt-source-help" class="truncate">IDs, ARIA, and data-* attributes are preserved.</span>
                    <button type="button" @click="copySource()" aria-label="Copy Bootstrap HTML input to clipboard" class="bt-action shrink-0 cursor-pointer rounded px-2 py-0.5 font-semibold text-indigo-300 hover:text-white" x-text="sourceCopyMessage || 'Copy input'"></button>
                </div>
            </section>

            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-700 bg-slate-950 shadow-sm" aria-labelledby="bt-output-label">
                <div class="bt-editor-head flex items-center justify-between gap-2 border-b px-3.5 py-2">
                    <div class="flex items-center gap-2">
                        <span class="bt-dot bg-emerald-400" aria-hidden="true"></span><span class="bt-dot bg-sky-400" aria-hidden="true"></span><span class="bt-dot bg-violet-400" aria-hidden="true"></span>
                        <label id="bt-output-label" for="bt-output" class="ml-1 text-xs font-semibold sm:text-sm" x-text="jsxMode ? 'Tailwind JSX Output (className)' : 'Tailwind CSS HTML Output'"></label>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-300" aria-live="off" x-text="output.length.toLocaleString() + ' chars'"></span>
                        <button type="button" @click="copyOutput()" :disabled="!output" aria-label="Copy converted Tailwind CSS code to clipboard" class="bt-action cursor-pointer rounded-md border border-slate-600 bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white hover:border-indigo-400 hover:bg-indigo-600 disabled:cursor-not-allowed disabled:opacity-40" x-text="copyMessage || 'Copy output'"></button>
                    </div>
                </div>
                <div class="bt-editor-shell">
                    <pre x-ref="outputHighlight" class="bt-highlight" aria-hidden="true"><code x-html="highlightHtml(output)"></code></pre>
                    <textarea
                        id="bt-output"
                        x-ref="outputInput"
                        x-model="output"
                        @scroll="syncEditorScroll($event, 'output')"
                        readonly
                        rows="18"
                        spellcheck="false"
                        aria-label="Converted Tailwind CSS output code"
                        aria-describedby="bt-output-help"
                        class="bt-code-input cursor-text"
                    ></textarea>
                </div>
                <div class="bt-editor-foot flex items-center justify-between gap-2 border-t px-3.5 py-2 text-xs">
                    <span id="bt-output-help" class="truncate">Review grid and component approximations below.</span>
                    <button type="button" @click="downloadOutput()" :disabled="!output" class="bt-action shrink-0 cursor-pointer rounded px-2 py-0.5 font-semibold text-indigo-300 hover:text-white disabled:opacity-40" x-text="jsxMode ? 'Download .jsx' : 'Download .html'"></button>
                </div>
            </section>
        </div>

        <!-- Contextual Workflow Cross-Links -->
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-indigo-100 bg-indigo-50/50 px-3.5 py-2 text-xs text-slate-700 dark:border-indigo-950 dark:bg-indigo-950/30 dark:text-slate-300">
            <span><strong>Frontend workflow utilities:</strong> Clean up nested markup or convert Tailwind templates for email clients:</span>
            <div class="flex flex-wrap items-center gap-3 font-semibold text-indigo-700 dark:text-indigo-300">
                <a href="/tools/html-beautifier" class="underline hover:text-indigo-900 dark:hover:text-white">HTML Beautifier &rarr;</a>
                <a href="/tools/tailwind-css-to-email-safe-inline-style-converter" class="underline hover:text-indigo-900 dark:hover:text-white">Tailwind to Email Inline CSS &rarr;</a>
                <a href="/tools/css-gradient-generator" class="underline hover:text-indigo-900 dark:hover:text-white">CSS Gradient Generator &rarr;</a>
            </div>
        </div>

        <p x-show="errorMessage" x-cloak x-text="errorMessage" role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300"></p>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4" role="region" aria-label="Class conversion statistics">
            <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs font-medium text-slate-600 dark:text-slate-400">Recognized classes</p><p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white" x-text="stats.recognized"></p></div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3 dark:border-emerald-900 dark:bg-emerald-950/30"><p class="text-xs font-medium text-emerald-800 dark:text-emerald-300">Exact mappings</p><p class="mt-1 text-2xl font-bold text-emerald-800 dark:text-emerald-300" x-text="stats.exact"></p></div>
            <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 dark:border-amber-900 dark:bg-amber-950/30"><p class="text-xs font-medium text-amber-800 dark:text-amber-300">Approximations</p><p class="mt-1 text-2xl font-bold text-amber-800 dark:text-amber-300" x-text="stats.approximate"></p></div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/60 p-3 dark:border-rose-900 dark:bg-rose-950/30"><p class="text-xs font-medium text-rose-800 dark:text-rose-300">Need manual review</p><p class="mt-1 text-2xl font-bold text-rose-800 dark:text-rose-300" x-text="stats.unsupported"></p></div>
        </div>

        <section class="rounded-xl border border-slate-200 p-4 dark:border-slate-800" aria-labelledby="bt-coverage-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div><h3 id="bt-coverage-heading" class="font-semibold text-slate-900 dark:text-white">Exact utility mapping coverage</h3><p class="mt-1 text-xs text-slate-600 dark:text-slate-400">Percentage of recognized Bootstrap classes with a 1:1 Tailwind CSS utility equivalent (excluding grid and component approximations).</p></div>
                <p class="text-lg font-bold text-slate-900 dark:text-white" x-text="stats.confidence === null ? '—' : stats.confidence + '%'"></p>
            </div>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-indigo-600 transition-all duration-300" role="progressbar" aria-labelledby="bt-coverage-heading" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="stats.confidence ?? 0" :style="'width:' + (stats.confidence ?? 0) + '%'"></div></div>
            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">Approximated classes (such as <code>container</code>, <code>row</code>, <code>col-*</code>, <code>btn</code>, and <code>badge</code>) are translated into composite Tailwind utilities and listed in the diagnostics accordion below.</p>
        </section>

        <!-- Collapsible Accordion: Closed by default, opens on click -->
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900/40" aria-labelledby="bt-diagnostics-heading">
            <h3>
                <button
                    type="button"
                    id="bt-diagnostics-heading"
                    @click="diagnosticsOpen = !diagnosticsOpen"
                    :aria-expanded="diagnosticsOpen.toString()"
                    aria-controls="bt-diagnostics-content"
                    class="flex w-full cursor-pointer items-center justify-between gap-3 px-4 py-3.5 text-left transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-indigo-500 dark:hover:bg-slate-800/60"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-slate-900 dark:text-white">Bootstrap to Tailwind conversion diagnostics</span>
                            <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300" x-text="diagnostics.length + ' items'"></span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Click to inspect exact utility matches, responsive grid approximations, and interactive classes preserved for manual migration.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 shrink-0 dark:text-indigo-400">
                        <span x-text="diagnosticsOpen ? 'Hide details' : 'Show details'"></span>
                        <svg class="h-4 w-4 transition-transform duration-200" :class="diagnosticsOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </button>
            </h3>

            <div
                id="bt-diagnostics-content"
                x-show="diagnosticsOpen"
                x-cloak
                role="region"
                aria-labelledby="bt-diagnostics-heading"
                class="border-t border-slate-200 p-4 dark:border-slate-800"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Filter by confidence status:</span>
                    <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter class conversion diagnostics">
                        <template x-for="filter in ['all','exact','approximate','unsupported']" :key="filter">
                            <button
                                type="button"
                                @click="diagnosticFilter = filter"
                                :aria-pressed="(diagnosticFilter === filter).toString()"
                                :class="diagnosticFilter === filter ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'"
                                class="bt-action cursor-pointer rounded-lg border px-2.5 py-1 text-xs font-semibold capitalize"
                                x-text="filter === 'all' ? 'All' : filter"
                            ></button>
                        </template>
                    </div>
                </div>
                <p x-show="filteredDiagnostics.length === 0" class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-600 dark:bg-slate-900 dark:text-slate-400" x-text="diagnostics.length === 0 ? 'No Bootstrap-specific classes requiring review were detected.' : 'No diagnostics match this filter.'"></p>
                <ul class="mt-3 space-y-3" aria-label="Detected class mappings">
                    <template x-for="item in filteredDiagnostics" :key="item.key">
                        <li class="bt-diagnostic border-t border-slate-100 pt-3 first:border-0 first:pt-0 dark:border-slate-800">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <code class="break-all rounded bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-800 dark:bg-slate-800 dark:text-slate-200" x-text="item.original"></code>
                                <span class="rounded-md px-2 py-1 text-xs font-semibold capitalize" :class="{'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300': item.status === 'exact', 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-300': item.status === 'approximate', 'bg-rose-50 text-rose-800 dark:bg-rose-950 dark:text-rose-300': item.status === 'unsupported'}" x-text="item.status"></span>
                            </div>
                            <p x-show="item.replacement" class="mt-2 font-mono text-xs font-medium text-indigo-700 dark:text-indigo-300" x-text="item.replacement"></p>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400" x-text="item.message"></p>
                        </li>
                    </template>
                </ul>
            </div>
        </section>
    </section>

    <section
        id="bt-panel-preview"
        x-show="activeTab === 'preview'"
        x-cloak
        role="tabpanel"
        aria-labelledby="bt-tab-preview"
        tabindex="0"
        class="space-y-3"
    >
        <div class="flex justify-center overflow-auto rounded-xl border border-slate-200 bg-slate-100 p-3 sm:p-4 dark:border-slate-800 dark:bg-slate-950">
            <div class="overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm transition-all duration-300 dark:border-slate-700" :style="'width:' + (previewWidth === 'mobile' ? '375px' : previewWidth === 'tablet' ? '768px' : '100%') + ';max-width:100%'">
                <div class="flex items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-3 py-1.5">
                    <div class="flex items-center gap-1.5"><span class="bt-dot bg-rose-400" aria-hidden="true"></span><span class="bt-dot bg-amber-400" aria-hidden="true"></span><span class="bt-dot bg-emerald-400" aria-hidden="true"></span><span class="ml-1.5 text-xs font-medium text-slate-600" x-text="previewWidth + ' viewport'"></span></div>
                    <span class="text-[11px] text-slate-500">Sandboxed Local CSS Engine</span>
                </div>
                <iframe title="Sandboxed Tailwind CSS HTML live preview" :srcdoc="previewSrcdoc" sandbox="" class="block h-[30rem] w-full border-0 bg-white" referrerpolicy="no-referrer"></iframe>
            </div>
        </div>
        <p class="text-xs text-slate-600 dark:text-slate-400">Preview is rendered locally with AabiTech's built-in Tailwind utility stylesheet (no external CDN scripts). Always test converted classes against your own <code>tailwind.config.js</code> or Tailwind v4 <code>@theme</code> tokens.</p>
    </section>

    <section
        id="bt-panel-mappings"
        x-show="activeTab === 'mappings'"
        x-cloak
        role="tabpanel"
        aria-labelledby="bt-tab-mappings"
        tabindex="0"
        class="space-y-3"
    >
        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
            <table class="w-full min-w-[34rem] text-left text-sm">
                <caption class="sr-only">Bootstrap CSS classes and their equivalent Tailwind CSS utility classes with confidence ratings</caption>
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 font-semibold">Bootstrap Class</th>
                        <th scope="col" class="px-4 py-2.5 font-semibold">Tailwind CSS Utility Equivalent</th>
                        <th scope="col" class="px-4 py-2.5 font-semibold">Confidence</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <template x-for="row in filteredMappings" :key="row.from">
                        <tr class="transition hover:bg-indigo-50/50 dark:hover:bg-slate-900">
                            <td class="px-4 py-2.5"><code class="font-semibold text-slate-800 dark:text-slate-200" x-text="row.from"></code></td>
                            <td class="px-4 py-2.5"><code class="text-indigo-700 dark:text-indigo-300" x-text="row.to"></code></td>
                            <td class="px-4 py-2.5"><span class="rounded-md px-2 py-0.5 text-xs font-semibold capitalize" :class="row.status === 'exact' ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : row.status === 'approximate' ? 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-rose-50 text-rose-800 dark:bg-rose-950 dark:text-rose-300'" x-text="row.status"></span></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-950 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
            <strong>Component Migration Note:</strong> Simple Bootstrap UI classes (<code>btn</code>, <code>badge</code>, <code>card</code>, <code>alert</code>, <code>form-control</code>) are translated into composite Tailwind utilities above, while JavaScript-driven widgets (<code>modal</code>, <code>dropdown</code>, <code>accordion</code>, <code>navbar-collapse</code>) should be paired with accessible libraries such as Headless UI, Flowbite, or daisyUI.
        </div>
    </section>

    <aside aria-label="Migration best practices note" class="flex flex-wrap items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs leading-5 text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
        <svg class="mt-0.5 h-4 w-4 shrink-0 text-indigo-600 dark:text-indigo-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
        <p><strong class="text-slate-800 dark:text-slate-200">Migration Tip:</strong> Bootstrap 5 uses <code>576/768/992/1200/1400px</code> breakpoints and a <code>1rem</code> spacing scale, whereas Tailwind CSS uses <code>640/768/1024/1280/1536px</code> breakpoints and a <code>0.25rem</code> spacing scale. Always check the <strong>Conversion diagnostics</strong> and <strong>Live Preview</strong> tabs before deploying to production.</p>
    </aside>
</div>