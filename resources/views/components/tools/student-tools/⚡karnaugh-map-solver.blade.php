<?php

use Livewire\Component;

new class extends Component
{
    // All Boolean algebra parsing, Quine-McCluskey minimization, and K-Map rendering run locally in the browser.
};
?>

<div
    x-data="karnaughMapSolver()"
    class="relative space-y-6 rounded-2xl border border-slate-200/80 bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 p-4 shadow-sm sm:p-6 dark:border-zinc-800/90 dark:from-zinc-950 dark:via-zinc-900/90 dark:to-zinc-950"
>
    {{-- Synchronous Self-Contained Registration (always registers latest solver and overrides stale cached bundles) --}}
    @script    
    <script>
        (function () {
const GROUP_PALETTE = [
    {
        name: 'Indigo',
        border: '#4f46e5',
        bg: 'rgba(79, 70, 229, 0.14)',
        bgActive: 'rgba(79, 70, 229, 0.28)',
        badge: 'border-indigo-300 bg-indigo-50 text-indigo-800 dark:border-indigo-800 dark:bg-indigo-950/70 dark:text-indigo-200',
        dot: 'bg-indigo-600 dark:bg-indigo-400',
        text: 'text-indigo-700 dark:text-indigo-300',
    },
    {
        name: 'Emerald',
        border: '#059669',
        bg: 'rgba(5, 150, 105, 0.14)',
        bgActive: 'rgba(5, 150, 105, 0.28)',
        badge: 'border-emerald-300 bg-emerald-50 text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-200',
        dot: 'bg-emerald-600 dark:bg-emerald-400',
        text: 'text-emerald-700 dark:text-emerald-300',
    },
    {
        name: 'Amber',
        border: '#d97706',
        bg: 'rgba(217, 119, 6, 0.15)',
        bgActive: 'rgba(217, 119, 6, 0.30)',
        badge: 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-800 dark:bg-amber-950/70 dark:text-amber-200',
        dot: 'bg-amber-500 dark:bg-amber-400',
        text: 'text-amber-700 dark:text-amber-300',
    },
    {
        name: 'Rose',
        border: '#e11d48',
        bg: 'rgba(225, 29, 72, 0.14)',
        bgActive: 'rgba(225, 29, 72, 0.28)',
        badge: 'border-rose-300 bg-rose-50 text-rose-800 dark:border-rose-800 dark:bg-rose-950/70 dark:text-rose-200',
        dot: 'bg-rose-600 dark:bg-rose-400',
        text: 'text-rose-700 dark:text-rose-300',
    },
    {
        name: 'Violet',
        border: '#7c3aed',
        bg: 'rgba(124, 58, 237, 0.14)',
        bgActive: 'rgba(124, 58, 237, 0.28)',
        badge: 'border-violet-300 bg-violet-50 text-violet-800 dark:border-violet-800 dark:bg-violet-950/70 dark:text-violet-200',
        dot: 'bg-violet-600 dark:bg-violet-400',
        text: 'text-violet-700 dark:text-violet-300',
    },
    {
        name: 'Sky',
        border: '#0284c7',
        bg: 'rgba(2, 132, 199, 0.14)',
        bgActive: 'rgba(2, 132, 199, 0.28)',
        badge: 'border-sky-300 bg-sky-50 text-sky-800 dark:border-sky-800 dark:bg-sky-950/70 dark:text-sky-200',
        dot: 'bg-sky-600 dark:bg-sky-400',
        text: 'text-sky-700 dark:text-sky-300',
    },
    {
        name: 'Fuchsia',
        border: '#c026d3',
        bg: 'rgba(192, 38, 211, 0.14)',
        bgActive: 'rgba(192, 38, 211, 0.28)',
        badge: 'border-fuchsia-300 bg-fuchsia-50 text-fuchsia-800 dark:border-fuchsia-800 dark:bg-fuchsia-950/70 dark:text-fuchsia-200',
        dot: 'bg-fuchsia-600 dark:bg-fuchsia-400',
        text: 'text-fuchsia-700 dark:text-fuchsia-300',
    },
    {
        name: 'Teal',
        border: '#0d9488',
        bg: 'rgba(13, 148, 136, 0.14)',
        bgActive: 'rgba(13, 148, 136, 0.28)',
        badge: 'border-teal-300 bg-teal-50 text-teal-800 dark:border-teal-800 dark:bg-teal-950/70 dark:text-teal-200',
        dot: 'bg-teal-600 dark:bg-teal-400',
        text: 'text-teal-700 dark:text-teal-300',
    },
];

const STUDENT_PRESETS = {
    fourCorners: {
        id: 'fourCorners',
        label: '4-Corners Wrap Quad',
        badge: 'Exam Classic',
        description: 'Demonstrates how all 4 corner cells (m0, m2, m8, m10) wrap around the torus to form a single 4-cell Quad (B\'D\').',
        numVars: 4,
        varNames: 'A, B, C, D',
        mode: 'sop',
        minterms: [0, 2, 5, 7, 8, 10],
        dontCares: [],
    },
    sevenSegA: {
        id: 'sevenSegA',
        label: 'BCD 7-Segment (Seg a)',
        badge: 'Digital Lab',
        description: 'BCD to 7-segment decoder for top segment "a": digits 0,2,3,5,6,7,8,9 are ON, and invalid BCD codes 10–15 are Don\'t Cares (X).',
        numVars: 4,
        varNames: 'A, B, C, D',
        mode: 'sop',
        minterms: [0, 2, 3, 5, 6, 7, 8, 9],
        dontCares: [10, 11, 12, 13, 14, 15],
    },
    majority3: {
        id: 'majority3',
        label: '3-Bit Majority Voter',
        badge: '3-Var Basics',
        description: 'Outputs 1 whenever two or more inputs are 1 (m3, m5, m6, m7), simplifying to AB + BC + AC.',
        numVars: 3,
        varNames: 'A, B, C',
        mode: 'sop',
        minterms: [3, 5, 6, 7],
        dontCares: [],
    },
    hazardDemo: {
        id: 'hazardDemo',
        label: 'Consensus & Static Hazard',
        badge: 'Hazard Analysis',
        description: 'Classic 3-variable circuit (m1, m3, m4, m5) where adding consensus term A\'C eliminates a static-1 timing hazard.',
        numVars: 3,
        varNames: 'A, B, C',
        mode: 'sop',
        minterms: [1, 3, 4, 5],
        dontCares: [],
    },
    posExample: {
        id: 'posExample',
        label: 'POS Maxterm Grouping',
        badge: 'POS Mode',
        description: 'Groups 0s and Don\'t Cares to synthesize a minimal Product of Sums (OR-AND) expression.',
        numVars: 4,
        varNames: 'A, B, C, D',
        mode: 'pos',
        minterms: [1, 2, 3, 5, 6, 7, 9, 10, 11, 13, 14, 15],
        dontCares: [4, 12],
    },
    fiveVarDemo: {
        id: 'fiveVarDemo',
        label: '5-Variable Dual Plane',
        badge: '5-Var 3D Map',
        description: 'Demonstrates 3D inter-plane adjacency across A=0 and A=1 K-Map layers.',
        numVars: 5,
        varNames: 'A, B, C, D, E',
        mode: 'sop',
        minterms: [0, 2, 4, 6, 16, 18, 20, 22, 15, 31],
        dontCares: [],
    },
};

function toBinary(num, bits) {
    return num.toString(2).padStart(bits, '0');
}

function countOnes(str) {
    let count = 0;
    for (let i = 0; i < str.length; i += 1) {
        if (str[i] === '1') count += 1;
    }
    return count;
}

function canCombineImplicants(a, b) {
    let diffs = 0;
    let combined = '';
    for (let i = 0; i < a.length; i += 1) {
        if (a[i] === b[i]) {
            combined += a[i];
        } else if (a[i] !== '-' && b[i] !== '-') {
            diffs += 1;
            if (diffs > 1) return null;
            combined += '-';
        } else {
            return null;
        }
    }
    return diffs === 1 ? combined : null;
}

function implicantGroupPowerName(cellCount) {
    if (cellCount === 32) return '32-Cell Full Map';
    if (cellCount === 16) return 'Hexadecad (16 cells)';
    if (cellCount === 8) return 'Octet (8 cells)';
    if (cellCount === 4) return 'Quad (4 cells)';
    if (cellCount === 2) return 'Pair (2 cells)';
    return 'Singleton (1 cell)';
}

function formatImplicantExpression(pattern, vars, mode = 'sop', notation = 'apostrophe') {
    const literals = [];
    for (let i = 0; i < pattern.length; i += 1) {
        const bit = pattern[i];
        if (bit === '-') continue;
        const v = vars[i] || `X${i}`;
        if (mode === 'sop') {
            if (bit === '1') {
                literals.push(v);
            } else {
                literals.push(notation === 'overline' ? `${v}\u0305` : notation === 'boolean' ? `!${v}` : `${v}'`);
            }
        } else {
            if (bit === '0') {
                literals.push(v);
            } else {
                literals.push(notation === 'overline' ? `${v}\u0305` : notation === 'boolean' ? `!${v}` : `${v}'`);
            }
        }
    }

    if (literals.length === 0) {
        return mode === 'sop' ? '1' : '0';
    }

    if (mode === 'sop') {
        return notation === 'boolean' ? literals.join(' & ') : literals.join('');
    }

    return `(${literals.join(' + ')})`;
}

/**
 * Quine-McCluskey + Exact Minimum-Cost Cover Solver
 */
function solveKarnaughMap(numVars, targetIndices, dontCareIndices, vars, mode = 'sop', notation = 'apostrophe') {
    const totalCells = 1 << numVars;
    const targets = [...new Set(targetIndices)].filter((n) => n >= 0 && n < totalCells).sort((a, b) => a - b);
    const dontCares = [...new Set(dontCareIndices)]
        .filter((n) => n >= 0 && n < totalCells && !targets.includes(n))
        .sort((a, b) => a - b);

    if (targets.length === 0) {
        return {
            expression: mode === 'sop' ? '0' : '1',
            isConstant: true,
            constantValue: mode === 'sop' ? 0 : 1,
            selectedImplicants: [],
            allPrimeImplicants: [],
            qmStages: [],
            hazardPairs: [],
            literalCount: 0,
            gateCount: 0,
        };
    }

    const allCombined = [...targets, ...dontCares].sort((a, b) => a - b);
    if (allCombined.length === totalCells) {
        const fullPattern = '-'.repeat(numVars);
        const fullImplicant = {
            id: `PI-FULL-${mode}-${totalCells}`,
            index: 0,
            pattern: fullPattern,
            minterms: allCombined,
            requiredMinterms: targets,
            size: totalCells,
            groupType: implicantGroupPowerName(totalCells),
            term: mode === 'sop' ? '1' : '0',
            isEssential: true,
            isSelected: true,
            literalCount: 0,
            eliminatedVars: [...vars],
            keptVars: [],
            palette: GROUP_PALETTE[0],
        };
        return {
            expression: mode === 'sop' ? '1' : '0',
            isConstant: true,
            constantValue: mode === 'sop' ? 1 : 0,
            selectedImplicants: [fullImplicant],
            allPrimeImplicants: [fullImplicant],
            qmStages: [],
            hazardPairs: [],
            literalCount: 0,
            gateCount: 0,
        };
    }

    // Step 1: Initial binary implicants
    let currentLevel = allCombined.map((m) => ({
        pattern: toBinary(m, numVars),
        minterms: [m],
        used: false,
    }));

    const qmStages = [];
    const primeMap = new Map();

    let stageIndex = 0;
    while (currentLevel.length > 0) {
        qmStages.push({
            stage: stageIndex,
            label: stageIndex === 0 ? '0-Cube (Individual Minterms)' : `${stageIndex}-Cube Combinations (${1 << stageIndex} cells)`,
            items: currentLevel.map((item) => ({
                pattern: item.pattern,
                minterms: [...item.minterms],
                ones: countOnes(item.pattern.replace(/-/g, '')),
            })),
        });

        const nextMap = new Map();
        for (let i = 0; i < currentLevel.length; i += 1) {
            for (let j = i + 1; j < currentLevel.length; j += 1) {
                const combined = canCombineImplicants(currentLevel[i].pattern, currentLevel[j].pattern);
                if (combined !== null) {
                    currentLevel[i].used = true;
                    currentLevel[j].used = true;
                    if (!nextMap.has(combined)) {
                        const mergedMinterms = [
                            ...new Set([...currentLevel[i].minterms, ...currentLevel[j].minterms]),
                        ].sort((a, b) => a - b);
                        nextMap.set(combined, {
                            pattern: combined,
                            minterms: mergedMinterms,
                            used: false,
                        });
                    }
                }
            }
        }

        for (const item of currentLevel) {
            if (!item.used && !primeMap.has(item.pattern)) {
                const reqMinterms = item.minterms.filter((m) => targets.includes(m));
                if (reqMinterms.length > 0) {
                    primeMap.set(item.pattern, {
                        pattern: item.pattern,
                        minterms: item.minterms,
                        requiredMinterms: reqMinterms,
                    });
                }
            }
        }

        currentLevel = [...nextMap.values()];
        stageIndex += 1;
    }

    const rawPrimes = [...primeMap.values()].sort((a, b) => {
        if (b.minterms.length !== a.minterms.length) return b.minterms.length - a.minterms.length;
        return a.pattern.localeCompare(b.pattern);
    });

    const allPrimeImplicants = rawPrimes.map((pi, idx) => {
        const eliminatedVars = [];
        const keptVars = [];
        for (let i = 0; i < numVars; i += 1) {
            if (pi.pattern[i] === '-') {
                eliminatedVars.push(vars[i]);
            } else {
                const bit = pi.pattern[i];
                const isComplemented = mode === 'sop' ? bit === '0' : bit === '1';
                keptVars.push({
                    variable: vars[i],
                    bit,
                    display: isComplemented ? `${vars[i]}'` : vars[i],
                });
            }
        }
        return {
            id: `PI-${idx + 1}`,
            index: idx,
            pattern: pi.pattern,
            minterms: pi.minterms,
            requiredMinterms: pi.requiredMinterms,
            size: pi.minterms.length,
            groupType: implicantGroupPowerName(pi.minterms.length),
            term: formatImplicantExpression(pi.pattern, vars, mode, notation),
            literalCount: keptVars.length,
            eliminatedVars,
            keptVars,
            isEssential: false,
            isSelected: false,
            palette: GROUP_PALETTE[idx % GROUP_PALETTE.length] || GROUP_PALETTE[0],
        };
    });

    // Step 2: Essential Prime Implicant Detection
    const essentialIndices = new Set();
    const coveredTargets = new Set();

    for (const target of targets) {
        const covering = allPrimeImplicants.filter((pi) => pi.requiredMinterms.includes(target));
        if (covering.length === 1) {
            essentialIndices.add(covering[0].index);
        }
    }

    for (const idx of essentialIndices) {
        allPrimeImplicants[idx].isEssential = true;
        allPrimeImplicants[idx].isSelected = true;
        for (const m of allPrimeImplicants[idx].requiredMinterms) {
            coveredTargets.add(m);
        }
    }

    // Step 3: Solve remaining uncovered targets with exact branch-and-bound minimum literal cover
    const uncovered = targets.filter((m) => !coveredTargets.has(m));
    if (uncovered.length > 0) {
        const candidatePIs = allPrimeImplicants.filter(
            (pi) => !essentialIndices.has(pi.index) && pi.requiredMinterms.some((m) => uncovered.includes(m))
        );

        let bestSelection = null;
        let bestScore = Infinity;

        const searchCover = (remainingTargets, chosen) => {
            if (remainingTargets.length === 0) {
                const totalLiterals = chosen.reduce((sum, pi) => sum + pi.literalCount, 0);
                const score = chosen.length * 100 + totalLiterals;
                if (score < bestScore) {
                    bestScore = score;
                    bestSelection = [...chosen];
                }
                return;
            }

            const currentScore = chosen.length * 100 + chosen.reduce((sum, pi) => sum + pi.literalCount, 0);
            if (currentScore >= bestScore) return;

            const targetMinterm = remainingTargets[0];
            const coveringCandidates = candidatePIs.filter((pi) => pi.requiredMinterms.includes(targetMinterm));

            if (coveringCandidates.length === 0) {
                searchCover(remainingTargets.slice(1), chosen);
                return;
            }

            for (const pi of coveringCandidates) {
                const nextRemaining = remainingTargets.filter((m) => !pi.requiredMinterms.includes(m));
                chosen.push(pi);
                searchCover(nextRemaining, chosen);
                chosen.pop();
            }
        };

        searchCover(uncovered, []);

        if (bestSelection) {
            for (const pi of bestSelection) {
                allPrimeImplicants[pi.index].isSelected = true;
            }
        }
    }

    const selectedImplicants = allPrimeImplicants
        .filter((pi) => pi.isSelected)
        .map((pi, colorIdx) => ({
            ...pi,
            palette: GROUP_PALETTE[colorIdx % GROUP_PALETTE.length],
        }));

    // Step 4: Detect Static Hazards (adjacent target minterms not covered by a single shared selected implicant)
    const hazardPairs = [];
    for (let i = 0; i < targets.length; i += 1) {
        for (let j = i + 1; j < targets.length; j += 1) {
            const m1 = targets[i];
            const m2 = targets[j];
            const xor = m1 ^ m2;
            if (xor > 0 && (xor & (xor - 1)) === 0) {
                const sharedGroup = selectedImplicants.some(
                    (pi) => pi.minterms.includes(m1) && pi.minterms.includes(m2)
                );
                if (!sharedGroup) {
                    const consensusPI = allPrimeImplicants.find(
                        (pi) => pi.minterms.includes(m1) && pi.minterms.includes(m2)
                    );
                    hazardPairs.push({
                        m1,
                        m2,
                        consensusTerm: consensusPI ? consensusPI.term : null,
                        consensusPattern: consensusPI ? consensusPI.pattern : null,
                    });
                }
            }
        }
    }

    const expression = selectedImplicants.length > 0
        ? selectedImplicants.map((pi) => pi.term).join(mode === 'sop' ? ' + ' : '')
        : mode === 'sop' ? '0' : '1';

    const literalCount = selectedImplicants.reduce((sum, pi) => sum + pi.literalCount, 0);
    const multiLiteralTerms = selectedImplicants.filter((pi) => pi.literalCount > 1).length;
    const gateCount = multiLiteralTerms + (selectedImplicants.length > 1 ? 1 : 0);

    return {
        expression,
        isConstant: false,
        constantValue: null,
        selectedImplicants,
        allPrimeImplicants,
        qmStages,
        hazardPairs,
        literalCount,
        gateCount,
    };
}

/**
 * Recursive-Descent Boolean Expression Evaluator
 */
function evaluateBooleanExpression(exprString, vars) {
    const cleaned = String(exprString || '').trim();
    if (!cleaned) {
        throw new Error('Enter a Boolean expression such as A\'B + CD or (A + B)(C\' + D).');
    }

    const sortedVars = [...vars].sort((a, b) => b.length - a.length);
    const tokens = [];
    let i = 0;

    const isImplicitAndBetween = (prevType, nextType) => {
        const leftCanEndTerm = ['VAR', 'CONST', 'RPAREN', 'POSTNOT'].includes(prevType);
        const rightCanStartTerm = ['VAR', 'CONST', 'LPAREN', 'PRE_NOT'].includes(nextType);
        return leftCanEndTerm && rightCanStartTerm;
    };

    while (i < cleaned.length) {
        const ch = cleaned[i];
        if (/\s/.test(ch)) {
            i += 1;
            continue;
        }

        const restUpper = cleaned.slice(i).toUpperCase();
        if (restUpper.startsWith('NOT') && !/[A-Z0-9_]/i.test(cleaned[i + 3] || '')) {
            tokens.push({ type: 'PRE_NOT', value: '!' });
            i += 3;
            continue;
        }
        if (restUpper.startsWith('AND') && !/[A-Z0-9_]/i.test(cleaned[i + 3] || '')) {
            tokens.push({ type: 'AND', value: '&' });
            i += 3;
            continue;
        }
        if (restUpper.startsWith('XOR') && !/[A-Z0-9_]/i.test(cleaned[i + 3] || '')) {
            tokens.push({ type: 'XOR', value: '^' });
            i += 3;
            continue;
        }
        if (restUpper.startsWith('OR') && !/[A-Z0-9_]/i.test(cleaned[i + 2] || '')) {
            tokens.push({ type: 'OR', value: '|' });
            i += 2;
            continue;
        }

        let matchedVar = null;
        for (const v of sortedVars) {
            if (cleaned.slice(i, i + v.length).toLowerCase() === v.toLowerCase()) {
                matchedVar = v;
                break;
            }
        }
        if (matchedVar) {
            tokens.push({ type: 'VAR', value: matchedVar });
            i += matchedVar.length;
            continue;
        }

        if (ch === '0' || ch === '1') {
            tokens.push({ type: 'CONST', value: Number(ch) });
            i += 1;
            continue;
        }
        if (ch === '(') {
            tokens.push({ type: 'LPAREN', value: '(' });
            i += 1;
            continue;
        }
        if (ch === ')') {
            tokens.push({ type: 'RPAREN', value: ')' });
            i += 1;
            continue;
        }
        if (ch === '\'' || ch === '’' || ch === '\u0305') {
            tokens.push({ type: 'POSTNOT', value: '\'' });
            i += 1;
            continue;
        }
        if (ch === '!' || ch === '~' || ch === '¬') {
            tokens.push({ type: 'PRE_NOT', value: '!' });
            i += 1;
            continue;
        }
        if (ch === '+' || ch === '|' || ch === '∨') {
            tokens.push({ type: 'OR', value: '|' });
            i += 1;
            continue;
        }
        if (ch === '*' || ch === '&' || ch === '·' || ch === '•' || ch === '∧' || ch === '.') {
            tokens.push({ type: 'AND', value: '&' });
            i += 1;
            continue;
        }
        if (ch === '^' || ch === '⊕') {
            tokens.push({ type: 'XOR', value: '^' });
            i += 1;
            continue;
        }

        throw new Error(`Unrecognized symbol "${ch}" at position ${i + 1}. Active variables are: ${vars.join(', ')}.`);
    }

    const expanded = [];
    for (let idx = 0; idx < tokens.length; idx += 1) {
        const curr = tokens[idx];
        if (expanded.length > 0 && isImplicitAndBetween(expanded[expanded.length - 1].type, curr.type)) {
            expanded.push({ type: 'AND', value: '&' });
        }
        expanded.push(curr);
    }

    const totalRows = 1 << vars.length;
    const minterms = [];

    for (let m = 0; m < totalRows; m += 1) {
        const env = {};
        for (let bitIdx = 0; bitIdx < vars.length; bitIdx += 1) {
            const bit = (m >> (vars.length - 1 - bitIdx)) & 1;
            env[vars[bitIdx]] = bit;
        }

        let pos = 0;

        const parseOr = () => {
            let left = parseXor();
            while (pos < expanded.length && expanded[pos].type === 'OR') {
                pos += 1;
                const right = parseXor();
                left = left | right;
            }
            return left;
        };

        const parseXor = () => {
            let left = parseAnd();
            while (pos < expanded.length && expanded[pos].type === 'XOR') {
                pos += 1;
                const right = parseAnd();
                left = left ^ right;
            }
            return left;
        };

        const parseAnd = () => {
            let left = parseUnary();
            while (pos < expanded.length && expanded[pos].type === 'AND') {
                pos += 1;
                const right = parseUnary();
                left = left & right;
            }
            return left;
        };

        const parseUnary = () => {
            if (pos < expanded.length && expanded[pos].type === 'PRE_NOT') {
                pos += 1;
                return parseUnary() ^ 1;
            }
            let val = parsePrimary();
            while (pos < expanded.length && expanded[pos].type === 'POSTNOT') {
                pos += 1;
                val ^= 1;
            }
            return val;
        };

        const parsePrimary = () => {
            if (pos >= expanded.length) {
                throw new Error('Unexpected end of Boolean expression.');
            }
            const tok = expanded[pos];
            if (tok.type === 'VAR') {
                pos += 1;
                return env[tok.value] ?? 0;
            }
            if (tok.type === 'CONST') {
                pos += 1;
                return tok.value;
            }
            if (tok.type === 'LPAREN') {
                pos += 1;
                const inside = parseOr();
                if (pos >= expanded.length || expanded[pos].type !== 'RPAREN') {
                    throw new Error('Missing closing parenthesis ")".');
                }
                pos += 1;
                return inside;
            }
            throw new Error(`Unexpected token "${tok.value}".`);
        };

        const result = parseOr();
        if (pos !== expanded.length) {
            throw new Error(`Unexpected token "${expanded[pos].value}" in expression.`);
        }
        if (result === 1) {
            minterms.push(m);
        }
    }

    return minterms;
}

function parseIndexList(input, maxIndex) {
    const out = new Set();
    const parts = String(input || '')
        .split(/[\s,;]+/)
        .map((s) => s.trim())
        .filter(Boolean);

    for (const part of parts) {
        const rangeMatch = part.match(/^(\d+)-(\d+)$/);
        if (rangeMatch) {
            const a = Number(rangeMatch[1]);
            const b = Number(rangeMatch[2]);
            const start = Math.min(a, b);
            const end = Math.max(a, b);
            for (let k = start; k <= end; k += 1) {
                if (k >= 0 && k <= maxIndex) out.add(k);
            }
        } else if (/^\d+$/.test(part)) {
            const val = Number(part);
            if (val >= 0 && val <= maxIndex) out.add(val);
        }
    }

    return [...out].sort((a, b) => a - b);
}

/**
 * Generates Grid Layout (Gray-coded rows/cols) for 2, 3, 4, or 5 variables
 */
function buildKmapPlanes(numVars, vars) {
    if (numVars === 2) {
        const rows = ['0', '1'];
        const cols = ['0', '1'];
        return [
            {
                planeIndex: 0,
                planeTitle: `${vars[0]} \\ ${vars[1]}`,
                rowVarLabel: vars[0],
                colVarLabel: vars[1],
                cornerLabel: `${vars[0]} \\ ${vars[1]}`,
                rowHeaders: rows,
                colHeaders: cols,
                grid: rows.map((rBit, rIdx) =>
                    cols.map((cBit, cIdx) => ({
                        row: rIdx,
                        col: cIdx,
                        minterm: parseInt(rBit + cBit, 2),
                        binary: rBit + cBit,
                    }))
                ),
            },
        ];
    }

    if (numVars === 3) {
        const rows = ['0', '1'];
        const cols = ['00', '01', '11', '10'];
        return [
            {
                planeIndex: 0,
                planeTitle: `${vars[0]} \\ ${vars[1]}${vars[2]}`,
                rowVarLabel: vars[0],
                colVarLabel: `${vars[1]}${vars[2]}`,
                cornerLabel: `${vars[0]} \\ ${vars[1]}${vars[2]}`,
                rowHeaders: rows,
                colHeaders: cols,
                grid: rows.map((rBit, rIdx) =>
                    cols.map((cBits, cIdx) => ({
                        row: rIdx,
                        col: cIdx,
                        minterm: parseInt(rBit + cBits, 2),
                        binary: rBit + cBits,
                    }))
                ),
            },
        ];
    }

    if (numVars === 4) {
        const rows = ['00', '01', '11', '10'];
        const cols = ['00', '01', '11', '10'];
        return [
            {
                planeIndex: 0,
                planeTitle: `${vars[0]}${vars[1]} \\ ${vars[2]}${vars[3]}`,
                rowVarLabel: `${vars[0]}${vars[1]}`,
                colVarLabel: `${vars[2]}${vars[3]}`,
                cornerLabel: `${vars[0]}${vars[1]} \\ ${vars[2]}${vars[3]}`,
                rowHeaders: rows,
                colHeaders: cols,
                grid: rows.map((rBits, rIdx) =>
                    cols.map((cBits, cIdx) => ({
                        row: rIdx,
                        col: cIdx,
                        minterm: parseInt(rBits + cBits, 2),
                        binary: rBits + cBits,
                    }))
                ),
            },
        ];
    }

    const rows = ['00', '01', '11', '10'];
    const cols = ['00', '01', '11', '10'];
    return ['0', '1'].map((aBit, pIdx) => ({
        planeIndex: pIdx,
        planeTitle: `Plane ${vars[0]} = ${aBit} (${pIdx === 0 ? 'm0–m15' : 'm16–m31'})`,
        rowVarLabel: `${vars[1]}${vars[2]}`,
        colVarLabel: `${vars[3]}${vars[4]}`,
        cornerLabel: `${vars[1]}${vars[2]} \\ ${vars[3]}${vars[4]}`,
        rowHeaders: rows,
        colHeaders: cols,
        grid: rows.map((rBits, rIdx) =>
            cols.map((cBits, cIdx) => ({
                row: rIdx,
                col: cIdx,
                minterm: parseInt(aBit + rBits + cBits, 2),
                binary: aBit + rBits + cBits,
            }))
        ),
    }));
}

function karnaughMapSolver() {
    return {
        numVars: 4,
        varNamesInput: 'A, B, C, D',
        mode: 'sop',
        notation: 'apostrophe',
        paintBrush: 'cycle',
        cellValues: { 0: 1, 2: 1, 5: 1, 7: 1, 8: 1, 10: 1 },
        mintermsInput: '0, 2, 5, 7, 8, 10',
        dontCaresInput: '',
        booleanExprInput: "B'D' + A'BD",
        activeGroupId: null,
        activeTab: 'walkthrough',
        hdlFormat: 'verilog',
        selectedPreset: 'fourCorners',
        error: '',
        notice: '',

        init() {
            this.loadPreset('fourCorners');
        },

        get presetOptions() {
            return Object.values(STUDENT_PRESETS);
        },

        get variables() {
            const parsed = String(this.varNamesInput || '')
                .split(/[\s,]+/)
                .map((s) => s.trim().replace(/[^A-Za-z0-9_]/g, ''))
                .filter(Boolean);
            const defaults = ['A', 'B', 'C', 'D', 'E'];
            const out = [];
            for (let i = 0; i < this.numVars; i += 1) {
                out.push(parsed[i] || defaults[i]);
            }
            return out;
        },

        get totalCells() {
            return 1 << this.numVars;
        },

        get mintermList() {
            const list = [];
            for (let m = 0; m < this.totalCells; m += 1) {
                if (this.cellValues[m] === 1) list.push(m);
            }
            return list;
        },

        get maxtermList() {
            const list = [];
            for (let m = 0; m < this.totalCells; m += 1) {
                if ((this.cellValues[m] ?? 0) === 0) list.push(m);
            }
            return list;
        },

        get dontCareList() {
            const list = [];
            for (let m = 0; m < this.totalCells; m += 1) {
                if (this.cellValues[m] === 'X') list.push(m);
            }
            return list;
        },

        get sopSolution() {
            return solveKarnaughMap(
                this.numVars,
                this.mintermList,
                this.dontCareList,
                this.variables,
                'sop',
                this.notation
            );
        },

        get posSolution() {
            return solveKarnaughMap(
                this.numVars,
                this.maxtermList,
                this.dontCareList,
                this.variables,
                'pos',
                this.notation
            );
        },

        get activeSolution() {
            return this.mode === 'pos' ? this.posSolution : this.sopSolution;
        },

        get canonicalSop() {
            const m = this.mintermList;
            const d = this.dontCareList;
            if (!m.length && !d.length) return 'F = 0';
            const mPart = m.length ? `\u03A3m(${m.join(', ')})` : '';
            const dPart = d.length ? ` + \u03A3d(${d.join(', ')})` : '';
            return `F(${this.variables.join(', ')}) = ${mPart}${dPart}`;
        },

        get canonicalPos() {
            const M = this.maxtermList;
            const D = this.dontCareList;
            if (!M.length && !D.length) return 'F = 1';
            const mPart = M.length ? `\u03A0M(${M.join(', ')})` : '';
            const dPart = D.length ? ` \u00B7 \u03A0D(${D.join(', ')})` : '';
            return `F(${this.variables.join(', ')}) = ${mPart}${dPart}`;
        },

        get kmapPlanes() {
            const planes = buildKmapPlanes(this.numVars, this.variables);
            const groups = this.activeSolution.selectedImplicants || [];

            return planes.map((plane) => {
                const R = plane.grid.length;
                const C = plane.grid[0].length;

                const enrichedGrid = plane.grid.map((row) =>
                    row.map((cell) => {
                        const val = this.cellValues[cell.minterm] ?? 0;
                        const coveringGroups = groups.filter((g) => g.minterms.includes(cell.minterm));
                        const isHighlighted = this.activeGroupId
                            ? coveringGroups.some((g) => g.id === this.activeGroupId)
                            : coveringGroups.length > 0;
                        const primaryGroup = this.activeGroupId
                            ? coveringGroups.find((g) => g.id === this.activeGroupId) || coveringGroups[0]
                            : coveringGroups[0];

                        let edgeStyle = '';
                        if (primaryGroup) {
                            const inGroup = (rr, cc) => {
                                const m = plane.grid[rr][cc].minterm;
                                return primaryGroup.minterms.includes(m);
                            };
                            const topIn = cell.row > 0 && inGroup(cell.row - 1, cell.col);
                            const bottomIn = cell.row < R - 1 && inGroup(cell.row + 1, cell.col);
                            const leftIn = cell.col > 0 && inGroup(cell.row, cell.col - 1);
                            const rightIn = cell.col < C - 1 && inGroup(cell.row, cell.col + 1);

                            const palette = primaryGroup.palette || GROUP_PALETTE[0];
                            const color = palette.border;
                            const bg = this.activeGroupId === primaryGroup.id
                                ? palette.bgActive
                                : palette.bg;

                            const borders = [
                                `background-color: ${bg}`,
                                !topIn ? `border-top: 2.5px solid ${color}` : `border-top: 1px dashed ${color}44`,
                                !bottomIn ? `border-bottom: 2.5px solid ${color}` : `border-bottom: 1px dashed ${color}44`,
                                !leftIn ? `border-left: 2.5px solid ${color}` : `border-left: 1px dashed ${color}44`,
                                !rightIn ? `border-right: 2.5px solid ${color}` : `border-right: 1px dashed ${color}44`,
                            ];
                            edgeStyle = borders.join('; ');
                        }

                        return {
                            ...cell,
                            value: val,
                            coveringGroups,
                            isHighlighted,
                            primaryGroup,
                            edgeStyle,
                        };
                    })
                );

                return {
                    ...plane,
                    grid: enrichedGrid,
                };
            });
        },

        get truthTableRows() {
            const rows = [];
            const groups = this.activeSolution.selectedImplicants || [];
            for (let m = 0; m < this.totalCells; m += 1) {
                const bin = toBinary(m, this.numVars);
                const val = this.cellValues[m] ?? 0;
                const coveringGroups = groups.filter((g) => g.minterms.includes(m));
                rows.push({
                    minterm: m,
                    binary: bin,
                    bits: bin.split(''),
                    value: val,
                    coveringGroups,
                    isHighlighted: this.activeGroupId
                        ? coveringGroups.some((g) => g.id === this.activeGroupId)
                        : false,
                });
            }
            return rows;
        },

        get hdlCode() {
            const vars = this.variables;
            const sol = this.activeSolution;
            const implicants = sol.selectedImplicants || [];

            if (this.hdlFormat === 'verilog') {
                const ports = [...vars.map((v) => `input wire ${v}`), 'output wire F'].join(',\n    ');
                let rhs = sol.isConstant ? `1'b${sol.constantValue}` : '';
                if (!sol.isConstant) {
                    const terms = implicants.map((pi) => {
                        const lits = pi.keptVars.map((k) =>
                            this.mode === 'sop'
                                ? (k.bit === '1' ? k.variable : `~${k.variable}`)
                                : (k.bit === '0' ? k.variable : `~${k.variable}`)
                        );
                        if (!lits.length) return this.mode === 'sop' ? "1'b1" : "1'b0";
                        return lits.length > 1
                            ? `(${lits.join(this.mode === 'sop' ? ' & ' : ' | ')})`
                            : lits[0];
                    });
                    rhs = terms.join(this.mode === 'sop' ? ' | ' : ' & ');
                }
                return [
                    '// Generated by AabiTech Karnaugh Map Studio',
                    'module kmap_logic (',
                    `    ${ports}`,
                    ');',
                    `    // Minimal ${this.mode.toUpperCase()}: F(${vars.join(', ')}) = ${sol.expression}`,
                    `    assign F = ${rhs};`,
                    'endmodule',
                ].join('\n');
            }

            if (this.hdlFormat === 'vhdl') {
                const portLines = vars.map((v) => `        ${v} : in  std_logic;`);
                portLines.push('        F : out std_logic');
                let rhs = sol.isConstant ? `'${sol.constantValue}'` : '';
                if (!sol.isConstant) {
                    const terms = implicants.map((pi) => {
                        const lits = pi.keptVars.map((k) =>
                            this.mode === 'sop'
                                ? (k.bit === '1' ? k.variable : `(not ${k.variable})`)
                                : (k.bit === '0' ? k.variable : `(not ${k.variable})`)
                        );
                        return lits.length > 1
                            ? `(${lits.join(this.mode === 'sop' ? ' and ' : ' or ')})`
                            : lits[0];
                    });
                    rhs = terms.join(this.mode === 'sop' ? ' or ' : ' and ');
                }
                return [
                    '-- Generated by AabiTech Karnaugh Map Studio',
                    'library IEEE;',
                    'use IEEE.STD_LOGIC_1164.ALL;',
                    '',
                    'entity kmap_logic is',
                    '    Port (',
                    portLines.join('\n'),
                    '    );',
                    'end kmap_logic;',
                    '',
                    'architecture Behavioral of kmap_logic is',
                    'begin',
                    `    -- Minimal ${this.mode.toUpperCase()}: F = ${sol.expression}`,
                    `    F <= ${rhs};`,
                    'end Behavioral;',
                ].join('\n');
            }

            if (this.hdlFormat === 'python') {
                let rhs = sol.isConstant ? (sol.constantValue === 1 ? 'True' : 'False') : '';
                if (!sol.isConstant) {
                    const terms = implicants.map((pi) => {
                        const lits = pi.keptVars.map((k) =>
                            this.mode === 'sop'
                                ? (k.bit === '1' ? `bool(${k.variable})` : `(not ${k.variable})`)
                                : (k.bit === '0' ? `bool(${k.variable})` : `(not ${k.variable})`)
                        );
                        return lits.length > 1
                            ? `(${lits.join(this.mode === 'sop' ? ' and ' : ' or ')})`
                            : lits[0];
                    });
                    rhs = terms.join(this.mode === 'sop' ? ' or ' : ' and ');
                }
                return [
                    '# Generated by AabiTech Karnaugh Map Studio',
                    `def evaluate_kmap(${vars.join(', ')}) -> int:`,
                    `    """Minimal ${this.mode.toUpperCase()}: F(${vars.join(', ')}) = ${sol.expression}"""`,
                    `    return int(${rhs})`,
                ].join('\n');
            }

            const plane = this.kmapPlanes[0];
            const colHdr = plane.colHeaders.join(' & ');
            const rowLines = plane.grid.map((row, idx) => {
                const vals = row.map((c) => c.value).join(' & ');
                return `${plane.rowHeaders[idx]} & ${vals} \\\\`;
            });
            return [
                '% Generated by AabiTech Karnaugh Map Studio',
                '\\begin{equation}',
                `  F(${vars.join(', ')}) = ${sol.expression.replace(/'/g, '^\\prime')}`,
                '\\end{equation}',
                '',
                `\\begin{array}{c|${'c'.repeat(plane.colHeaders.length)}}`,
                `${plane.rowVarLabel} \\backslash ${plane.colVarLabel} & ${colHdr} \\\\ \\hline`,
                ...rowLines,
                '\\end{array}',
            ].join('\n');
        },

        setNumVars(count) {
            this.numVars = Number(count);
            const defaults = ['A', 'B', 'C', 'D', 'E'].slice(0, this.numVars);
            this.varNamesInput = defaults.join(', ');
            this.activeGroupId = null;
            const next = {};
            for (let m = 0; m < this.totalCells; m += 1) {
                if (this.cellValues[m] === 1 || this.cellValues[m] === 'X') {
                    next[m] = this.cellValues[m];
                }
            }
            this.cellValues = next;
            this.syncInputsFromCells();
        },

        toggleCell(minterm) {
            this.error = '';
            const current = this.cellValues[minterm] ?? 0;
            let next = 0;
            if (this.paintBrush === '1') next = 1;
            else if (this.paintBrush === '0') next = 0;
            else if (this.paintBrush === 'X') next = 'X';
            else {
                next = current === 0 ? 1 : current === 1 ? 'X' : 0;
            }

            const updated = { ...this.cellValues };
            if (next === 0) delete updated[minterm];
            else updated[minterm] = next;
            this.cellValues = updated;
            this.activeGroupId = null;
            this.selectedPreset = '';
            this.syncInputsFromCells();
        },

        syncInputsFromCells() {
            this.mintermsInput = this.mintermList.join(', ');
            this.dontCaresInput = this.dontCareList.join(', ');
        },

        applyMintermInputs() {
            this.error = '';
            const maxIdx = this.totalCells - 1;
            const mins = parseIndexList(this.mintermsInput, maxIdx);
            const dcs = parseIndexList(this.dontCaresInput, maxIdx);
            const next = {};
            for (const m of mins) next[m] = 1;
            for (const d of dcs) {
                if (next[d] !== 1) next[d] = 'X';
            }
            this.cellValues = next;
            this.activeGroupId = null;
            this.selectedPreset = '';
        },

        applyBooleanExpression() {
            this.error = '';
            this.notice = '';
            try {
                const mins = evaluateBooleanExpression(this.booleanExprInput, this.variables);
                const next = {};
                for (const m of mins) next[m] = 1;
                this.cellValues = next;
                this.activeGroupId = null;
                this.syncInputsFromCells();
                this.selectedPreset = '';
                this.notice = `Evaluated expression across ${this.totalCells} rows (${mins.length} minterms active).`;
            } catch (err) {
                this.error = err instanceof Error ? err.message : 'Invalid Boolean expression.';
            }
        },

        fillAll(val) {
            this.error = '';
            const next = {};
            if (val === 1 || val === 'X') {
                for (let m = 0; m < this.totalCells; m += 1) next[m] = val;
            }
            this.cellValues = next;
            this.activeGroupId = null;
            this.selectedPreset = '';
            this.syncInputsFromCells();
        },

        loadPreset(presetKey) {
            const preset = STUDENT_PRESETS[presetKey];
            if (!preset) return;
            this.selectedPreset = presetKey;
            this.numVars = preset.numVars;
            this.varNamesInput = preset.varNames;
            this.mode = preset.mode;
            this.activeGroupId = null;
            this.error = '';

            const next = {};
            for (const m of preset.minterms) next[m] = 1;
            for (const d of preset.dontCares) next[d] = 'X';
            this.cellValues = next;
            this.syncInputsFromCells();
            this.booleanExprInput = this.activeSolution.expression;
            this.notice = `Loaded "${preset.label}" preset.`;
        },

        toggleGroupHighlight(groupId) {
            this.activeGroupId = this.activeGroupId === groupId ? null : groupId;
        },

        async copyText(text, label = 'Copied to clipboard.') {
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                this.notice = label;
            } catch {
                this.error = 'Clipboard access was blocked by the browser.';
            }
        },

        exportTruthTableCsv() {
            const headers = [...this.variables, 'Minterm', 'Output_F'];
            const lines = [headers.join(',')];
            for (const row of this.truthTableRows) {
                lines.push([...row.bits, `m${row.minterm}`, row.value].join(','));
            }
            const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `kmap-truth-table-${this.numVars}var.csv`;
            a.click();
            URL.revokeObjectURL(url);
        },
    };
}

/* ------------------------------------------------------------------
 * Alpine & Global Registration
 *
 * Supports both:
 *   x-data="karnaughMapSolver()"
 *   x-data="karnaughMapSolver"
 * across initial page loads, Vite module bundles, and Livewire wire:navigate.
 * ------------------------------------------------------------------ */
if (typeof window !== 'undefined') {
    window.karnaughMapSolver = karnaughMapSolver;
    window.kmapSolver = karnaughMapSolver;
    window.aabiKarnaughMapSolver = karnaughMapSolver;
}

function registerKarnaughMapSolverWithAlpine() {
    const alpineInstance =
        (typeof window !== 'undefined' && window.Alpine) ||
        (typeof Alpine !== 'undefined' ? Alpine : null);

    if (!alpineInstance || typeof alpineInstance.data !== 'function') {
        return;
    }

    try {
        alpineInstance.data('karnaughMapSolver', karnaughMapSolver);
        alpineInstance.data('kmapSolver', karnaughMapSolver);
        alpineInstance.data('aabiKarnaughMapSolver', karnaughMapSolver);
    } catch {
        // Component already registered; global window.karnaughMapSolver remains available.
    }
}

if (typeof document !== 'undefined') {
    document.addEventListener('alpine:init', registerKarnaughMapSolverWithAlpine);

    if (typeof window !== 'undefined' && window.Alpine) {
        registerKarnaughMapSolverWithAlpine();
    }
}
        })();
    </script>
    @endscript

    {{-- Top Studio Header & Student Preset Switcher --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white/95 p-4 shadow-xs backdrop-blur-md sm:p-5 dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="pointer-events-none absolute -top-24 -right-24 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/15"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-emerald-500/10 blur-3xl dark:bg-emerald-500/10"></div>

        <div class="relative flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="flex items-start gap-3.5">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-zinc-50">
                            Karnaugh Map (K-Map) &amp; Boolean Logic Studio
                        </h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Quine&ndash;McCluskey Exact Solver
                        </span>
                        <span class="rounded-full border border-indigo-200/80 bg-indigo-50/80 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-indigo-700 dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300" x-text="numVars + ' Variables · ' + totalCells + ' Cells'"></span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">
                        Interactive 2-to-5 variable K-Map visualizer with torus wrap-around grouping, step-by-step variable elimination, hazard detection, and HDL export.
                    </p>
                </div>
            </div>

            {{-- Curated Student Lab Presets --}}
            <div class="flex flex-col gap-1.5">
                <span class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase dark:text-zinc-500">
                    Student lab examples
                </span>
                <div class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200/80 bg-slate-100/80 p-1 dark:border-zinc-800 dark:bg-zinc-950/90">
                    <template x-for="preset in presetOptions" :key="preset.id">
                        <button
                            type="button"
                            @click="loadPreset(preset.id)"
                            :aria-pressed="selectedPreset === preset.id"
                            :title="preset.description"
                            :class="selectedPreset === preset.id
                                ? 'bg-indigo-600 text-white shadow-xs dark:bg-indigo-500 dark:text-white'
                                : 'text-slate-600 hover:bg-white/90 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800/80 dark:hover:text-zinc-100'"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition-all"
                        >
                            <span x-text="preset.label"></span>
                            <span
                                class="rounded px-1.5 py-0.2 text-[10px] font-medium"
                                :class="selectedPreset === preset.id
                                    ? 'bg-white/20 text-white'
                                    : 'bg-slate-200/80 text-slate-600 dark:bg-zinc-800 dark:text-zinc-400'"
                                x-text="preset.badge"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- Control Deck: Variables, Target Mode, Minterm Lists & Boolean Expression Parser --}}
    <section class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            {{-- Variable Count & Names (4 cols) --}}
            <div class="space-y-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 lg:col-span-4 dark:border-zinc-800 dark:bg-zinc-950/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-zinc-200">Variables &amp; Target Form</span>
                    <span class="font-mono text-[11px] text-indigo-600 dark:text-indigo-400" x-text="'F(' + variables.join(', ') + ')'"></span>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">Variable count</label>
                        <div class="grid grid-cols-4 gap-1 rounded-lg border border-slate-200 bg-white p-1 dark:border-zinc-700 dark:bg-zinc-900">
                            <template x-for="n in [2, 3, 4, 5]" :key="n">
                                <button
                                    type="button"
                                    @click="setNumVars(n)"
                                    :class="numVars === n ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                                    class="cursor-pointer rounded py-1 font-mono text-xs font-bold transition"
                                    x-text="n + 'V'"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">Simplification mode</label>
                        <div class="grid grid-cols-2 gap-1 rounded-lg border border-slate-200 bg-white p-1 dark:border-zinc-700 dark:bg-zinc-900">
                            <button
                                type="button"
                                @click="mode = 'sop'; activeGroupId = null"
                                :class="mode === 'sop' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                                class="cursor-pointer rounded py-1 text-xs font-bold transition"
                            >
                                SOP (1s)
                            </button>
                            <button
                                type="button"
                                @click="mode = 'pos'; activeGroupId = null"
                                :class="mode === 'pos' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                                class="cursor-pointer rounded py-1 text-xs font-bold transition"
                            >
                                POS (0s)
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="kmap-vars" class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">Variable labels</label>
                        <input
                            id="kmap-vars"
                            type="text"
                            x-model="varNamesInput"
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                            placeholder="A, B, C, D"
                        >
                    </div>
                    <div>
                        <label for="kmap-notation" class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">Complement style</label>
                        <select
                            id="kmap-notation"
                            x-model="notation"
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                        >
                            <option value="apostrophe">Apostrophe (A'B)</option>
                            <option value="overline">Overline (A&#773;B)</option>
                            <option value="boolean">Logic (!A &amp; B)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Minterm & Don't-Care Input (4 cols) --}}
            <div class="space-y-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 lg:col-span-4 dark:border-zinc-800 dark:bg-zinc-950/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-zinc-200">Minterm &amp; Don't-Care Lists</span>
                    <span class="font-mono text-[11px] text-slate-500 dark:text-zinc-400" x-text="'Valid indices: 0–' + (totalCells - 1)"></span>
                </div>

                <div>
                    <label for="kmap-minterms" class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">
                        Minterms &Sigma;m (comma or range e.g. <code class="font-mono">0, 2, 5-7, 10</code>)
                    </label>
                    <input
                        id="kmap-minterms"
                        type="text"
                        x-model="mintermsInput"
                        @input.debounce.200ms="applyMintermInputs()"
                        placeholder="0, 2, 5, 7, 8, 10"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                    >
                </div>

                <div>
                    <label for="kmap-dontcares" class="mb-1 block text-[11px] font-semibold text-slate-600 dark:text-zinc-400">
                        Don't-Cares &Sigma;d (optional X cells e.g. <code class="font-mono">10-15</code>)
                    </label>
                    <input
                        id="kmap-dontcares"
                        type="text"
                        x-model="dontCaresInput"
                        @input.debounce.200ms="applyMintermInputs()"
                        placeholder="e.g. 10, 11, 12, 13, 14, 15"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs text-slate-900 outline-none focus:border-amber-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                    >
                </div>
            </div>

            {{-- Boolean Algebra Expression Parser (4 cols) --}}
            <div class="flex flex-col justify-between rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 lg:col-span-4 dark:border-zinc-800 dark:bg-zinc-950/60">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 dark:text-zinc-200">Boolean Expression Input</span>
                        <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">Parser</span>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500 dark:text-zinc-400">
                        Supports <code class="font-mono">A'B + CD</code>, <code class="font-mono">!A &amp; B | C</code>, <code class="font-mono">(A+B)(C'+D)</code>, and <code class="font-mono">^</code> (XOR).
                    </p>
                    <div class="mt-2.5 flex gap-2">
                        <label for="kmap-expr" class="sr-only">Boolean expression</label>
                        <input
                            id="kmap-expr"
                            type="text"
                            x-model="booleanExprInput"
                            @keydown.enter.prevent="applyBooleanExpression()"
                            placeholder="e.g. B'D' + A'CD"
                            class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-mono text-xs text-slate-900 outline-none focus:border-indigo-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
                        >
                        <button
                            type="button"
                            @click="applyBooleanExpression()"
                            class="cursor-pointer rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Plot
                        </button>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/70 pt-2.5 text-[11px] dark:border-zinc-800">
                    <span class="text-slate-500 dark:text-zinc-400">Quick fill cells:</span>
                    <div class="flex gap-1.5">
                        <button type="button" @click="fillAll(0)" class="cursor-pointer rounded border border-slate-200 bg-white px-2 py-1 font-mono text-[11px] font-semibold text-slate-700 hover:bg-slate-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">All 0</button>
                        <button type="button" @click="fillAll(1)" class="cursor-pointer rounded border border-indigo-200 bg-indigo-50 px-2 py-1 font-mono text-[11px] font-semibold text-indigo-700 hover:bg-indigo-100 dark:border-indigo-900 dark:bg-indigo-950/60 dark:text-indigo-300">All 1</button>
                        <button type="button" @click="fillAll('X')" class="cursor-pointer rounded border border-amber-200 bg-amber-50 px-2 py-1 font-mono text-[11px] font-semibold text-amber-800 hover:bg-amber-100 dark:border-amber-900 dark:bg-amber-950/60 dark:text-amber-300">All X</button>
                    </div>
                </div>
            </div>
        </div>

        <p x-show="error" x-text="error" role="alert" class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-medium text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"></p>
        <p x-show="notice" x-text="notice" role="status" class="mt-3 rounded-xl border border-emerald-200/80 bg-emerald-50/80 px-3.5 py-2 text-xs font-medium text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300"></p>
    </section>

    {{-- Main 12-Column Split Studio: Interactive K-Map Grid + Results & Truth Table --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">

        {{-- Left Column (7 cols on XL): Interactive K-Map Grid & Group Loop Visualizer --}}
        <section class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5 xl:col-span-7 dark:border-zinc-800 dark:bg-zinc-900">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5 dark:border-zinc-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Interactive Gray-Code Karnaugh Map</h2>
                            <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300" x-text="(activeSolution.selectedImplicants?.length || 0) + ' groups'"></span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">
                            Click any cell to toggle its output state. Colored loop borders show prime implicant groupings (open edges wrap around the torus).
                        </p>
                    </div>

                    {{-- Cell Paint Brush Selector --}}
                    <div class="flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 text-xs dark:border-zinc-800 dark:bg-zinc-950">
                        <template x-for="b in [{id:'cycle',label:'Cycle'},{id:'1',label:'Set 1'},{id:'0',label:'Set 0'},{id:'X',label:'Set X'}]" :key="b.id">
                            <button
                                type="button"
                                @click="paintBrush = b.id"
                                :class="paintBrush === b.id ? 'bg-indigo-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-zinc-100'"
                                class="cursor-pointer rounded-lg px-2.5 py-1 font-semibold transition"
                                x-text="b.label"
                            ></button>
                        </template>
                    </div>
                </div>

                {{-- K-Map Plane(s) Container --}}
                <div class="mt-5 grid grid-cols-1 gap-6" :class="kmapPlanes.length > 1 ? 'md:grid-cols-2' : ''">
                    <template x-for="plane in kmapPlanes" :key="plane.planeIndex">
                        <div class="overflow-x-auto rounded-xl border border-slate-200/80 bg-slate-50/40 p-4 dark:border-zinc-800 dark:bg-zinc-950/50">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-indigo-700 dark:text-indigo-300" x-text="plane.planeTitle"></span>
                                <span class="text-[11px] text-slate-400 dark:text-zinc-500">Gray code ordering (00, 01, 11, 10)</span>
                            </div>

                            <table class="mx-auto border-collapse select-none">
                                <thead>
                                    <tr>
                                        <th class="p-2 font-mono text-xs font-bold text-slate-500 dark:text-zinc-400">
                                            <span x-text="plane.cornerLabel"></span>
                                        </th>
                                        <template x-for="colHdr in plane.colHeaders" :key="colHdr">
                                            <th class="min-w-[4.25rem] px-3 py-2 text-center font-mono text-xs font-bold tracking-wider text-indigo-700 dark:text-indigo-300" x-text="colHdr"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, rIdx) in plane.grid" :key="rIdx">
                                        <tr>
                                            <th class="px-3 py-2 text-right font-mono text-xs font-bold tracking-wider text-indigo-700 dark:text-indigo-300" x-text="plane.rowHeaders[rIdx]"></th>
                                            <template x-for="cell in row" :key="cell.minterm">
                                                <td class="p-1">
                                                    <button
                                                        type="button"
                                                        @click="toggleCell(cell.minterm)"
                                                        :style="cell.edgeStyle"
                                                        :title="'m' + cell.minterm + ' (' + cell.binary + ') = ' + cell.value"
                                                        :class="[
                                                            !cell.primaryGroup ? 'border border-slate-200/90 bg-white hover:border-indigo-300 dark:border-zinc-800 dark:bg-zinc-900' : '',
                                                            activeGroupId && !cell.coveringGroups.some(g => g.id === activeGroupId) ? 'opacity-45' : ''
                                                        ].join(' ')"
                                                        class="relative flex h-16 w-16 cursor-pointer flex-col items-center justify-center rounded-xl transition-all sm:h-20 sm:w-20"
                                                    >
                                                        {{-- Minterm Index Sub-Label --}}
                                                        <span class="absolute top-1.5 left-2 font-mono text-[10px] text-slate-400 dark:text-zinc-500" x-text="'m' + cell.minterm"></span>

                                                        {{-- Binary Sub-Label --}}
                                                        <span class="absolute top-1.5 right-2 font-mono text-[9px] text-slate-300 dark:text-zinc-600" x-text="cell.binary"></span>

                                                        {{-- Cell Value (0, 1, X) --}}
                                                        <span
                                                            class="mt-1 font-mono text-xl font-extrabold sm:text-2xl"
                                                            :class="cell.value === 1
                                                                ? 'text-indigo-600 dark:text-indigo-300'
                                                                : cell.value === 'X'
                                                                    ? 'text-amber-600 dark:text-amber-400'
                                                                    : 'text-slate-300 dark:text-zinc-600'"
                                                            x-text="cell.value"
                                                        ></span>

                                                        {{-- Covering Prime Implicant Group Dots --}}
                                                        <div class="absolute bottom-1.5 flex items-center gap-1" x-show="cell.coveringGroups.length > 0">
                                                            <template x-for="grp in cell.coveringGroups" :key="grp.id">
                                                                <span
                                                                    class="h-2 w-2 rounded-full ring-1 ring-white dark:ring-zinc-900"
                                                                    :class="grp.palette?.dot || 'bg-indigo-600 dark:bg-indigo-400'"
                                                                    :title="grp.id + ': ' + grp.term"
                                                                ></span>
                                                            </template>
                                                        </div>
                                                    </button>
                                                </td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Interactive Prime Implicant Group Legend Pills --}}
            <div class="mt-5 border-t border-slate-100 pt-4 dark:border-zinc-800">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-zinc-200">
                        Active Prime Implicant Groups (click a group to isolate its loop)
                    </span>
                    <button
                        type="button"
                        x-show="activeGroupId"
                        @click="activeGroupId = null"
                        class="cursor-pointer text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                    >
                        Show all loops
                    </button>
                </div>

                <div class="flex flex-wrap gap-2" x-show="activeSolution.selectedImplicants.length > 0">
                    <template x-for="group in activeSolution.selectedImplicants" :key="group.id">
                        <button
                            type="button"
                            @click="toggleGroupHighlight(group.id)"
                            :class="[
                                (group.palette?.badge || 'border-indigo-300 bg-indigo-50 text-indigo-800 dark:border-indigo-800 dark:bg-indigo-950/70 dark:text-indigo-200'),
                                activeGroupId === group.id ? 'ring-2 ring-indigo-600 dark:ring-indigo-400 scale-[1.02]' : ''
                            ].join(' ')"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-semibold transition-all"
                        >
                            <span class="h-2.5 w-2.5 rounded-full" :class="group.palette?.dot || 'bg-indigo-600 dark:bg-indigo-400'"></span>
                            <span class="font-mono font-bold" x-text="group.term"></span>
                            <span class="text-[11px] opacity-80" x-text="'· ' + group.groupType"></span>
                            <span class="font-mono text-[10px] opacity-75" x-text="'(m' + group.minterms.join(', m') + ')'"></span>
                        </button>
                    </template>
                </div>

                <p x-show="activeSolution.selectedImplicants.length === 0" class="text-xs text-slate-500 dark:text-zinc-400">
                    No active groups for constant output <code class="font-mono" x-text="activeSolution.expression"></code>.
                </p>
            </div>
        </section>

        {{-- Right Column (5 cols on XL): Minimal Boolean Results, Gate Telemetry & Truth Table --}}
        <div class="space-y-6 xl:col-span-5">

            {{-- Minimal Boolean Expression Output Card --}}
            <section class="rounded-2xl border border-indigo-200/80 bg-gradient-to-br from-indigo-50/60 via-white to-slate-50 p-4 shadow-xs sm:p-5 dark:border-indigo-900/50 dark:from-indigo-950/30 dark:via-zinc-900 dark:to-zinc-900">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-[11px] font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400" x-text="mode === 'sop' ? 'Minimal Sum of Products (SOP)' : 'Minimal Product of Sums (POS)'"></span>
                        <h2 class="mt-0.5 font-mono text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl dark:text-zinc-50">
                            <span x-text="'F(' + variables.join(', ') + ') = '"></span>
                            <span class="text-indigo-600 dark:text-indigo-400" x-text="activeSolution.expression"></span>
                        </h2>
                    </div>
                    <button
                        type="button"
                        @click="copyText('F(' + variables.join(', ') + ') = ' + activeSolution.expression, 'Copied minimal expression.')"
                        class="cursor-pointer rounded-lg border border-indigo-200 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs transition hover:bg-indigo-50 dark:border-indigo-800 dark:bg-zinc-800 dark:text-indigo-300"
                    >
                        Copy
                    </button>
                </div>

                {{-- Dual SOP / POS & Canonical Reference Box --}}
                <div class="mt-3.5 space-y-1.5 rounded-xl border border-slate-200/80 bg-white/90 p-3 font-mono text-xs dark:border-zinc-800 dark:bg-zinc-950/80">
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-[11px] font-sans font-semibold text-slate-500 dark:text-zinc-400">Minimal SOP:</span>
                        <span class="font-semibold text-slate-800 dark:text-zinc-200" x-text="sopSolution.expression"></span>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-[11px] font-sans font-semibold text-slate-500 dark:text-zinc-400">Minimal POS:</span>
                        <span class="font-semibold text-slate-800 dark:text-zinc-200" x-text="posSolution.expression"></span>
                    </div>
                    <div class="border-t border-slate-100 pt-1.5 text-[11px] text-slate-500 dark:border-zinc-800 dark:text-zinc-400" x-text="mode === 'sop' ? canonicalSop : canonicalPos"></div>
                </div>

                {{-- 4 Hardware Cost KPI Cards --}}
                <div class="mt-3.5 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                    <div class="rounded-xl border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-950">
                        <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Implicants</span>
                        <strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="activeSolution.selectedImplicants.length"></strong>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-950">
                        <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Literals</span>
                        <strong class="font-mono text-sm font-bold text-indigo-600 dark:text-indigo-400" x-text="activeSolution.literalCount"></strong>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-950">
                        <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Logic Gates</span>
                        <strong class="font-mono text-sm font-bold text-emerald-600 dark:text-emerald-400" x-text="activeSolution.gateCount"></strong>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-2.5 dark:border-zinc-800 dark:bg-zinc-950">
                        <span class="block text-[10px] font-medium text-slate-500 dark:text-zinc-400">Static Hazards</span>
                        <strong
                            class="font-mono text-sm font-bold"
                            :class="activeSolution.hazardPairs.length > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400'"
                            x-text="activeSolution.hazardPairs.length"
                        ></strong>
                    </div>
                </div>
            </section>

            {{-- Synchronized Interactive Truth Table Card --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/70 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Synchronized Truth Table</h3>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400">Click any output <code class="font-mono">F</code> cell to toggle <code class="font-mono">0 &rarr; 1 &rarr; X</code>.</p>
                    </div>
                    <button
                        type="button"
                        @click="exportTruthTableCsv()"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                    >
                        Export CSV
                    </button>
                </div>

                <div class="max-h-[340px] overflow-auto">
                    <table class="min-w-full text-center font-mono text-xs">
                        <thead class="sticky top-0 border-b border-slate-200 bg-slate-50 text-[11px] text-slate-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-2.5 py-2 font-semibold">#</th>
                                <template x-for="v in variables" :key="v">
                                    <th class="px-2 py-2 font-bold text-slate-800 dark:text-zinc-200" x-text="v"></th>
                                </template>
                                <th class="px-3 py-2 font-bold text-indigo-600 dark:text-indigo-400">F</th>
                                <th class="px-2.5 py-2 text-left font-sans font-semibold">Groups</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/70">
                            <template x-for="row in truthTableRows" :key="row.minterm">
                                <tr
                                    :class="row.isHighlighted ? 'bg-indigo-50/80 dark:bg-indigo-950/40' : 'hover:bg-slate-50/80 dark:hover:bg-zinc-800/40'"
                                    class="transition-colors"
                                >
                                    <td class="px-2.5 py-1.5 text-[11px] text-slate-400" x-text="'m' + row.minterm"></td>
                                    <template x-for="(bit, bIdx) in row.bits" :key="bIdx">
                                        <td class="px-2 py-1.5 text-slate-700 dark:text-zinc-300" x-text="bit"></td>
                                    </template>
                                    <td class="px-3 py-1.5">
                                        <button
                                            type="button"
                                            @click="toggleCell(row.minterm)"
                                            :class="row.value === 1
                                                ? 'bg-indigo-600 text-white'
                                                : row.value === 'X'
                                                    ? 'bg-amber-500 text-white'
                                                    : 'bg-slate-100 text-slate-600 dark:bg-zinc-800 dark:text-zinc-400'"
                                            class="h-6 w-8 cursor-pointer rounded-md font-bold transition hover:scale-105"
                                            x-text="row.value"
                                        ></button>
                                    </td>
                                    <td class="px-2.5 py-1.5 text-left">
                                        <div class="flex flex-wrap gap-1">
                                            <template x-for="grp in row.coveringGroups" :key="grp.id">
                                                <span class="h-2 w-2 rounded-full" :class="grp.palette?.dot || 'bg-indigo-600 dark:bg-indigo-400'" :title="grp.term"></span>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    {{-- Bottom Pedagogical & Engineering Workbench Tabs --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 bg-slate-50/80 px-4 py-3 sm:px-5 dark:border-zinc-800 dark:bg-zinc-950/70">
            <div class="flex flex-wrap gap-1.5">
                <template x-for="tab in [
                    { id: 'walkthrough', label: '1. Step-by-Step Variable Elimination' },
                    { id: 'qmchart', label: '2. Quine–McCluskey & Prime Implicant Chart' },
                    { id: 'circuit', label: '3. 2-Level Logic Gate Schematic' },
                    { id: 'hdl', label: '4. Verilog / VHDL / LaTeX Export' }
                ]" :key="tab.id">
                    <button
                        type="button"
                        @click="activeTab = tab.id"
                        :class="activeTab === tab.id
                            ? 'bg-indigo-600 text-white shadow-xs dark:bg-indigo-500'
                            : 'bg-white text-slate-600 hover:bg-slate-100 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                        class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                        x-text="tab.label"
                    ></button>
                </template>
            </div>
        </div>

        <div class="p-4 sm:p-6">
            {{-- Tab 1: Step-by-Step Student Walkthrough --}}
            <div x-show="activeTab === 'walkthrough'" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <template x-for="group in activeSolution.selectedImplicants" :key="group.id">
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/40 p-4 dark:border-zinc-800 dark:bg-zinc-950/50">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full" :class="group.palette?.dot || 'bg-indigo-600 dark:bg-indigo-400'"></span>
                                    <strong class="font-mono text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="group.id + ' → ' + group.term"></strong>
                                    <span class="rounded-md bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:bg-zinc-800 dark:text-zinc-300" x-text="group.groupType"></span>
                                </div>
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase"
                                    :class="group.isEssential ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300'"
                                    x-text="group.isEssential ? 'Essential Prime Implicant' : 'Secondary Cover'"
                                ></span>
                            </div>

                            <p class="mt-2 text-xs text-slate-600 dark:text-zinc-400">
                                Covers cells: <strong class="font-mono text-slate-800 dark:text-zinc-200" x-text="'m(' + group.minterms.join(', ') + ')'"></strong>
                                &middot; Binary pattern: <code class="rounded bg-white px-1.5 py-0.5 font-mono font-bold text-indigo-600 dark:bg-zinc-900 dark:text-indigo-400" x-text="group.pattern"></code>
                            </p>

                            <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                                <div class="rounded-lg border border-emerald-200/70 bg-emerald-50/50 p-2.5 dark:border-emerald-900/50 dark:bg-emerald-950/25">
                                    <span class="block text-[10px] font-bold uppercase text-emerald-700 dark:text-emerald-300">Kept Variables (Constant)</span>
                                    <p class="mt-1 font-mono text-xs font-semibold text-emerald-900 dark:text-emerald-200" x-text="group.keptVars.length ? group.keptVars.map(k => k.variable + '=' + k.bit).join(', ') : 'None (Constant 1)'"></p>
                                </div>
                                <div class="rounded-lg border border-rose-200/70 bg-rose-50/50 p-2.5 dark:border-rose-900/50 dark:bg-rose-950/25">
                                    <span class="block text-[10px] font-bold uppercase text-rose-700 dark:text-rose-300">Eliminated (Changed 0 &amp; 1)</span>
                                    <p class="mt-1 font-mono text-xs font-semibold text-rose-900 dark:text-rose-200" x-text="group.eliminatedVars.length ? group.eliminatedVars.join(', ') : 'None (Singleton)'"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Static Hazard Alert Box --}}
                <div x-show="activeSolution.hazardPairs.length > 0" class="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                    <h4 class="text-xs font-bold text-amber-900 dark:text-amber-200">
                        Static Timing Hazard Detected (<span x-text="activeSolution.hazardPairs.length"></span> adjacent pair<span x-show="activeSolution.hazardPairs.length > 1">s</span>)
                    </h4>
                    <p class="mt-1 text-xs text-amber-800 dark:text-amber-300">
                        Adjacent active cells that belong to different prime implicant loops without an overlapping consensus loop can cause a momentary glitch during input transitions:
                    </p>
                    <ul class="mt-2 space-y-1 font-mono text-xs text-amber-900 dark:text-amber-200">
                        <template x-for="(hz, hIdx) in activeSolution.hazardPairs" :key="hIdx">
                            <li x-text="'• Cells m' + hz.m1 + ' and m' + hz.m2 + ' are adjacent but unbridged' + (hz.consensusTerm ? (' → Add consensus term: ' + hz.consensusTerm) : '')"></li>
                        </template>
                    </ul>
                </div>
            </div>

            {{-- Tab 2: Quine-McCluskey & Prime Implicant Coverage Chart --}}
            <div x-show="activeTab === 'qmchart'" x-cloak class="space-y-5">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100">Prime Implicant Coverage Chart</h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">
                        Columns with a single checkmark identify Essential Prime Implicants (EPIs).
                    </p>

                    <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 dark:border-zinc-800" x-show="activeSolution.allPrimeImplicants.length > 0">
                        <table class="min-w-full text-left font-mono text-xs">
                            <thead class="border-b border-slate-200 bg-slate-50 text-[11px] text-slate-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
                                <tr>
                                    <th class="px-3 py-2.5 font-sans font-semibold">Implicant</th>
                                    <th class="px-3 py-2.5 font-sans font-semibold">Term</th>
                                    <th class="px-3 py-2.5 font-sans font-semibold">Binary</th>
                                    <th class="px-3 py-2.5 font-sans font-semibold">Status</th>
                                    <template x-for="t in (mode === 'sop' ? mintermList : maxtermList)" :key="t">
                                        <th class="px-2.5 py-2.5 text-center" x-text="t"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                                <template x-for="pi in activeSolution.allPrimeImplicants" :key="pi.id">
                                    <tr :class="pi.isSelected ? 'bg-indigo-50/50 dark:bg-indigo-950/25' : ''">
                                        <td class="px-3 py-2 font-bold text-slate-800 dark:text-zinc-200" x-text="pi.id"></td>
                                        <td class="px-3 py-2 font-bold text-indigo-600 dark:text-indigo-400" x-text="pi.term"></td>
                                        <td class="px-3 py-2 text-slate-600 dark:text-zinc-400" x-text="pi.pattern"></td>
                                        <td class="px-3 py-2 font-sans">
                                            <span
                                                class="rounded px-2 py-0.5 text-[10px] font-bold"
                                                :class="pi.isEssential
                                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                                                    : pi.isSelected
                                                        ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300'
                                                        : 'bg-slate-100 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400'"
                                                x-text="pi.isEssential ? 'Essential' : pi.isSelected ? 'Selected' : 'Redundant'"
                                            ></span>
                                        </td>
                                        <template x-for="t in (mode === 'sop' ? mintermList : maxtermList)" :key="t">
                                            <td class="px-2.5 py-2 text-center">
                                                <span x-show="pi.requiredMinterms.includes(t)" class="font-bold text-indigo-600 dark:text-indigo-400">&times;</span>
                                            </td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Quine-McCluskey Cube Combination Stages --}}
                <div x-show="activeSolution.qmStages.length > 0">
                    <h4 class="text-xs font-bold text-slate-800 dark:text-zinc-200">Quine&ndash;McCluskey Cube Combination Stages</h4>
                    <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <template x-for="stage in activeSolution.qmStages" :key="stage.stage">
                            <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3 dark:border-zinc-800 dark:bg-zinc-950/60">
                                <p class="text-xs font-bold text-slate-800 dark:text-zinc-200" x-text="stage.label"></p>
                                <div class="mt-2 max-h-48 space-y-1 overflow-auto font-mono text-[11px]">
                                    <template x-for="(item, idx) in stage.items" :key="idx">
                                        <div class="flex items-center justify-between rounded bg-white px-2 py-1 dark:bg-zinc-900">
                                            <span class="font-semibold text-indigo-600 dark:text-indigo-400" x-text="item.pattern"></span>
                                            <span class="text-slate-500 dark:text-zinc-400" x-text="'(' + item.minterms.join(',') + ')'"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Tab 3: 2-Level Digital Logic Gate Schematic --}}
            <div x-show="activeTab === 'circuit'" x-cloak class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-zinc-100" x-text="mode === 'sop' ? 'Two-Level AND–OR Logic Network' : 'Two-Level OR–AND Logic Network'"></h3>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">
                            First-stage gates synthesize each prime implicant; the final output gate combines them into <code class="font-mono" x-text="'F(' + variables.join(', ') + ')'"></code>.
                        </p>
                    </div>
                </div>

                <div class=" flex flex-col items-center justify-center gap-6 overflow-x-auto rounded-xl border border-slate-200/80 bg-slate-50/60 p-6 md:flex-row dark:border-zinc-800 dark:bg-zinc-950/70">
                    {{-- Stage 1: Implicant Gates --}}
                    <div class="flex flex-col gap-3">
                        <template x-for="group in activeSolution.selectedImplicants" :key="'gate-' + group.id">
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-2xs dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="flex flex-wrap gap-1.5 font-mono text-xs">
                                    <template x-for="(kv, kIdx) in group.keptVars" :key="kIdx">
                                        <span class="rounded bg-slate-100 px-2 py-0.5 font-semibold text-slate-800 dark:bg-zinc-800 dark:text-zinc-200" x-text="kv.display"></span>
                                    </template>
                                    <span x-show="group.keptVars.length === 0" class="rounded bg-emerald-100 px-2 py-0.5 font-semibold text-emerald-800" x-text="activeSolution.expression"></span>
                                </div>
                                <span class="text-slate-400">&rarr;</span>
                                <span class="rounded-lg border px-2.5 py-1 font-mono text-xs font-bold" :class="group.palette?.badge || 'border-indigo-300 bg-indigo-50 text-indigo-800 dark:border-indigo-800 dark:bg-indigo-950/70 dark:text-indigo-200'" x-text="(group.keptVars.length > 1 ? (mode === 'sop' ? 'AND' : 'OR') + ' → ' : '') + group.term"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Connector Arrow --}}
                    <div x-show="activeSolution.selectedImplicants.length > 1" class="flex flex-col items-center text-indigo-600 dark:text-indigo-400">
                        <span class="font-mono text-xs font-bold" x-text="mode === 'sop' ? 'OR Gate (+)' : 'AND Gate (·)'"></span>
                        <span class="text-xl font-bold">&rarr;</span>
                    </div>

                    {{-- Final Output Node --}}
                    <div class="rounded-2xl border-2 border-indigo-600 bg-indigo-50 px-5 py-4 text-center shadow-sm dark:border-indigo-400 dark:bg-indigo-950/60">
                        <span class="block text-[10px] font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-300">Output Function</span>
                        <strong class="mt-1 block font-mono text-base font-extrabold text-slate-900 dark:text-white" x-text="'F = ' + activeSolution.expression"></strong>
                    </div>
                </div>
            </div>

            {{-- Tab 4: Verilog / VHDL / Python / LaTeX Export --}}
            <div x-show="activeTab === 'hdl'" x-cloak class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="fmt in [
                            { id: 'verilog', label: 'Verilog (IEEE 1364)' },
                            { id: 'vhdl', label: 'VHDL (IEEE 1076)' },
                            { id: 'python', label: 'Python Function' },
                            { id: 'latex', label: 'LaTeX Array & Equation' }
                        ]" :key="fmt.id">
                            <button
                                type="button"
                                @click="hdlFormat = fmt.id"
                                :class="hdlFormat === fmt.id ? 'bg-indigo-600 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'"
                                class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                x-text="fmt.label"
                            ></button>
                        </template>
                    </div>
                    <button
                        type="button"
                        @click="copyText(hdlCode, 'Copied generated code.')"
                        class="cursor-pointer rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700"
                    >
                        Copy code
                    </button>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950">
                    <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-3.5 py-2 font-mono text-[11px] text-slate-400">
                        <span class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="ml-1.5" x-text="hdlFormat === 'verilog' ? 'kmap_logic.v' : hdlFormat === 'vhdl' ? 'kmap_logic.vhd' : hdlFormat === 'python' ? 'kmap_logic.py' : 'kmap_table.tex'"></span>
                        </span>
                        <span class="uppercase" x-text="hdlFormat"></span>
                    </div>
                    <pre class="overflow-auto p-4 font-mono text-xs leading-6 text-indigo-100"><code x-text="hdlCode"></code></pre>
                </div>
            </div>
        </div>
    </section>
</div>