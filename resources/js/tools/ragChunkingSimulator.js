document.addEventListener('alpine:init', () => {
    Alpine.data('ragChunkingSimulator', () => ({
        source: '',
        chunkSize: 500,
        overlap: 50,
        measureMode: 'characters',
        charsPerToken: 4,
        embeddingPrice: 0.02,
        tinyThreshold: 40,
        selectedStrategies: ['fixed', 'recursive', 'sentence'],
        activeStrategy: 'fixed',
        activeChunkIndex: 0,
        regexSeparator: '\\n\\n|\\n|(?<=[.!?])\\s+',
        recursiveSeparators: '\\n\\n,\\n, ,',
        previewLimit: 500,
        tokenizerMode: 'approximate',
        codeLanguage: 'python',
        htmlSplitMode: 'elements',
        jsonSplitMode: 'containers',
        tableRowsPerChunk: 8,
        parentChunkSize: 1600,
        childChunkSize: 400,
        retrievalQuery: '',
        retrievalTopK: 5,
        contextBudget: 4000,
        contextReservedTokens: 500,
        embeddingDimensions: 1536,
        bytesPerDimension: 4,
        metadataBytesPerChunk: 512,
        customMetadataJson: '{\n  \"collection\": \"knowledge-base\"\n}',
        experimentName: 'RAG chunking experiment',
        experimentHistory: [],
        selectedPreset: 'balanced',
        showAdvanced: true,
        metadataSource: 'user-input',
        metadataPage: '',
        metadataSection: '',
        error: '',
        notice: '',
        fileName: '',
        maxFileBytes: 5 * 1024 * 1024,
        samples: {
            rag: `# Retrieval-Augmented Generation (RAG)

Retrieval-augmented generation combines information retrieval with language generation. A retriever searches a knowledge base for relevant passages, then a language model uses those passages to answer a query.

## Why chunking matters

Documents are usually split into smaller chunks before embedding and indexing. Chunk size affects context, retrieval precision, embedding cost, and how much information fits into a model's context window.

## Common strategies

Fixed-size chunking splits text at a configured length. Recursive splitting tries preferred separators such as paragraphs, newlines, and spaces before falling back to smaller boundaries. Sentence-aware chunking tries to keep sentences intact, while Markdown-aware chunking uses headings and section boundaries.

## Overlap

Chunk overlap repeats some text from one chunk in the next. It can preserve context near boundaries, but it also increases embedding tokens, index size, and duplicated retrieval results. The useful amount depends on the document and retrieval task.`,
            markdown: `# API Guide

## Authentication
Send a bearer token in the Authorization header. Keep credentials out of source control.

## Request
Use a JSON request body with the required fields. Validate inputs before sending the request.

### Example
\`\`\`json
{
  "name": "example",
  "enabled": true
}
\`\`\`

## Response
The server returns a JSON object with a status code and a response body. Handle errors explicitly.`,
            code: `function splitIntoChunks(text, size, overlap) {
    const chunks = [];
    let start = 0;

    while (start < text.length) {
        const end = Math.min(start + size, text.length);
        chunks.push({ start, end, text: text.slice(start, end) });

        if (end === text.length) break;
        start = Math.max(start + 1, end - overlap);
    }

    return chunks;
}

// Keep chunk offsets so a retrieval result can be traced
// back to its original source document.`
        },

        init() {
            this.source = this.samples.rag;
            this.loadExperimentHistory();
            try {
                const match = window.location.hash.match(/(?:^#|&)rag-settings=([^&]+)/);
                if (match) this.applySettings(JSON.parse(decodeURIComponent(escape(atob(match[1])))));
            } catch { /* Ignore invalid share settings and keep defaults. */ }

            if (typeof this.$watch === 'function') {
                const syncBounds = () => {
                    const maxOverlap = Math.max(0, Math.floor(Number(this.chunkSize) || 1) - 1);
                    if (Number(this.overlap) > maxOverlap) this.overlap = maxOverlap;
                    if (Number(this.overlap) < 0) this.overlap = 0;
                    const count = this.activeResult?.chunks?.length || 0;
                    if (count > 0 && this.activeChunkIndex >= count) {
                        this.activeChunkIndex = count - 1;
                    } else if (count === 0 || this.activeChunkIndex < 0) {
                        this.activeChunkIndex = 0;
                    }
                };
                this.$watch('chunkSize', syncBounds);
                this.$watch('overlap', syncBounds);
                this.$watch('measureMode', syncBounds);
                this.$watch('tokenizerMode', syncBounds);
                this.$watch('charsPerToken', syncBounds);
                this.$watch('source', syncBounds);
            }
        },

        get strategyOptions() {
            return [
                { id: 'fixed', label: 'Fixed size' },
                { id: 'recursive', label: 'Recursive' },
                { id: 'sentence', label: 'Sentence-aware' },
                { id: 'paragraph', label: 'Paragraph-aware' },
                { id: 'markdown', label: 'Markdown-aware' },
                { id: 'heading', label: 'Heading-based' },
                { id: 'regex', label: 'Regex-based' },
                { id: 'word', label: 'Word-based' },
                { id: 'code', label: 'Code-aware' },
                { id: 'html', label: 'HTML-aware' },
                { id: 'json', label: 'JSON-aware' },
                { id: 'table', label: 'Table-aware' }
            ];
        },

        get activeResult() {
            return this.results.find(r => r.strategy === this.activeStrategy) || this.results[0] || null;
        },

        get results() {
            if (!this.source) return [];
            return this.selectedStrategies.map(strategy => this.buildResult(strategy)).filter(Boolean);
        },

        get activeChunk() {
            const chunks = this.activeResult?.chunks || [];
            if (!chunks.length) return null;
            const safeIndex = Math.min(Math.max(0, Number(this.activeChunkIndex) || 0), chunks.length - 1);
            return chunks[safeIndex] || null;
        },

        get allChunks() {
            return this.results.flatMap(result => result.chunks);
        },

        get charCount() {
            return this.source.length;
        },

        get wordCount() {
            return this.words(this.source).length;
        },

        get estimatedSourceTokens() {
            return this.countTokens(this.source);
        },

        get totalOverlapChars() {
            return this.activeResult?.chunks?.reduce((sum, chunk) => sum + chunk.overlapChars, 0) || 0;
        },

        get overlapDuplicationPercent() {
            if (!this.source.length) return 0;
            return Math.round((this.totalOverlapChars / this.source.length) * 1000) / 10;
        },

        get totalEmbeddingTokens() {
            return this.activeResult?.chunks?.reduce((sum, chunk) => sum + chunk.estimatedTokens, 0) || 0;
        },

        get estimatedCost() {
            return (this.totalEmbeddingTokens / 1000000) * Math.max(0, Number(this.embeddingPrice) || 0);
        },

        words(text) {
            const out = [];
            if (typeof Intl !== 'undefined' && Intl.Segmenter) {
                const segmenter = new Intl.Segmenter(undefined, { granularity: 'word' });
                for (const item of segmenter.segment(text)) {
                    if (item.isWordLike) out.push({ text: item.segment, start: item.index, end: item.index + item.segment.length });
                }
                return out;
            }
            const re = /\S+/gu;
            let match;
            while ((match = re.exec(text)) !== null) out.push({ text: match[0], start: match.index, end: match.index + match[0].length });
            return out;
        },

        measure(text) {
            if (this.measureMode === 'words') return this.words(text).length;
            if (this.measureMode === 'tokens') return this.countTokens(text);
            return text.length;
        },

        countTokens(text) {
            if (this.tokenizerMode === 'whitespace') return (String(text).trim().match(/\S+/gu) || []).length;
            if (this.tokenizerMode === 'regex') return (String(text).match(/[\p{L}\p{N}]+|[^\s\p{L}\p{N}]/gu) || []).length;
            return Math.ceil(String(text).length / Math.max(1, Number(this.charsPerToken) || 4));
        },

        indexAtMeasure(text, start, target) {
            if (target <= 0) return start;
            const slice = text.slice(start);
            if (this.measureMode === 'characters') return Math.min(text.length, start + target);
            if (this.measureMode === 'tokens') {
                if (this.tokenizerMode === 'approximate') return Math.min(text.length, start + Math.max(1, Math.floor(target * Math.max(1, Number(this.charsPerToken) || 4))));
                const rest = text.slice(start);
                const re = this.tokenizerMode === 'whitespace' ? /\S+/gu : /[\p{L}\p{N}]+|[^\s\p{L}\p{N}]/gu;
                let match, count = 0, end = start;
                while ((match = re.exec(rest)) !== null) {
                    count++; end = start + match.index + match[0].length;
                    if (count >= target) break;
                }
                return count ? end : Math.min(text.length, start + 1);
            }
            const re = /\S+/gu;
            let match, count = 0, end = start;
            while ((match = re.exec(slice)) !== null) {
                count++;
                end = start + match.index + match[0].length;
                if (count >= target) break;
            }
            return count ? end : Math.min(text.length, start + target);
        },

        trimRange(text, start, end) {
            while (start < end && /\s/u.test(text[start])) start++;
            while (end > start && /\s/u.test(text[end - 1])) end--;
            return { start, end };
        },

        baseRanges(strategy) {
            const text = this.source;
            const size = Math.max(1, Math.floor(Number(this.chunkSize) || 1));
            const overlap = Math.max(0, Math.min(Math.floor(Number(this.overlap) || 0), size - 1));
            const ranges = [];

            if (strategy === 'fixed' || strategy === 'word') {
                if (this.measureMode === 'words' || strategy === 'word') {
                    const tokens = this.words(text);
                    let i = 0;
                    const wordSize = strategy === 'word' ? size : size;
                    const wordOverlap = strategy === 'word' ? overlap : (this.measureMode === 'words' ? overlap : 0);
                    while (i < tokens.length) {
                        const first = tokens[i];
                        const last = tokens[Math.min(tokens.length - 1, i + wordSize - 1)];
                        ranges.push({ start: first.start, end: last.end });
                        if (last === tokens[tokens.length - 1]) break;
                        i = Math.max(i + 1, i + wordSize);
                    }
                    return ranges;
                }

                let start = 0;
                while (start < text.length) {
                    let end = this.indexAtMeasure(text, start, size);
                    if (end <= start) end = Math.min(text.length, start + 1);
                    ranges.push({ start, end });
                    if (end >= text.length) break;
                    start = end;
                }
                return ranges;
            }

            if (['code', 'html', 'json', 'table'].includes(strategy)) {
                return this.packSegments(this.structuralSegments(strategy), size);
            }

            let separators = [];
            if (strategy === 'sentence') separators = ['(?<=[.!?])\\s+'];
            if (strategy === 'paragraph') separators = ['\\n\\s*\\n'];
            if (strategy === 'markdown') separators = ['(?=^#{1,6}\\s)', '\\n\\s*\\n', '\\n'];
            if (strategy === 'heading') separators = ['(?=^#{1,6}\\s)'];
            if (strategy === 'regex') separators = [this.regexSeparator || '\\n\\s*\\n'];
            if (strategy === 'recursive') {
                separators = String(this.recursiveSeparators || '\\n\\n,\\n, ,')
                    .split(',')
                    .map(s => s.trim())
                    .filter(Boolean)
                    .map(s => s.replace(/\\\\n/g, '\\n').replace(/\\n/g, '\n'));
            }

            let segments = [{ start: 0, end: text.length }];
            if (strategy === 'sentence' && typeof Intl !== 'undefined' && Intl.Segmenter) {
                const segmenter = new Intl.Segmenter(undefined, { granularity: 'sentence' });
                const sentenceRanges = [...segmenter.segment(text)].map(item => ({ start: item.index, end: item.index + item.segment.length }));
                return this.packSegments(sentenceRanges, size);
            }
            if (strategy === 'heading' || strategy === 'markdown') {
                const headingRe = /^#{1,6}\s+.*$/gm;
                const starts = [];
                let m;
                while ((m = headingRe.exec(text)) !== null) starts.push(m.index);
                if (starts.length) {
                    segments = [];
                    if (starts[0] > 0) segments.push({ start: 0, end: starts[0] });
                    starts.forEach((start, i) => segments.push({ start, end: starts[i + 1] ?? text.length }));
                }
                if (strategy === 'heading') return this.packSegments(segments, size);
            }

            if (strategy === 'recursive') {
                // Recursively split oversized ranges using the configured ordered separators.
                const splitRecursively = (range, depth) => {
                    const raw = text.slice(range.start, range.end);
                    if (this.measure(raw) <= size || depth >= separators.length) return [range];
                    const separator = separators[depth];
                    try {
                        const re = new RegExp(separator, 'gmu');
                        const cuts = [];
                        let match;
                        while ((match = re.exec(raw)) !== null) {
                            const cut = match.index + (match[0].length === 0 ? 1 : 0);
                            if (cut > 0 && cut < raw.length) cuts.push(cut);
                            if (match[0].length === 0) re.lastIndex++;
                        }
                        if (!cuts.length) return splitRecursively(range, depth + 1);
                        const boundaries = [0, ...cuts, raw.length];
                        const parts = [];
                        for (let i = 0; i < boundaries.length - 1; i++) {
                            const a = boundaries[i], b = boundaries[i + 1];
                            if (b > a) parts.push(...splitRecursively({ start: range.start + a, end: range.start + b }, depth + 1));
                        }
                        return parts;
                    } catch {
                        return [range];
                    }
                };
                segments = splitRecursively({ start: 0, end: text.length }, 0);
                return this.packSegments(segments, size);
            }

            if (strategy === 'sentence' || strategy === 'paragraph' || strategy === 'regex') {
                try {
                    const re = new RegExp(separators[0], 'gmu');
                    const cuts = [];
                    let m;
                    while ((m = re.exec(text)) !== null) {
                        const cut = m.index + (m[0].length === 0 ? 1 : 0);
                        if (cut > 0 && cut < text.length) cuts.push(cut);
                        if (m[0].length === 0) re.lastIndex++;
                    }
                    const boundaries = [0, ...cuts, text.length];
                    segments = [];
                    for (let i = 0; i < boundaries.length - 1; i++) {
                        if (boundaries[i + 1] > boundaries[i]) segments.push({ start: boundaries[i], end: boundaries[i + 1] });
                    }
                } catch (e) {
                    this.error = `Invalid regular expression: ${e.message}`;
                    return [];
                }
            }

            return this.packSegments(segments, size);
        },

        structuralSegments(strategy) {
            const text = this.source;
            const starts = new Set([0, text.length]);
            let re;
            if (strategy === 'code') {
                re = this.codeLanguage === 'javascript'
                    ? /^\s*(?=(?:export\s+)?(?:async\s+)?function\s+|(?:export\s+)?class\s+|(?:export\s+)?const\s+\w+\s*=\s*(?:async\s*)?\()/gm
                    : /^\s*(?=(?:async\s+)?def\s+|class\s+|function\s+|export\s+(?:default\s+)?(?:function|class)\b)/gm;
            } else if (strategy === 'html') {
                re = /(?=<(?:section|article|main|header|footer|nav|div|p|h[1-6]|li|table|pre|code|script|style)\b)/gi;
            } else if (strategy === 'table') {
                re = /^\s*\|.*\|\s*$/gm;
            } else {
                // Split JSON on structural commas and container boundaries while retaining valid source slices.
                let depth = 0, inString = false, escaped = false;
                for (let i = 0; i < text.length; i++) {
                    const ch = text[i];
                    if (inString) { if (escaped) escaped = false; else if (ch === '\\') escaped = true; else if (ch === '"') inString = false; continue; }
                    if (ch === '"') { inString = true; continue; }
                    if (ch === '{' || ch === '[') { if (i > 0) starts.add(i); depth++; }
                    if (ch === '}' || ch === ']') { depth = Math.max(0, depth - 1); starts.add(i + 1); }
                    if (ch === ',' && depth > 0) starts.add(i + 1);
                }
                return this.rangesFromStarts([...starts]);
            }
            if (strategy === 'table') {
                const rows = [];
                let rowMatch;
                while ((rowMatch = re.exec(text)) !== null) {
                    rows.push({ start: rowMatch.index, end: rowMatch.index + rowMatch[0].length });
                    if (rowMatch[0].length === 0) re.lastIndex++;
                }
                if (rows.length) {
                    const groups = [];
                    const rowLimit = Math.max(1, Number(this.tableRowsPerChunk) || 8);
                    for (let i = 0; i < rows.length; i += rowLimit) {
                        groups.push({ start: rows[i].start, end: rows[Math.min(rows.length - 1, i + rowLimit - 1)].end });
                    }
                    return groups;
                }
            }
            let m;
            while ((m = re.exec(text)) !== null) {
                const at = m.index + (/^\s*$/.test(m[0]) ? m[0].length : 0);
                if (at > 0 && at < text.length) starts.add(at);
                if (m[0].length === 0) re.lastIndex++;
            }
            return this.rangesFromStarts([...starts]);
        },

        rangesFromStarts(values) {
            const points = [...new Set(values)].filter(n => n >= 0 && n <= this.source.length).sort((a, b) => a - b);
            const ranges = [];
            for (let i = 0; i < points.length - 1; i++) {
                if (points[i + 1] > points[i]) ranges.push({ start: points[i], end: points[i + 1] });
            }
            return ranges;
        },

        packSegments(segments, size) {
            const text = this.source;
            const packed = [];
            let current = null;

            const flush = () => {
                if (current && current.end > current.start) packed.push(current);
                current = null;
            };

            for (const segment of segments) {
                let partStart = segment.start;
                while (partStart < segment.end) {
                    let partEnd = segment.end;
                    if (this.measure(text.slice(partStart, partEnd)) > size) {
                        partEnd = this.indexAtMeasure(text, partStart, size);
                        if (partEnd <= partStart) partEnd = Math.min(segment.end, partStart + 1);
                    }
                    const part = this.trimRange(text, partStart, partEnd);
                    if (part.end > part.start) {
                        if (!current) current = { start: part.start, end: part.end };
                        else if (this.measure(text.slice(current.start, part.end)) <= size) current.end = part.end;
                        else {
                            flush();
                            current = { start: part.start, end: part.end };
                        }
                    }
                    partStart = partEnd;
                }
            }
            flush();
            return packed;
        },

        buildResult(strategy) {
            this.error = '';
            const ranges = this.baseRanges(strategy);
            if (!ranges?.length) return { strategy, label: this.labelFor(strategy), chunks: [], stats: this.statsFor([]) };

            const size = Math.max(1, Math.floor(Number(this.chunkSize) || 1));
            const overlap = Math.max(0, Math.min(Math.floor(Number(this.overlap) || 0), size - 1));
            const chunks = ranges.map((range, index) => {
                let start = range.start;
                let overlapStart = start;
                if (index > 0 && overlap > 0) {
                    const prev = ranges[index - 1];
                    // Extend the current chunk backward so overlap is counted exactly once.
                    if (this.measureMode === 'characters') overlapStart = Math.max(prev.start, start - overlap);
                    else if (this.measureMode === 'tokens') overlapStart = Math.max(prev.start, start - overlap * Math.max(1, Number(this.charsPerToken) || 4));
                    else {
                        const preceding = this.source.slice(prev.start, start);
                        const ws = this.words(preceding);
                        overlapStart = ws.length > overlap ? prev.start + ws[ws.length - overlap].start : prev.start;
                    }
                    start = Math.min(start, overlapStart);
                }
                const actualText = this.source.slice(start, range.end);
                const previousEnd = index > 0 ? ranges[index - 1].end : start;
                const overlapChars = index > 0 ? Math.max(0, Math.min(previousEnd, range.end) - start) : 0;
                const content = this.source.slice(range.start, range.end);
                const sizeValue = this.measure(content);
                const warnings = [];
                if (sizeValue > size) warnings.push('Over configured size');
                if (sizeValue < Math.max(1, Number(this.tinyThreshold) || 1)) warnings.push('Tiny chunk');
                if (/^#{1,6}\s+[^\n]*$/m.test(content.trim()) && !/\n\S/m.test(content.trim())) warnings.push('Heading may be separated from its content');
                if (/[.!?]\s*$/.test(content) === false && range.end < this.source.length) warnings.push('Boundary may split a sentence');
                return {
                    id: `chunk-${String(index + 1).padStart(3, '0')}`,
                    index, start, end: range.end, text: actualText, coreStart: range.start,
                    coreEnd: range.end, size: sizeValue, estimatedTokens: this.countTokens(actualText),
                    overlapChars, warnings, metadata: {
                        source: this.metadataSource || 'user-input',
                        page: this.metadataPage || null,
                        section: this.metadataSection || null
                    }
                };
            });

            return { strategy, label: this.labelFor(strategy), chunks, stats: this.statsFor(chunks) };
        },

        statsFor(chunks) {
            if (!chunks.length) return { count: 0, min: 0, max: 0, avg: 0, variance: 0, tokens: 0, overlap: 0, cost: 0 };
            const sizes = chunks.map(c => c.size);
            const avg = sizes.reduce((a, b) => a + b, 0) / sizes.length;
            const variance = sizes.reduce((sum, n) => sum + ((n - avg) ** 2), 0) / sizes.length;
            const tokens = chunks.reduce((sum, c) => sum + c.estimatedTokens, 0);
            const overlap = chunks.reduce((sum, c) => sum + c.overlapChars, 0);
            return {
                count: chunks.length, min: Math.min(...sizes), max: Math.max(...sizes),
                avg: Math.round(avg * 10) / 10, variance: Math.round(variance * 10) / 10,
                tokens, overlap, cost: (tokens / 1000000) * Math.max(0, Number(this.embeddingPrice) || 0)
            };
        },

        labelFor(strategy) {
            return this.strategyOptions.find(s => s.id === strategy)?.label || strategy;
        },

        toggleStrategy(id) {
            if (this.selectedStrategies.includes(id)) {
                if (this.selectedStrategies.length === 1) return;
                this.selectedStrategies = this.selectedStrategies.filter(s => s !== id);
            } else {
                this.selectedStrategies = [...this.selectedStrategies, id];
            }
            if (!this.selectedStrategies.includes(this.activeStrategy)) this.activeStrategy = this.selectedStrategies[0];
            this.activeChunkIndex = 0;
        },

        selectStrategy(id) {
            this.activeStrategy = id;
            this.activeChunkIndex = 0;
        },

        selectChunk(index) {
            const count = this.activeResult?.chunks?.length || 0;
            if (!count) {
                this.activeChunkIndex = 0;
                return;
            }
            this.activeChunkIndex = Math.min(Math.max(0, Number(index) || 0), count - 1);
        },

        sourceSegments() {
            const result = this.activeResult;
            if (!result || !this.source.length) return [{ text: this.source, type: 'plain', active: false, start: 0, end: this.source.length, chunkIndex: null, chunkIds: [], parity: 0, isChunkStart: false, isChunkEnd: false }];
            const cuts = new Set([0, this.source.length]);
            result.chunks.forEach(c => { cuts.add(Math.max(0, c.start)); cuts.add(Math.min(this.source.length, c.end)); });
            const points = [...cuts].sort((a, b) => a - b);
            const active = this.activeChunk;
            const segments = [];
            for (let i = 0; i < points.length - 1; i++) {
                const start = points[i], end = points[i + 1];
                if (end <= start) continue;
                const cover = result.chunks.filter(c => c.start < end && c.end > start);
                const isActive = active && active.start < end && active.end > start;
                const targetChunk = (active && cover.find(c => c.index === active.index)) || cover[cover.length - 1] || null;
                segments.push({
                    text: this.source.slice(start, end),
                    type: cover.length > 1 ? 'overlap' : cover.length ? 'chunk' : 'plain',
                    active: Boolean(isActive),
                    start,
                    end,
                    chunkIndex: targetChunk ? targetChunk.index : null,
                    chunkIds: cover.map(c => c.id),
                    parity: cover.length ? (cover[0].index % 2) : 0,
                    isChunkStart: cover.some(c => c.start === start),
                    isChunkEnd: cover.some(c => c.end === end)
                });
            }
            return segments;
        },

        async copyText(text) {
            try {
                await navigator.clipboard.writeText(text);
                this.notice = 'Copied to clipboard';
            } catch {
                this.notice = 'Clipboard access was blocked by the browser.';
            }
            setTimeout(() => this.notice = '', 2500);
        },

        async copyChunk(chunk) {
            if (chunk) await this.copyText(chunk.text);
        },

        async copyAll() {
            const chunks = this.activeResult?.chunks || [];
            await this.copyText(chunks.map(c => c.text).join('\n\n--- CHUNK ---\n\n'));
        },

        exportFile(content, filename, type) {
            const blob = new Blob([content], { type });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = filename; a.click();
            URL.revokeObjectURL(url);
        },

        exportJSON() {
            this.exportFile(JSON.stringify(this.exportPayload(), null, 2), 'rag-chunks.json', 'application/json');
        },

        exportJSONL() {
            const rows = this.exportPayload().chunks;
            this.exportFile(rows.map(row => JSON.stringify(row)).join('\n'), 'rag-chunks.jsonl', 'application/x-ndjson');
        },

        exportCSV() {
            const rows = this.exportPayload().chunks;
            const fields = ['id', 'strategy', 'start', 'end', 'size', 'estimatedTokens', 'overlapChars', 'text', 'source', 'page', 'section'];
            const quote = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
            const lines = [fields.join(',')];
            rows.forEach(row => lines.push(fields.map(field => quote(field === 'strategy' ? row.strategy : field === 'source' || field === 'page' || field === 'section' ? row.metadata[field] : row[field])).join(',')));
            this.exportFile(lines.join('\r\n'), 'rag-chunks.csv', 'text/csv;charset=utf-8');
        },

        exportTXT() {
            const text = (this.activeResult?.chunks || []).map(c => `# ${c.id} | offsets ${c.start}-${c.end} | ${c.size} ${this.measureMode}\n${c.text}`).join('\n\n------------------------------\n\n');
            this.exportFile(text, 'rag-chunks.txt', 'text/plain;charset=utf-8');
        },

        exportPayload() {
            return {
                tool: 'AabiTech RAG Chunking Simulator',
                strategy: this.activeStrategy,
                settings: {
                    chunkSize: Number(this.chunkSize), overlap: Number(this.overlap),
                    measureMode: this.measureMode, tokenizerMode: this.tokenizerMode, charsPerToken: Number(this.charsPerToken)
                },
                sourceLength: this.source.length,
                chunks: (this.activeResult?.chunks || []).map(chunk => ({
                    ...chunk, strategy: this.activeStrategy,
                    metadata: { ...chunk.metadata, ...this.customMetadata }
                }))
            };
        },

        loadSample(key) {
            this.source = this.samples[key] || this.samples.rag;
            this.fileName = '';
            this.error = '';
            this.notice = `Loaded ${key} sample`;
            this.activeChunkIndex = 0;
        },

        clearInput() {
            this.source = '';
            this.fileName = '';
            this.error = '';
            this.notice = '';
            this.activeChunkIndex = 0;
        },

        reset() {
            this.source = this.samples.rag;
            this.chunkSize = 500;
            this.overlap = 50;
            this.measureMode = 'characters';
            this.charsPerToken = 4;
            this.embeddingPrice = 0.02;
            this.tinyThreshold = 40;
            this.selectedStrategies = ['fixed', 'recursive', 'sentence'];
            this.activeStrategy = 'fixed';
            this.activeChunkIndex = 0;
            this.regexSeparator = '\\n\\n|\\n|(?<=[.!?])\\s+';
            this.recursiveSeparators = '\\n\\n,\\n, ,';
            this.previewLimit = 500;
            this.tokenizerMode = 'approximate';
            this.codeLanguage = 'python';
            this.tableRowsPerChunk = 8;
            this.parentChunkSize = 1600;
            this.childChunkSize = 400;
            this.retrievalQuery = '';
            this.retrievalTopK = 5;
            this.contextBudget = 4000;
            this.contextReservedTokens = 500;
            this.embeddingDimensions = 1536;
            this.bytesPerDimension = 4;
            this.metadataBytesPerChunk = 512;
            this.customMetadataJson = '{\n  \"collection\": \"knowledge-base\"\n}';
            this.selectedPreset = 'balanced';
            this.error = '';
            this.notice = 'Settings reset';
        },

        async importFile(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (file.size > this.maxFileBytes) {
                this.error = 'File is larger than the 5 MB Phase 1 import limit.';
                event.target.value = '';
                return;
            }
            if (!/\.(txt|md|markdown)$/i.test(file.name)) {
                this.error = 'Choose a .txt, .md, or .markdown file.';
                event.target.value = '';
                return;
            }
            try {
                this.source = await file.text();
                this.fileName = file.name;
                this.error = '';
                this.notice = `Imported ${file.name} locally`;
                this.activeChunkIndex = 0;
            } catch {
                this.error = 'The selected file could not be read.';
            }
            event.target.value = '';
        },

        get parentChildResult() {
            if (!this.source.trim()) return { parents: [], children: [] };
            const oldMode = this.measureMode;
            const parentSize = Math.max(1, Number(this.parentChunkSize) || 1600);
            const childSize = Math.max(1, Number(this.childChunkSize) || 400);
            const parents = [];
            let start = 0;
            while (start < this.source.length) {
                let end = this.indexAtMeasure(this.source, start, parentSize);
                if (end <= start) end = Math.min(this.source.length, start + parentSize);
                parents.push({ id: `parent-${String(parents.length + 1).padStart(3, '0')}`, start, end, text: this.source.slice(start, end), children: [] });
                start = end;
            }
            for (const parent of parents) {
                let childStart = parent.start;
                while (childStart < parent.end) {
                    let childEnd = this.indexAtMeasure(this.source, childStart, childSize);
                    childEnd = Math.min(parent.end, Math.max(childStart + 1, childEnd));
                    const child = { id: `child-${String(parent.children.length + 1).padStart(3, '0')}`, parentId: parent.id, start: childStart, end: childEnd, text: this.source.slice(childStart, childEnd), estimatedTokens: this.countTokens(this.source.slice(childStart, childEnd)) };
                    parent.children.push(child); childStart = childEnd;
                }
            }
            return { parents, children: parents.flatMap(p => p.children) };
        },

        get chunkHistogram() {
            const chunks = this.activeResult?.chunks || [];
            if (!chunks.length) return [];
            const max = Math.max(...chunks.map(c => c.size));
            const bucketSize = Math.max(1, Math.ceil(max / 6));
            return Array.from({ length: 6 }, (_, i) => {
                const min = i * bucketSize;
                const maxValue = (i + 1) * bucketSize;
                const count = chunks.filter(c => c.size >= min && (i === 5 ? c.size <= maxValue : c.size < maxValue)).length;
                return { label: `${min}–${maxValue}`, count, width: Math.max(2, Math.round(count / chunks.length * 100)) };
            });
        },

        get contextWindowResult() {
            const chunks = this.activeResult?.chunks || [];
            const available = Math.max(0, Number(this.contextBudget) - Number(this.contextReservedTokens || 0));
            let used = 0, selected = [];
            for (const chunk of chunks) {
                if (used + chunk.estimatedTokens > available) continue;
                selected.push(chunk); used += chunk.estimatedTokens;
            }
            return { available, used, remaining: Math.max(0, available - used), selected, percent: available ? Math.min(100, Math.round(used / available * 100)) : 0 };
        },

        scoreChunk(chunk, query) {
            const terms = (String(query).toLowerCase().match(/[\p{L}\p{N}_-]+/gu) || []).filter(t => t.length > 1);
            const content = chunk.text.toLowerCase();
            if (!terms.length) return { score: 0, matched: [] };
            const matched = terms.filter(term => content.includes(term));
            const uniqueRatio = new Set(matched).size / new Set(terms).size;
            const density = matched.reduce((n, term) => n + Math.min(3, content.split(term).length - 1), 0);
            return { score: Math.round((uniqueRatio * 70 + Math.min(30, density * 5)) * 100) / 100, matched };
        },

        get retrievalResults() {
            const query = String(this.retrievalQuery || '').trim();
            if (!query || !this.activeResult) return [];
            return this.activeResult.chunks.map(chunk => ({ ...chunk, ...this.scoreChunk(chunk, query) }))
                .filter(row => row.score > 0).sort((a, b) => b.score - a.score || a.index - b.index)
                .slice(0, Math.max(1, Number(this.retrievalTopK) || 5));
        },

        get nearDuplicateGroups() {
            const chunks = this.activeResult?.chunks || [];
            const groups = [];
            const normalize = text => text.toLowerCase().replace(/\s+/g, ' ').replace(/[^\p{L}\p{N} ]/gu, '').trim();
            for (let i = 0; i < chunks.length; i++) {
                const a = normalize(chunks[i].text);
                if (a.length < 30) continue;
                for (let j = i + 1; j < chunks.length; j++) {
                    const b = normalize(chunks[j].text);
                    if (b.length < 30) continue;
                    const shorter = a.length <= b.length ? a : b;
                    const longer = a.length > b.length ? a : b;
                    const similarity = shorter.length / longer.length;
                    if (similarity >= 0.85 && (longer.includes(shorter) || a.slice(0, 80) === b.slice(0, 80))) groups.push({ a: chunks[i].id, b: chunks[j].id, similarity: Math.round(similarity * 100) });
                }
            }
            return groups.slice(0, 20);
        },

        get contextPreservationScore() {
            const chunks = this.activeResult?.chunks || [];
            if (!chunks.length) return 0;
            let penalty = 0;
            for (const chunk of chunks) {
                if (chunk.warnings.some(w => w.toLowerCase().includes('heading'))) penalty += 5;
                if (chunk.warnings.some(w => w.toLowerCase().includes('boundary'))) penalty += 2;
                if (chunk.warnings.includes('Tiny chunk')) penalty += 1;
                if (chunk.warnings.includes('Over configured size')) penalty += 1;
            }
            return Math.max(0, Math.round(100 - penalty / chunks.length));
        },

        get indexEstimate() {
            const chunks = this.activeResult?.chunks || [];
            const vectorsBytes = chunks.length * Math.max(1, Number(this.embeddingDimensions) || 1536) * Math.max(1, Number(this.bytesPerDimension) || 4);
            const metadataBytes = chunks.length * Math.max(0, Number(this.metadataBytesPerChunk) || 0);
            const totalBytes = vectorsBytes + metadataBytes;
            return { chunks: chunks.length, vectorsBytes, metadataBytes, totalBytes, totalMiB: totalBytes / (1024 * 1024) };
        },

        get parentChildRetrievalResults() {
            const query = String(this.retrievalQuery || '').trim();
            if (!query) return [];
            const model = this.parentChildResult;
            return model.children.map(child => ({ ...child, ...this.scoreChunk(child, query), parent: model.parents.find(p => p.id === child.parentId) }))
                .filter(row => row.score > 0).sort((a, b) => b.score - a.score).slice(0, Math.max(1, Number(this.retrievalTopK) || 5));
        },

        get diagnosticsSummary() {
            const chunks = this.activeResult?.chunks || [];
            return {
                tiny: chunks.filter(c => c.warnings.includes('Tiny chunk')).length,
                oversized: chunks.filter(c => c.warnings.includes('Over configured size')).length,
                heading: chunks.filter(c => c.warnings.some(w => w.toLowerCase().includes('heading'))).length,
                boundary: chunks.filter(c => c.warnings.some(w => w.toLowerCase().includes('boundary'))).length,
                duplicates: this.nearDuplicateGroups.length,
                empty: chunks.filter(c => !c.text.trim()).length,
            };
        },

        get customMetadata() {
            try {
                const parsed = JSON.parse(this.customMetadataJson || '{}');
                return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
            } catch { return {}; }
        },

        get frameworkConfig() {
            const size = Number(this.chunkSize) || 500;
            const overlap = Number(this.overlap) || 0;
            if (this.frameworkTarget === 'llamaindex') {
                return [
                    'from llama_index.core.node_parser import SentenceSplitter',
                    '',
                    'node_parser = SentenceSplitter(',
                    `    chunk_size=${size},`,
                    `    chunk_overlap=${overlap},`,
                    ')',
                ].join('\n');
            }
            return [
                'from langchain_text_splitters import RecursiveCharacterTextSplitter',
                '',
                'text_splitter = RecursiveCharacterTextSplitter(',
                `    chunk_size=${size},`,
                `    chunk_overlap=${overlap},`,
                `    separators=${JSON.stringify(this.separatorArray())},`,
                '    add_start_index=True,',
                ')',
            ].join('\n');
        },

        frameworkTarget: 'langchain',

        separatorArray() {
            return String(this.recursiveSeparators || '\\n\\n,\\n, ,').split(',').map(s => s.trim()).filter(Boolean).map(s => s.replace(/\\\\n/g, '\\n'));
        },

        exportFrameworkConfig() {
            const content = this.frameworkConfig;
            this.exportFile(content, this.frameworkTarget === 'llamaindex' ? 'llamaindex-node-parser.py' : 'langchain-text-splitter.py', 'text/x-python;charset=utf-8');
        },

        exportPythonExample() {
            const metadata = JSON.stringify({ source: this.metadataSource || 'user-input', ...this.customMetadata });
            const lines = [
                '# Generated by AabiTech RAG Chunking Simulator',
                'from langchain_text_splitters import RecursiveCharacterTextSplitter',
                '',
                `text = ${JSON.stringify(this.source)}`,
                `splitter = RecursiveCharacterTextSplitter(chunk_size=${Number(this.chunkSize) || 500}, chunk_overlap=${Number(this.overlap) || 0}, add_start_index=True)`,
                `chunks = splitter.create_documents([text], metadatas=[${metadata}])`,
                'for i, chunk in enumerate(chunks, start=1):',
                '    print(i, chunk.metadata, chunk.page_content[:100])',
                '',
            ];
            this.exportFile(lines.join('\n'), 'rag-chunking-example.py', 'text/x-python;charset=utf-8');
        },

        applyPreset(preset) {
            this.selectedPreset = preset;
            const presets = {
                balanced: { chunkSize: 500, overlap: 60, measureMode: 'characters', selectedStrategies: ['fixed', 'recursive', 'sentence', 'markdown'] },
                langchain: { chunkSize: 1000, overlap: 200, measureMode: 'characters', selectedStrategies: ['recursive', 'markdown'] },
                compact: { chunkSize: 256, overlap: 32, measureMode: 'characters', selectedStrategies: ['fixed', 'recursive', 'sentence'] },
                code: { chunkSize: 500, overlap: 40, measureMode: 'characters', selectedStrategies: ['recursive', 'code'] },
                documentation: { chunkSize: 800, overlap: 100, measureMode: 'characters', selectedStrategies: ['recursive', 'markdown', 'heading', 'html'] },
                tokenBudget: { chunkSize: 300, overlap: 40, measureMode: 'tokens', tokenizerMode: 'approximate', selectedStrategies: ['fixed', 'recursive'] },
            };
            const value = presets[preset] || presets.balanced;
            Object.assign(this, value);
            if (!this.selectedStrategies.includes(this.activeStrategy)) this.activeStrategy = this.selectedStrategies[0];
            this.activeChunkIndex = 0;
            this.notice = `Applied ${preset} preset`;
        },

        saveExperiment() {
            const item = {
                id: `${Date.now()}-${Math.random().toString(36).slice(2, 7)}`,
                name: String(this.experimentName || 'Untitled experiment'),
                createdAt: new Date().toISOString(),
                sourceLength: this.source.length,
                settings: this.settingsPayload(),
                summary: this.results.map(r => ({ strategy: r.strategy, count: r.stats.count, avg: r.stats.avg, tokens: r.stats.tokens, cost: r.stats.cost })),
            };
            try {
                const old = JSON.parse(localStorage.getItem('aabitech-rag-experiments') || '[]');
                this.experimentHistory = [item, ...old.filter(x => x.id !== item.id)].slice(0, 20);
                localStorage.setItem('aabitech-rag-experiments', JSON.stringify(this.experimentHistory));
                this.notice = 'Experiment saved in this browser';
            } catch { this.error = 'Could not save experiment history in this browser.'; }
        },

        loadExperimentHistory() {
            try { this.experimentHistory = JSON.parse(localStorage.getItem('aabitech-rag-experiments') || '[]'); }
            catch { this.experimentHistory = []; }
        },

        settingsPayload() {
            return {
                chunkSize: Number(this.chunkSize), overlap: Number(this.overlap), measureMode: this.measureMode,
                tokenizerMode: this.tokenizerMode, charsPerToken: Number(this.charsPerToken), embeddingPrice: Number(this.embeddingPrice),
                tinyThreshold: Number(this.tinyThreshold), selectedStrategies: [...this.selectedStrategies], activeStrategy: this.activeStrategy,
                regexSeparator: this.regexSeparator, recursiveSeparators: this.recursiveSeparators, codeLanguage: this.codeLanguage,
                tableRowsPerChunk: Number(this.tableRowsPerChunk), parentChunkSize: Number(this.parentChunkSize), childChunkSize: Number(this.childChunkSize),
                contextBudget: Number(this.contextBudget), contextReservedTokens: Number(this.contextReservedTokens),
                embeddingDimensions: Number(this.embeddingDimensions), bytesPerDimension: Number(this.bytesPerDimension), metadataBytesPerChunk: Number(this.metadataBytesPerChunk),
                metadataSource: this.metadataSource, metadataPage: this.metadataPage, metadataSection: this.metadataSection,
                customMetadataJson: this.customMetadataJson, frameworkTarget: this.frameworkTarget,
            };
        },

        applySettings(settings) {
            Object.assign(this, settings || {});
            if (!Array.isArray(this.selectedStrategies) || !this.selectedStrategies.length) this.selectedStrategies = ['fixed', 'recursive'];
            if (!this.selectedStrategies.includes(this.activeStrategy)) this.activeStrategy = this.selectedStrategies[0];
            this.activeChunkIndex = 0;
            this.notice = 'Settings loaded';
        },

        exportShareSettings() {
            const encoded = btoa(unescape(encodeURIComponent(JSON.stringify(this.settingsPayload()))));
            const url = new URL(window.location.href);
            url.hash = `rag-settings=${encoded}`;
            this.copyText(url.toString());
        },

        loadSettingsFile(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (file.size > 100000) { this.error = 'Settings file is unexpectedly large.'; event.target.value = ''; return; }
            file.text().then(text => {
                const data = JSON.parse(text);
                this.applySettings(data);
                this.error = '';
            }).catch(() => this.error = 'Invalid settings JSON file.');
            event.target.value = '';
        },

        restoreExperiment(item) {
            if (!item?.settings) return;
            this.applySettings(item.settings);
            this.experimentName = item.name || 'Restored experiment';
            this.notice = 'Experiment settings restored (source text was not saved)';
        },

        clearExperimentHistory() {
            try { localStorage.removeItem('aabitech-rag-experiments'); this.experimentHistory = []; this.notice = 'Local experiment history cleared'; }
            catch { this.error = 'Could not clear local experiment history.'; }
        },

        saveSettings() {
            this.exportFile(JSON.stringify(this.settingsPayload(), null, 2), 'rag-chunking-settings.json', 'application/json');
        }
    }));
});