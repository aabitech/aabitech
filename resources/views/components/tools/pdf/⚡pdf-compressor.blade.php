<?php

use Livewire\Component;

new class extends Component {
    //
};

?>

<div
    wire:ignore
    x-data="aabiPdfCompressor"
    x-cloak
    class="w-full"
>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- ============================================================
             TOOL HEADER
        ============================================================= --}}

        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-4 py-3 sm:px-5">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-5 w-5"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M7 3.75h7.25L19 8.5v11.75a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-15.5a1 1 0 0 1 1-1Z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M14 3.75V9h5"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 14.25h6M9 17.25h4"
                        />
                    </svg>
                </div>

                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-slate-900">
                        PDF Compressor
                    </div>

                    <div class="text-xs text-slate-500">
                        Optimize PDF size with configurable compression
                    </div>
                </div>
            </div>

            <button
                type="button"
                @click="reset()"
                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                aria-label="Clear PDF compressor"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    class="h-3.5 w-3.5"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 7h16M10 11v6M14 11v6M6 7l.75 12.25a1 1 0 0 0 1 .94h8.5a1 1 0 0 0 1-.94L18 7M9 7V4.75a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1V7"
                    />
                </svg>

                Clear
            </button>
        </div>

        <div class="p-4 sm:p-5">

            {{-- ========================================================
                 FILE INPUT
            ========================================================= --}}

            <input
                x-ref="fileInput"
                type="file"
                accept=".pdf,application/pdf"
                class="sr-only"
                @change="handleFileInput($event)"
                aria-label="Choose a PDF file"
            >

            {{-- ========================================================
                 DROP ZONE
            ========================================================= --}}

            <div
                @click="openFilePicker()"
                @keydown.enter.prevent="openFilePicker()"
                @keydown.space.prevent="openFilePicker()"
                @dragover="handleDragOver($event)"
                @dragleave="handleDragLeave()"
                @drop="handleDrop($event)"
                role="button"
                tabindex="0"
                :aria-label="hasFile ? 'Replace selected PDF' : 'Choose a PDF file'"
                :class="dragActive
                    ? 'border-indigo-400 bg-indigo-50'
                    : 'border-slate-300 bg-slate-50 hover:border-indigo-300 hover:bg-slate-100'"
                class="cursor-pointer rounded-xl border-2 border-dashed px-5 py-9 text-center transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-slate-200">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-6 w-6"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 16V4m0 0L8 8m4-4 4 4"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 15.5v2.75A1.75 1.75 0 0 0 6.75 20h10.5A1.75 1.75 0 0 0 19 18.25V15.5"
                        />
                    </svg>
                </div>

                <div class="mt-3 text-sm font-semibold text-slate-900">
                    Drop your PDF here
                </div>

                <div class="mt-1 text-xs text-slate-500">
                    or click to choose a PDF · Maximum 100 MB
                </div>
            </div>

            {{-- ========================================================
                 VALIDATION ERROR
            ========================================================= --}}

            <div
                x-show="validationError"
                x-transition.opacity
                class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700"
                role="alert"
                aria-live="assertive"
            >
                <span x-text="validationError"></span>
            </div>

            {{-- ========================================================
                 SELECTED FILE
            ========================================================= --}}

            <div
                x-show="hasFile"
                x-transition
                class="mt-4 rounded-xl border border-slate-200 bg-white"
            >
                <div class="flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                class="h-5 w-5"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 3.75h7.25L19 8.5v11.75a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-15.5a1 1 0 0 1 1-1Z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M14 3.75V9h5"
                                />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <div
                                class="truncate text-sm font-medium text-slate-900"
                                x-text="fileName"
                            ></div>

                            <div class="mt-0.5 text-xs text-slate-500">
                                <span x-text="formatFileSize(fileSize)"></span>
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="reset()"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                        aria-label="Remove selected PDF"
                    >
                        Remove
                    </button>
                </div>
            </div>

            {{-- ========================================================
                 SMART ANALYSIS
            ========================================================= --}}

            <section
                x-show="hasFile"
                x-transition
                class="mt-4 rounded-xl border border-slate-200 bg-slate-50/70"
                aria-labelledby="pdf-analysis-heading"
            >
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
                    <div>
                        <h2
                            id="pdf-analysis-heading"
                            class="text-sm font-semibold text-slate-900"
                        >
                            Smart Analysis
                        </h2>

                        <p class="mt-0.5 text-xs text-slate-500">
                            Inspecting the PDF to choose safer compression settings.
                        </p>
                    </div>

                    <div
                        x-show="analysisStatus === 'analyzing'"
                        class="flex items-center gap-2 text-xs font-medium text-indigo-600"
                        role="status"
                        aria-live="polite"
                    >
                        <svg
                            class="h-4 w-4 animate-spin"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="currentColor"
                                stroke-width="3"
                            />
                            <path
                                class="opacity-90"
                                fill="currentColor"
                                d="M21 12a9 9 0 0 0-9-9v3a6 6 0 0 1 6 6h3Z"
                            />
                        </svg>

                        Analyzing
                    </div>

                    <div
                        x-show="analysisStatus === 'complete'"
                        class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"
                    >
                        Ready
                    </div>
                </div>

                <div class="p-4">

                    <div
                        x-show="analysisStatus === 'analyzing'"
                        class="rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-3 text-xs text-indigo-700"
                        role="status"
                        aria-live="polite"
                    >
                        Analyzing pages, content, document features and structure…
                    </div>

                    <div
                        x-show="analysisStatus === 'error'"
                        class="rounded-lg border border-red-200 bg-red-50 px-3 py-3 text-xs text-red-700"
                        role="alert"
                        aria-live="assertive"
                    >
                        <span x-text="analysisError || 'PDF analysis failed.'"></span>
                    </div>

                    <div
                        x-show="analysisStatus === 'complete'"
                        class="space-y-4"
                    >
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                                    File size
                                </div>
                                <div
                                    class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatFileSize(fileSize)"
                                ></div>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                                    Pages
                                </div>
                                <div
                                    class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="analysisPageCount ?? '—'"
                                ></div>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                                    Type
                                </div>
                                <div
                                    class="mt-1 truncate text-sm font-semibold text-slate-900"
                                    x-text="analysisDocumentType"
                                ></div>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white px-3 py-2.5">
                                <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                                    Expected
                                </div>
                                <p
                                    class="mt-1 text-sm font-semibold text-indigo-600"
                                    x-text="formatEstimatedSavings()"
                                ></p>
                            </div>
                        </div>

                        <div
                            x-show="composition.images !== null || composition.text !== null || composition.fonts !== null"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-3"
                        >
                            <div class="text-xs font-semibold text-slate-700">
                                Content profile
                            </div>

                            <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                <div
                                    x-show="composition.images !== null"
                                    class="text-xs text-slate-500"
                                >
                                    Images:
                                    <span
                                        class="font-semibold text-slate-700"
                                        x-text="formatPercent(composition.images)"
                                    ></span>
                                </div>

                                <div
                                    x-show="composition.text !== null"
                                    class="text-xs text-slate-500"
                                >
                                    Text:
                                    <span
                                        class="font-semibold text-slate-700"
                                        x-text="formatPercent(composition.text)"
                                    ></span>
                                </div>

                                <div
                                    x-show="composition.fonts !== null"
                                    class="text-xs text-slate-500"
                                >
                                    Fonts:
                                    <span
                                        class="font-semibold text-slate-700"
                                        x-text="formatPercent(composition.fonts)"
                                    ></span>
                                </div>

                                <div
                                    x-show="composition.other !== null"
                                    class="text-xs text-slate-500"
                                >
                                    Other:
                                    <span
                                        class="font-semibold text-slate-700"
                                        x-text="formatPercent(composition.other)"
                                    ></span>
                                </div>
                            </div>
                        </div>

                        <div
                            x-show="analysisRecommendation"
                            class="rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-3"
                        >
                            <div class="text-xs font-semibold text-indigo-900">
                                Recommended approach
                            </div>

                            <div
                                class="mt-1 text-xs leading-5 text-indigo-700"
                                x-text="analysisRecommendation"
                            ></div>
                        </div>

                        {{-- PDF feature warnings --}}
                        <div
                            x-show="hasAnalysisWarnings"
                            class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-3"
                        >
                            <div class="flex gap-2">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 9v4M12 17h.01"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m10.29 3.86-8.1 14A2 2 0 0 0 3.92 21h16.16a2 2 0 0 0 1.73-3.14l-8.1-14a2 2 0 0 0-3.42 0Z"
                                    />
                                </svg>

                                <div>
                                    <div class="text-xs font-semibold text-amber-900">
                                        PDF features detected
                                    </div>

                                    <ul class="mt-1 space-y-1 text-xs leading-5 text-amber-800">
                                        <template
                                            x-for="(warning, index) in analysisWarnings"
                                            :key="index"
                                        >
                                            <li
                                                x-text="formatWarning(warning)"
                                            ></li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ========================================================
                 COMPRESSION OPTIONS
            ========================================================= --}}

            <section
                x-show="hasFile && analysisStatus === 'complete'"
                x-transition
                class="mt-4"
                aria-labelledby="compression-options-heading"
            >
                <div class="mb-3">
                    <h2
                        id="compression-options-heading"
                        class="text-sm font-semibold text-slate-900"
                    >
                        Compression
                    </h2>

                    <p class="mt-0.5 text-xs text-slate-500">
                        Choose a compression level or use a document-specific preset.
                    </p>
                </div>

                {{-- Modes --}}
                <div
                    data-active-group
                    class="grid grid-cols-2 gap-2 sm:grid-cols-5"
                    role="group"
                    aria-label="Compression mode"
                >
                    <button
                        type="button"
                        @click="setCompressionMode('light')"
                        :class="compressionMode === 'light'
                            ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                        :aria-pressed="compressionMode === 'light'"
                        class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        Light
                    </button>

                    <button
                        type="button"
                        @click="setCompressionMode('balanced')"
                        :class="compressionMode === 'balanced'
                            ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                        :aria-pressed="compressionMode === 'balanced'"
                        class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        Balanced
                    </button>

                    <button
                        type="button"
                        @click="setCompressionMode('maximum')"
                        :class="compressionMode === 'maximum'
                            ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                        :aria-pressed="compressionMode === 'maximum'"
                        class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        Maximum
                    </button>

                    <button
                        type="button"
                        @click="setCompressionMode('custom')"
                        :class="compressionMode === 'custom'
                            ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                        :aria-pressed="compressionMode === 'custom'"
                        class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        Custom
                    </button>

                    <button
                        type="button"
                        @click="setCompressionMode('target')"
                        :class="compressionMode === 'target'
                            ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                        :aria-pressed="compressionMode === 'target'"
                        class="cursor-pointer rounded-lg border px-3 py-2 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        Target Size
                    </button>
                </div>

                {{-- Presets --}}
                <div class="mt-4">
                    <div class="mb-2 text-xs font-semibold text-slate-700">
                        Presets
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <template
                            x-for="(presetData, presetName) in {
                                email: { label: 'Email Attachment' },
                                web: { label: 'Web Upload' },
                                print: { label: 'Print Quality' },
                                screen: { label: 'Screen Reading' },
                                scanned: { label: 'Scanned Document' },
                                photo: { label: 'Photo-heavy PDF' },
                                text: { label: 'Text-heavy PDF' }
                            }"
                            :key="presetName"
                        >
                            <button
                                type="button"
                                @click="selectPreset(presetName)"
                                :class="preset === presetName
                                    ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                                    : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50'"
                                :aria-pressed="preset === presetName"
                                class="min-h-[42px] cursor-pointer rounded-lg border px-3 py-2 text-left text-xs font-medium transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <span x-text="presetData.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Target size --}}
                <div
                    x-show="compressionMode === 'target'"
                    x-transition
                    class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3"
                >
                    <label
                        for="pdf-target-size"
                        class="block text-xs font-semibold text-slate-700"
                    >
                        Target file size
                    </label>

                    <div class="mt-2 flex max-w-sm items-center gap-2">
                        <input
                            id="pdf-target-size"
                            type="number"
                            min="0.001"
                            step="0.1"
                            x-model="targetSize"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                            placeholder="e.g. 2"
                            aria-describedby="pdf-target-size-help"
                        >

                        <span class="text-xs font-medium text-slate-500">
                            MB
                        </span>
                    </div>

                    <p
                        id="pdf-target-size-help"
                        class="mt-1.5 text-xs text-slate-500"
                    >
                        Target size is approximate. The final PDF may be slightly larger or smaller.
                    </p>

                    <p
                        x-show="targetSizeError()"
                        class="mt-1.5 text-xs text-red-600"
                        role="alert"
                        x-text="targetSizeError()"
                    ></p>
                </div>

                {{-- Advanced --}}
                <div class="mt-4 border-t border-slate-200 pt-4">
                    <button
                        type="button"
                        @click="advancedOpen = !advancedOpen"
                        :aria-expanded="advancedOpen"
                        class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-700 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="h-4 w-4 transition-transform"
                            :class="advancedOpen ? 'rotate-90' : ''"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m9 5 7 7-7 7"
                            />
                        </svg>

                        Advanced settings
                    </button>

                    <div
                        x-show="advancedOpen"
                        x-transition
                        class="mt-3 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 sm:grid-cols-2 lg:grid-cols-4"
                    >
                        <div>
                            <label
                                for="pdf-dpi"
                                class="block text-xs font-medium text-slate-700"
                            >
                                Image DPI
                            </label>

                            <select
                                id="pdf-dpi"
                                x-model="dpi"
                                class="mt-1.5 w-full cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                            >
                                <option value="96">96 DPI</option>
                                <option value="120">120 DPI</option>
                                <option value="150">150 DPI</option>
                                <option value="200">200 DPI</option>
                                <option value="300">300 DPI</option>
                            </select>
                        </div>

                        <div>
                            <label
                                for="pdf-jpeg-quality"
                                class="block text-xs font-medium text-slate-700"
                            >
                                JPEG quality
                            </label>

                            <select
                                id="pdf-jpeg-quality"
                                x-model="jpegQuality"
                                class="mt-1.5 w-full cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                            >
                                <option value="60">60</option>
                                <option value="70">70</option>
                                <option value="80">80</option>
                                <option value="90">90</option>
                                <option value="95">95</option>
                            </select>
                        </div>

                        <div>
                            <label
                                for="pdf-max-resolution"
                                class="block text-xs font-medium text-slate-700"
                            >
                                Max image resolution
                            </label>

                            <select
                                id="pdf-max-resolution"
                                x-model="maxResolution"
                                class="mt-1.5 w-full cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                            >
                                <option value="1200">1200 px</option>
                                <option value="1800">1800 px</option>
                                <option value="2400">2400 px</option>
                                <option value="3000">3000 px</option>
                                <option value="original">Original</option>
                            </select>
                        </div>

                        <div class="flex flex-col justify-end gap-2">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                                <input
                                    type="checkbox"
                                    x-model="grayscale"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                >

                                Convert images to grayscale when appropriate
                            </label>

                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                                <input
                                    type="checkbox"
                                    x-model="removeMetadata"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                >

                                Remove unnecessary metadata
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ========================================================
                 COMPRESSION ACTION
            ========================================================= --}}

            <div
                x-show="hasFile && analysisStatus === 'complete'"
                x-transition
                class="mt-5"
            >
                <button
                    type="button"
                    @click="compressSelectedPdf()"
                    :disabled="!canCompress"
                    :aria-disabled="!canCompress"
                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <svg
                        x-show="!compressionStarted"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-4 w-4"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 4v12m0 0 4-4m-4 4-4-4M5 20h14"
                        />
                    </svg>

                    <svg
                        x-show="compressionStarted"
                        class="h-4 w-4 animate-spin"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="9"
                            stroke="currentColor"
                            stroke-width="3"
                        />
                        <path
                            class="opacity-90"
                            fill="currentColor"
                            d="M21 12a9 9 0 0 1-9 9v-3a6 6 0 0 0 6-6h3Z"
                        />
                    </svg>

                    <span x-text="compressionButtonLabel"></span>
                </button>
            </div>

            {{-- ========================================================
                 PROCESSING
            ========================================================= --}}

            <div
                x-show="compressionStarted"
                x-transition
                class="mt-4 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4"
                role="status"
                aria-live="polite"
            >
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div
                            class="text-xs font-semibold text-indigo-900"
                            x-text="compressionStage || 'Processing'"
                        ></div>

                        <div
                            class="mt-0.5 text-xs text-indigo-700"
                            x-text="compressionMessage || 'Optimizing PDF…'"
                        ></div>
                    </div>

                    <div
                        class="text-xs font-semibold text-indigo-700"
                        x-text="`${Math.round(compressionProgress)}%`"
                    ></div>
                </div>

                <div
                    class="mt-3 h-2 overflow-hidden rounded-full bg-indigo-100"
                    role="progressbar"
                    :aria-valuenow="Math.round(compressionProgress)"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="PDF compression progress"
                >
                    <div
                        class="h-full rounded-full bg-indigo-600 transition-[width] duration-200"
                        :style="`width: ${compressionProgress}%`"
                    ></div>
                </div>

                <button
                    type="button"
                    @click="cancelCompression()"
                    class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 underline underline-offset-2 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    Cancel
                </button>
            </div>

            {{-- ========================================================
                 COMPRESSION ERROR
            ========================================================= --}}

            <div
                x-show="compressionError && compressionStatus !== 'validation_failed'"
                x-transition
                class="mt-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700"
                role="alert"
                aria-live="assertive"
            >
                <span x-text="compressionError"></span>
            </div>

            {{-- ========================================================
                 OUTPUT VALIDATION
            ========================================================= --}}

            <div
                x-show="outputValidationStatus === 'validating'"
                class="mt-3 flex items-center gap-2 rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2.5 text-xs text-indigo-700"
                role="status"
                aria-live="polite"
            >
                <svg
                    class="h-4 w-4 animate-spin"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="9"
                        stroke="currentColor"
                        stroke-width="3"
                    />
                    <path
                        class="opacity-90"
                        fill="currentColor"
                        d="M21 12a9 9 0 0 0-9-9v3a6 6 0 0 1 6 6h3Z"
                    />
                </svg>

                <span x-text="outputValidationMessage || 'Checking the generated PDF…'"></span>
            </div>

            <div
                x-show="
                    outputValidationStatus === 'valid' &&
                    hasResult
                "
                class="mt-3 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-xs text-emerald-700"
                role="status"
                aria-live="polite"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    class="h-4 w-4 shrink-0"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m5 12 4 4L19 6"
                    />
                </svg>

                <span x-text="outputValidationMessage"></span>
            </div>

            <div
                x-show="outputValidationStatus === 'invalid'"
                class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700"
                role="alert"
                aria-live="assertive"
                x-text="outputValidationMessage || 'The generated PDF failed validation.'"
            ></div>

            {{-- ========================================================
                 SUCCESS RESULT
            ========================================================= --}}

            <section
                x-show="hasResult && outputValidationStatus === 'valid'"
                x-transition
                class="mt-5 overflow-hidden rounded-xl border border-emerald-200 bg-white"
                aria-labelledby="pdf-result-heading"
            >
                <div class="border-b border-emerald-100 bg-emerald-50/60 px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-4 w-4"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m5 12 4 4L19 6"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2
                                id="pdf-result-heading"
                                class="text-sm font-semibold text-slate-900"
                            >
                                PDF compressed successfully
                            </h2>

                            <p class="mt-0.5 text-xs text-slate-500">
                                The generated file passed output validation.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-3 p-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-3">
                        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                            Original
                        </div>

                        <div
                            class="mt-1 text-sm font-semibold text-slate-900"
                            x-text="formatFileSize(result?.originalSize)"
                        ></div>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-3">
                        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">
                            Compressed
                        </div>

                        <div
                            class="mt-1 text-sm font-semibold text-slate-900"
                            x-text="formatFileSize(result?.compressedSize)"
                        ></div>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-3">
                        <div class="text-[11px] font-medium uppercase tracking-wide text-emerald-600">
                            Saved
                        </div>

                        <div
                            class="mt-1 text-sm font-semibold text-emerald-700"
                            x-text="`${formatFileSize(resultSavedBytes)} (${formatPercent(resultReductionPercent)})`"
                        ></div>
                    </div>
                </div>

                <div class="flex flex-col gap-2 border-t border-slate-200 p-4 sm:flex-row">
                    <button
                        type="button"
                        @click="downloadResult()"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="h-4 w-4"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v11m0 0 4-4m-4 4-4-4M5 20h14"
                            />
                        </svg>

                        Download compressed PDF
                    </button>

                    <button
                        type="button"
                        @click="retryCompression()"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Compress again
                    </button>
                </div>
            </section>

            {{-- ========================================================
                 ALREADY OPTIMIZED
            ========================================================= --}}

            <section
                x-show="alreadyOptimized"
                x-transition
                class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4"
                role="status"
                aria-live="polite"
            >
                <div class="flex gap-3">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v4M12 17h.01"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m10.29 3.86-8.1 14A2 2 0 0 0 3.92 21h16.16a2 2 0 0 0 1.73-3.14l-8.1-14a2 2 0 0 0-3.42 0Z"
                        />
                    </svg>

                    <div>
                        <div class="text-sm font-semibold text-amber-900">
                            Your PDF is already well optimized
                        </div>

                        <p class="mt-1 text-xs leading-5 text-amber-800">
                            The selected compression settings did not produce a smaller file, so the original PDF has been kept unchanged.
                        </p>

                        <div
                            x-show="result"
                            class="mt-2 text-xs font-medium text-amber-900"
                        >
                            Original:
                            <span x-text="formatFileSize(result?.originalSize)"></span>
                            · Attempted:
                            <span x-text="formatFileSize(result?.compressedSize)"></span>
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    @click="retryCompression()"
                    class="mt-3 cursor-pointer rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1"
                >
                    Try different settings
                </button>
            </section>

            {{-- ========================================================
                 VALIDATION FAILURE ACTION
            ========================================================= --}}

            <div
                x-show="compressionStatus === 'validation_failed'"
                x-transition
                class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
            >
                <p class="text-xs text-slate-500">
                    The original PDF remains unchanged. You can try another compression level.
                </p>

                <button
                    type="button"
                    @click="retryCompression()"
                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                >
                    Try again
                </button>
            </div>

        </div>
    </div>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>
@push('scripts')
    @vite('resources/js/pdf-compressor.js')
@endpush