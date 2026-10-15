<?php

use Livewire\Component;

new class extends Component
{
    // All document processing is intentionally performed in the browser.
};
?>

<div x-data="ragChunkingSimulator" class="space-y-5">
    <section class="rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-zinc-700 dark:bg-zinc-950">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Quick experiment presets</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Start with a baseline, then tune settings against your own documents.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <template x-for="preset in [{id:'balanced',label:'Balanced'},{id:'langchain',label:'LangChain-style'},{id:'compact',label:'Compact'},{id:'code',label:'Code'},{id:'documentation',label:'Documentation'},{id:'tokenBudget',label:'Token budget'}]" :key="preset.id">
                    <button type="button" @click="applyPreset(preset.id)" :aria-pressed="selectedPreset === preset.id" :class="selectedPreset === preset.id ? 'border-indigo-600 bg-indigo-50 text-indigo-700 shadow-xs dark:border-indigo-400 dark:bg-indigo-950/50 dark:text-indigo-200' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300'" class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-medium transition" x-text="preset.label"></button>
                </template>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 sm:p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Source document</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Text is processed locally in your browser. It is not uploaded by this workspace.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="loadSample('rag')" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">RAG sample</button>
                <button type="button" @click="loadSample('markdown')" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Markdown sample</button>
                <button type="button" @click="loadSample('code')" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Code sample</button>
            </div>
        </div>

        <label for="rag-source" class="sr-only">Source text to split into chunks</label>
        <textarea id="rag-source" x-model="source" rows="9" spellcheck="false" class="mt-4 w-full resize-y rounded-lg border border-slate-200 bg-white p-3 font-mono text-sm leading-6 text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950" placeholder="Paste documentation, Markdown, source text, or another document..."></textarea>

        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-zinc-400">
                <span><strong class="text-slate-700 dark:text-zinc-200" x-text="charCount.toLocaleString()"></strong> characters</span>
                <span><strong class="text-slate-700 dark:text-zinc-200" x-text="wordCount.toLocaleString()"></strong> words</span>
                <span>~<strong class="text-slate-700 dark:text-zinc-200" x-text="estimatedSourceTokens.toLocaleString()"></strong> tokens</span>
                <span x-show="fileName" x-text="fileName" class="max-w-48 truncate"></span>
            </div>
            <div class="flex flex-wrap gap-2">
                <label class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                    Import .txt / .md
                    <input type="file" accept=".txt,.md,.markdown,text/plain,text/markdown" class="sr-only" @change="importFile($event)" aria-label="Import a plain text or Markdown file">
                </label>
                <button type="button" @click="clearInput()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Clear</button>
                <button type="button" @click="reset()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Reset</button>
            </div>
        </div>
        <p x-show="error" x-text="error" role="alert" class="mt-3 rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:bg-rose-950/30 dark:text-rose-300"></p>
        <p x-show="notice" x-text="notice" role="status" class="mt-3 text-xs text-emerald-700 dark:text-emerald-300"></p>
    </section>

    <section class="space-y-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900" x-show="activeResult && activeResult.chunks.length > 0">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Interactive chunk navigator &amp; timeline</h3>
                        <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300" x-text="activeChunk ? (activeChunk.id + ' (' + (activeChunk.index + 1) + ' of ' + activeResult.chunks.length + ')') : ''"></span>
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] tabular-nums text-slate-600 dark:bg-zinc-800 dark:text-zinc-300" x-show="activeChunk" x-text="activeChunk ? ('Offsets ' + activeChunk.start + '–' + activeChunk.end + ' · ' + activeChunk.size + ' ' + measureMode) : ''"></span>
                        <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[11px] tabular-nums text-amber-800 dark:bg-amber-950/50 dark:text-amber-200" x-show="activeChunk && activeChunk.overlapChars > 0" x-text="activeChunk ? (activeChunk.overlapChars + ' overlap chars') : ''"></span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Scrub the slider or click any block in the proportional timeline bar to inspect chunk boundaries and overlap in the visualizer below.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="selectChunk(Math.max(0, (activeChunk?.index ?? 0) - 1))" :disabled="!activeResult?.chunks?.length || (activeChunk?.index ?? 0) <= 0" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Prev</button>
                    <input id="rag-chunk-slider" type="range" aria-label="Select active chunk index" min="0" :max="Math.max(0, (activeResult?.chunks?.length || 1) - 1)" step="1" x-model.number="activeChunkIndex" class="h-2 w-40 cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 sm:w-56 dark:bg-zinc-800 dark:accent-indigo-400">
                    <button type="button" @click="selectChunk(Math.min((activeResult?.chunks?.length || 1) - 1, (activeChunk?.index ?? 0) + 1))" :disabled="!activeResult?.chunks?.length || (activeChunk?.index ?? 0) >= (activeResult?.chunks?.length || 1) - 1" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Next</button>
                </div>
            </div>

            <div class="mt-3 flex h-6 w-full gap-0.5 overflow-hidden rounded-lg border border-slate-200 bg-slate-100 p-0.5 dark:border-zinc-700 dark:bg-zinc-950" role="listbox" aria-label="Proportional chunk timeline">
                <template x-for="chunk in (activeResult?.chunks || [])" :key="'bar-' + chunk.id">
                    <button type="button" role="option" :aria-selected="activeChunk?.index === chunk.index" @click="selectChunk(chunk.index)" :style="'width:' + Math.max(1.5, ((chunk.end - chunk.start) / Math.max(1, charCount)) * 100) + '%'" :title="chunk.id + ' (' + chunk.size + ' ' + measureMode + ', offsets ' + chunk.start + '–' + chunk.end + ')'" :class="activeChunk?.index === chunk.index ? 'bg-indigo-600 ring-2 ring-indigo-400 dark:bg-indigo-500' : chunk.warnings.length ? 'bg-amber-400/80 hover:bg-amber-400 dark:bg-amber-500/60' : chunk.index % 2 === 0 ? 'bg-indigo-300/80 hover:bg-indigo-400 dark:bg-indigo-800/70' : 'bg-sky-300/80 hover:bg-sky-400 dark:bg-sky-800/70'" class="relative h-full min-w-[6px] cursor-pointer rounded-xs transition-all">
                        <span x-show="chunk.overlapChars > 0" class="absolute inset-y-0 left-0 bg-amber-500/80" :style="'width:' + Math.min(100, Math.round((chunk.overlapChars / Math.max(1, chunk.end - chunk.start)) * 100)) + '%'"></span>
                    </button>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Source boundary map</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Alternating blue/sky = chunks · amber = repeated overlap · solid outline = selected chunk (click any segment to inspect)</p>
                    </div>
                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-medium tabular-nums text-slate-600 dark:bg-zinc-800 dark:text-zinc-300" x-text="chunkSize + ' ' + measureMode + ' · ' + overlap + ' overlap'"></span>
                </div>
                <div class="mt-4 max-h-[420px] overflow-auto rounded-lg border border-slate-200 bg-slate-50 p-3 font-mono text-xs leading-6 dark:border-zinc-700 dark:bg-zinc-950">
                    <template x-for="(segment, index) in sourceSegments()" :key="index">
                        <span @click="segment.chunkIndex !== null && selectChunk(segment.chunkIndex)" :title="segment.chunkIds?.length ? ('Covered by: ' + segment.chunkIds.join(', ') + ' (' + segment.start + '–' + segment.end + ')') : ''" :class="[
                            segment.type === 'overlap' ? 'bg-amber-200/90 text-amber-950 border-b-2 border-amber-500 dark:bg-amber-500/40 dark:text-amber-100' : segment.type === 'chunk' ? (segment.parity === 0 ? 'bg-indigo-100/90 text-indigo-950 dark:bg-indigo-500/30 dark:text-indigo-100' : 'bg-sky-100/90 text-sky-950 dark:bg-sky-500/25 dark:text-sky-100') : '',
                            segment.isChunkStart && segment.type !== 'plain' ? 'border-l-2 border-indigo-500 pl-0.5 dark:border-indigo-400' : '',
                            segment.chunkIndex !== null ? 'cursor-pointer transition-colors hover:brightness-95' : ''
                        ].join(' ')" :style="segment.active ? 'outline: 2px solid #4f46e5; outline-offset: 1px; background-color: rgba(99, 102, 241, 0.28); border-radius: 2px;' : ''" x-text="segment.text"></span>
                    </template>
                </div>
                <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-500 dark:text-zinc-400">
                    <span>Source length: <strong x-text="charCount"></strong> UTF-16 code units</span>
                    <span>Overlap duplication: <strong x-text="activeResult ? activeResult.stats.overlap : 0"></strong> characters counted across chunks (<strong x-text="overlapDuplicationPercent + '%'"></strong>)</span>
                </div>
            </div>

            <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Chunk preview</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400" x-text="activeResult ? activeResult.label + ' · ' + activeResult.chunks.length + ' chunks' : 'No chunks yet'"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 dark:text-zinc-400">
                            <label for="rag-preview-limit" class="whitespace-nowrap">Preview chars:</label>
                            <input id="rag-preview-limit" type="range" min="100" max="2000" step="50" x-model.number="previewLimit" class="h-1.5 w-20 cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                            <span class="w-9 text-right font-mono tabular-nums text-slate-700 dark:text-zinc-300" x-text="previewLimit"></span>
                        </div>
                        <span class="rounded-md bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300" x-show="activeChunk" x-text="activeChunk.id"></span>
                    </div>
                </div>
                <div class="mt-4 max-h-[420px] space-y-2 overflow-auto">
                    <template x-for="chunk in (activeResult?.chunks || [])" :key="chunk.id">
                        <article @click="selectChunk(chunk.index)" :class="(activeChunk?.index ?? activeChunkIndex) === chunk.index ? 'border-indigo-500 bg-indigo-50/30 ring-1 ring-indigo-200 dark:border-indigo-400 dark:bg-indigo-950/20 dark:ring-indigo-900' : 'border-slate-200 dark:border-zinc-700'" class="cursor-pointer rounded-lg border p-3 transition hover:border-indigo-300">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-slate-800 dark:text-zinc-100" x-text="chunk.id"></span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] tabular-nums text-slate-600 dark:bg-zinc-800 dark:text-zinc-300" x-text="chunk.size + ' ' + measureMode"></span>
                                    <span class="text-[10px] tabular-nums text-slate-500 dark:text-zinc-400" x-text="chunk.start + '–' + chunk.end"></span>
                                </div>
                                <button type="button" @click.stop="copyChunk(chunk)" class="rounded-md border border-slate-200 px-2 py-1 text-[11px] font-medium text-slate-600 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800">Copy chunk</button>
                            </div>
                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-zinc-800" :title="'Chunk capacity: ' + Math.round((chunk.size / Math.max(1, chunkSize)) * 100) + '% of target size'">
                                <div class="h-full rounded-full transition-all" :class="chunk.size > chunkSize ? 'bg-rose-500' : 'bg-indigo-500'" :style="'width:' + Math.min(100, Math.max(3, Math.round((chunk.size / Math.max(1, chunkSize)) * 100))) + '%'"></div>
                            </div>
                            <pre class="mt-2 whitespace-pre-wrap break-words font-mono text-xs leading-5 text-slate-700 dark:text-zinc-300" x-text="chunk.text.length > previewLimit ? chunk.text.slice(0, previewLimit) + '\n… preview truncated …' : chunk.text"></pre>
                            <div class="mt-2 flex flex-wrap gap-2 text-[10px] text-slate-500 dark:text-zinc-400">
                                <span x-text="'~' + chunk.estimatedTokens + ' estimated tokens'"></span>
                                <span x-text="chunk.overlapChars + ' overlap chars'"></span>
                                <template x-for="warning in chunk.warnings" :key="warning">
                                    <span class="rounded bg-amber-50 px-1.5 py-0.5 text-amber-800 dark:bg-amber-950/40 dark:text-amber-200" x-text="warning"></span>
                                </template>
                            </div>
                        </article>
                    </template>
                    <p x-show="!source.trim()" class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-zinc-700 dark:text-zinc-400">Add source text to preview chunks.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 sm:p-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Chunk settings</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Drag the sliders or enter exact values to compare strategies and update the visualizer in real time.</p>
            </div>
            <button type="button" @click="saveSettings()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Export settings</button>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-zinc-700/80 dark:bg-zinc-950/60">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <label for="rag-size" class="block text-xs font-semibold text-slate-800 dark:text-zinc-200">Chunk size</label>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400" x-text="'Target size in ' + measureMode"></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300" x-text="chunkSize + ' ' + measureMode"></span>
                        <input id="rag-size" type="number" min="1" max="100000" x-model.number="chunkSize" @input="if (Number(overlap) >= Number(chunkSize)) overlap = Math.max(0, Number(chunkSize) - 1)" class="w-24 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-right text-sm font-medium tabular-nums outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                    </div>
                </div>
                <input type="range" aria-label="Chunk size slider" min="10" :max="measureMode === 'characters' ? Math.max(2000, Math.min(10000, Math.ceil((charCount || 2000) * 1.25))) : measureMode === 'words' ? Math.max(400, Math.ceil((wordCount || 400) * 1.25)) : Math.max(600, Math.ceil((estimatedSourceTokens || 600) * 1.25))" :step="measureMode === 'characters' ? 10 : 5" x-model.number="chunkSize" @input="if (Number(overlap) >= Number(chunkSize)) overlap = Math.max(0, Number(chunkSize) - 1)" class="mt-3 h-2 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-500 dark:text-zinc-400">
                    <span>10</span>
                    <span class="font-medium text-indigo-600 dark:text-indigo-300" x-text="(activeResult?.stats?.count ?? 0) + ' chunks generated'"></span>
                    <span x-text="measureMode === 'characters' ? Math.max(2000, Math.min(10000, Math.ceil((charCount || 2000) * 1.25))) : measureMode === 'words' ? Math.max(400, Math.ceil((wordCount || 400) * 1.25)) : Math.max(600, Math.ceil((estimatedSourceTokens || 600) * 1.25))"></span>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-zinc-700/80 dark:bg-zinc-950/60">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <label for="rag-overlap" class="block text-xs font-semibold text-slate-800 dark:text-zinc-200">Overlap</label>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400" x-text="'Shared boundary context in ' + measureMode"></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-amber-800 dark:bg-amber-950/60 dark:text-amber-300" x-text="Math.round((Math.min(Number(overlap) || 0, Math.max(0, Number(chunkSize) - 1)) / Math.max(1, Number(chunkSize) || 1)) * 100) + '% of chunk'"></span>
                        <input id="rag-overlap" type="number" min="0" :max="Math.max(0, Number(chunkSize) - 1)" x-model.number="overlap" class="w-24 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-right text-sm font-medium tabular-nums outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                    </div>
                </div>
                <input type="range" aria-label="Overlap slider" min="0" :max="Math.max(0, Number(chunkSize) - 1)" step="1" x-model.number="overlap" class="mt-3 h-2 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-amber-500 dark:bg-zinc-800 dark:accent-amber-400">
                <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-500 dark:text-zinc-400">
                    <span>0 (no overlap)</span>
                    <span class="font-medium text-amber-700 dark:text-amber-300" x-text="overlapDuplicationPercent + '% source duplication'"></span>
                    <span x-text="'Max ' + Math.max(0, Number(chunkSize) - 1)"></span>
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="rag-measure" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Measurement mode</label>
                <select id="rag-measure" x-model="measureMode" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                    <option value="characters">Characters</option>
                    <option value="words">Words</option>
                    <option value="tokens">Estimated tokens</option>
                </select>
            </div>
            <div>
                <label for="rag-tokenizer" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Token counting mode</label>
                <select id="rag-tokenizer" x-model="tokenizerMode" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                    <option value="approximate">Character-ratio estimate</option>
                    <option value="whitespace">Whitespace tokens (exact for this rule)</option>
                    <option value="regex">Word + punctuation tokens (exact for this rule)</option>
                </select>
            </div>
            <div>
                <div class="mb-1.5 flex items-center justify-between gap-1">
                    <label for="rag-ratio" class="text-xs font-medium text-slate-700 dark:text-zinc-300">Chars / token</label>
                    <span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="charsPerToken"></span>
                </div>
                <input id="rag-ratio" type="number" min="1" max="10" step="0.5" x-model.number="charsPerToken" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                <input type="range" aria-label="Characters per estimated token slider" min="1" max="10" step="0.5" x-model.number="charsPerToken" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
            </div>
            <div>
                <div class="mb-1.5 flex items-center justify-between gap-1">
                    <label for="rag-price" class="text-xs font-medium text-slate-700 dark:text-zinc-300">Price / 1M tok ($)</label>
                    <span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="'$' + Number(embeddingPrice || 0).toFixed(3)"></span>
                </div>
                <input id="rag-price" type="number" min="0" step="0.001" x-model.number="embeddingPrice" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                <input type="range" aria-label="Embedding price slider" min="0" max="0.2" step="0.002" x-model.number="embeddingPrice" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
            </div>
            <div>
                <div class="mb-1.5 flex items-center justify-between gap-1">
                    <label for="rag-tiny" class="text-xs font-medium text-slate-700 dark:text-zinc-300">Tiny-chunk threshold</label>
                    <span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="tinyThreshold"></span>
                </div>
                <input id="rag-tiny" type="number" min="1" x-model.number="tinyThreshold" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                <input type="range" aria-label="Tiny chunk threshold slider" min="1" :max="Math.max(20, Math.min(500, Math.floor((Number(chunkSize) || 100) * 0.8)))" step="1" x-model.number="tinyThreshold" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
            </div>
        </div>

        <div class="mt-5">
            <p class="mb-2 text-xs font-semibold text-slate-700 dark:text-zinc-300">Compare strategies</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="strategy in strategyOptions" :key="strategy.id">
                    <button type="button" @click="toggleStrategy(strategy.id)" :aria-pressed="selectedStrategies.includes(strategy.id)" :class="selectedStrategies.includes(strategy.id) ? 'border-indigo-600 bg-indigo-50 text-indigo-700 dark:border-indigo-400 dark:bg-indigo-950/50 dark:text-indigo-200' : 'border-slate-200 bg-white text-slate-600 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300'" class="rounded-lg border px-3 py-2 text-xs font-medium transition hover:border-indigo-300" x-text="strategy.label"></button>
                </template>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2" x-show="selectedStrategies.includes('regex') || selectedStrategies.includes('recursive')">
            <div x-show="selectedStrategies.includes('regex')">
                <label for="rag-regex" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Regex separator (JavaScript regular expression)</label>
                <input id="rag-regex" type="text" x-model="regexSeparator" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
            </div>
            <div x-show="selectedStrategies.includes('recursive')">
                <label for="rag-separators" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Recursive separators, ordered and comma-separated</label>
                <input id="rag-separators" type="text" x-model="recursiveSeparators" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Use <code>\\n\\n</code> for a blank-line separator and <code>\\n</code> for a newline.</p>
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-zinc-100">Chunk analysis</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Select a strategy to inspect its chunk boundaries, overlap and diagnostics.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="copyAll()" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Copy all chunks</button>
                <button type="button" @click="exportJSON()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">JSON</button>
                <button type="button" @click="exportJSONL()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">JSONL</button>
                <button type="button" @click="exportCSV()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">CSV</button>
                <button type="button" @click="exportTXT()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">TXT</button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" x-show="activeResult">
            <template x-for="item in [
                { label: 'Chunks', value: activeResult?.stats.count ?? 0 },
                { label: 'Min size', value: activeResult?.stats.min ?? 0 },
                { label: 'Max size', value: activeResult?.stats.max ?? 0 },
                { label: 'Average size', value: activeResult?.stats.avg ?? 0 },
                { label: 'Estimated tokens', value: (activeResult?.stats.tokens ?? 0).toLocaleString() },
                { label: 'Est. embedding cost', value: '$' + (activeResult?.stats.cost ?? 0).toFixed(6) }
            ]" :key="item.label">
                <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-xs text-slate-500 dark:text-zinc-400" x-text="item.label"></p>
                    <p class="mt-1 text-lg font-semibold tabular-nums text-slate-900 dark:text-zinc-100" x-text="item.value"></p>
                </div>
            </template>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" x-show="results.length > 0">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Strategy</th>
                        <th class="px-3 py-2.5 font-semibold">Chunks</th>
                        <th class="px-3 py-2.5 font-semibold">Avg. size</th>
                        <th class="px-3 py-2.5 font-semibold">Size variance</th>
                        <th class="px-3 py-2.5 font-semibold">Overlap chars</th>
                        <th class="px-3 py-2.5 font-semibold">Est. cost</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    <template x-for="result in results" :key="result.strategy">
                        <tr @click="selectStrategy(result.strategy)" :class="activeStrategy === result.strategy ? 'bg-indigo-50/70 dark:bg-indigo-950/30' : ''" class="cursor-pointer hover:bg-slate-50 dark:hover:bg-zinc-800/70">
                            <td class="px-3 py-2.5 font-medium text-slate-800 dark:text-zinc-100">
                                <span class="inline-flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full" :class="activeStrategy === result.strategy ? 'bg-indigo-600 dark:bg-indigo-400' : 'bg-slate-300 dark:bg-zinc-700'"></span>
                                    <span x-text="result.label"></span>
                                </span>
                            </td>
                            <td class="px-3 py-2.5 tabular-nums" x-text="result.stats.count"></td>
                            <td class="px-3 py-2.5 tabular-nums" x-text="result.stats.avg"></td>
                            <td class="px-3 py-2.5 tabular-nums" x-text="result.stats.variance"></td>
                            <td class="px-3 py-2.5 tabular-nums" x-text="result.stats.overlap.toLocaleString()"></td>
                            <td class="px-3 py-2.5 tabular-nums" x-text="'$' + result.stats.cost.toFixed(6)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>
    <section class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-zinc-700 dark:bg-zinc-950">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Chunk metadata</h3>
        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Optional attribution fields are included in exports. No source text or settings are sent to a server by this component.</p>
        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label for="rag-meta-source" class="mb-1 block text-xs font-medium text-slate-700 dark:text-zinc-300">Source ID / filename</label>
                <input id="rag-meta-source" type="text" x-model="metadataSource" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            </div>
            <div>
                <label for="rag-meta-page" class="mb-1 block text-xs font-medium text-slate-700 dark:text-zinc-300">Page</label>
                <input id="rag-meta-page" type="text" x-model="metadataPage" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            </div>
            <div>
                <label for="rag-meta-section" class="mb-1 block text-xs font-medium text-slate-700 dark:text-zinc-300">Section</label>
                <input id="rag-meta-section" type="text" x-model="metadataSection" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <button type="button" @click="showAdvanced = !showAdvanced" class="flex w-full items-center justify-between gap-3 px-4 py-4 text-left">
            <span>
                <span class="block text-sm font-semibold text-slate-900 dark:text-zinc-100">Advanced RAG workbench</span>
                <span class="mt-1 block text-xs text-slate-500 dark:text-zinc-400">Structure-aware splitting, parent-child chunks, retrieval simulation, context budgets and exportable framework configs.</span>
            </span>
            <span class="rounded-lg border border-slate-200 px-2 py-1 text-xs text-slate-600 dark:border-zinc-700 dark:text-zinc-300" x-text="showAdvanced ? 'Hide' : 'Show'"></span>
        </button>
        <div x-show="showAdvanced" x-cloak class="space-y-5 border-t border-slate-200 p-4 dark:border-zinc-700 sm:p-5">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                <div>
                    <label for="rag-code-language" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Code language hint</label>
                    <select id="rag-code-language" x-model="codeLanguage" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                        <option value="python">Python</option><option value="javascript">JavaScript / TypeScript</option>
                    </select>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="rag-table-rows" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Markdown table rows per chunk</label>
                        <span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="tableRowsPerChunk + ' rows'"></span>
                    </div>
                    <input id="rag-table-rows" type="number" min="1" max="100" x-model.number="tableRowsPerChunk" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                    <input type="range" aria-label="Markdown table rows per chunk slider" min="1" max="50" step="1" x-model.number="tableRowsPerChunk" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                </div>
                <div>
                    <label for="rag-custom-metadata" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-zinc-300">Additional metadata (JSON object)</label>
                    <textarea id="rag-custom-metadata" rows="3" x-model="customMetadataJson" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"></textarea>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400" x-show="!customMetadataJson || Object.keys(customMetadata).length === 0">Use a valid JSON object; invalid JSON is ignored in exports.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Parent-child chunking</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Create larger parent passages with smaller child passages for small-to-large retrieval experiments.</p>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <div class="mb-1 flex items-center justify-between"><label for="rag-parent-size" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Parent size</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="parentChunkSize"></span></div>
                            <input id="rag-parent-size" type="number" min="100" x-model.number="parentChunkSize" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Parent chunk size slider" min="100" max="5000" step="50" x-model.number="parentChunkSize" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between"><label for="rag-child-size" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Child size</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="childChunkSize"></span></div>
                            <input id="rag-child-size" type="number" min="50" x-model.number="childChunkSize" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Child chunk size slider" min="50" :max="Math.max(100, Number(parentChunkSize) || 1600)" step="25" x-model.number="childChunkSize" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2 text-xs"><span class="rounded-md bg-slate-100 px-2 py-1 text-slate-700 dark:bg-zinc-800 dark:text-zinc-200" x-text="parentChildResult.parents.length + ' parents'"></span><span class="rounded-md bg-slate-100 px-2 py-1 text-slate-700 dark:bg-zinc-800 dark:text-zinc-200" x-text="parentChildResult.children.length + ' children'"></span></div>
                    <div class="mt-3 max-h-64 space-y-2 overflow-auto">
                        <template x-for="parent in parentChildResult.parents.slice(0, 20)" :key="parent.id">
                            <div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><div class="flex items-center justify-between gap-2 text-xs"><strong x-text="parent.id"></strong><span x-text="parent.children.length + ' children · ' + parent.start + '–' + parent.end"></span></div><template x-for="child in parent.children" :key="child.id"><button type="button" @click="selectChunk(Math.max(0, (activeResult?.chunks || []).findIndex(c => c.start <= child.start && c.end >= child.end)))" class="mt-2 mr-1 rounded border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] text-indigo-800 dark:border-indigo-900 dark:bg-indigo-950/50 dark:text-indigo-200" x-text="child.id + ' · ' + child.estimatedTokens + ' tok'"></button></template></div>
                        </template>
                    </div>
                    <button type="button" @click="exportFile(JSON.stringify(parentChildResult, null, 2), 'rag-parent-child-chunks.json', 'application/json')" class="mt-3 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Export parent-child JSON</button>
                    <div x-show="retrievalQuery.trim()" class="mt-3 border-t border-slate-200 pt-3 dark:border-zinc-700">
                        <p class="mb-2 text-xs font-semibold text-slate-700 dark:text-zinc-300">Small-to-large retrieval: child match → parent context</p>
                        <template x-for="hit in parentChildRetrievalResults" :key="hit.id">
                            <div class="mb-2 rounded-lg border border-indigo-100 bg-indigo-50/60 p-3 dark:border-indigo-900 dark:bg-indigo-950/30"><div class="flex items-center justify-between gap-2 text-xs"><strong x-text="hit.id + ' → ' + hit.parentId"></strong><span x-text="hit.score + ' lexical score'"></span></div><p class="mt-1 text-xs text-slate-600 dark:text-zinc-300" x-text="hit.text.slice(0, 140)"></p><p class="mt-2 text-[11px] text-indigo-800 dark:text-indigo-200" x-text="'Parent context: ' + (hit.parent?.text || '').slice(0, 220)"></p></div>
                        </template>
                        <p x-show="parentChildRetrievalResults.length === 0" class="text-xs text-slate-500 dark:text-zinc-400">Enter a retrieval query to rank child chunks and inspect their parent context.</p>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Keyword retrieval simulator</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">A lightweight lexical baseline—not vector search or semantic retrieval.</p>
                    <div class="mt-3 flex gap-2"><label for="rag-retrieval-query" class="sr-only">Retrieval query</label><input id="rag-retrieval-query" type="text" x-model="retrievalQuery" placeholder="e.g. chunk overlap cost" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"><label for="rag-retrieval-topk" class="sr-only">Top K results</label><input id="rag-retrieval-topk" type="number" min="1" max="20" x-model.number="retrievalTopK" class="w-20 rounded-lg border border-slate-200 bg-white px-2 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"></div>
                    <div class="mt-2 flex items-center gap-3 text-xs text-slate-500 dark:text-zinc-400">
                        <span>Top-K limit (<strong class="text-slate-700 dark:text-zinc-200" x-text="retrievalTopK"></strong>):</span>
                        <input type="range" aria-label="Top K retrieval slider" min="1" max="20" step="1" x-model.number="retrievalTopK" class="h-1.5 flex-1 cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>
                    <div class="mt-3 space-y-2" x-show="retrievalQuery.trim()">
                        <template x-for="(hit, index) in retrievalResults" :key="hit.id"><button type="button" @click="selectChunk(hit.index)" class="block w-full rounded-lg border border-slate-200 p-3 text-left hover:border-indigo-300 dark:border-zinc-700"><span class="flex items-center justify-between gap-2 text-xs"><strong x-text="(index + 1) + '. ' + hit.id"></strong><span class="rounded bg-indigo-50 px-2 py-1 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-200" x-text="hit.score + ' score'"></span></span><span class="mt-1 block text-xs text-slate-600 dark:text-zinc-300" x-text="hit.matched.join(', ') || 'No matched terms'"></span><span class="mt-2 block text-xs text-slate-500 dark:text-zinc-400" x-text="hit.text.slice(0, 180) + (hit.text.length > 180 ? '…' : '')"></span></button></template>
                        <p x-show="retrievalResults.length === 0" class="rounded-lg bg-slate-50 p-3 text-xs text-slate-500 dark:bg-zinc-950 dark:text-zinc-400">No matching chunks. Try a different query.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Context-window budget</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Greedily fits chunks under an approximate token budget; this is not a production prompt packer.</p>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <div class="mb-1 flex items-center justify-between"><label for="rag-context-budget" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Context budget (tokens)</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="Number(contextBudget).toLocaleString()"></span></div>
                            <input id="rag-context-budget" type="number" min="1" x-model.number="contextBudget" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Context budget slider" min="256" max="32000" step="128" x-model.number="contextBudget" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between"><label for="rag-context-reserved" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Reserve for prompt/answer</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="Number(contextReservedTokens).toLocaleString()"></span></div>
                            <input id="rag-context-reserved" type="number" min="0" x-model.number="contextReservedTokens" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <input type="range" aria-label="Reserved tokens slider" min="0" :max="Math.max(0, Number(contextBudget) - 64)" step="32" x-model.number="contextReservedTokens" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                        </div>
                    </div>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-zinc-800"><div class="h-full rounded-full bg-indigo-600 transition-all" :style="'width:' + contextWindowResult.percent + '%' "></div></div>
                    <div class="mt-2 grid grid-cols-3 gap-2 text-xs"><div><span class="block text-slate-500 dark:text-zinc-400">Available</span><strong x-text="contextWindowResult.available.toLocaleString()"></strong></div><div><span class="block text-slate-500 dark:text-zinc-400">Selected</span><strong x-text="contextWindowResult.used.toLocaleString()"></strong></div><div><span class="block text-slate-500 dark:text-zinc-400">Remaining</span><strong x-text="contextWindowResult.remaining.toLocaleString()"></strong></div></div>
                    <button type="button" @click="exportFile(JSON.stringify(contextWindowResult.selected.map(c => ({id:c.id, text:c.text, start:c.start, end:c.end, estimatedTokens:c.estimatedTokens})), null, 2), 'rag-context-budget-selection.json', 'application/json')" class="mt-3 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 dark:border-zinc-700 dark:text-zinc-200">Export selected context</button>
                </div>

                <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Chunk-size distribution</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Histogram buckets use the active strategy's configured measurement unit.</p>
                    <div class="mt-4 space-y-3"><template x-for="bucket in chunkHistogram" :key="bucket.label"><div class="grid grid-cols-[4.5rem_1fr_2rem] items-center gap-2 text-xs"><span class="text-slate-500 dark:text-zinc-400" x-text="bucket.label"></span><div class="h-3 overflow-hidden rounded bg-slate-100 dark:bg-zinc-800"><div class="h-full rounded bg-indigo-500 transition-all" :style="'width:' + bucket.width + '%' "></div></div><strong class="text-right tabular-nums" x-text="bucket.count"></strong></div></template></div>
                    <div class="mt-4 grid grid-cols-2 gap-2 text-xs"><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-slate-500 dark:text-zinc-400">Tiny chunks</span><strong x-text="diagnosticsSummary.tiny"></strong></div><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-slate-500 dark:text-zinc-400">Oversized</span><strong x-text="diagnosticsSummary.oversized"></strong></div><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-slate-500 dark:text-zinc-400">Boundary warnings</span><strong x-text="diagnosticsSummary.boundary"></strong></div><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-slate-500 dark:text-zinc-400">Possible duplicates</span><strong x-text="diagnosticsSummary.duplicates"></strong></div></div>
                    <div class="mt-3 rounded-lg border border-slate-200 p-3 text-xs dark:border-zinc-700"><div class="flex items-center justify-between"><span class="text-slate-500 dark:text-zinc-400">Context-preservation heuristic</span><strong x-text="contextPreservationScore + '/100'"></strong></div><p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">A transparent boundary-warning heuristic, not a validated retrieval-quality score.</p></div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Embedding index storage estimate</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Approximate raw vector + metadata payload only. Actual database/index overhead varies by vector store, index type, quantization and metadata schema.</p>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <div class="mb-1 flex items-center justify-between"><label for="rag-embedding-dimensions" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Vector dimensions</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="embeddingDimensions"></span></div>
                        <input id="rag-embedding-dimensions" type="number" min="1" x-model.number="embeddingDimensions" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                        <input type="range" aria-label="Vector dimensions slider" min="128" max="4096" step="64" x-model.number="embeddingDimensions" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>
                    <div>
                        <label for="rag-bytes-dimension" class="mb-1 block text-xs font-medium text-slate-700 dark:text-zinc-300">Bytes per dimension</label>
                        <select id="rag-bytes-dimension" x-model.number="bytesPerDimension" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"><option value="4">4 — float32</option><option value="2">2 — float16</option><option value="1">1 — int8</option></select>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center justify-between"><label for="rag-meta-bytes" class="block text-xs font-medium text-slate-700 dark:text-zinc-300">Metadata bytes / chunk</label><span class="text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400" x-text="metadataBytesPerChunk + ' B'"></span></div>
                        <input id="rag-meta-bytes" type="number" min="0" x-model.number="metadataBytesPerChunk" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                        <input type="range" aria-label="Metadata bytes per chunk slider" min="0" max="4096" step="32" x-model.number="metadataBytesPerChunk" class="mt-2 h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-indigo-600 dark:bg-zinc-800 dark:accent-indigo-400">
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4"><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-xs text-slate-500 dark:text-zinc-400">Vectors</span><strong class="text-sm" x-text="indexEstimate.chunks.toLocaleString()"></strong></div><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-xs text-slate-500 dark:text-zinc-400">Vector payload</span><strong class="text-sm" x-text="(indexEstimate.vectorsBytes / 1048576).toFixed(2) + ' MiB'"></strong></div><div class="rounded-lg bg-slate-50 p-3 dark:bg-zinc-950"><span class="block text-xs text-slate-500 dark:text-zinc-400">Metadata payload</span><strong class="text-sm" x-text="(indexEstimate.metadataBytes / 1048576).toFixed(2) + ' MiB'"></strong></div><div class="rounded-lg bg-indigo-50 p-3 dark:bg-indigo-950/40"><span class="block text-xs text-indigo-700 dark:text-indigo-300">Estimated raw total</span><strong class="text-sm text-indigo-800 dark:text-indigo-200" x-text="indexEstimate.totalMiB.toFixed(2) + ' MiB'"></strong></div></div>
            </div>

            <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Framework configuration generator</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Generates a starting configuration based on common APIs. Review and test it against the installed framework version before production use.</p>
                <div class="mt-3 flex flex-wrap items-center gap-2"><label for="rag-framework" class="sr-only">Target framework</label><select id="rag-framework" x-model="frameworkTarget" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"><option value="langchain">LangChain (Python)</option><option value="llamaindex">LlamaIndex (Python)</option></select><button type="button" @click="exportFrameworkConfig()" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Download config</button><button type="button" @click="exportPythonExample()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 dark:border-zinc-700 dark:text-zinc-200">Download Python example</button><button type="button" @click="copyText(frameworkConfig)" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 dark:border-zinc-700 dark:text-zinc-200">Copy code</button></div>
                <pre class="mt-3 overflow-auto rounded-lg bg-slate-950 p-3 text-xs leading-5 text-slate-100"><code x-text="frameworkConfig"></code></pre>
            </div>

            <div class="rounded-xl border border-slate-200 p-4 dark:border-zinc-700">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Experiment history</h3><p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Settings and summary metrics are saved in this browser. Source text is not stored in history.</p></div><div class="flex flex-wrap gap-2"><label for="rag-experiment-name" class="sr-only">Experiment name</label><input id="rag-experiment-name" type="text" x-model="experimentName" class="min-w-0 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100" placeholder="Experiment name"><button type="button" @click="saveExperiment()" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white">Save experiment</button><button type="button" @click="saveSettings()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium dark:border-zinc-700">Export settings</button><label class="cursor-pointer rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium dark:border-zinc-700">Import settings<input type="file" accept="application/json,.json" @change="loadSettingsFile($event)" class="sr-only"></label><button type="button" @click="exportShareSettings()" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium dark:border-zinc-700">Copy share settings</button></div></div>
                <div class="mt-3 space-y-2" x-show="experimentHistory.length"><template x-for="item in experimentHistory" :key="item.id"><div class="flex flex-col gap-2 rounded-lg border border-slate-200 p-3 dark:border-zinc-700 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-semibold text-slate-800 dark:text-zinc-100" x-text="item.name"></p><p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400" x-text="new Date(item.createdAt).toLocaleString() + ' · ' + item.sourceLength + ' source characters · ' + item.summary.length + ' strategies' "></p></div><button type="button" @click="restoreExperiment(item)" class="self-start rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium dark:border-zinc-700">Restore settings</button></div></template><button type="button" @click="clearExperimentHistory()" class="mt-2 text-xs font-medium text-rose-600 hover:underline dark:text-rose-400">Clear local history</button></div>
                <p x-show="!experimentHistory.length" class="mt-3 rounded-lg border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500 dark:border-zinc-700 dark:text-zinc-400">No saved experiments in this browser yet.</p>
            </div>
        </div>
    </section>

</div>