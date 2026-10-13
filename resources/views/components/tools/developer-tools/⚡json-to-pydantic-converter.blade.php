
<?php

use Livewire\Component;

new class extends Component
{
    //
};

?>

<div
    x-data="aabiJsonToPydanticConverter()"
    x-init="init()"
    class="w-full space-y-4 text-slate-900 dark:text-slate-100"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Runs in your browser
            </span>

            <span class="text-xs text-slate-500 dark:text-slate-400">
                Maximum JSON file size: 5 MB
            </span>
        </div>

        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                @click="loadSample()"
                class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-slate-800"
            >
                Load sample
            </button>

            <button
                type="button"
                @click="clear()"
                class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-slate-800"
            >
                Clear
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <!-- JSON input -->
        <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3 dark:border-slate-700">
                <div>
                    <h2 class="text-sm font-semibold">JSON input</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Paste JSON or upload a file
                    </p>
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 16v3a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-3"/>
                    </svg>
                    Upload JSON
                    <input
                        type="file"
                        accept=".json,application/json,text/json"
                        class="sr-only"
                        aria-label="Upload JSON file"
                        @change="readFile($event.target.files[0]); $event.target.value = ''"
                    >
                </label>
            </div>

            
            <div class="relative min-h-[360px]">
                <!-- Syntax-highlighted display layer -->
                <pre
                    x-ref="jsonHighlight"
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 m-0 overflow-hidden bg-slate-950 p-4 font-mono text-[13px] leading-6 text-slate-200 whitespace-pre"
                ><code x-html="highlightJson(input || jsonPlaceholder)"></code></pre>

                <!-- Editable layer -->
                <textarea
                    x-model="input"
                    @input.debounce.250ms="convert()"
                    @scroll="syncInputScroll($event)"
                    spellcheck="false"
                    autocapitalize="off"
                    autocomplete="off"
                    autocorrect="off"
                    aria-label="JSON input"
                    :placeholder="jsonPlaceholder"
                    class="relative block min-h-[560px] w-full resize-y overflow-auto border-0 bg-transparent p-4 font-mono text-[13px] leading-6 text-transparent caret-white selection:bg-indigo-500/40 outline-none ring-0 placeholder:text-transparent focus:ring-0 whitespace-pre"
                    style="tab-size: 2;"
                ></textarea>
            </div>


            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 px-4 py-3 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400">
                <span x-text="`${inputLines} lines · ${inputBytes.toLocaleString()} bytes`"></span>
                <span x-show="fileName" x-text="fileName" class="max-w-full truncate"></span>
            </div>
        </section>

        <!-- Generated code -->
        <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3 dark:border-slate-700">
                <div>
                    <h2 class="text-sm font-semibold">Generated Python</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Pydantic model preview
                    </p>
                </div>

                <div class="flex gap-2">
                    <button
                        type="button"
                        @click="copyCode()"
                        :disabled="!output"
                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:hover:bg-slate-800"
                    >
                        Copy code
                    </button>

                    <button
                        type="button"
                        @click="downloadCode()"
                        :disabled="!output"
                        class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Download .py
                    </button>
                </div>
            </div>

                        
            <pre
                class="min-h-[360px] max-h-[620px] overflow-auto bg-slate-950 p-4 font-mono text-[13px] leading-6 text-slate-200 whitespace-pre"
                tabindex="0"
                aria-label="Generated Python code"
            ><code x-html="highlightPython(output || pythonPlaceholder)"></code></pre>

            <div class="border-t border-slate-200 px-4 py-3 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400">
                Review inferred types and aliases before using generated code in production.
            </div>
        </section>
    </div>

    <!-- Generation settings -->
    <section class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900">
        <div class="mb-4">
            <h2 class="text-sm font-semibold">Generation settings</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Change the model name or Python compatibility mode.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div>
                <label for="pydantic-version" class="mb-1.5 block text-sm font-medium">
                    Pydantic version
                </label>
                <select
                    id="pydantic-version"
                    :value="version"
                    @change="updateSetting('version', $event.target.value)"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm dark:border-slate-700 dark:bg-slate-950"
                >
                    <option value="v2">Pydantic v2</option>
                    <option value="v1">Pydantic v1 compatibility</option>
                </select>
            </div>

            <div>
                <label for="pydantic-root-name" class="mb-1.5 block text-sm font-medium">
                    Root model name
                </label>
                <input
                    id="pydantic-root-name"
                    type="text"
                    :value="rootName"
                    @input.debounce.200ms="updateSetting('rootName', $event.target.value)"
                    maxlength="80"
                    placeholder="RootModel"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm dark:border-slate-700 dark:bg-slate-950"
                >
            </div>

            <div>
                <label for="pydantic-indent" class="mb-1.5 block text-sm font-medium">
                    Indentation
                </label>
                <select
                    id="pydantic-indent"
                    :value="indentSize"
                    @change="updateSetting('indentSize', Number($event.target.value))"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm dark:border-slate-700 dark:bg-slate-950"
                >
                    <option value="2">2 spaces</option>
                    <option value="4">4 spaces</option>
                    <option value="8">8 spaces</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Status and errors -->
    <div
        x-cloak
        x-show="error"
        role="alert"
        class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-300"
        x-text="error"
    ></div>

    <div
        class="flex items-start gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-5 text-slate-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-400"
    >
        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="5" y="10" width="14" height="11" rx="2"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
        </svg>
        <p>
            Your JSON is processed in this browser by the converter. Generated code is not
            executed here. Review the inferred schema and test the output in your Python
            environment before relying on it.
        </p>
    </div>
</div>
