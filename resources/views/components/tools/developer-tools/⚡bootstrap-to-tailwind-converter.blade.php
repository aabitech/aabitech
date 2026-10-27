<?php

use Livewire\Component;

new class extends Component {
    //
};

?>

<div
    x-data="bootstrapToTailwindConverter"
    x-init="convert()"
    class="bt-converter w-full space-y-5"
>
    <style>
        .bt-converter [x-cloak] { display: none !important; }
        .bt-converter .bt-tab { transition: color .16s ease, background-color .16s ease, border-color .16s ease, box-shadow .16s ease; }
        .bt-converter .bt-tab:hover { background: rgb(238 242 255); color: rgb(67 56 202); }
        .bt-converter .bt-tab.is-active { background: rgb(79 70 229); color: white; border-color: rgb(79 70 229); box-shadow: 0 1px 2px rgb(15 23 42 / .12); }
        .bt-converter .bt-action { transition: transform .12s ease, background-color .16s ease, border-color .16s ease, box-shadow .16s ease; }
        .bt-converter .bt-action:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 4px 12px rgb(15 23 42 / .08); }
        .bt-converter .bt-action:active:not(:disabled) { transform: translateY(0) scale(.98); }
        .bt-converter .bt-action:focus-visible, .bt-converter .bt-tab:focus-visible { outline: 3px solid rgb(129 140 248 / .65); outline-offset: 2px; }
        .bt-converter .bt-editor-shell { position: relative; min-height: 22rem; overflow: hidden; background: #0b1220; }
        .bt-converter .bt-highlight, .bt-converter .bt-code-input { box-sizing: border-box; width: 100%; min-height: 22rem; margin: 0; padding: 1rem; border: 0; font: 13px/1.65 ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; letter-spacing: 0; tab-size: 2; white-space: pre; overflow: auto; overflow-wrap: normal; word-break: normal; }
        .bt-converter .bt-highlight { position: absolute; inset: 0; color: #dbeafe; pointer-events: none; scrollbar-width: none; }
        .bt-converter .bt-highlight code { display: block; min-height: 100%; font: inherit; }
        .bt-converter .bt-code-input { position: relative; display: block; resize: vertical; background: transparent; color: transparent; -webkit-text-fill-color: transparent; caret-color: #f8fafc; outline: none; }
        .bt-converter .bt-code-input::selection { background: rgb(99 102 241 / .45); -webkit-text-fill-color: transparent; }
        .bt-converter .bt-syntax-comment { color: #64748b; font-style: italic; }
        .bt-converter .bt-syntax-doctype { color: #c084fc; }
        .bt-converter .bt-syntax-punctuation { color: #94a3b8; }
        .bt-converter .bt-syntax-tag { color: #7dd3fc; }
        .bt-converter .bt-syntax-attr { color: #c4b5fd; }
        .bt-converter .bt-syntax-class { color: #86efac; }
        .bt-converter .bt-syntax-string { color: #fcd34d; }
        .bt-converter .bt-syntax-value { color: #fda4af; }
        .bt-converter .bt-editor-head { background: #111c2f; color: #e2e8f0; border-color: #263449; }
        .bt-converter .bt-editor-foot { background: #0f172a; color: #94a3b8; border-color: #263449; }
        .bt-converter .bt-dot { display:inline-block; width:.55rem; height:.55rem; border-radius:9999px; }
        .bt-converter .bt-diagnostic { overflow-wrap: anywhere; }
        @media (max-width: 640px) {
            .bt-converter .bt-editor-shell, .bt-converter .bt-highlight, .bt-converter .bt-code-input { min-height: 18rem; }
            .bt-converter .bt-highlight, .bt-converter .bt-code-input { padding: .85rem; font-size: 12px; }
        }
    </style>

    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-indigo-50/50 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5 dark:border-slate-800 dark:from-slate-900 dark:to-indigo-950/20">
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8 8-4 4 4 4m8-8 4 4-4 4M14 4l-4 16"/></svg>
                </span>
                <span class="text-sm font-semibold uppercase tracking-wide text-indigo-700 dark:text-indigo-300">Developer utility</span>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">Browser-based</span>
            </div>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Convert Bootstrap 4/5 utility classes into Tailwind CSS. Review every approximation before shipping.</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Your HTML is processed locally in this browser; it is not uploaded for conversion.</p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:min-w-64">
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300">
                Bootstrap source
                <select id="bt-bootstrap-version" x-model="bootstrapVersion" @change="convert()" class="mt-1.5 block w-full cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-medium text-slate-900 shadow-sm transition hover:border-indigo-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    <option value="4">Bootstrap 4</option>
                    <option value="5">Bootstrap 5</option>
                </select>
            </label>
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300">
                Tailwind target
                <select id="bt-tailwind-version" x-model="tailwindVersion" @change="convert()" class="mt-1.5 block w-full cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-medium text-slate-900 shadow-sm transition hover:border-indigo-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    <option value="3">Tailwind CSS 3</option>
                    <option value="4">Tailwind CSS 4</option>
                </select>
            </label>
        </div>
    </div>

    <nav class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-slate-800" role="tablist" aria-label="Converter workspace">
        <button type="button" role="tab" :aria-selected="activeTab === 'converter'" :class="activeTab === 'converter' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'" class="bt-tab rounded-lg border px-3.5 py-2 text-sm font-semibold" @click="setTab('converter')">Converter</button>
        <button type="button" role="tab" :aria-selected="activeTab === 'preview'" :class="activeTab === 'preview' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'" class="bt-tab rounded-lg border px-3.5 py-2 text-sm font-semibold" @click="setTab('preview')">Live preview</button>
        <button type="button" role="tab" :aria-selected="activeTab === 'mappings'" :class="activeTab === 'mappings' ? 'is-active' : 'border-transparent text-slate-600 dark:text-slate-300'" class="bt-tab rounded-lg border px-3.5 py-2 text-sm font-semibold" @click="setTab('mappings')">Mapping guide</button>
        <span class="ml-auto hidden items-center gap-1.5 text-xs text-slate-500 sm:inline-flex"><span class="bt-dot bg-emerald-500"></span> No account required</span>
    </nav>

    <section x-show="activeTab === 'converter'" x-cloak role="tabpanel" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-semibold text-slate-900 dark:text-white">HTML workspace</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Syntax colors are applied to both editors. Conversion updates as you type.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="loadExample()" class="bt-action cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Load example</button>
                <button type="button" @click="formatHtml()" :disabled="!source.trim()" class="bt-action cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Format HTML</button>
                <button type="button" @click="clearAll()" class="bt-action cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Reset</button>
            </div>
        </div>

        <div class="grid min-w-0 grid-cols-1 gap-4 xl:grid-cols-2">
            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-700 bg-slate-950 shadow-sm">
                <div class="bt-editor-head flex flex-wrap items-center justify-between gap-2 border-b px-4 py-3">
                    <div class="flex items-center gap-2">
                        <span class="bt-dot bg-amber-400"></span><span class="bt-dot bg-emerald-400"></span><span class="bt-dot bg-rose-400"></span>
                        <label for="bt-source" class="ml-1 text-sm font-semibold">Bootstrap HTML</label>
                    </div>
                    <span class="text-xs text-slate-400" x-text="source.length.toLocaleString() + ' chars'"></span>
                </div>
                <div class="bt-editor-shell">
                    <pre x-ref="sourceHighlight" class="bt-highlight" aria-hidden="true"><code x-html="highlightHtml(source)"></code></pre>
                    <textarea id="bt-source" x-ref="sourceInput" x-model="source" @input.debounce.120ms="convert()" @scroll="syncEditorScroll($event, 'source')" rows="18" spellcheck="false" autocomplete="off" autocapitalize="off" aria-label="Bootstrap HTML input" aria-describedby="bt-source-help" placeholder="Paste your Bootstrap HTML here..." class="bt-code-input"></textarea>
                </div>
                <div class="bt-editor-foot flex items-center justify-between gap-2 border-t px-4 py-2.5 text-xs">
                    <span id="bt-source-help">Paste an HTML fragment; attributes are preserved.</span>
                    <button type="button" @click="copySource()" class="cursor-pointer font-semibold text-indigo-300 hover:text-white" x-text="sourceCopyMessage || 'Copy input'"></button>
                </div>
            </section>

            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-700 bg-slate-950 shadow-sm">
                <div class="bt-editor-head flex flex-wrap items-center justify-between gap-2 border-b px-4 py-3">
                    <div class="flex items-center gap-2">
                        <span class="bt-dot bg-emerald-400"></span><span class="bt-dot bg-sky-400"></span><span class="bt-dot bg-violet-400"></span>
                        <label for="bt-output" class="ml-1 text-sm font-semibold">Tailwind HTML</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-400" x-text="output.length.toLocaleString() + ' chars'"></span>
                        <button type="button" @click="copyOutput()" :disabled="!output" class="bt-action cursor-pointer rounded-md border border-slate-600 bg-slate-800 px-2.5 py-1.5 text-xs font-semibold text-white hover:border-indigo-400 hover:bg-indigo-600 disabled:cursor-not-allowed disabled:opacity-40" x-text="copyMessage || 'Copy output'"></button>
                    </div>
                </div>
                <div class="bt-editor-shell">
                    <pre x-ref="outputHighlight" class="bt-highlight" aria-hidden="true"><code x-html="highlightHtml(output)"></code></pre>
                    <textarea id="bt-output" x-ref="outputInput" x-model="output" @scroll="syncEditorScroll($event, 'output')" readonly rows="18" spellcheck="false" aria-label="Converted Tailwind HTML output" class="bt-code-input cursor-text"></textarea>
                </div>
                <div class="bt-editor-foot flex flex-wrap items-center justify-between gap-2 border-t px-4 py-2.5 text-xs">
                    <span>Review approximations before using the output.</span>
                    <button type="button" @click="downloadOutput()" :disabled="!output" class="cursor-pointer font-semibold text-indigo-300 hover:text-white disabled:opacity-40">Download .html</button>
                </div>
            </section>
        </div>
        <p x-show="errorMessage" x-cloak x-text="errorMessage" role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300"></p>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"><p class="text-xs text-slate-500">Recognized classes</p><p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white" x-text="stats.recognized"></p></div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3 dark:border-emerald-900 dark:bg-emerald-950/30"><p class="text-xs text-emerald-700 dark:text-emerald-300">Exact mappings</p><p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-300" x-text="stats.exact"></p></div>
            <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 dark:border-amber-900 dark:bg-amber-950/30"><p class="text-xs text-amber-700 dark:text-amber-300">Approximations</p><p class="mt-1 text-2xl font-bold text-amber-700 dark:text-amber-300" x-text="stats.approximate"></p></div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/60 p-3 dark:border-rose-900 dark:bg-rose-950/30"><p class="text-xs text-rose-700 dark:text-rose-300">Need review</p><p class="mt-1 text-2xl font-bold text-rose-700 dark:text-rose-300" x-text="stats.unsupported"></p></div>
        </div>

        <section class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div><h3 class="font-semibold text-slate-900 dark:text-white">Exact mapping coverage</h3><p class="mt-1 text-xs text-slate-500">Share of recognized classes mapped as exact equivalents.</p></div>
                <p class="text-lg font-bold text-slate-900 dark:text-white" x-text="stats.confidence === null ? '—' : stats.confidence + '%'"></p>
            </div>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-indigo-600 transition-all duration-300" role="progressbar" aria-label="Exact mapping coverage" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="stats.confidence ?? 0" :style="'width:' + (stats.confidence ?? 0) + '%'"></div></div>
            <p class="mt-2 text-xs text-slate-500">This is a rule-coverage indicator, not a guarantee of identical rendering.</p>
        </section>

        <section class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div><h3 class="font-semibold text-slate-900 dark:text-white">Conversion diagnostics</h3><p class="mt-1 text-xs text-slate-500">Review exact matches, approximations and classes kept for manual migration.</p></div>
                <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter diagnostics">
                    <template x-for="filter in ['all','exact','approximate','unsupported']" :key="filter">
                        <button type="button" @click="diagnosticFilter = filter" :class="diagnosticFilter === filter ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'" class="bt-action cursor-pointer rounded-lg border px-2.5 py-1.5 text-xs font-semibold capitalize" x-text="filter === 'all' ? 'All' : filter"></button>
                    </template>
                </div>
            </div>
            <p x-show="filteredDiagnostics.length === 0" class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-500 dark:bg-slate-900" x-text="diagnostics.length === 0 ? 'No Bootstrap-specific classes requiring review were detected.' : 'No diagnostics match this filter.'"></p>
            <ul class="mt-3 space-y-3">
                <template x-for="item in filteredDiagnostics" :key="item.key">
                    <li class="bt-diagnostic border-t border-slate-100 pt-3 first:border-0 first:pt-0 dark:border-slate-800">
                        <div class="flex flex-wrap items-start justify-between gap-2"><code class="break-all rounded bg-slate-100 px-2 py-1 text-xs text-slate-800 dark:bg-slate-800 dark:text-slate-200" x-text="item.original"></code><span class="rounded-md px-2 py-1 text-xs font-semibold capitalize" :class="{'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300': item.status === 'exact', 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300': item.status === 'approximate', 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300': item.status === 'unsupported'}" x-text="item.status"></span></div>
                        <p x-show="item.replacement" class="mt-2 font-mono text-xs text-indigo-700 dark:text-indigo-300" x-text="item.replacement"></p>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400" x-text="item.message"></p>
                    </li>
                </template>
            </ul>
        </section>
    </section>

    <section x-show="activeTab === 'preview'" x-cloak role="tabpanel" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><h3 class="font-semibold text-slate-900 dark:text-white">Converted markup preview</h3><p class="mt-1 text-sm text-slate-500">The preview uses the Tailwind CDN, so it needs an internet connection. It runs in a sandboxed frame.</p></div>
            <div class="flex gap-1 rounded-lg border border-slate-200 bg-slate-50 p-1 dark:border-slate-800 dark:bg-slate-900" role="group" aria-label="Preview viewport">
                <button type="button" @click="previewWidth = 'mobile'" :class="previewWidth === 'mobile' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-slate-800'" class="bt-tab cursor-pointer rounded-md border border-transparent px-3 py-1.5 text-xs font-semibold">Mobile</button>
                <button type="button" @click="previewWidth = 'tablet'" :class="previewWidth === 'tablet' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-slate-800'" class="bt-tab cursor-pointer rounded-md border border-transparent px-3 py-1.5 text-xs font-semibold">Tablet</button>
                <button type="button" @click="previewWidth = 'desktop'" :class="previewWidth === 'desktop' ? 'is-active border-indigo-600 bg-indigo-600 text-white' : 'text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-slate-800'" class="bt-tab cursor-pointer rounded-md border border-transparent px-3 py-1.5 text-xs font-semibold">Desktop</button>
            </div>
        </div>
        <div class="flex justify-center overflow-auto rounded-xl border border-slate-200 bg-slate-100 p-3 sm:p-5 dark:border-slate-800 dark:bg-slate-950">
            <div class="overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm transition-all duration-300 dark:border-slate-700" :style="'width:' + (previewWidth === 'mobile' ? '375px' : previewWidth === 'tablet' ? '768px' : '100%') + ';max-width:100%'">
                <div class="flex items-center gap-1.5 border-b border-slate-200 bg-slate-50 px-3 py-2"><span class="bt-dot bg-rose-400"></span><span class="bt-dot bg-amber-400"></span><span class="bt-dot bg-emerald-400"></span><span class="ml-2 text-xs text-slate-500" x-text="previewWidth + ' viewport'"></span></div>
                <iframe title="Sandboxed Tailwind HTML preview" :srcdoc="previewSrcdoc" sandbox="allow-scripts" class="block h-[30rem] w-full border-0 bg-white" referrerpolicy="no-referrer"></iframe>
            </div>
        </div>
        <p class="text-xs text-slate-500">Preview is for a quick visual check only. Verify the generated classes against your own Tailwind configuration and browser targets.</p>
    </section>

    <section x-show="activeTab === 'mappings'" x-cloak role="tabpanel" class="space-y-4">
        <div><h3 class="font-semibold text-slate-900 dark:text-white">Common Bootstrap → Tailwind mappings</h3><p class="mt-1 text-sm text-slate-500">These examples use Tailwind's default theme. Theme colors, breakpoints, plugins and custom configuration can change the result.</p></div>
        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
            <table class="w-full min-w-[34rem] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-900"><tr><th class="px-4 py-3 font-semibold">Bootstrap</th><th class="px-4 py-3 font-semibold">Tailwind</th><th class="px-4 py-3 font-semibold">Confidence</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <template x-for="row in mappingReference" :key="row.from">
                        <tr class="transition hover:bg-indigo-50/50 dark:hover:bg-slate-900"><td class="px-4 py-3"><code class="text-slate-700 dark:text-slate-200" x-text="row.from"></code></td><td class="px-4 py-3"><code class="text-indigo-700 dark:text-indigo-300" x-text="row.to"></code></td><td class="px-4 py-3"><span class="rounded-md px-2 py-1 text-xs font-medium capitalize" :class="row.status === 'exact' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300'" x-text="row.status"></span></td></tr>
                    </template>
                </tbody>
            </table>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200"><strong>Important:</strong> Bootstrap components such as cards, modals, dropdowns, accordions, navbars and form controls are not fully interchangeable with Tailwind utilities. Their markup and JavaScript behavior may require manual rewriting or a component library.</div>
    </section>

    <div class="flex flex-wrap items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs leading-5 text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
        <svg class="mt-0.5 h-4 w-4 shrink-0 text-indigo-600 dark:text-indigo-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
        <p><strong class="text-slate-800 dark:text-slate-200">Migration note:</strong> Utility classes can often be translated automatically, but Bootstrap's grid gutters, Sass theme values, breakpoints, component behavior and custom CSS cannot be inferred perfectly from class names alone. Inspect all approximate and unsupported entries.</p>
    </div>
</div>