<?php

use Livewire\Component;

new class extends Component
{
    // All document processing is intentionally performed in the browser.
};
?>
<div 
    x-data="tfStateVisualizer()" 
    x-init="initVisualizer()"
    wire:ignore
    class="w-full bg-slate-950 text-slate-100 rounded-2xl border border-slate-800 shadow-2xl overflow-hidden font-sans"
>
    <!-- Top Security & Trust Bar -->
    <div class="bg-slate-900/90 border-b border-slate-800 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                100% Client-Side Sandbox
            </span>
            <span class="text-slate-400 hidden sm:inline">
                Zero network requests. Your <code class="text-slate-300 bg-slate-800 px-1 py-0.5 rounded">.tfstate</code> never leaves your browser memory.
            </span>
        </div>

        <div class="flex items-center gap-3">
            <!-- Offline Verifier Badge -->
            <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-md border"
                 :class="isOnline ? 'bg-slate-800/60 border-slate-700 text-slate-400' : 'bg-amber-500/10 border-amber-500/30 text-amber-300'">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span x-text="isOnline ? 'Network: Online (Safe to disconnect Wi-Fi)' : 'Offline Mode Verified ✓'"></span>
            </div>

            <!-- Secret Masking Toggle -->
            <button 
                @click="maskSecrets = !maskSecrets"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border transition cursor-pointer"
                :class="maskSecrets ? 'bg-indigo-500/10 border-indigo-500/30 text-indigo-300' : 'bg-rose-500/10 border-rose-500/30 text-rose-300'"
                title="Automatically redact passwords, tokens, keys, and sensitive values"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
                <span x-text="maskSecrets ? 'Secrets Masked' : 'Secrets Visible'"></span>
            </button>
        </div>
    </div>

    <!-- Main Control Toolbar -->
    <div class="bg-slate-900/50 border-b border-slate-800 p-4 flex flex-wrap items-center justify-between gap-4">
        <!-- Left: Demo Presets & Upload -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mr-1">Try Demo:</span>
            <button @click="loadSample('aws_eks')" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-300 border border-slate-700 transition flex items-center gap-1.5 cursor-pointer">
                <span>☁️</span> AWS VPC + EKS + RDS
            </button>
            <button @click="loadSample('multicloud')" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-sky-300 border border-slate-700 transition flex items-center gap-1.5 cursor-pointer">
                <span>🌐</span> Multi-Cloud K8s + GCP
            </button>
            <button @click="loadSample('opentofu_encrypted')" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-emerald-300 border border-slate-700 transition flex items-center gap-1.5 cursor-pointer">
                <span>🔐</span> OpenTofu v1.7+ State
            </button>

            <div class="h-4 w-px bg-slate-800 mx-1 hidden sm:block"></div>

            <label class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white transition cursor-pointer flex items-center gap-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span>Open .tfstate / JSON</span>
                <input type="file" class="hidden" accept=".tfstate,.json,.txt" @change="handleFileUpload($event)">
            </label>

            <button @click="showPasteModal = true" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition cursor-pointer">
                Paste JSON
            </button>
        </div>

        <!-- Right: View Switcher & Exports (Only shown when state is loaded) -->
        <div x-show="nodes.length > 0" x-cloak class="flex flex-wrap items-center gap-2">
            <!-- View Mode Tabs -->
            <div class="inline-flex rounded-lg bg-slate-950 p-1 border border-slate-800">
                <button @click="activeTab = 'graph'" :class="activeTab === 'graph' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-slate-200'" class="px-3 py-1 text-xs font-medium rounded-md transition cursor-pointer">
                    Graph Canvas
                </button>
                <button @click="activeTab = 'inventory'" :class="activeTab === 'inventory' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-slate-200'" class="px-3 py-1 text-xs font-medium rounded-md transition cursor-pointer">
                    Resource Inventory
                </button>
                <button @click="activeTab = 'mermaid'" :class="activeTab === 'mermaid' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-slate-200'" class="px-3 py-1 text-xs font-medium rounded-md transition cursor-pointer">
                    Mermaid / Draw.io
                </button>
            </div>

            <!-- Export Dropdown -->
            <div class="relative" x-data="{ openExport: false }">
                <button @click="openExport = !openExport" @click.outside="openExport = false" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 transition flex items-center gap-1.5 cursor-pointer">
                    <span>Export / Sanitize</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openExport" x-transition class="absolute right-0 mt-2 w-56 rounded-xl bg-slate-900 border border-slate-700 shadow-2xl py-1.5 z-50 text-xs">
                    <button @click="downloadScrubbedState(); openExport = false" class="w-full px-3.5 py-2 text-left hover:bg-slate-800 flex items-center justify-between text-slate-200">
                        <span>🛡️ Download Scrubbed .tfstate</span>
                        <span class="text-[10px] bg-emerald-500/20 text-emerald-300 px-1.5 py-0.5 rounded">Safe</span>
                    </button>
                    <button @click="exportSVG(); openExport = false" class="w-full px-3.5 py-2 text-left hover:bg-slate-800 flex items-center justify-between text-slate-200">
                        <span>🖼️ Export Diagram as SVG</span>
                    </button>
                    <button @click="downloadDrawioXML(); openExport = false" class="w-full px-3.5 py-2 text-left hover:bg-slate-800 flex items-center justify-between text-slate-200">
                        <span>📐 Export Draw.io (.drawio)</span>
                    </button>
                    <button @click="copyMermaid(); openExport = false" class="w-full px-3.5 py-2 text-left hover:bg-slate-800 flex items-center justify-between text-slate-200">
                        <span>📋 Copy Mermaid.js for PR</span>
                    </button>
                    <div class="border-t border-slate-800 my-1"></div>
                    <button @click="resetWorkspace(); openExport = false" class="w-full px-3.5 py-2 text-left hover:bg-rose-500/10 text-rose-400 flex items-center gap-2">
                        <span>🗑️ Clear Workspace</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Error / Encrypted State Banner -->
    <div x-show="errorMessage" x-cloak class="bg-rose-950/60 border-b border-rose-800/80 px-4 py-3 flex items-start justify-between gap-4">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div class="text-xs">
                <p class="font-semibold text-rose-200" x-text="errorTitle"></p>
                <p class="text-rose-300/90 mt-0.5 leading-relaxed" x-text="errorMessage"></p>
            </div>
        </div>
        <button @click="errorMessage = ''" class="text-rose-400 hover:text-rose-200 text-xs font-semibold">Dismiss</button>
    </div>

    <!-- Stats & Filter Bar (When Loaded) -->
    <div x-show="nodes.length > 0" x-cloak class="bg-slate-900/30 border-b border-slate-800/80 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <!-- Metadata Badges -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-2.5 py-1 rounded-md bg-slate-800 text-slate-300 font-mono">
                Engine: <strong class="text-white" x-text="stateMeta.engine"></strong>
            </span>
            <span class="px-2.5 py-1 rounded-md bg-slate-800 text-slate-300">
                Resources: <strong class="text-indigo-400" x-text="filteredNodes.length + ' / ' + nodes.length"></strong>
            </span>
            <span class="px-2.5 py-1 rounded-md bg-slate-800 text-slate-300">
                Dependencies: <strong class="text-emerald-400" x-text="edges.length"></strong>
            </span>
            <span class="px-2.5 py-1 rounded-md bg-slate-800 text-slate-300">
                Modules: <strong class="text-amber-400" x-text="modulesList.length"></strong>
            </span>
            <template x-if="secretCount > 0">
                <span class="px-2.5 py-1 rounded-md bg-rose-500/10 border border-rose-500/30 text-rose-300">
                    🔒 <strong x-text="secretCount"></strong> Sensitive Attributes Protected
                </span>
            </template>
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-2">
            <input 
                type="text" 
                x-model="searchQuery" 
                @input="relayoutGraph()"
                placeholder="Search resource, type, or module..." 
                class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500 w-52"
            >
            <select x-model="selectedModule" @change="relayoutGraph()" class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-slate-200 focus:outline-none focus:border-indigo-500">
                <option value="all">All Modules</option>
                <template x-for="mod in modulesList" :key="mod">
                    <option :value="mod" x-text="mod"></option>
                </template>
            </select>
            <label class="inline-flex items-center gap-1.5 text-slate-400 cursor-pointer select-none ml-1">
                <input type="checkbox" x-model="showDataSources" @change="relayoutGraph()" class="rounded bg-slate-800 border-slate-700 text-indigo-600 focus:ring-0">
                <span>Data Sources</span>
            </label>
        </div>
    </div>

    <!-- MAIN WORKSPACE AREA -->
    <div class="relative min-h-[580px] flex flex-col lg:flex-row">
        
        <!-- 1. EMPTY STATE DROPZONE -->
        <div 
            x-show="nodes.length === 0" 
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop($event)"
            class="flex-1 flex flex-col items-center justify-center p-8 text-center transition-colors"
            :class="isDragging ? 'bg-indigo-950/30 border-2 border-dashed border-indigo-500 m-4 rounded-xl' : ''"
        >
            <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center mb-4 text-indigo-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-1">Drop your Terraform or OpenTofu State File Here</h3>
            <p class="text-xs text-slate-400 max-w-md mb-6 leading-relaxed">
                Supports raw <code class="text-indigo-300 bg-slate-900 px-1.5 py-0.5 rounded">terraform.tfstate</code>, <code class="text-emerald-300 bg-slate-900 px-1.5 py-0.5 rounded">tofu.tfstate</code> (v3 & v4), and <code class="text-amber-300 bg-slate-900 px-1.5 py-0.5 rounded">terraform show -json</code> outputs. Processed 100% locally in your browser.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 mb-8">
                <label class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs cursor-pointer shadow-lg shadow-indigo-600/20 transition">
                    Select .tfstate File
                    <input type="file" class="hidden" accept=".tfstate,.json,.txt" @change="handleFileUpload($event)">
                </label>
                <button @click="loadSample('aws_eks')" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs border border-slate-700 transition cursor-pointer">
                    Load Sample AWS Architecture
                </button>
            </div>

            <!-- Quick CLI Helper Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-2xl w-full text-left">
                <div class="bg-slate-900/70 border border-slate-800/90 rounded-xl p-3.5">
                    <div class="text-[11px] font-semibold text-indigo-400 uppercase tracking-wider mb-1">Option A: Raw State File</div>
                    <p class="text-xs text-slate-400 mb-2">Locate your local state file or pull remote state to JSON:</p>
                    <code class="block bg-slate-950 text-slate-300 px-2.5 py-1.5 rounded text-[11px] font-mono select-all">terraform state pull > state.tfstate</code>
                </div>
                <div class="bg-slate-900/70 border border-slate-800/90 rounded-xl p-3.5">
                    <div class="text-[11px] font-semibold text-emerald-400 uppercase tracking-wider mb-1">Option B: OpenTofu / Plan JSON</div>
                    <p class="text-xs text-slate-400 mb-2">Export encrypted or remote state cleanly via CLI:</p>
                    <code class="block bg-slate-950 text-slate-300 px-2.5 py-1.5 rounded text-[11px] font-mono select-all">tofu show -json > state.json</code>
                </div>
            </div>
        </div>

        <!-- 2. INTERACTIVE GRAPH CANVAS TAB -->
        <div 
            x-show="nodes.length > 0 && activeTab === 'graph'" 
            x-cloak 
            class="flex-1 relative overflow-hidden bg-slate-950 select-none"
            style="background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 20px 20px;"
        >
            <!-- Floating Canvas Zoom Controls -->
            <div class="absolute bottom-4 left-4 z-20 flex items-center gap-1 bg-slate-900/90 border border-slate-700 rounded-xl p-1 shadow-xl">
                <button @click="zoomBy(0.15)" class="p-2 hover:bg-slate-800 rounded-lg text-slate-300 cursor-pointer" title="Zoom In">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
                <span class="text-xs font-mono px-2 text-slate-400" x-text="Math.round(scale * 100) + '%'"></span>
                <button @click="zoomBy(-0.15)" class="p-2 hover:bg-slate-800 rounded-lg text-slate-300 cursor-pointer" title="Zoom Out">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <div class="h-4 w-px bg-slate-700 mx-0.5"></div>
                <button @click="resetViewport()" class="px-2.5 py-1 hover:bg-slate-800 rounded-lg text-xs text-slate-300 cursor-pointer">
                    Fit View
                </button>
            </div>

            <!-- Provider Legend -->
            <div class="absolute top-4 left-4 z-20 hidden sm:flex flex-wrap items-center gap-2 bg-slate-900/85 backdrop-blur border border-slate-800 rounded-xl px-3 py-1.5 text-[11px]">
                <span class="flex items-center gap-1.5 text-slate-300"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> AWS</span>
                <span class="flex items-center gap-1.5 text-slate-300"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> Azure / K8s</span>
                <span class="flex items-center gap-1.5 text-slate-300"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> GCP</span>
                <span class="flex items-center gap-1.5 text-slate-300"><span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Data Source</span>
            </div>

            <!-- Interactive SVG Viewport -->
            <svg 
                x-ref="graphSvg"
                class="w-full h-[580px] cursor-grab active:cursor-grabbing"
                @mousedown="startPan($event)"
                @mousemove="onPan($event)"
                @mouseup="endPan()"
                @mouseleave="endPan()"
                @wheel.prevent="onWheel($event)"
            >
                <defs>
                    <marker id="dep-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#6366f1" />
                    </marker>
                    <marker id="dep-arrow-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#38bdf8" />
                    </marker>
                </defs>

                <g :transform="`translate(${panX}, ${panY}) scale(${scale})`">
                    <!-- Dependency Bezier Edges -->
                    <template x-for="edge in renderedEdges" :key="edge.id">
                        <g>
                            <path 
                                :d="edge.path" 
                                fill="none" 
                                :stroke="isEdgeHighlighted(edge) ? '#38bdf8' : '#475569'"
                                :stroke-width="isEdgeHighlighted(edge) ? '2.5' : '1.5'"
                                :stroke-dasharray="edge.isData ? '4,4' : 'none'"
                                :marker-end="isEdgeHighlighted(edge) ? 'url(#dep-arrow-active)' : 'url(#dep-arrow)'"
                                class="transition-colors duration-150"
                            />
                        </g>
                    </template>

                    <!-- Resource Nodes -->
                    <template x-for="node in layoutNodes" :key="node.id">
                        <g 
                            :transform="`translate(${node.x}, ${node.y})`"
                            @click.stop="selectNode(node)"
                            class="cursor-pointer group"
                        >
                            <!-- Card Background -->
                            <rect 
                                width="250" 
                                height="76" 
                                rx="12" 
                                :fill="selectedNode && selectedNode.id === node.id ? '#1e1b4b' : '#0f172a'"
                                :stroke="selectedNode && selectedNode.id === node.id ? '#818cf8' : node.borderColor"
                                :stroke-width="selectedNode && selectedNode.id === node.id ? '2.5' : '1.5'"
                            />

                            <!-- Left Provider Accent Bar -->
                            <rect x="0" y="10" width="4" height="56" rx="2" :fill="node.accentColor" />

                            <!-- Provider & Module Badge -->
                            <text x="14" y="22" fill="#94a3b8" font-size="10" font-family="monospace" font-weight="600" x-text="node.providerBadge + ' • ' + node.moduleLabel"></text>

                            <!-- Instance Count Badge -->
                            <template x-if="node.instanceCount > 1">
                                <g transform="translate(205, 8)">
                                    <rect width="36" height="18" rx="9" fill="#312e81" stroke="#6366f1" stroke-width="1"/>
                                    <text x="18" y="12" text-anchor="middle" fill="#e0e7ff" font-size="10" font-weight="bold" x-text="'×' + node.instanceCount"></text>
                                </g>
                            </template>

                            <!-- Resource Type -->
                            <text x="14" y="42" fill="#e2e8f0" font-size="12" font-weight="700" x-text="truncate(node.type, 28)"></text>

                            <!-- Resource Name -->
                            <text x="14" y="60" fill="#38bdf8" font-size="11" font-family="monospace" x-text="truncate(node.name, 30)"></text>
                        </g>
                    </template>
                </g>
            </svg>
        </div>

        <!-- 3. RESOURCE INVENTORY TABLE TAB -->
        <div x-show="nodes.length > 0 && activeTab === 'inventory'" x-cloak class="flex-1 overflow-x-auto bg-slate-950 p-4">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-3">Address / Name</th>
                        <th class="py-3 px-3">Type</th>
                        <th class="py-3 px-3">Module</th>
                        <th class="py-3 px-3">Provider</th>
                        <th class="py-3 px-3">Instances</th>
                        <th class="py-3 px-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    <template x-for="node in filteredNodes" :key="node.id">
                        <tr class="hover:bg-slate-900/60 transition">
                            <td class="py-2.5 px-3 font-mono text-indigo-300 font-medium" x-text="node.id"></td>
                            <td class="py-2.5 px-3 text-slate-300" x-text="node.type"></td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 font-mono" x-text="node.moduleLabel"></span>
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="uppercase font-semibold text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-200" x-text="node.providerBadge"></span>
                            </td>
                            <td class="py-2.5 px-3 text-slate-300" x-text="node.instanceCount"></td>
                            <td class="py-2.5 px-3 text-right">
                                <button @click="selectNode(node)" class="px-2.5 py-1 rounded bg-indigo-600/20 hover:bg-indigo-600/40 text-indigo-300 font-medium cursor-pointer">
                                    Inspect Attributes
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- 4. MERMAID & DRAW.IO CODE TAB -->
        <div x-show="nodes.length > 0 && activeTab === 'mermaid'" x-cloak class="flex-1 bg-slate-950 p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-white">Mermaid.js Architecture Diagram</h4>
                    <p class="text-xs text-slate-400">Paste this block directly into a GitHub Pull Request, Notion doc, or GitLab Wiki.</p>
                </div>
                <button @click="copyMermaid()" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold cursor-pointer">
                    <span x-text="copiedMermaid ? '✓ Copied to Clipboard!' : 'Copy Mermaid Markdown'"></span>
                </button>
            </div>
            <pre class="flex-1 bg-slate-900 border border-slate-800 rounded-xl p-4 text-xs font-mono text-emerald-300 overflow-auto max-h-[460px]" x-text="generateMermaidCode()"></pre>
        </div>

        <!-- RIGHT SIDEBAR: RESOURCE ATTRIBUTE INSPECTOR -->
        <div 
            x-show="selectedNode" 
            x-cloak
            class="w-full lg:w-96 bg-slate-900 border-t lg:border-t-0 lg:border-l border-slate-800 flex flex-col max-h-[580px]"
        >
            <div class="p-4 border-b border-slate-800 flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10px] font-mono uppercase tracking-wider px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300" x-text="selectedNode?.mode === 'data' ? 'Data Source' : 'Managed Resource'"></span>
                    <h4 class="text-sm font-bold text-white mt-1 break-all font-mono" x-text="selectedNode?.id"></h4>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="'Provider: ' + selectedNode?.providerBadge + ' • Module: ' + selectedNode?.moduleLabel"></p>
                </div>
                <button @click="selectedNode = null" class="p-1 text-slate-400 hover:text-white rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Dependencies List -->
            <div class="px-4 py-2.5 bg-slate-950/50 border-b border-slate-800 text-xs">
                <div class="font-semibold text-slate-400 mb-1">Depends On (<span x-text="selectedNode?.dependencies?.length || 0"></span>):</div>
                <template x-if="!selectedNode?.dependencies || selectedNode.dependencies.length === 0">
                    <span class="text-slate-500 italic">Root resource (no upstream dependencies)</span>
                </template>
                <div class="flex flex-wrap gap-1.5 mt-1">
                    <template x-for="dep in selectedNode?.dependencies || []" :key="dep">
                        <span class="px-2 py-0.5 rounded bg-slate-800 text-sky-300 font-mono text-[11px]" x-text="dep"></span>
                    </template>
                </div>
            </div>

            <!-- Attributes JSON Tree -->
            <div class="p-4 overflow-y-auto flex-1 space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-400 font-semibold mb-2">
                    <span>State Attributes</span>
                    <span class="text-[11px] font-normal" x-text="maskSecrets ? '🔒 Auto-Redacted' : '⚠️ Raw Values'"></span>
                </div>
                <template x-for="(val, key) in formattedAttributes(selectedNode)" :key="key">
                    <div class="bg-slate-950/80 border border-slate-800/80 rounded-lg p-2.5">
                        <div class="font-mono text-[11px] text-slate-400 mb-1 flex items-center justify-between">
                            <span x-text="key"></span>
                            <template x-if="isSecretKey(key)">
                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-rose-500/20 text-rose-300">Sensitive</span>
                            </template>
                        </div>
                        <div class="font-mono text-xs break-all" 
                             :class="isSecretKey(key) && maskSecrets ? 'text-rose-400 select-none' : 'text-emerald-300'"
                             x-text="formatAttrValue(key, val)">
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- PASTE JSON MODAL -->
    <div x-show="showPasteModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.outside="showPasteModal = false" class="bg-slate-900 border border-slate-700 rounded-2xl max-w-2xl w-full p-5 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-white">Paste .tfstate or Plan JSON</h3>
                <button @click="showPasteModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <textarea 
                x-model="rawPasteInput" 
                rows="10" 
                placeholder='Paste the contents of terraform.tfstate, tofu.tfstate, or "terraform show -json" here...'
                class="w-full bg-slate-950 border border-slate-800 rounded-xl p-3 text-xs font-mono text-slate-200 focus:outline-none focus:border-indigo-500 mb-4"
            ></textarea>
            <div class="flex justify-end gap-2">
                <button @click="showPasteModal = false" class="px-4 py-2 rounded-lg bg-slate-800 text-slate-300 text-xs font-medium">Cancel</button>
                <button @click="parseRawJson(rawPasteInput); showPasteModal = false" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold">Visualize State</button>
            </div>
        </div>
    </div>

    <!-- CLIENT-SIDE PARSER & GRAPH ENGINE SCRIPT -->
    <script>
        function tfStateVisualizer() {
            return {
                isOnline: navigator.onLine,
                isDragging: false,
                maskSecrets: true,
                activeTab: 'graph',
                showPasteModal: false,
                rawPasteInput: '',
                rawStateObject: null,

                // Error / Notification state
                errorTitle: '',
                errorMessage: '',
                copiedMermaid: false,

                // Graph Data & Filters
                nodes: [],
                edges: [],
                layoutNodes: [],
                renderedEdges: [],
                selectedNode: null,
                searchQuery: '',
                selectedModule: 'all',
                showDataSources: true,
                secretCount: 0,

                stateMeta: {
                    engine: 'Terraform / OpenTofu',
                    version: '4',
                },

                // Canvas Pan & Zoom State
                panX: 40,
                panY: 40,
                scale: 0.95,
                isPanning: false,
                startX: 0,
                startY: 0,

                initVisualizer() {
                    window.addEventListener('online', () => this.isOnline = true);
                    window.addEventListener('offline', () => this.isOnline = false);
                    // Load AWS EKS demo by default so first-time visitors immediately engage with the canvas
                    this.loadSample('aws_eks');
                },

                get modulesList() {
                    const mods = new Set(this.nodes.map(n => n.moduleLabel));
                    return Array.from(mods);
                },

                get filteredNodes() {
                    return this.nodes.filter(n => {
                        if (!this.showDataSources && n.mode === 'data') return false;
                        if (this.selectedModule !== 'all' && n.moduleLabel !== this.selectedModule) return false;
                        if (this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase();
                            return n.id.toLowerCase().includes(q) ||
                                   n.type.toLowerCase().includes(q) ||
                                   n.moduleLabel.toLowerCase().includes(q);
                        }
                        return true;
                    });
                },

                handleFileUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.readFile(file);
                },

                handleDrop(event) {
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) this.readFile(file);
                },

                readFile(file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.parseRawJson(e.target.result);
                    };
                    reader.readAsText(file);
                },

                parseRawJson(jsonString) {
                    this.errorMessage = '';
                    this.selectedNode = null;

                    let parsed;
                    try {
                        parsed = JSON.parse(jsonString);
                    } catch (err) {
                        this.errorTitle = 'Invalid JSON Syntax';
                        this.errorMessage = 'Could not parse the state file. Make sure it is a valid JSON file (.tfstate or output from terraform/tofu show -json).';
                        return;
                    }

                    // Check for OpenTofu v1.7+ Encrypted State Payload
                    if (parsed.encryption || (parsed.meta && parsed.meta.encryption)) {
                        this.errorTitle = '🔐 OpenTofu Client-Side Encrypted State Detected';
                        this.errorMessage = 'This state file uses OpenTofu native encryption (AES-GCM). For security, decrypt it locally via CLI using "tofu show -json > decrypted.json" and drop that file here.';
                        if (!parsed.resources) return;
                    }

                    this.rawStateObject = parsed;
                    this.extractGraphFromState(parsed);
                },

                extractGraphFromState(state) {
                    const extractedNodes = [];
                    const extractedEdges = [];
                    let secretsFound = 0;

                    // Detect Engine & Format
                    const tfVersion = state.terraform_version || (state.format_version ? `Show JSON v${state.format_version}` : 'v4');
                    const isTofu = JSON.stringify(state).toLowerCase().includes('opentofu');
                    this.stateMeta.engine = (isTofu ? 'OpenTofu ' : 'Terraform ') + tfVersion;

                    // Format 1: Standard .tfstate v4 (state.resources array)
                    if (Array.isArray(state.resources)) {
                        state.resources.forEach(res => {
                            const mod = res.module ? res.module : 'root';
                            const prefix = res.module ? `${res.module}.` : '';
                            const modePrefix = res.mode === 'data' ? 'data.' : '';
                            const fullAddress = `${prefix}${modePrefix}${res.type}.${res.name}`;

                            const instances = Array.isArray(res.instances) ? res.instances : [];
                            const primaryAttrs = instances[0]?.attributes || {};
                            const deps = new Set();

                            instances.forEach(inst => {
                                if (Array.isArray(inst.dependencies)) {
                                    inst.dependencies.forEach(d => deps.add(d));
                                }
                            });

                            // Count sensitive keys
                            Object.keys(primaryAttrs).forEach(k => {
                                if (this.isSecretKey(k)) secretsFound++;
                            });

                            const style = this.getProviderStyle(res.type, res.mode);

                            extractedNodes.push({
                                id: fullAddress,
                                name: res.name,
                                type: res.type,
                                mode: res.mode || 'managed',
                                moduleLabel: mod,
                                providerBadge: style.badge,
                                accentColor: style.accent,
                                borderColor: style.border,
                                instanceCount: instances.length || 1,
                                attributes: primaryAttrs,
                                dependencies: Array.from(deps),
                            });
                        });
                    }
                    // Format 2: "terraform/tofu show -json" (state.values.root_module)
                    else if (state.values && state.values.root_module) {
                        const traverseModule = (modObj, modName = 'root') => {
                            if (Array.isArray(modObj.resources)) {
                                modObj.resources.forEach(res => {
                                    const attrs = res.values || {};
                                    Object.keys(attrs).forEach(k => {
                                        if (this.isSecretKey(k)) secretsFound++;
                                    });
                                    const style = this.getProviderStyle(res.type, res.mode);
                                    extractedNodes.push({
                                        id: res.address,
                                        name: res.name,
                                        type: res.type,
                                        mode: res.mode || 'managed',
                                        moduleLabel: modName,
                                        providerBadge: style.badge,
                                        accentColor: style.accent,
                                        borderColor: style.border,
                                        instanceCount: 1,
                                        attributes: attrs,
                                        dependencies: res.depends_on || [],
                                    });
                                });
                            }
                            if (Array.isArray(modObj.child_modules)) {
                                modObj.child_modules.forEach(child => {
                                    traverseModule(child, child.address || 'child_module');
                                });
                            }
                        };
                        traverseModule(state.values.root_module);
                    } else {
                        this.errorTitle = 'Unrecognized State Structure';
                        this.errorMessage = 'No resources array or root_module found in this JSON file.';
                        return;
                    }

                    // Normalize dependencies & build edges
                    const nodeMap = new Map(extractedNodes.map(n => [n.id, n]));
                    extractedNodes.forEach(node => {
                        const resolvedDeps = [];
                        node.dependencies.forEach(depAddr => {
                            // Direct match or suffix match
                            let target = nodeMap.get(depAddr);
                            if (!target) {
                                target = extractedNodes.find(candidate => depAddr.endsWith(`${candidate.type}.${candidate.name}`));
                            }
                            if (target && target.id !== node.id) {
                                resolvedDeps.push(target.id);
                                extractedEdges.push({
                                    id: `${node.id}->${target.id}`,
                                    from: node.id,
                                    to: target.id,
                                    isData: target.mode === 'data' || node.mode === 'data'
                                });
                            }
                        });
                        node.dependencies = resolvedDeps;
                    });

                    this.nodes = extractedNodes;
                    this.edges = extractedEdges;
                    this.secretCount = secretsFound;
                    this.relayoutGraph();
                    this.resetViewport();
                },

                relayoutGraph() {
                    const active = this.filteredNodes;
                    const activeMap = new Map(active.map(n => [n.id, n]));

                    // Compute topological depth (rank) for clean left-to-right columns
                    const depths = new Map();
                    const visiting = new Set();

                    const getDepth = (nodeId) => {
                        if (depths.has(nodeId)) return depths.get(nodeId);
                        if (visiting.has(nodeId)) return 0; // cycle guard
                        visiting.add(nodeId);

                        const node = activeMap.get(nodeId);
                        let maxParentDepth = -1;
                        if (node && node.dependencies) {
                            node.dependencies.forEach(depId => {
                                if (activeMap.has(depId)) {
                                    maxParentDepth = Math.max(maxParentDepth, getDepth(depId));
                                }
                            });
                        }
                        visiting.delete(nodeId);
                        const d = maxParentDepth + 1;
                        depths.set(nodeId, d);
                        return d;
                    };

                    active.forEach(n => getDepth(n.id));

                    // Group by depth column
                    const columns = {};
                    active.forEach(n => {
                        const col = depths.get(n.id) || 0;
                        if (!columns[col]) columns[col] = [];
                        columns[col].push(n);
                    });

                    const colGap = 330;
                    const rowGap = 104;
                    const positioned = [];
                    const coordMap = new Map();

                    Object.keys(columns).sort((a, b) => Number(a) - Number(b)).forEach(colIdx => {
                        const colNodes = columns[colIdx];
                        colNodes.forEach((node, rowIdx) => {
                            const x = Number(colIdx) * colGap + 40;
                            const y = rowIdx * rowGap + 40;
                            const item = { ...node, x, y };
                            positioned.push(item);
                            coordMap.set(node.id, item);
                        });
                    });

                    this.layoutNodes = positioned;

                    // Compute cubic Bezier SVG paths for edges
                    const newEdges = [];
                    this.edges.forEach(e => {
                        const source = coordMap.get(e.to);   // upstream dependency on left
                        const target = coordMap.get(e.from); // dependent resource on right
                        if (source && target) {
                            const x1 = source.x + 250;
                            const y1 = source.y + 38;
                            const x2 = target.x;
                            const y2 = target.y + 38;
                            const dx = Math.max(Math.abs(x2 - x1) * 0.5, 60);
                            const path = `M ${x1} ${y1} C ${x1 + dx} ${y1}, ${x2 - dx} ${y2}, ${x2} ${y2}`;
                            newEdges.push({ ...e, path });
                        }
                    });

                    this.renderedEdges = newEdges;
                },

                getProviderStyle(resourceType, mode) {
                    if (mode === 'data') {
                        return { badge: 'DATA', accent: '#a855f7', border: '#581c87' };
                    }
                    if (resourceType.startsWith('aws_')) {
                        return { badge: 'AWS', accent: '#f59e0b', border: '#78350f' };
                    }
                    if (resourceType.startsWith('azurerm_') || resourceType.startsWith('azuread_')) {
                        return { badge: 'AZURE', accent: '#0ea5e9', border: '#0c4a6e' };
                    }
                    if (resourceType.startsWith('google_')) {
                        return { badge: 'GCP', accent: '#10b981', border: '#064e3b' };
                    }
                    if (resourceType.startsWith('kubernetes_') || resourceType.startsWith('helm_')) {
                        return { badge: 'K8S', accent: '#38bdf8', border: '#1e3a8a' };
                    }
                    if (resourceType.startsWith('cloudflare_')) {
                        return { badge: 'CF', accent: '#f97316', border: '#7c2d12' };
                    }
                    return { badge: 'CORE', accent: '#6366f1', border: '#334155' };
                },

                selectNode(node) {
                    this.selectedNode = node;
                },

                isEdgeHighlighted(edge) {
                    if (!this.selectedNode) return false;
                    return edge.from === this.selectedNode.id || edge.to === this.selectedNode.id;
                },

                isSecretKey(key) {
                    const lower = String(key).toLowerCase();
                    return ['password', 'secret', 'token', 'private_key', 'access_key', 'client_secret', 'master_password', 'sensitive'].some(s => lower.includes(s));
                },

                formattedAttributes(node) {
                    if (!node || !node.attributes) return {};
                    return node.attributes;
                },

                formatAttrValue(key, val) {
                    if (val === null || val === undefined) return 'null';
                    if (this.maskSecrets && this.isSecretKey(key)) {
                        return '•••••••••••••••• (Masked Client-Side)';
                    }
                    if (typeof val === 'object') {
                        return JSON.stringify(val);
                    }
                    return String(val);
                },

                // Canvas Pan & Zoom Handlers
                startPan(e) {
                    this.isPanning = true;
                    this.startX = e.clientX - this.panX;
                    this.startY = e.clientY - this.panY;
                },
                onPan(e) {
                    if (!this.isPanning) return;
                    this.panX = e.clientX - this.startX;
                    this.panY = e.clientY - this.startY;
                },
                endPan() {
                    this.isPanning = false;
                },
                onWheel(e) {
                    const delta = e.deltaY < 0 ? 0.08 : -0.08;
                    this.zoomBy(delta);
                },
                zoomBy(delta) {
                    this.scale = Math.min(2.2, Math.max(0.3, Number((this.scale + delta).toFixed(2))));
                },
                resetViewport() {
                    this.panX = 30;
                    this.panY = 30;
                    this.scale = 0.92;
                },

                truncate(str, max) {
                    if (!str) return '';
                    return str.length > max ? str.slice(0, max - 1) + '…' : str;
                },

                // Export 1: Scrubbed .tfstate Download
                downloadScrubbedState() {
                    if (!this.rawStateObject) return;
                    const clone = JSON.parse(JSON.stringify(this.rawStateObject));

                    const scrubObject = (obj) => {
                        if (!obj || typeof obj !== 'object') return;
                        Object.keys(obj).forEach(k => {
                            if (this.isSecretKey(k) && typeof obj[k] !== 'object') {
                                obj[k] = 'REDACTED_BY_STATE_VISUALIZER';
                            } else if (typeof obj[k] === 'object') {
                                scrubObject(obj[k]);
                            }
                        });
                    };
                    scrubObject(clone);

                    const blob = new Blob([JSON.stringify(clone, null, 2)], { type: 'application/json' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'sanitized-terraform.tfstate';
                    a.click();
                    URL.revokeObjectURL(url);
                },

                // Export 2: Mermaid.js Generator
                generateMermaidCode() {
                    let lines = ['flowchart LR'];
                    const safeId = (id) => id.replace(/[^a-zA-Z0-9_]/g, '_');

                    this.filteredNodes.forEach(n => {
                        lines.push(`    ${safeId(n.id)}["${n.providerBadge}: ${n.type}\\n(${n.name})"]`);
                    });
                    this.edges.forEach(e => {
                        lines.push(`    ${safeId(e.to)} --> ${safeId(e.from)}`);
                    });
                    return lines.join('\n');
                },

                copyMermaid() {
                    navigator.clipboard.writeText('```mermaid\n' + this.generateMermaidCode() + '\n```');
                    this.copiedMermaid = true;
                    setTimeout(() => this.copiedMermaid = false, 2000);
                },

                // Export 3: Draw.io XML Generator
                downloadDrawioXML() {
                    let cells = '';
                    let idCounter = 2;
                    const idMap = {};

                    this.layoutNodes.forEach(n => {
                        const cid = idCounter++;
                        idMap[n.id] = cid;
                        cells += `<mxCell id="${cid}" value="${n.type}&#xa;${n.name}" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#1e293b;strokeColor=${n.accentColor};fontColor=#ffffff;" vertex="1" parent="1"><mxGeometry x="${n.x}" y="${n.y}" width="220" height="65" as="geometry"/></mxCell>`;
                    });

                    this.edges.forEach(e => {
                        if (idMap[e.to] && idMap[e.from]) {
                            const eid = idCounter++;
                            cells += `<mxCell id="${eid}" style="edgeStyle=orthogonalEdgeStyle;rounded=1;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#6366f1;" edge="1" parent="1" source="${idMap[e.to]}" target="${idMap[e.from]}"><mxGeometry relative="1" as="geometry"/></mxCell>`;
                        }
                    });

                    const xml = `<mxfile><diagram name="Terraform State"><mxGraphModel><root><mxCell id="0"/><mxCell id="1" parent="0"/>${cells}</root></mxGraphModel></diagram></mxfile>`;
                    const blob = new Blob([xml], { type: 'application/xml' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'terraform-architecture.drawio';
                    a.click();
                    URL.revokeObjectURL(url);
                },

                // Export 4: SVG File Download
                exportSVG() {
                    const svgEl = this.$refs.graphSvg;
                    if (!svgEl) return;
                    const serializer = new XMLSerializer();
                    const source = serializer.serializeToString(svgEl);
                    const blob = new Blob([source], { type: 'image/svg+xml;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'terraform-state-graph.svg';
                    a.click();
                    URL.revokeObjectURL(url);
                },

                resetWorkspace() {
                    this.nodes = [];
                    this.edges = [];
                    this.layoutNodes = [];
                    this.renderedEdges = [];
                    this.selectedNode = null;
                    this.rawStateObject = null;
                    this.errorMessage = '';
                },

                // 1-CLICK DEMO SAMPLES
                loadSample(sampleKey) {
                    const samples = {
                        aws_eks: {
                            version: 4,
                            terraform_version: "1.9.5",
                            resources: [
                                {
                                    module: "module.vpc",
                                    mode: "managed",
                                    type: "aws_vpc",
                                    name: "main",
                                    instances: [{ attributes: { id: "vpc-0a1b2c3d4e", cidr_block: "10.0.0.0/16", enable_dns_hostnames: true } }]
                                },
                                {
                                    module: "module.vpc",
                                    mode: "managed",
                                    type: "aws_subnet",
                                    name: "private_subnets",
                                    instances: [
                                        { attributes: { id: "subnet-111", cidr_block: "10.0.1.0/24" }, dependencies: ["module.vpc.aws_vpc.main"] },
                                        { attributes: { id: "subnet-222", cidr_block: "10.0.2.0/24" }, dependencies: ["module.vpc.aws_vpc.main"] },
                                        { attributes: { id: "subnet-333", cidr_block: "10.0.3.0/24" }, dependencies: ["module.vpc.aws_vpc.main"] }
                                    ]
                                },
                                {
                                    module: "module.security",
                                    mode: "managed",
                                    type: "aws_security_group",
                                    name: "cluster_sg",
                                    instances: [{ attributes: { id: "sg-0998877", name: "eks-cluster-sg" }, dependencies: ["module.vpc.aws_vpc.main"] }]
                                },
                                {
                                    module: "module.eks",
                                    mode: "managed",
                                    type: "aws_eks_cluster",
                                    name: "production",
                                    instances: [{
                                        attributes: { id: "prod-eks-cluster", version: "1.30", endpoint: "https://EKS.gr7.us-east-1.eks.amazonaws.com", cluster_token: "eyJhbGciOiJSUzI1NiIsImtpZCI6..." },
                                        dependencies: ["module.vpc.aws_subnet.private_subnets", "module.security.aws_security_group.cluster_sg"]
                                    }]
                                },
                                {
                                    module: "module.database",
                                    mode: "managed",
                                    type: "aws_db_instance",
                                    name: "postgres_primary",
                                    instances: [{
                                        attributes: { id: "rds-prod-pg", engine: "postgres", instance_class: "db.r6g.large", master_password: "SuperSecretProdPassword2026!" },
                                        dependencies: ["module.vpc.aws_subnet.private_subnets", "module.security.aws_security_group.cluster_sg"]
                                    }]
                                },
                                {
                                    module: "module.ingress",
                                    mode: "managed",
                                    type: "kubernetes_ingress_v1",
                                    name: "app_gateway",
                                    instances: [{
                                        attributes: { id: "default/app-ingress", ingress_class_name: "alb" },
                                        dependencies: ["module.eks.aws_eks_cluster.production", "module.database.aws_db_instance.postgres_primary"]
                                    }]
                                }
                            ]
                        },
                        multicloud: {
                            version: 4,
                            terraform_version: "1.8.2",
                            resources: [
                                {
                                    mode: "data",
                                    type: "aws_caller_identity",
                                    name: "current",
                                    instances: [{ attributes: { account_id: "123456789012", arn: "arn:aws:iam::123456789012:root" } }]
                                },
                                {
                                    module: "module.storage",
                                    mode: "managed",
                                    type: "aws_s3_bucket",
                                    name: "assets_Global",
                                    instances: [{ attributes: { bucket: "prod-global-assets-bucket", region: "us-east-1" }, dependencies: ["data.aws_caller_identity.current"] }]
                                },
                                {
                                    module: "module.gcp_analytics",
                                    mode: "managed",
                                    type: "google_bigquery_dataset",
                                    name: "events_warehouse",
                                    instances: [{ attributes: { dataset_id: "analytics_prod", location: "US", access_token: "ya29.a0AfH6SMBx..." }, dependencies: ["module.storage.aws_s3_bucket.assets_Global"] }]
                                },
                                {
                                    module: "module.cdn",
                                    mode: "managed",
                                    type: "cloudflare_record",
                                    name: "edge_dns",
                                    instances: [{ attributes: { name: "cdn.example.com", type: "CNAME", api_token: "cf_secret_token_99812" }, dependencies: ["module.storage.aws_s3_bucket.assets_Global"] }]
                                }
                            ]
                        },
                        opentofu_encrypted: {
                            version: 4,
                            terraform_version: "1.8.0-opentofu",
                            encryption: {
                                key_provider: "pbkdf2",
                                method: "aes_gcm"
                            },
                            resources: [
                                {
                                    module: "module.tofu_core",
                                    mode: "managed",
                                    type: "azurerm_resource_group",
                                    name: "main_rg",
                                    instances: [{ attributes: { name: "rg-opentofu-prod", location: "eastus" } }]
                                },
                                {
                                    module: "module.tofu_core",
                                    mode: "managed",
                                    type: "azurerm_kubernetes_cluster",
                                    name: "aks_cluster",
                                    instances: [{
                                        attributes: { name: "aks-tofu-cluster", kubernetes_version: "1.30", client_secret: "azure-sp-secret-value-991" },
                                        dependencies: ["module.tofu_core.azurerm_resource_group.main_rg"]
                                    }]
                                }
                            ]
                        }
                    };

                    this.parseRawJson(JSON.stringify(samples[sampleKey]));
                }
            };
        }
    </script>
</div>