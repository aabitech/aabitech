<?php

use Livewire\Component;

new class extends Component
{
    // All document processing is intentionally performed in the browser.
};
?>

<div x-data="ragChunkingSimulator" class="relative space-y-6 rounded-2xl border border-slate-200/80 bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 p-4 shadow-sm sm:p-6 dark:border-zinc-800/90 dark:from-zinc-950 dark:via-zinc-900/90 dark:to-zinc-950">

    {{-- Top Workspace Header & Preset Command Bar --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-xs backdrop-blur-md sm:p-5 dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="pointer-events-none absolute -top-24 -right-24 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/15"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-amber-500/10 blur-3xl dark:bg-amber-500/10"></div>

        <div class="relative flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="flex items-start gap-3.5">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="hidden rounded-full border border-indigo-200/80 bg-indigo-50/80 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 sm:inline-flex dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300" x-show="activeResult" x-text="activeResult ? (activeResult.label + ' · ' + activeResult.stats.count + ' chunks') : ''"></span>
                    
                        <p class="mt-1 text-xs text-slate-700 dark:text-zinc-400">Start with a curated experiment preset or tune real-time sliders to inspect chunk boundaries, overlap duplication, and context budgets.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5 sm:flex-row sm:items-center">
                <span class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase dark:text-zinc-500">Presets</span>
                <div class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200/80 bg-slate-100/80 p-1 dark:border-zinc-800 dark:bg-zinc-950/90">
                    <template x-for="preset in [{id:'balanced',label:'Balanced'},{id:'langchain',label:'LangChain-style'},{id:'compact',label:'Compact'},{id:'code',label:'Code'},{id:'documentation',label:'Documentation'},{id:'tokenBudget',label:'Token budget'}]" :key="preset.id">
                        <button type="button" @click="applyPreset(preset.id)" :aria-pressed="selectedPreset === preset.id" :class="selectedPreset === preset.id ? 'bg-indigo-600 text-white shadow-xs dark:bg-indigo-500 dark:text-white' : 'text-slate-600 hover:bg-white/80 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800/80 dark:hover:text-zinc-100'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition-all" x-text="preset.label"></button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Studio Grid: Source Document + Interactive Chunk Settings --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">

        {{-- Left Column (5 cols on XL): Source Document Editor --}}
        <section class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs xl:col-span-5 dark:border-zinc-800 dark:bg-zinc-900">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3.5 sm:px-5 dark:border-zinc-800/80 dark:bg-zinc-950/60">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-950/80 dark:text-indigo-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Source document</h2>
                            <p class="text-[11px] text-slate-500 dark:text-zinc-400">Processed strictly in-browser; never uploaded.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 rounded-lg border border-slate-200/80 bg-white p-1 dark:border-zinc-800 dark:bg-zinc-900">
                        <button type="button" @click="loadSample('rag')" class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-medium text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700 dark:text-zinc-300 dark:hover:bg-indigo-950/60 dark:hover:text-indigo-300">RAG sample</button>
                        <button type="button" @click="loadSample('markdown')" class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-medium text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700 dark:text-zinc-300 dark:hover:bg-indigo-950/60 dark:hover:text-indigo-300">Markdown sample</button>
                        <button type="button" @click="loadSample('code')" class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-medium text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700 dark:text-zinc-300 dark:hover:bg-indigo-950/60 dark:hover:text-indigo-300">Code sample</button>
                    </div>
                </div>

                <div class="p-4 sm:p-5">
                    <label for="rag-source" class="sr-only">Source text to split into chunks</label>
                    <div class="relative overflow-hidden rounded-xl border border-slate-200/90 bg-slate-950/[0.015] transition focus-within:border-indigo-500 focus-within:bg-white focus-within:ring-3 focus-within:ring-indigo-500/15 dark:border-zinc-800 dark:bg-zinc-950/90 dark:focus-within:border-indigo-400 dark:focus-within:bg-zinc-950">
                        <textarea id="rag-source" x-model="source" rows="17" spellcheck="false" class="w-full resize-y bg-transparent p-3.5 font-mono text-xs leading-6 text-slate-800 outline-none sm:text-[13px] dark:text-zinc-100" placeholder="Paste documentation, Markdown, source text, or another document..."></textarea>
                    </div>

                    {{-- Status & Action Footer --}}
                    <div class="mt-3.5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1 rounded-md border border-slate-200/80 bg-slate-50 px-2 py-1 text-[11px] text-slate-600 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                                <strong class="font-semibold tabular-nums text-slate-900 dark:text-zinc-100" x-text="charCount.toLocaleString()"></strong> chars
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-md border border-slate-200/80 bg-slate-50 px-2 py-1 text-[11px] text-slate-600 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                                <strong class="font-semibold tabular-nums text-slate-900 dark:text-zinc-100" x-text="wordCount.toLocaleString()"></strong> words
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-md border border-indigo-200/70 bg-indigo-50/70 px-2 py-1 text-[11px] text-indigo-700 dark:border-indigo-900/60 dark:bg-indigo-950/50 dark:text-indigo-300">
                                ~<strong class="font-semibold tabular-nums" x-text="estimatedSourceTokens.toLocaleString()"></strong> tokens
                            </span>
                            <span x-show="fileName" x-text="fileName" class="max-w-40 truncate rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300"></span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 shadow-2xs transition hover:border-indigo-300 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                Import .txt / .md
                                <input type="file" accept=".txt,.md,.markdown,text/plain,text/markdown" class="sr-only" @change="importFile($event)" aria-label="Import a plain text or Markdown file">
                            </label>
                            <button type="button" @click="clearInput()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:border-rose-300 hover:bg-rose-50/60 hover:text-rose-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:border-rose-800 dark:hover:bg-rose-950/40 dark:hover:text-rose-300">Clear</button>
                            <button type="button" @click="reset()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700">Reset</button>
                        </div>
                    </div>

                    <p x-show="error" x-text="error" role="alert" class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"></p>
                    <p x-show="notice" x-text="notice" role="status" class="mt-3 rounded-xl border border-emerald-200/80 bg-emerald-50/80 px-3 py-2 text-xs font-medium text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300"></p>
                </div>
            </div>
        </section>

        {{-- Right Column (7 cols on XL): Interactive Chunk Settings & Strategy Deck --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs xl:col-span-7 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3.5 sm:px-5 dark:border-zinc-800/80 dark:bg-zinc-950/60">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-50 text-violet-600 dark:bg-violet-950/80 dark:text-violet-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="4" y1="21" x2="4" y2="14"></line>
                            <line x1="4" y1="10" x2="4" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12" y2="3"></line>
                            <line x1="20" y1="21" x2="20" y2="16"></line>
                            <line x1="20" y1="12" x2="20" y2="3"></line>
                            <line x1="1" y1="14" x2="7" y2="14"></line>
                            <line x1="9" y1="8" x2="15" y2="8"></line>
                            <line x1="17" y1="16" x2="23" y2="16"></line>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Chunk parameters &amp; strategy selector</h2>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400">Scrub sliders or enter exact values to dynamically reshape chunk boundaries.</p>
                    </div>
                </div>
                <button type="button" @click="saveSettings()" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-300 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Export settings
                </button>
            </div>

            <div class="space-y-5 p-4 sm:p-5">
                {{-- Primary Dual Sliders: Chunk Size & Overlap --}}
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    {{-- Chunk Size Card --}}
                    <div class="relative overflow-hidden rounded-xl border border-indigo-200/70 bg-gradient-to-br from-indigo-50/50 via-white to-slate-50/60 p-4 dark:border-indigo-900/50 dark:from-indigo-950/30 dark:via-zinc-900 dark:to-zinc-950">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <label for="rag-size" class="block text-xs font-bold tracking-tight text-slate-900 dark:text-zinc-100">Chunk size</label>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-zinc-400" x-text="'Target window in ' + measureMode"></p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="rounded-md bg-indigo-100/90 px-2 py-0.5 text-[11px] font-bold tabular-nums text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300" x-text="chunkSize + ' ' + measureMode"></span>
                                <input id="rag-size" type="number" min="1" max="100000" x-model.number="chunkSize" @input="if (Number(overlap) >= Number(chunkSize)) overlap = Math.max(0, Number(chunkSize) - 1)" class="w-20 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-right font-mono text-xs font-semibold tabular-nums text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            </div>
                        </div>

                        <input type="range" aria-label="Chunk size slider" min="10" :max="measureMode === 'characters' ? Math.max(2000, Math.min(10000, Math.ceil((charCount || 2000) * 1.25))) : measureMode === 'words' ? Math.max(400, Math.ceil((wordCount || 400) * 1.25)) : Math.max(600, Math.ceil((estimatedSourceTokens || 600) * 1.25))" :step="measureMode === 'characters' ? 10 : 5" x-model.number="chunkSize" @input="if (Number(overlap) >= Number(chunkSize)) overlap = Math.max(0, Number(chunkSize) - 1)" class="mt-3.5 h-2 w-full cursor-pointer appearance-none rounded-full bg-indigo-100 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">

                        <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500 dark:text-zinc-400">
                            <span class="font-mono">10</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-indigo-700 dark:text-indigo-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                <span x-text="(activeResult?.stats?.count ?? 0) + ' chunks produced'"></span>
                            </span>
                            <span class="font-mono" x-text="measureMode === 'characters' ? Math.max(2000, Math.min(10000, Math.ceil((charCount || 2000) * 1.25))) : measureMode === 'words' ? Math.max(400, Math.ceil((wordCount || 400) * 1.25)) : Math.max(600, Math.ceil((estimatedSourceTokens || 600) * 1.25))"></span>
                        </div>
                    </div>

                    {{-- Overlap Card --}}
                    <div class="relative overflow-hidden rounded-xl border border-amber-200/80 bg-gradient-to-br from-amber-50/50 via-white to-slate-50/60 p-4 dark:border-amber-900/50 dark:from-amber-950/25 dark:via-zinc-900 dark:to-zinc-950">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <label for="rag-overlap" class="block text-xs font-bold tracking-tight text-slate-900 dark:text-zinc-100">Boundary overlap</label>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-zinc-400" x-text="'Repeated context in ' + measureMode"></p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="rounded-md bg-amber-100/90 px-2 py-0.5 text-[11px] font-bold tabular-nums text-amber-900 dark:bg-amber-950 dark:text-amber-300" x-text="Math.round((Math.min(Number(overlap) || 0, Math.max(0, Number(chunkSize) - 1)) / Math.max(1, Number(chunkSize) || 1)) * 100) + '% ratio'"></span>
                                <input id="rag-overlap" type="number" min="0" :max="Math.max(0, Number(chunkSize) - 1)" x-model.number="overlap" class="w-20 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-right font-mono text-xs font-semibold tabular-nums text-slate-900 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            </div>
                        </div>

                        <input type="range" aria-label="Overlap slider" min="0" :max="Math.max(0, Number(chunkSize) - 1)" step="1" x-model.number="overlap" class="mt-3.5 h-2 w-full cursor-pointer appearance-none rounded-full bg-amber-100 accent-amber-500 dark:bg-zinc-800 dark:accent-amber-400">

                        <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500 dark:text-zinc-400">
                            <span class="font-mono">0</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-amber-700 dark:text-amber-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                <span x-text="overlapDuplicationPercent + '% source duplication'"></span>
                            </span>
                            <span class="font-mono" x-text="'Max ' + Math.max(0, Number(chunkSize) - 1)"></span>
                        </div>
                    </div>
                </div>

                {{-- Secondary Tuning Controls (5-column responsive grid) --}}
                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-zinc-800 dark:bg-zinc-950/50">
                        <label for="rag-measure" class="mb-1.5 block text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Measurement mode</label>
                        <select id="rag-measure" x-model="measureMode" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <option value="characters">Characters</option>
                            <option value="words">Words</option>
                            <option value="tokens">Estimated tokens</option>
                        </select>
                    </div>

                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-zinc-800 dark:bg-zinc-950/50">
                        <label for="rag-tokenizer" class="mb-1.5 block text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Token counting mode</label>
                        <select id="rag-tokenizer" x-model="tokenizerMode" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <option value="approximate">Character-ratio estimate</option>
                            <option value="whitespace">Whitespace tokens (exact)</option>
                            <option value="regex">Word + punctuation (exact)</option>
                        </select>
                    </div>

                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-zinc-800 dark:bg-zinc-950/50">
                        <div class="mb-1 flex items-center justify-between gap-1">
                            <label for="rag-ratio" class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Chars / token</label>
                            <span class="rounded bg-indigo-50 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-text="charsPerToken"></span>
                        </div>
                        <input id="rag-ratio" type="number" min="1" max="10" step="0.5" x-model.number="charsPerToken" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        <input type="range" aria-label="Characters per estimated token slider" min="1" max="10" step="0.5" x-model.number="charsPerToken" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>

                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-zinc-800 dark:bg-zinc-950/50">
                        <div class="mb-1 flex items-center justify-between gap-1">
                            <label for="rag-price" class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Price / 1M tok ($)</label>
                            <span class="rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300" x-text="'$' + Number(embeddingPrice || 0).toFixed(3)"></span>
                        </div>
                        <input id="rag-price" type="number" min="0" step="0.001" x-model.number="embeddingPrice" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        <input type="range" aria-label="Embedding price slider" min="0" max="0.2" step="0.002" x-model.number="embeddingPrice" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-emerald-600 dark:bg-zinc-800 dark:accent-emerald-400">
                    </div>

                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3 dark:border-zinc-800 dark:bg-zinc-950/50">
                        <div class="mb-1 flex items-center justify-between gap-1">
                            <label for="rag-tiny" class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Tiny threshold</label>
                            <span class="rounded bg-amber-50 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-amber-800 dark:bg-amber-950/70 dark:text-amber-300" x-text="tinyThreshold"></span>
                        </div>
                        <input id="rag-tiny" type="number" min="1" x-model.number="tinyThreshold" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        <input type="range" aria-label="Tiny chunk threshold slider" min="1" :max="Math.max(20, Math.min(500, Math.floor((Number(chunkSize) || 100) * 0.8)))" step="1" x-model.number="tinyThreshold" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-amber-500 dark:bg-zinc-800 dark:accent-amber-400">
                    </div>
                </div>

                {{-- Strategy Comparison Selector Matrix --}}
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <div class="mb-2.5 flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold text-slate-800 dark:text-zinc-200">Compare chunking strategies</p>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-text="selectedStrategies.length + ' selected'"></span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="strategy in strategyOptions" :key="strategy.id">
                            <button type="button" @click="toggleStrategy(strategy.id)" :aria-pressed="selectedStrategies.includes(strategy.id)" :class="selectedStrategies.includes(strategy.id) ? 'border-indigo-600 bg-indigo-600 text-white shadow-2xs dark:border-indigo-500 dark:bg-indigo-500 dark:text-white' : 'border-slate-200/90 bg-white text-slate-600 hover:border-indigo-300 hover:text-slate-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-zinc-600'" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-medium transition-all">
                                <span class="h-1.5 w-1.5 rounded-full" :class="selectedStrategies.includes(strategy.id) ? 'bg-white' : 'bg-slate-300 dark:bg-zinc-600'"></span>
                                <span x-text="strategy.label"></span>
                            </button>
                        </template>
                    </div>

                    <div class="mt-3.5 grid grid-cols-1 gap-3 border-t border-slate-200/70 pt-3.5 sm:grid-cols-2 dark:border-zinc-800" x-show="selectedStrategies.includes('regex') || selectedStrategies.includes('recursive')">
                        <div x-show="selectedStrategies.includes('regex')">
                            <label for="rag-regex" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Regex separator (JavaScript regular expression)</label>
                            <input id="rag-regex" type="text" x-model="regexSeparator" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        </div>
                        <div x-show="selectedStrategies.includes('recursive')">
                            <label for="rag-separators" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Recursive separators, ordered and comma-separated</label>
                            <input id="rag-separators" type="text" x-model="recursiveSeparators" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">Use <code>\\n\\n</code> for a blank-line separator and <code>\\n</code> for a newline.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Telemetry & Strategy Benchmark Section --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-zinc-100">Chunk analysis &amp; strategy benchmark</h2>
                    <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-show="activeResult" x-text="activeResult?.label"></span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Click any strategy row in the benchmark table to switch the active visualizer below.</p>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" @click="copyAll()" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:from-indigo-700 hover:to-violet-700">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    Copy all chunks
                </button>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 dark:border-zinc-700 dark:bg-zinc-950">
                    <button type="button" @click="exportJSON()" class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-white hover:text-indigo-600 dark:text-zinc-300 dark:hover:bg-zinc-800">JSON</button>
                    <button type="button" @click="exportJSONL()" class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-white hover:text-indigo-600 dark:text-zinc-300 dark:hover:bg-zinc-800">JSONL</button>
                    <button type="button" @click="exportCSV()" class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-white hover:text-indigo-600 dark:text-zinc-300 dark:hover:bg-zinc-800">CSV</button>
                    <button type="button" @click="exportTXT()" class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-white hover:text-indigo-600 dark:text-zinc-300 dark:hover:bg-zinc-800">TXT</button>
                </div>
            </div>
        </div>

        {{-- 6 KPI Telemetry Cards --}}
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" x-show="activeResult">
            <template x-for="item in [
                { label: 'Chunks', value: activeResult?.stats.count ?? 0, accent: 'border-t-indigo-500' },
                { label: 'Min size', value: activeResult?.stats.min ?? 0, accent: 'border-t-sky-500' },
                { label: 'Max size', value: activeResult?.stats.max ?? 0, accent: 'border-t-violet-500' },
                { label: 'Average size', value: activeResult?.stats.avg ?? 0, accent: 'border-t-indigo-500' },
                { label: 'Estimated tokens', value: (activeResult?.stats.tokens ?? 0).toLocaleString(), accent: 'border-t-amber-500' },
                { label: 'Est. embedding cost', value: '$' + (activeResult?.stats.cost ?? 0).toFixed(6), accent: 'border-t-emerald-500' }
            ]" :key="item.label">
                <div :class="item.accent" class="rounded-xl border border-slate-200/80 border-t-2 bg-slate-50/50 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <p class="text-[11px] font-medium text-slate-500 dark:text-zinc-400" x-text="item.label"></p>
                    <p class="mt-1 font-mono text-lg font-bold tabular-nums text-slate-900 dark:text-zinc-100" x-text="item.value"></p>
                </div>
            </template>
        </div>

        {{-- Strategy Comparison Leaderboard Table --}}
        <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200/90 dark:border-zinc-800" x-show="results.length > 0">
            <table class="min-w-full text-left text-xs">
                <thead class="border-b border-slate-200/80 bg-slate-50/90 text-[11px] tracking-wider text-slate-500 uppercase dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Strategy</th>
                        <th class="px-4 py-3 font-semibold">Chunks</th>
                        <th class="px-4 py-3 font-semibold">Avg. size</th>
                        <th class="px-4 py-3 font-semibold">Size variance</th>
                        <th class="px-4 py-3 font-semibold">Overlap chars</th>
                        <th class="px-4 py-3 font-semibold">Est. cost</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/80">
                    <template x-for="result in results" :key="result.strategy">
                        <tr @click="selectStrategy(result.strategy)" :class="activeStrategy === result.strategy ? 'bg-indigo-50/80 dark:bg-indigo-950/35' : 'hover:bg-slate-50/90 dark:hover:bg-zinc-800/50'" class="cursor-pointer transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-zinc-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="h-2.5 w-2.5 rounded-full transition-transform" :class="activeStrategy === result.strategy ? 'scale-110 bg-indigo-600 ring-4 ring-indigo-500/20 dark:bg-indigo-400' : 'bg-slate-300 dark:bg-zinc-700'"></span>
                                    <span x-text="result.label"></span>
                                    <span x-show="activeStrategy === result.strategy" class="rounded bg-indigo-600 px-1.5 py-0.5 text-[10px] font-bold text-white dark:bg-indigo-500">Active</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono font-semibold tabular-nums text-slate-800 dark:text-zinc-200" x-text="result.stats.count"></td>
                            <td class="px-4 py-3 font-mono tabular-nums text-slate-700 dark:text-zinc-300" x-text="result.stats.avg"></td>
                            <td class="px-4 py-3 font-mono tabular-nums text-slate-700 dark:text-zinc-300" x-text="result.stats.variance"></td>
                            <td class="px-4 py-3 font-mono tabular-nums text-amber-700 dark:text-amber-300" x-text="result.stats.overlap.toLocaleString()"></td>
                            <td class="px-4 py-3 font-mono font-medium tabular-nums text-emerald-700 dark:text-emerald-300" x-text="'$' + result.stats.cost.toFixed(6)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Interactive Visualizer Studio: Scrubber + Timeline + Boundary Map + Chunk Inspector --}}
    <section class="space-y-4 rounded-2xl border border-indigo-200/70 bg-gradient-to-b from-indigo-50/30 via-white to-white p-4 shadow-xs sm:p-5 dark:border-zinc-800 dark:from-indigo-950/15 dark:via-zinc-900 dark:to-zinc-900">

        {{-- Interactive Chunk Scrubber & Proportional Document Timeline --}}
        <div class="rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs dark:border-zinc-800 dark:bg-zinc-950/90" x-show="activeResult && activeResult.chunks.length > 0">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-900 dark:text-zinc-100">
                            <span class="h-2 w-2 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                            Interactive chunk scrubber &amp; document minimap
                        </span>
                        <span class="rounded-md bg-indigo-600 px-2 py-0.5 font-mono text-xs font-bold text-white dark:bg-indigo-500" x-text="activeChunk ? (activeChunk.id + ' (' + (activeChunk.index + 1) + '/' + activeResult.chunks.length + ')') : ''"></span>
                        <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 font-mono text-[11px] tabular-nums text-slate-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300" x-show="activeChunk" x-text="activeChunk ? ('Offsets ' + activeChunk.start + '–' + activeChunk.end + ' · ' + activeChunk.size + ' ' + measureMode) : ''"></span>
                        <span class="rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/60 dark:text-amber-300" x-show="activeChunk && activeChunk.overlapChars > 0" x-text="activeChunk ? (activeChunk.overlapChars + ' overlap chars') : ''"></span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Slide to scrub sequentially through chunks or click any proportional block on the minimap ribbon to highlight its exact span.</p>
                </div>

                <div class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50 p-1.5 dark:border-zinc-800 dark:bg-zinc-900">
                    <button type="button" @click="selectChunk(Math.max(0, (activeChunk?.index ?? 0) - 1))" :disabled="!activeResult?.chunks?.length || (activeChunk?.index ?? 0) <= 0" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-indigo-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Prev</button>
                    <input id="rag-chunk-slider" type="range" aria-label="Select active chunk index" min="0" :max="Math.max(0, (activeResult?.chunks?.length || 1) - 1)" step="1" x-model.number="activeChunkIndex" class="h-2 w-40 cursor-pointer appearance-none rounded-lg bg-indigo-100 accent-indigo-600 sm:w-56 dark:bg-zinc-800 dark:accent-indigo-400">
                    <button type="button" @click="selectChunk(Math.min((activeResult?.chunks?.length || 1) - 1, (activeChunk?.index ?? 0) + 1))" :disabled="!activeResult?.chunks?.length || (activeChunk?.index ?? 0) >= (activeResult?.chunks?.length || 1) - 1" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-indigo-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Next</button>
                </div>
            </div>

            {{-- Proportional Minimap Track --}}
            <div class="mt-3.5 flex h-7 w-full gap-0.5 overflow-hidden rounded-xl border border-slate-200/90 bg-slate-100 p-1 dark:border-zinc-800 dark:bg-zinc-900" role="listbox" aria-label="Proportional chunk timeline">
                <template x-for="chunk in (activeResult?.chunks || [])" :key="'bar-' + chunk.id">
                    <button type="button" role="option" :aria-selected="activeChunk?.index === chunk.index" @click="selectChunk(chunk.index)" :style="'width:' + Math.max(1.5, ((chunk.end - chunk.start) / Math.max(1, charCount)) * 100) + '%'" :title="chunk.id + ' (' + chunk.size + ' ' + measureMode + ', offsets ' + chunk.start + '–' + chunk.end + ')'" :class="activeChunk?.index === chunk.index ? 'bg-indigo-600 ring-2 ring-indigo-400 dark:bg-indigo-500' : chunk.warnings.length ? 'bg-rose-400/85 hover:bg-rose-500 dark:bg-rose-500/70' : chunk.index % 2 === 0 ? 'bg-indigo-300/85 hover:bg-indigo-400 dark:bg-indigo-800/80' : 'bg-sky-300/85 hover:bg-sky-400 dark:bg-sky-800/80'" class="relative h-full min-w-[6px] cursor-pointer rounded-xs transition-all">
                        <span x-show="chunk.overlapChars > 0" class="absolute inset-y-0 left-0 bg-amber-500/90" :style="'width:' + Math.min(100, Math.round((chunk.overlapChars / Math.max(1, chunk.end - chunk.start)) * 100)) + '%'"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Dual Visualizer Panes: Source Boundary Map + Chunk Preview Cards --}}
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            {{-- Source Boundary Map --}}
            <div class="flex min-w-0 flex-col justify-between rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs dark:border-zinc-800 dark:bg-zinc-950/80">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-zinc-800">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Source boundary map</h3>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-zinc-400">Click any highlighted segment in the document to inspect its chunk.</p>
                        </div>
                        <span class="rounded-lg border border-indigo-200/70 bg-indigo-50/70 px-2.5 py-1 font-mono text-[11px] font-semibold tabular-nums text-indigo-700 dark:border-indigo-900/60 dark:bg-indigo-950/60 dark:text-indigo-300" x-text="chunkSize + ' ' + measureMode + ' · ' + overlap + ' overlap'"></span>
                    </div>

                    {{-- Color Key Legend --}}
                    <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[11px] text-slate-600 dark:text-zinc-400">
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-xs border border-indigo-400 bg-indigo-100 dark:bg-indigo-500/40"></span>Chunk A (Even)</span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-xs border border-sky-400 bg-sky-100 dark:bg-sky-500/40"></span>Chunk B (Odd)</span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-xs border-b-2 border-amber-500 bg-amber-200 dark:bg-amber-500/50"></span>Shared Overlap</span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-xs ring-2 ring-indigo-600 bg-indigo-500/30"></span>Active Chunk</span>
                    </div>

                    <div class="mt-3 max-h-[450px] overflow-auto rounded-xl border border-slate-200/90 bg-slate-50/80 p-3.5 font-mono text-xs leading-6 dark:border-zinc-800 dark:bg-zinc-950">
                        <template x-for="(segment, index) in sourceSegments()" :key="index">
                            <span @click="segment.chunkIndex !== null && selectChunk(segment.chunkIndex)" :title="segment.chunkIds?.length ? ('Covered by: ' + segment.chunkIds.join(', ') + ' (' + segment.start + '–' + segment.end + ')') : ''" :class="[
                                segment.type === 'overlap' ? 'bg-amber-200/90 text-amber-950 border-b-2 border-amber-500 dark:bg-amber-500/40 dark:text-amber-100' : segment.type === 'chunk' ? (segment.parity === 0 ? 'bg-indigo-100/90 text-indigo-950 dark:bg-indigo-500/30 dark:text-indigo-100' : 'bg-sky-100/90 text-sky-950 dark:bg-sky-500/25 dark:text-sky-100') : '',
                                segment.isChunkStart && segment.type !== 'plain' ? 'border-l-2 border-indigo-500 pl-0.5 dark:border-indigo-400' : '',
                                segment.chunkIndex !== null ? 'cursor-pointer transition-colors hover:brightness-95' : ''
                            ].join(' ')" :style="segment.active ? 'outline: 2px solid #4f46e5; outline-offset: 1px; background-color: rgba(99, 102, 241, 0.28); border-radius: 2px;' : ''" x-text="segment.text"></span>
                        </template>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-2.5 text-xs text-slate-500 dark:border-zinc-800 dark:text-zinc-400">
                    <span>Source length: <strong class="font-mono text-slate-800 dark:text-zinc-200" x-text="charCount"></strong> UTF-16 code units</span>
                    <span>Overlap duplication: <strong class="font-mono text-amber-700 dark:text-amber-300" x-text="activeResult ? activeResult.stats.overlap : 0"></strong> chars (<strong class="font-mono text-amber-700 dark:text-amber-300" x-text="overlapDuplicationPercent + '%'"></strong>)</span>
                </div>
            </div>

            {{-- Chunk Preview Inspector --}}
            <div class="flex min-w-0 flex-col justify-between rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs dark:border-zinc-800 dark:bg-zinc-950/80">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3 dark:border-zinc-800">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Chunk preview inspector</h3>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-zinc-400" x-text="activeResult ? activeResult.label + ' · ' + activeResult.chunks.length + ' chunks' : 'No chunks yet'"></p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="flex items-center gap-1.5 rounded-lg border border-slate-200/80 bg-slate-50 px-2.5 py-1 text-[11px] text-slate-600 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">
                                <label for="rag-preview-limit" class="whitespace-nowrap font-medium">Preview chars:</label>
                                <input id="rag-preview-limit" type="range" min="100" max="2000" step="50" x-model.number="previewLimit" class="h-1.5 w-20 cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-700 dark:accent-indigo-400">
                                <span class="w-9 text-right font-mono font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="previewLimit"></span>
                            </div>
                            <span class="rounded-md bg-indigo-600 px-2 py-1 font-mono text-xs font-bold text-white dark:bg-indigo-500" x-show="activeChunk" x-text="activeChunk.id"></span>
                        </div>
                    </div>

                    <div class="mt-3 max-h-[465px] space-y-2.5 overflow-auto pr-1">
                        <template x-for="chunk in (activeResult?.chunks || [])" :key="chunk.id">
                            <article @click="selectChunk(chunk.index)" :class="(activeChunk?.index ?? activeChunkIndex) === chunk.index ? 'border-indigo-500 bg-indigo-50/35 ring-2 ring-indigo-500/15 dark:border-indigo-400 dark:bg-indigo-950/30 dark:ring-indigo-400/20' : 'border-slate-200/90 bg-white hover:border-indigo-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700'" class="cursor-pointer rounded-xl border p-3.5 transition-all">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1 font-mono text-xs font-bold text-slate-900 dark:text-zinc-100">
                                            <span class="h-2 w-2 rounded-full" :class="(activeChunk?.index ?? activeChunkIndex) === chunk.index ? 'bg-indigo-600 dark:bg-indigo-400' : 'bg-slate-300 dark:bg-zinc-700'"></span>
                                            <span x-text="chunk.id"></span>
                                        </span>
                                        <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-[10px] font-semibold tabular-nums text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300" x-text="chunk.size + ' ' + measureMode"></span>
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[10px] tabular-nums text-slate-600 dark:bg-zinc-800 dark:text-zinc-400" x-text="chunk.start + '–' + chunk.end"></span>
                                    </div>
                                    <button type="button" @click.stop="copyChunk(chunk)" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-600 shadow-2xs transition hover:border-indigo-300 hover:text-indigo-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:text-indigo-300">Copy chunk</button>
                                </div>

                                {{-- Capacity & Overlap Gauge Bar --}}
                                <div class="mt-2.5 flex h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-zinc-800" :title="'Chunk capacity: ' + Math.round((chunk.size / Math.max(1, chunkSize)) * 100) + '% of target size'">
                                    <div class="h-full bg-amber-500 transition-all" x-show="chunk.overlapChars > 0" :style="'width:' + Math.min(100, Math.round((chunk.overlapChars / Math.max(1, chunk.end - chunk.start)) * 100)) + '%'"></div>
                                    <div class="h-full transition-all" :class="chunk.size > chunkSize ? 'bg-rose-500' : 'bg-indigo-500'" :style="'width:' + Math.min(100, Math.max(3, Math.round((chunk.size / Math.max(1, chunkSize)) * 100))) + '%'"></div>
                                </div>

                                <pre class="mt-2.5 rounded-lg border border-slate-100 bg-slate-50/70 p-2.5 whitespace-pre-wrap break-words font-mono text-xs leading-5 text-slate-700 dark:border-zinc-800/80 dark:bg-zinc-950/70 dark:text-zinc-300" x-text="chunk.text.length > previewLimit ? chunk.text.slice(0, previewLimit) + '\n… preview truncated …' : chunk.text"></pre>

                                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[10px] font-medium text-slate-500 dark:text-zinc-400">
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono dark:bg-zinc-800" x-text="'~' + chunk.estimatedTokens + ' estimated tokens'"></span>
                                    <span class="rounded bg-amber-50/80 px-1.5 py-0.5 font-mono text-amber-800 dark:bg-amber-950/50 dark:text-amber-300" x-text="chunk.overlapChars + ' overlap chars'"></span>
                                    <template x-for="warning in chunk.warnings" :key="warning">
                                        <span class="rounded-md border border-rose-200/80 bg-rose-50 px-1.5 py-0.5 font-semibold text-rose-700 dark:border-rose-900/50 dark:bg-rose-950/50 dark:text-rose-300" x-text="warning"></span>
                                    </template>
                                </div>
                            </article>
                        </template>
                        <p x-show="!source.trim()" class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-zinc-700 dark:text-zinc-400">Add source text to preview chunks.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Chunk Attribution Metadata Strip --}}
    <section class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Chunk attribution metadata</h3>
            <p class="text-xs text-slate-500 dark:text-zinc-400">Attached to every exported chunk payload. Remains 100% client-side.</p>
        </div>
        <div class="mt-3.5 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
            <div>
                <label for="rag-meta-source" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Source ID / filename</label>
                <input id="rag-meta-source" type="text" x-model="metadataSource" class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
            </div>
            <div>
                <label for="rag-meta-page" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Page</label>
                <input id="rag-meta-page" type="text" x-model="metadataPage" class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
            </div>
            <div>
                <label for="rag-meta-section" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Section</label>
                <input id="rag-meta-section" type="text" x-model="metadataSection" class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
            </div>
        </div>
    </section>

    {{-- Advanced RAG Engineering Workbench --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
        <button type="button" @click="showAdvanced = !showAdvanced" class="flex w-full cursor-pointer items-center justify-between gap-3 bg-gradient-to-r from-slate-50 via-white to-indigo-50/40 px-4 py-4 text-left transition hover:bg-slate-50 sm:px-5 dark:from-zinc-950 dark:via-zinc-900 dark:to-indigo-950/20">
            <span class="flex items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-600/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-bold text-slate-900 dark:text-zinc-100">Advanced RAG engineering workbench</span>
                    <span class="mt-0.5 block text-xs text-slate-500 dark:text-zinc-400">Structure-aware splitting, parent-child retrieval, lexical ranking, token budgets, index sizing, and LangChain / LlamaIndex codegen.</span>
                </span>
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200" x-text="showAdvanced ? 'Hide workbench' : 'Show workbench'"></span>
        </button>

        <div x-show="showAdvanced" x-cloak class="space-y-6 border-t border-slate-200/80 p-4 sm:p-6 dark:border-zinc-800">
            {{-- Structural & Custom Metadata Controls --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <label for="rag-code-language" class="mb-1.5 block text-xs font-semibold text-slate-800 dark:text-zinc-200">Code language hint</label>
                    <select id="rag-code-language" x-model="codeLanguage" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        <option value="python">Python</option>
                        <option value="javascript">JavaScript / TypeScript</option>
                    </select>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="rag-table-rows" class="block text-xs font-semibold text-slate-800 dark:text-zinc-200">Markdown table rows / chunk</label>
                        <span class="rounded bg-indigo-50 px-1.5 py-0.5 font-mono text-xs font-bold tabular-nums text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300" x-text="tableRowsPerChunk + ' rows'"></span>
                    </div>
                    <input id="rag-table-rows" type="number" min="1" max="100" x-model.number="tableRowsPerChunk" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                    <input type="range" aria-label="Markdown table rows per chunk slider" min="1" max="50" step="1" x-model.number="tableRowsPerChunk" class="mt-2.5 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <label for="rag-custom-metadata" class="mb-1.5 block text-xs font-semibold text-slate-800 dark:text-zinc-200">Additional metadata (JSON object)</label>
                    <textarea id="rag-custom-metadata" rows="2" x-model="customMetadataJson" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"></textarea>
                    <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400" x-show="!customMetadataJson || Object.keys(customMetadata).length === 0">Use a valid JSON object; invalid JSON is ignored in exports.</p>
                </div>
            </div>

            {{-- Row 1: Parent-Child Chunking & Keyword Retrieval Simulator --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                {{-- Parent-Child Chunking --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Parent-child hierarchy chunking</h3>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Small child chunks for high-precision matching linked to larger parent context windows.</p>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="rounded-md bg-indigo-50 px-2 py-1 font-mono font-semibold text-indigo-700 dark:bg-indigo-950/80 dark:text-indigo-300" x-text="parentChildResult.parents.length + ' parents'"></span>
                            <span class="rounded-md bg-sky-50 px-2 py-1 font-mono font-semibold text-sky-700 dark:bg-sky-950/80 dark:text-sky-300" x-text="parentChildResult.children.length + ' children'"></span>
                        </div>
                    </div>

                    <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="mb-1 flex items-center justify-between"><label for="rag-parent-size" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Parent size</label><span class="font-mono text-xs font-bold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="parentChunkSize"></span></div>
                            <input id="rag-parent-size" type="number" min="100" x-model.number="parentChunkSize" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Parent chunk size slider" min="100" max="5000" step="50" x-model.number="parentChunkSize" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="mb-1 flex items-center justify-between"><label for="rag-child-size" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Child size</label><span class="font-mono text-xs font-bold tabular-nums text-sky-600 dark:text-sky-400" x-text="childChunkSize"></span></div>
                            <input id="rag-child-size" type="number" min="50" x-model.number="childChunkSize" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Child chunk size slider" min="50" :max="Math.max(100, Number(parentChunkSize) || 1600)" step="25" x-model.number="childChunkSize" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-sky-600 dark:bg-zinc-800 dark:accent-sky-400">
                        </div>
                    </div>

                    <div class="mt-3.5 max-h-60 space-y-2 overflow-auto pr-1">
                        <template x-for="parent in parentChildResult.parents.slice(0, 20)" :key="parent.id">
                            <div class="rounded-xl border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <strong class="font-mono text-slate-900 dark:text-zinc-100" x-text="parent.id"></strong>
                                    <span class="font-mono text-[11px] text-slate-500 dark:text-zinc-400" x-text="parent.children.length + ' children · ' + parent.start + '–' + parent.end"></span>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <template x-for="child in parent.children" :key="child.id">
                                        <button type="button" @click="selectChunk(Math.max(0, (activeResult?.chunks || []).findIndex(c => c.start <= child.start && c.end >= child.end)))" class="cursor-pointer rounded-md border border-indigo-200/80 bg-indigo-50/70 px-2 py-1 font-mono text-[10px] font-medium text-indigo-800 transition hover:bg-indigo-100 dark:border-indigo-900/70 dark:bg-indigo-950/60 dark:text-indigo-200" x-text="child.id + ' · ' + child.estimatedTokens + ' tok'"></button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="exportFile(JSON.stringify(parentChildResult, null, 2), 'rag-parent-child-chunks.json', 'application/json')" class="mt-3 cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Export parent-child JSON</button>

                    <div x-show="retrievalQuery.trim()" class="mt-3.5 border-t border-slate-200/80 pt-3.5 dark:border-zinc-800">
                        <p class="mb-2 text-xs font-semibold text-slate-700 dark:text-zinc-300">Small-to-large retrieval: child match → parent context</p>
                        <template x-for="hit in parentChildRetrievalResults" :key="hit.id">
                            <div class="mb-2 rounded-xl border border-indigo-200/70 bg-indigo-50/50 p-3 dark:border-indigo-900/60 dark:bg-indigo-950/30">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <strong class="font-mono text-indigo-900 dark:text-indigo-200" x-text="hit.id + ' → ' + hit.parentId"></strong>
                                    <span class="rounded bg-indigo-600 px-1.5 py-0.5 font-mono text-[10px] font-bold text-white" x-text="hit.score + ' lexical score'"></span>
                                </div>
                                <p class="mt-1 text-xs text-slate-600 dark:text-zinc-300" x-text="hit.text.slice(0, 140)"></p>
                                <p class="mt-2 rounded bg-white/80 p-2 font-mono text-[11px] text-indigo-800 dark:bg-zinc-900/80 dark:text-indigo-200" x-text="'Parent context: ' + (hit.parent?.text || '').slice(0, 220)"></p>
                            </div>
                        </template>
                        <p x-show="parentChildRetrievalResults.length === 0" class="text-xs text-slate-500 dark:text-zinc-400">Enter a retrieval query to rank child chunks and inspect their parent context.</p>
                    </div>
                </div>

                {{-- Keyword Retrieval Simulator --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Keyword retrieval simulator</h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Lightweight lexical baseline to test how chunk boundaries affect term density and ranking.</p>

                    <div class="mt-3.5 flex gap-2">
                        <label for="rag-retrieval-query" class="sr-only">Retrieval query</label>
                        <input id="rag-retrieval-query" type="text" x-model="retrievalQuery" placeholder="e.g. chunk overlap cost" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                        <label for="rag-retrieval-topk" class="sr-only">Top K results</label>
                        <input id="rag-retrieval-topk" type="number" min="1" max="20" x-model.number="retrievalTopK" class="w-20 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-right font-mono text-sm font-semibold dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                    </div>

                    <div class="mt-2.5 flex items-center gap-3 rounded-lg border border-slate-200/80 bg-white px-3 py-2 text-xs text-slate-600 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">
                        <span class="whitespace-nowrap font-medium">Top-K limit (<strong class="font-mono text-indigo-600 dark:text-indigo-400" x-text="retrievalTopK"></strong>):</span>
                        <input type="range" aria-label="Top K retrieval slider" min="1" max="20" step="1" x-model.number="retrievalTopK" class="h-1.5 flex-1 cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>

                    <div class="mt-3.5 max-h-80 space-y-2 overflow-auto pr-1" x-show="retrievalQuery.trim()">
                        <template x-for="(hit, index) in retrievalResults" :key="hit.id">
                            <button type="button" @click="selectChunk(hit.index)" class="block w-full cursor-pointer rounded-xl border border-slate-200/90 bg-white p-3 text-left transition hover:border-indigo-400 dark:border-zinc-800 dark:bg-zinc-900">
                                <span class="flex items-center justify-between gap-2 text-xs">
                                    <strong class="font-mono text-slate-900 dark:text-zinc-100" x-text="(index + 1) + '. ' + hit.id"></strong>
                                    <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-[11px] font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-200" x-text="hit.score + ' score'"></span>
                                </span>
                                <span class="mt-1 block text-[11px] font-medium text-indigo-600 dark:text-indigo-400" x-text="'Matched: ' + (hit.matched.join(', ') || 'No matched terms')"></span>
                                <span class="mt-1.5 block font-mono text-xs text-slate-500 dark:text-zinc-400" x-text="hit.text.slice(0, 180) + (hit.text.length > 180 ? '…' : '')"></span>
                            </button>
                        </template>
                        <p x-show="retrievalResults.length === 0" class="rounded-xl border border-dashed border-slate-200 bg-white p-4 text-center text-xs text-slate-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">No matching chunks. Try a different query.</p>
                    </div>
                </div>
            </div>

            {{-- Row 2: Context-Window Budget & Chunk-Size Distribution --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                {{-- Context-Window Budget --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Context-window token budget</h3>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Greedily packs chunks within available prompt tokens.</p>
                        </div>
                        <span class="rounded-md bg-emerald-50 px-2.5 py-1 font-mono text-xs font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300" x-text="contextWindowResult.percent + '% utilized'"></span>
                    </div>

                    <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="mb-1 flex items-center justify-between"><label for="rag-context-budget" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Context budget (tokens)</label><span class="font-mono text-xs font-bold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="Number(contextBudget).toLocaleString()"></span></div>
                            <input id="rag-context-budget" type="number" min="1" x-model.number="contextBudget" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Context budget slider" min="256" max="32000" step="128" x-model.number="contextBudget" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="mb-1 flex items-center justify-between"><label for="rag-context-reserved" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Reserve for prompt/answer</label><span class="font-mono text-xs font-bold tabular-nums text-amber-600 dark:text-amber-400" x-text="Number(contextReservedTokens).toLocaleString()"></span></div>
                            <input id="rag-context-reserved" type="number" min="0" x-model.number="contextReservedTokens" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Reserved tokens slider" min="0" :max="Math.max(0, Number(contextBudget) - 64)" step="32" x-model.number="contextReservedTokens" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-amber-500 dark:bg-zinc-800 dark:accent-amber-400">
                        </div>
                    </div>

                    <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-200/80 dark:bg-zinc-800">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-emerald-500 transition-all" :style="'width:' + contextWindowResult.percent + '%' "></div>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-2.5 text-xs">
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Available</span><strong class="font-mono text-sm tabular-nums text-slate-900 dark:text-zinc-100" x-text="contextWindowResult.available.toLocaleString()"></strong></div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Selected</span><strong class="font-mono text-sm tabular-nums text-indigo-600 dark:text-indigo-400" x-text="contextWindowResult.used.toLocaleString()"></strong></div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Remaining</span><strong class="font-mono text-sm tabular-nums text-emerald-600 dark:text-emerald-400" x-text="contextWindowResult.remaining.toLocaleString()"></strong></div>
                    </div>

                    <button type="button" @click="exportFile(JSON.stringify(contextWindowResult.selected.map(c => ({id:c.id, text:c.text, start:c.start, end:c.end, estimatedTokens:c.estimatedTokens})), null, 2), 'rag-context-budget-selection.json', 'application/json')" class="mt-3.5 cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Export selected context</button>
                </div>

                {{-- Chunk-Size Distribution & Diagnostics --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Chunk-size distribution &amp; diagnostics</h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">6-bucket size histogram and boundary health indicators for the active strategy.</p>

                    <div class="mt-3.5 space-y-2.5 rounded-xl border border-slate-200/80 bg-white p-3.5 dark:border-zinc-800 dark:bg-zinc-900">
                        <template x-for="bucket in chunkHistogram" :key="bucket.label">
                            <div class="grid grid-cols-[5rem_1fr_2.2rem] items-center gap-2.5 text-xs">
                                <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-zinc-400" x-text="bucket.label"></span>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-zinc-800">
                                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all" :style="'width:' + bucket.width + '%' "></div>
                                </div>
                                <strong class="text-right font-mono tabular-nums text-slate-800 dark:text-zinc-200" x-text="bucket.count"></strong>
                            </div>
                        </template>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2.5 text-xs sm:grid-cols-4">
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Tiny chunks</span><strong class="font-mono text-sm tabular-nums text-amber-600 dark:text-amber-400" x-text="diagnosticsSummary.tiny"></strong></div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Oversized</span><strong class="font-mono text-sm tabular-nums text-rose-600 dark:text-rose-400" x-text="diagnosticsSummary.oversized"></strong></div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Boundary alerts</span><strong class="font-mono text-sm tabular-nums text-indigo-600 dark:text-indigo-400" x-text="diagnosticsSummary.boundary"></strong></div>
                        <div class="rounded-lg border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-[11px] text-slate-500 dark:text-zinc-400">Near duplicates</span><strong class="font-mono text-sm tabular-nums text-slate-800 dark:text-zinc-200" x-text="diagnosticsSummary.duplicates"></strong></div>
                    </div>

                    <div class="mt-3 rounded-xl border border-indigo-200/70 bg-indigo-50/40 p-3 text-xs dark:border-indigo-900/50 dark:bg-indigo-950/30">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-700 dark:text-zinc-200">Context-preservation heuristic</span>
                            <strong class="rounded bg-indigo-600 px-2 py-0.5 font-mono text-xs text-white" x-text="contextPreservationScore + '/100'"></strong>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">A transparent boundary-warning heuristic, not a validated retrieval-quality score.</p>
                    </div>
                </div>
            </div>

            {{-- Embedding Index Storage Estimate --}}
            <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Embedding index storage estimate</h3>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Approximate raw vector + metadata payload only. Actual database/index overhead varies by vector store, index type, quantization and metadata schema.</p>

                <div class="mt-3.5 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                    <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="mb-1 flex items-center justify-between"><label for="rag-embedding-dimensions" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Vector dimensions</label><span class="font-mono text-xs font-bold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="embeddingDimensions"></span></div>
                        <input id="rag-embedding-dimensions" type="number" min="1" x-model.number="embeddingDimensions" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                        <input type="range" aria-label="Vector dimensions slider" min="128" max="4096" step="64" x-model.number="embeddingDimensions" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>

                    <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                        <label for="rag-bytes-dimension" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Bytes per dimension</label>
                        <select id="rag-bytes-dimension" x-model.number="bytesPerDimension" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <option value="4">4 — float32</option>
                            <option value="2">2 — float16</option>
                            <option value="1">1 — int8</option>
                        </select>
                    </div>

                    <div class="rounded-lg border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="mb-1 flex items-center justify-between"><label for="rag-meta-bytes" class="text-xs font-semibold text-slate-700 dark:text-zinc-300">Metadata bytes / chunk</label><span class="font-mono text-xs font-bold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="metadataBytesPerChunk + ' B'"></span></div>
                        <input id="rag-meta-bytes" type="number" min="0" x-model.number="metadataBytesPerChunk" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                        <input type="range" aria-label="Metadata bytes per chunk slider" min="0" max="4096" step="32" x-model.number="metadataBytesPerChunk" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>
                </div>

                <div class="mt-3.5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-xs text-slate-500 dark:text-zinc-400">Vectors</span><strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="indexEstimate.chunks.toLocaleString()"></strong></div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-xs text-slate-500 dark:text-zinc-400">Vector payload</span><strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="(indexEstimate.vectorsBytes / 1048576).toFixed(2) + ' MiB'"></strong></div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900"><span class="block text-xs text-slate-500 dark:text-zinc-400">Metadata payload</span><strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="(indexEstimate.metadataBytes / 1048576).toFixed(2) + ' MiB'"></strong></div>
                    <div class="rounded-xl border border-indigo-200 bg-indigo-50/80 p-3 dark:border-indigo-900/60 dark:bg-indigo-950/50"><span class="block text-xs font-medium text-indigo-700 dark:text-indigo-300">Estimated raw total</span><strong class="font-mono text-sm font-bold text-indigo-900 dark:text-indigo-200" x-text="indexEstimate.totalMiB.toFixed(2) + ' MiB'"></strong></div>
                </div>
            </div>

            {{-- Framework Configuration Generator & Experiment History --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                {{-- Framework Configuration Generator --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Framework configuration generator</h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Export ready-to-run Python splitter code synced with your active slider settings.</p>

                    <div class="mt-3.5 flex flex-wrap items-center gap-2">
                        <label for="rag-framework" class="sr-only">Target framework</label>
                        <select id="rag-framework" x-model="frameworkTarget" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <option value="langchain">LangChain (Python)</option>
                            <option value="llamaindex">LlamaIndex (Python)</option>
                        </select>
                        <button type="button" @click="exportFrameworkConfig()" class="cursor-pointer rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700">Download config</button>
                        <button type="button" @click="exportPythonExample()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Download Python example</button>
                        <button type="button" @click="copyText(frameworkConfig)" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Copy code</button>
                    </div>

                    <div class="mt-3.5 overflow-hidden rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
                        <div class="flex items-center justify-between border-b border-slate-800/80 bg-slate-900/90 px-3 py-1.5 text-[11px] font-mono text-slate-400">
                            <span class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-rose-500/80"></span>
                                <span class="h-2 w-2 rounded-full bg-amber-500/80"></span>
                                <span class="h-2 w-2 rounded-full bg-emerald-500/80"></span>
                                <span class="ml-1" x-text="frameworkTarget === 'llamaindex' ? 'llamaindex_splitter.py' : 'langchain_splitter.py'"></span>
                            </span>
                            <span>Python</span>
                        </div>
                        <pre class="overflow-auto p-3.5 font-mono text-xs leading-5 text-indigo-100"><code x-text="frameworkConfig"></code></pre>
                    </div>
                </div>

                {{-- Experiment History --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/30 p-4 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Experiment history &amp; state sharing</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">Save snapshots in browser storage or share URL hash links with your team.</p>
                    </div>

                    <div class="mt-3.5 flex flex-wrap gap-2">
                        <label for="rag-experiment-name" class="sr-only">Experiment name</label>
                        <input id="rag-experiment-name" type="text" x-model="experimentName" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" placeholder="Experiment name">
                        <button type="button" @click="saveExperiment()" class="cursor-pointer rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700">Save experiment</button>
                    </div>

                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        <button type="button" @click="saveSettings()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Export settings</button>
                        <label class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                            Import settings
                            <input type="file" accept="application/json,.json" @change="loadSettingsFile($event)" class="sr-only">
                        </label>
                        <button type="button" @click="exportShareSettings()" class="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50/70 px-2.5 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/60 dark:text-indigo-300">Copy share settings</button>
                    </div>

                    <div class="mt-3.5 max-h-56 space-y-2 overflow-auto pr-1" x-show="experimentHistory.length">
                        <template x-for="item in experimentHistory" :key="item.id">
                            <div class="flex flex-col gap-2 rounded-xl border border-slate-200/80 bg-white p-3 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-800 dark:bg-zinc-900">
                                <div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-zinc-100" x-text="item.name"></p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-500 dark:text-zinc-400" x-text="new Date(item.createdAt).toLocaleString() + ' · ' + item.sourceLength + ' chars · ' + item.summary.length + ' strategies' "></p>
                                </div>
                                <button type="button" @click="restoreExperiment(item)" class="self-start cursor-pointer rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Restore settings</button>
                            </div>
                        </template>
                        <button type="button" @click="clearExperimentHistory()" class="mt-1 cursor-pointer text-xs font-semibold text-rose-600 hover:underline dark:text-rose-400">Clear local history</button>
                    </div>
                    <p x-show="!experimentHistory.length" class="mt-3.5 rounded-xl border border-dashed border-slate-200 bg-white p-5 text-center text-xs text-slate-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">No saved experiments in this browser yet.</p>
                </div>
            </div>
        </div>
    </section>

</div>