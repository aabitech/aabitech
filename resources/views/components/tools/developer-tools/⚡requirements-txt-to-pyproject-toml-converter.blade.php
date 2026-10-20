<?php

use Livewire\Component;

new class extends Component
{
    // Browser-only tool. PEP 508 parsing and PEP 621 TOML generation happen client-side.
};
?>

<div
    x-data="requirementsTxtToPyprojectTomlConverter"
    class="relative space-y-6 rounded-2xl border border-slate-200/80 bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 shadow-sm dark:border-zinc-800/90 dark:from-zinc-950 dark:via-zinc-900/90 dark:to-zinc-950"
>
    {{-- Top Workspace Header & Example Presets Bar --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-xs backdrop-blur-md sm:p-5 dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="pointer-events-none absolute -top-24 -right-24 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/15"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-emerald-500/10 blur-3xl dark:bg-emerald-500/10"></div>

        <div class="relative flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="flex items-start gap-3.5">
                <div>
                        <span class="rounded-full border border-indigo-200/80 bg-indigo-50/80 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-indigo-700 dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300">
                            <span x-text="dependencyCount"></span> dependencies
                        </span>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">
                        Convert legacy <code class="font-mono text-slate-700 dark:text-zinc-300">requirements.txt</code> files into validated, syntax-highlighted <code class="font-mono text-slate-700 dark:text-zinc-300">pyproject.toml</code> configurations locally in your browser.
                    </p>
                </div>
            </div>

            {{-- One-Click Example Code Loader --}}
            <div class="flex flex-col gap-1.5">
                <span class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase dark:text-zinc-500">
                    Load example stack
                </span>
                <div class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200/80 bg-slate-100/80 p-1 dark:border-zinc-800 dark:bg-zinc-950/90">
                    <template x-for="example in exampleOptions" :key="example.id">
                        <button
                            type="button"
                            @click="loadExample(example.id)"
                            :aria-pressed="selectedExample === example.id"
                            :title="example.description"
                            :class="selectedExample === example.id
                                ? 'bg-indigo-600 text-white shadow-xs dark:bg-indigo-500 dark:text-white'
                                : 'text-slate-600 hover:bg-white/90 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800/80 dark:hover:text-zinc-100'"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition-all"
                        >
                            <span x-text="example.label"></span>
                            <span
                                class="rounded px-1.5 py-0.2 text-[10px] font-medium"
                                :class="selectedExample === example.id
                                    ? 'bg-white/20 text-white'
                                    : 'bg-slate-200/80 text-slate-600 dark:bg-zinc-800 dark:text-zinc-400'"
                                x-text="example.badge"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- Main 12-Column Split Studio --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">

        {{-- Left Column (6 cols on XL): Requirements Input, Normalization & Project Metadata --}}
        <div class="space-y-6 xl:col-span-6">

            {{-- Section 1: Requirements Input Card --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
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
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">
                                Requirements input
                            </h2>
                            <p class="text-[11px] text-slate-500 dark:text-zinc-400">
                                Paste your <code class="font-mono">requirements.txt</code>, load a preset, or drop a local file.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="showDevInput = !showDevInput"
                            :class="showDevInput || devInput.trim()
                                ? 'border-violet-300 bg-violet-50 text-violet-700 dark:border-violet-800 dark:bg-violet-950/60 dark:text-violet-300'
                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'"
                            class="cursor-pointer rounded-lg border px-2.5 py-1.5 text-xs font-semibold transition"
                        >
                            + Dev requirements
                        </button>

                        <button
                            type="button"
                            @click="formatInput()"
                            :disabled="!input.trim()"
                            class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-300 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                            title="Clean comments, join continuations, and apply active normalization rules to input"
                        >
                            Clean input
                        </button>

                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-300 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                            <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            Choose file
                            <input
                                type="file"
                                accept=".txt,text/plain"
                                class="sr-only"
                                @change="onFileChange($event)"
                            >
                        </label>
                    </div>
                </div>

                <div class="p-4 sm:p-5">
                    <div
                        class="rounded-xl border-2 border-dashed p-3.5 transition-all"
                        :class="isDragging
                            ? 'border-indigo-500 bg-indigo-50/70 ring-4 ring-indigo-500/10 dark:border-indigo-400 dark:bg-indigo-950/30'
                            : 'border-slate-200/90 bg-slate-950/[0.015] focus-within:border-indigo-500 focus-within:bg-white dark:border-zinc-800 dark:bg-zinc-950/90'"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="onDrop($event)"
                    >
                        <div class="mb-2 flex items-center justify-between border-b border-slate-200/60 pb-2 text-[11px] font-mono text-slate-400 dark:border-zinc-800 dark:text-zinc-500">
                            <span class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                                <span x-text="fileName || 'requirements.txt'"></span>
                            </span>
                            <div class="flex items-center gap-2">
                                <span x-text="(input ? input.split('\n').length : 0) + ' lines'"></span>
                                <button
                                    type="button"
                                    x-show="input"
                                    @click="clearInput()"
                                    class="cursor-pointer font-sans text-[11px] font-semibold text-rose-600 hover:underline dark:text-rose-400"
                                >
                                    Clear
                                </button>
                            </div>
                        </div>

                        <textarea
                            x-model="input"
                            @input.debounce.250ms="convert()"
                            rows="11"
                            spellcheck="false"
                            autocapitalize="off"
                            autocomplete="off"
                            aria-label="requirements.txt content"
                            placeholder="requests>=2.31&#10;fastapi[standard]>=0.115.0,<1.0.0&#10;python-dateutil~=2.9&#10;urllib3!=2.0.0 ; python_version >= '3.10'"
                            class="w-full resize-y border-0 bg-transparent p-0 font-mono text-xs leading-6 text-slate-800 outline-none focus:ring-0 sm:text-[13px] dark:text-zinc-100"
                        ></textarea>

                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/60 pt-2.5 text-[11px] text-slate-500 dark:border-zinc-800 dark:text-zinc-400">
                            <p>
                                Drop a <code class="font-mono">.txt</code> file here. Processed locally in your browser (max 2 MB).
                            </p>
                            <template x-if="fileName">
                                <p class="rounded-md bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    Selected file: <span x-text="fileName"></span>
                                </p>
                            </template>
                        </div>
                    </div>

                    {{-- Optional Secondary Dev Requirements Input --}}
                    <div x-show="showDevInput" x-cloak class="mt-3.5 rounded-xl border border-violet-200/80 bg-violet-50/30 p-3.5 dark:border-violet-900/50 dark:bg-violet-950/20">
                        <div class="mb-2 flex items-center justify-between">
                            <label for="req-dev-input" class="text-xs font-bold text-violet-900 dark:text-violet-200">
                                Secondary dev / test requirements (<code class="font-mono">requirements-dev.txt</code>)
                            </label>
                            <span class="rounded bg-violet-100 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-violet-800 dark:bg-violet-950 dark:text-violet-300">
                                Routed to dev group
                            </span>
                        </div>
                        <textarea
                            id="req-dev-input"
                            x-model="devInput"
                            @input.debounce.250ms="convert()"
                            rows="4"
                            spellcheck="false"
                            placeholder="pytest>=8.3.0&#10;ruff>=0.6.0&#10;mypy>=1.11.0"
                            class="w-full resize-y rounded-lg border border-violet-200 bg-white p-2.5 font-mono text-xs leading-5 text-slate-800 outline-none focus:border-violet-500 dark:border-violet-900/60 dark:bg-zinc-950 dark:text-zinc-100"
                        ></textarea>
                    </div>

                    {{-- Dependency Transformation & Normalization Deck --}}
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                        <div class="mb-2.5 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 dark:text-zinc-200">Dependency normalization &amp; grouping rules</span>
                            <span class="text-[11px] text-slate-500 dark:text-zinc-400">Updates TOML in real time</span>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">
                                    Version pin strategy
                                </label>
                                <select
                                    x-model="versionStrategy"
                                    @change="convert()"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                                >
                                    <option value="preserve">Preserve exact specifiers</option>
                                    <option value="compatible">Convert == to ~= (compatible)</option>
                                    <option value="minimum">Convert == to &gt;= (lower bound)</option>
                                    <option value="unpin">Unpin versions (keep extras)</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">
                                    Duplicate packages
                                </label>
                                <select
                                    x-model="deduplicateMode"
                                    @change="convert()"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                                >
                                    <option value="keep">Keep all &amp; flag warning</option>
                                    <option value="first">Keep first occurrence only</option>
                                    <option value="last">Keep latest occurrence only</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">
                                    Dev group target section
                                </label>
                                <select
                                    x-model="devGroupFormat"
                                    @change="convert()"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                                >
                                    <option value="optional">[project.optional-dependencies]</option>
                                    <option value="pep735">[dependency-groups] (PEP 735)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-indigo-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                                <input type="checkbox" x-model="sortDependencies" @change="convert()" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Sort A&ndash;Z</span>
                            </label>

                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-indigo-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                                <input type="checkbox" x-model="normalizeNames" @change="convert()" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Normalize names (PEP 503)</span>
                            </label>

                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-indigo-300 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                                <input type="checkbox" x-model="autoSplitDev" @change="convert()" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Auto-split dev / test / lint packages</span>
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 2: PEP 621 Project Configuration Card --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3.5 sm:px-5 dark:border-zinc-800/80 dark:bg-zinc-950/60">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/80 dark:text-emerald-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">
                                Project configuration
                            </h2>
                            <p class="text-[11px] text-slate-500 dark:text-zinc-400">
                                Populates the PEP 621 <code class="font-mono">[project]</code> and <code class="font-mono">[build-system]</code> tables.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="showAdvancedConfig = !showAdvancedConfig"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        x-text="showAdvancedConfig ? 'Hide extended metadata' : 'Extended PEP 621 fields'"
                    ></button>
                </div>

                <div class="p-4 sm:p-5">
                    <div class="grid gap-3.5 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Project name
                            </span>
                            <input
                                x-model="projectName"
                                @input.debounce.250ms="convert()"
                                type="text"
                                maxlength="200"
                                autocomplete="off"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                placeholder="my-project"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Version (PEP 440)
                            </span>
                            <input
                                x-model="projectVersion"
                                @input.debounce.250ms="convert()"
                                type="text"
                                maxlength="100"
                                autocomplete="off"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                placeholder="0.1.0"
                            >
                        </label>

                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Project description <span class="font-normal text-slate-400">(optional)</span>
                            </span>
                            <input
                                x-model="description"
                                @input.debounce.250ms="convert()"
                                type="text"
                                maxlength="500"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                placeholder="A short description of your Python project"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Python version requirement
                            </span>
                            <div class="flex gap-1.5">
                                <input
                                    x-model="pythonVersion"
                                    @input.debounce.250ms="convert()"
                                    type="text"
                                    maxlength="100"
                                    class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                    placeholder=">=3.10"
                                >
                                <select
                                    aria-label="Quick Python version preset"
                                    @change="if ($event.target.value) { pythonVersion = $event.target.value; convert(); $event.target.value = ''; }"
                                    class="w-24 rounded-lg border border-slate-200 bg-slate-50 px-2 py-2 text-xs font-medium text-slate-600 outline-none hover:bg-slate-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300"
                                >
                                    <option value="">Presets</option>
                                    <option value=">=3.9">&gt;=3.9</option>
                                    <option value=">=3.10">&gt;=3.10</option>
                                    <option value=">=3.11">&gt;=3.11</option>
                                    <option value=">=3.12">&gt;=3.12</option>
                                    <option value=">=3.10,<4">&gt;=3.10,&lt;4</option>
                                </select>
                            </div>
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Build backend
                            </span>
                            <select
                                x-model="backend"
                                @change="convert()"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                            >
                                <option value="setuptools">Setuptools</option>
                                <option value="hatchling">Hatchling</option>
                                <option value="flit">Flit</option>
                                <option value="poetry">Poetry Core</option>
                                <option value="pdm">PDM Backend</option>
                                <option value="maturin">Maturin (Rust / PyO3)</option>
                                <option value="uv">uv_build (Astral uv)</option>
                            </select>
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Author name <span class="font-normal text-slate-400">(optional)</span>
                            </span>
                            <input
                                x-model="authorName"
                                @input.debounce.250ms="convert()"
                                type="text"
                                maxlength="200"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                placeholder="Your name"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">
                                Author email <span class="font-normal text-slate-400">(optional)</span>
                            </span>
                            <input
                                x-model="authorEmail"
                                @input.debounce.250ms="convert()"
                                type="email"
                                maxlength="254"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-indigo-950"
                                placeholder="you@example.com"
                            >
                        </label>
                    </div>

                    {{-- Extended PEP 621 Metadata Drawer --}}
                    <div x-show="showAdvancedConfig" x-cloak class="mt-4 space-y-4 border-t border-slate-200/80 pt-4 dark:border-zinc-800">
                        <div class="grid gap-3.5 sm:grid-cols-3">
                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">License (SPDX)</span>
                                <select
                                    x-model="license"
                                    @change="convert()"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                                    <option value="">None</option>
                                    <option value="MIT">MIT</option>
                                    <option value="Apache-2.0">Apache-2.0</option>
                                    <option value="BSD-3-Clause">BSD-3-Clause</option>
                                    <option value="GPL-3.0-only">GPL-3.0-only</option>
                                    <option value="MPL-2.0">MPL-2.0</option>
                                    <option value="Proprietary">Proprietary</option>
                                </select>
                            </label>

                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">README file</span>
                                <select
                                    x-model="readme"
                                    @change="convert()"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                                    <option value="">None</option>
                                    <option value="README.md">README.md</option>
                                    <option value="README.rst">README.rst</option>
                                </select>
                            </label>

                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Keywords (comma-separated)</span>
                                <input
                                    type="text"
                                    x-model="keywords"
                                    @input.debounce.250ms="convert()"
                                    placeholder="api, async, cli"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                            </label>
                        </div>

                        <div class="grid gap-3.5 sm:grid-cols-2">
                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Homepage URL <span class="font-normal text-slate-400">([project.urls])</span></span>
                                <input
                                    type="url"
                                    x-model="homepageUrl"
                                    @input.debounce.250ms="convert()"
                                    placeholder="https://example.com"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                            </label>

                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">Repository URL <span class="font-normal text-slate-400">([project.urls])</span></span>
                                <input
                                    type="url"
                                    x-model="repositoryUrl"
                                    @input.debounce.250ms="convert()"
                                    placeholder="https://github.com/org/repo"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                            </label>

                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">CLI script command <span class="font-normal text-slate-400">([project.scripts])</span></span>
                                <input
                                    type="text"
                                    x-model="cliScriptName"
                                    @input.debounce.250ms="convert()"
                                    placeholder="my-cli"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                            </label>

                            <label class="block">
                                <span class="mb-1 block text-xs font-semibold text-slate-700 dark:text-zinc-300">CLI entry point <span class="font-normal text-slate-400">(module:function)</span></span>
                                <input
                                    type="text"
                                    x-model="cliEntryPoint"
                                    @input.debounce.250ms="convert()"
                                    placeholder="my_package.cli:main"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                                >
                            </label>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-300">
                                <input type="checkbox" x-model="includeRuffConfig" @change="convert()" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Include <code class="font-mono">[tool.ruff]</code> starter</span>
                            </label>

                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-300">
                                <input type="checkbox" x-model="includePytestConfig" @change="convert()" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Include <code class="font-mono">[tool.pytest.ini_options]</code> starter</span>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Right Column (6 cols on XL): Syntax-Highlighted TOML Output, Warnings & Dependency Inspector --}}
        <div class="space-y-6 xl:col-span-6">
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-3.5 sm:px-5 dark:border-zinc-800/80 dark:bg-zinc-950/60">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">
                                pyproject.toml output
                            </h2>
                            <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950/80 dark:text-indigo-300">
                                <span x-text="dependencyCount"></span> recognized dependencies
                            </span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500 dark:text-zinc-400">
                            Validated with <code class="font-mono">smol-toml</code> parser before rendering.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        {{-- View Switcher: Highlighted vs Raw vs Dependency Table --}}
                        <div class="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 dark:border-zinc-700 dark:bg-zinc-900">
                            <button
                                type="button"
                                @click="outputViewMode = 'highlighted'"
                                :class="outputViewMode === 'highlighted' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-zinc-100'"
                                class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition"
                            >
                                Highlighted
                            </button>
                            <button
                                type="button"
                                @click="outputViewMode = 'raw'"
                                :class="outputViewMode === 'raw' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-zinc-100'"
                                class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition"
                            >
                                Raw TOML
                            </button>
                            <button
                                type="button"
                                @click="outputViewMode = 'dependencies'"
                                :class="outputViewMode === 'dependencies' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-zinc-100'"
                                class="cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-semibold transition"
                            >
                                Inspector (<span x-text="packageStats.total"></span>)
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="copyOutput()"
                            :disabled="!output"
                            class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-300 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            Copy TOML
                        </button>

                        <button
                            type="button"
                            @click="downloadOutput()"
                            :disabled="!output"
                            class="cursor-pointer rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:from-indigo-700 hover:to-violet-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Download pyproject.toml
                        </button>
                    </div>
                </div>

                <div class="p-4 sm:p-5">
                    {{-- Telemetry Summary Strip --}}
                    <div class="mb-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                        <div class="rounded-xl border border-slate-200/80 border-t-2 border-t-indigo-500 bg-slate-50/60 p-2.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                            <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Core / Optional</span>
                            <strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="packageStats.core + ' / ' + packageStats.optional"></strong>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 border-t-2 border-t-amber-500 bg-slate-50/60 p-2.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                            <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Pinned (==) / Ranges</span>
                            <strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="packageStats.pinnedExact + ' / ' + packageStats.rangeConstrained"></strong>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 border-t-2 border-t-violet-500 bg-slate-50/60 p-2.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                            <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Extras / Markers</span>
                            <strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="packageStats.withExtras + ' / ' + packageStats.withMarkers"></strong>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 border-t-2 border-t-emerald-500 bg-slate-50/60 p-2.5 dark:border-zinc-800 dark:bg-zinc-950/60">
                            <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Warnings / Errors</span>
                            <strong class="font-mono text-sm font-bold" :class="errorCount > 0 ? 'text-rose-600 dark:text-rose-400' : warningCount > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400'" x-text="warningCount + ' / ' + errorCount"></strong>
                        </div>
                    </div>

                    {{-- Alerts & Status Banners --}}
                    <template x-if="error">
                        <div
                            role="alert"
                            class="mb-3.5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                            x-text="error"
                        ></div>
                    </template>

                    <template x-if="success">
                        <div
                            role="status"
                            class="mb-3.5 rounded-xl border border-emerald-200/80 bg-emerald-50/80 px-3.5 py-2 text-xs font-medium text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300"
                            x-text="success"
                        ></div>
                    </template>

                    {{-- Conversion Warnings & Errors List --}}
                    <template x-if="warnings.length">
                        <div class="mb-4 rounded-xl border border-amber-200/80 bg-amber-50/40 p-3.5 dark:border-amber-900/50 dark:bg-amber-950/20">
                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-700 dark:text-zinc-300">
                                <span class="font-semibold">Diagnostics &amp; migration notes</span>
                                <div class="flex gap-3 font-mono text-[11px]">
                                    <span class="text-rose-700 dark:text-rose-300">
                                        <strong x-text="errorCount"></strong> errors
                                    </span>
                                    <span class="text-amber-800 dark:text-amber-300">
                                        <strong x-text="warningCount"></strong> warnings
                                    </span>
                                </div>
                            </div>

                            <ul class="max-h-40 space-y-1.5 overflow-auto pr-1" aria-label="Conversion warnings">
                                <template x-for="(item, index) in warnings" :key="`${item.line}-${index}`">
                                    <li
                                        class="rounded-lg border px-3 py-2 text-xs"
                                        :class="item.level === 'error'
                                            ? 'border-red-200 bg-red-50 text-red-800 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-200'
                                            : 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-200'"
                                    >
                                        <strong class="font-mono" x-text="`Line ${item.line}: `"></strong>
                                        <span x-text="item.message"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>

                    {{-- View 1: Syntax-Highlighted Code Window --}}
                    <div x-show="outputViewMode === 'highlighted'" class="overflow-hidden rounded-xl border border-slate-200/90 bg-slate-50/70 dark:border-zinc-800 dark:bg-zinc-950">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 bg-slate-100/90 px-3.5 py-2 text-[11px] dark:border-zinc-800 dark:bg-zinc-900">
                            <span class="flex items-center gap-1.5 font-mono font-semibold text-slate-700 dark:text-zinc-300">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                <span class="ml-1.5">pyproject.toml</span>
                            </span>
                            <div class="flex flex-wrap items-center gap-2.5 text-[10px]">
                                <span class="inline-flex items-center gap-1 text-indigo-600 dark:text-indigo-400"><span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>Section</span>
                                <span class="inline-flex items-center gap-1 text-sky-700 dark:text-sky-300"><span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>Key</span>
                                <span class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-300"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Package/String</span>
                                <span class="inline-flex items-center gap-1 text-violet-600 dark:text-violet-300"><span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>Extras</span>
                                <span class="inline-flex items-center gap-1 text-amber-700 dark:text-amber-300"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Version</span>
                            </div>
                        </div>

                        <div class="max-h-[460px] overflow-auto p-3 font-mono text-xs leading-6">
                            <template x-for="line in highlightedOutputLines" :key="line.number">
                                <div class="group flex items-baseline rounded px-1.5 hover:bg-slate-200/50 dark:hover:bg-zinc-900/80">
                                    <span class="mr-3 w-7 shrink-0 select-none text-right text-[11px] tabular-nums text-slate-400 dark:text-zinc-600" x-text="line.number"></span>
                                    <span class="min-w-0 flex-1 whitespace-pre-wrap break-all text-slate-800 dark:text-zinc-200" x-html="line.html"></span>
                                </div>
                            </template>
                            <p x-show="!output" class="p-6 text-center font-sans text-xs text-slate-500 dark:text-zinc-400">
                                Your generated <code class="font-mono">pyproject.toml</code> will appear here.
                            </p>
                        </div>
                    </div>

                    {{-- View 2: Raw Readonly Textarea (preserved for direct selection & test compatibility) --}}
                    <div x-show="outputViewMode === 'raw'">
                        <textarea
                            x-model="output"
                            readonly
                            rows="18"
                            spellcheck="false"
                            aria-label="Generated pyproject.toml"
                            class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 p-3.5 font-mono text-xs leading-6 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100"
                            placeholder="Your generated pyproject.toml will appear here."
                        ></textarea>
                    </div>

                    {{-- View 3: Interactive Dependency Breakdown Inspector --}}
                    <div x-show="outputViewMode === 'dependencies'" x-cloak class="space-y-3">
                        <div class="flex items-center gap-2">
                            <input
                                type="text"
                                x-model="dependencyFilter"
                                placeholder="Filter parsed packages by name, constraint, or group..."
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs outline-none focus:border-indigo-500 focus:bg-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100"
                            >
                        </div>

                        <div class="max-h-[420px] overflow-auto rounded-xl border border-slate-200/90 dark:border-zinc-800">
                            <table class="min-w-full text-left text-xs">
                                <thead class="border-b border-slate-200 bg-slate-50 text-[11px] uppercase text-slate-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-3 py-2.5 font-semibold">Line</th>
                                        <th class="px-3 py-2.5 font-semibold">Package</th>
                                        <th class="px-3 py-2.5 font-semibold">Extras</th>
                                        <th class="px-3 py-2.5 font-semibold">Constraint</th>
                                        <th class="px-3 py-2.5 font-semibold">Group</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-mono dark:divide-zinc-800/80">
                                    <template x-for="pkg in parsedPackages" :key="pkg.line + '-' + pkg.name">
                                        <tr class="hover:bg-slate-50/80 dark:hover:bg-zinc-800/50">
                                            <td class="px-3 py-2 text-[11px] text-slate-400" x-text="'L' + pkg.line"></td>
                                            <td class="px-3 py-2 font-semibold text-emerald-700 dark:text-emerald-300" x-text="pkg.name"></td>
                                            <td class="px-3 py-2 text-violet-600 dark:text-violet-300" x-text="pkg.extras || '—'"></td>
                                            <td class="px-3 py-2 text-amber-700 dark:text-amber-300">
                                                <span x-text="pkg.versionSpec || 'any'"></span>
                                                <span x-show="pkg.marker" class="ml-1 block text-[10px] italic text-sky-600 dark:text-sky-400" x-text="'; ' + pkg.marker"></span>
                                            </td>
                                            <td class="px-3 py-2 font-sans">
                                                <span
                                                    class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase"
                                                    :class="pkg.group === 'core'
                                                        ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'
                                                        : 'bg-violet-50 text-violet-700 dark:bg-violet-950 dark:text-violet-300'"
                                                    x-text="pkg.group"
                                                ></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            <p x-show="parsedPackages.length === 0" class="p-6 text-center text-xs text-slate-500 dark:text-zinc-400">
                                No matching dependencies found.
                            </p>
                        </div>
                    </div>

                    {{-- Package Manager Install Command Bar --}}
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-950/60">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Install with modern Python tooling</span>
                            <div class="flex gap-1">
                                <template x-for="tool in ['uv', 'pip', 'poetry', 'pdm']" :key="tool">
                                    <button
                                        type="button"
                                        @click="activeInstallTool = tool"
                                        :class="activeInstallTool === tool ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 hover:bg-slate-100 dark:bg-zinc-800 dark:text-zinc-300'"
                                        class="cursor-pointer rounded px-2 py-0.5 font-mono text-[11px] font-semibold transition"
                                        x-text="tool"
                                    ></button>
                                </template>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2 rounded-lg border border-slate-800 bg-slate-950 px-3 py-2 font-mono text-xs text-emerald-300">
                            <code x-text="'$ ' + installSnippet"></code>
                            <button
                                type="button"
                                @click="copyText(installSnippet, 'Copied install command.')"
                                class="cursor-pointer rounded bg-slate-800 px-2 py-0.5 font-sans text-[11px] font-semibold text-slate-200 hover:bg-slate-700"
                            >
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="mt-3.5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] leading-5 text-slate-500 dark:text-zinc-400">
                            Review warnings and confirm the generated configuration before using it in a release.
                            The converter checks TOML syntax, but it does not install packages or run Python's packaging validator.
                        </p>
                        <button
                            type="button"
                            @click="reset()"
                            class="shrink-0 cursor-pointer self-end rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            Reset converter
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>