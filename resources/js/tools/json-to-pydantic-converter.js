
const PYTHON_KEYWORDS = new Set([
    'False', 'None', 'True', 'and', 'as', 'assert', 'async', 'await',
    'break', 'class', 'continue', 'def', 'del', 'elif', 'else', 'except',
    'finally', 'for', 'from', 'global', 'if', 'import', 'in', 'is',
    'lambda', 'nonlocal', 'not', 'or', 'pass', 'raise', 'return',
    'try', 'while', 'with', 'yield', 'match', 'case',
]);

function pascalCase(value, fallback = 'Model') {
    const words = String(value ?? '')
        .replace(/([a-z0-9])([A-Z])/g, '$1 $2')
        .match(/[a-zA-Z0-9]+/g) ?? [];

    let result = words
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join('');

    if (!result) result = fallback;
    if (/^\d/.test(result)) result = `Model${result}`;

    return result;
}

function snakeCase(value) {
    return String(value ?? '')
        .replace(/([a-z0-9])([A-Z])/g, '$1_$2')
        .replace(/[^a-zA-Z0-9]+/g, '_')
        .replace(/_+/g, '_')
        .replace(/^_|_$/g, '')
        .toLowerCase();
}

function pythonFieldName(key) {
    let name = snakeCase(key);

    if (!name) name = 'field';
    if (/^\d/.test(name)) name = `field_${name}`;

    // Python built-ins such as id, list and type are valid field names.
    // Only Python keywords need a suffix.
    if (PYTHON_KEYWORDS.has(name)) {
        name = `${name}_`;
    }

    return name;
}

function pythonString(value) {
    return JSON.stringify(String(value))
        .replace(/\u2028/g, '\\u2028')
        .replace(/\u2029/g, '\\u2029');
}

function uniqueName(base, used) {
    const cleanBase = pascalCase(base);
    let name = cleanBase;
    let suffix = 2;

    while (used.has(name)) {
        name = `${cleanBase}${suffix++}`;
    }

    used.add(name);
    return name;
}

function uniqueFieldNames(keys) {
    const used = new Set();

    return keys.map(key => {
        const base = pythonFieldName(key);
        let name = base;
        let suffix = 2;

        while (used.has(name)) {
            name = `${base}_${suffix++}`;
        }

        used.add(name);
        return { key, name };
    });
}

function typeSignature(type) {
    if (type.kind === 'object') {
        return `object:${type.fields.map(field =>
            `${field.key}:${field.types.map(typeSignature).join('|')}:${field.optional}`
        ).join(',')}`;
    }

    if (type.kind === 'array') {
        return `array:${type.items.map(typeSignature).join('|')}`;
    }

    return type.kind;
}

function uniqueTypes(types) {
    const unique = new Map();

    types.forEach(type => {
        const signature = typeSignature(type);

        if (!unique.has(signature)) {
            unique.set(signature, type);
        }
    });

    return [...unique.values()];
}

function inferType(values) {
    const present = values.filter(value => value !== undefined);
    const nullable = present.some(value => value === null);
    const nonNull = present.filter(value => value !== null);

    // JSON null by itself provides no evidence for another data type.
    // Represent a null-only value explicitly instead of silently using Any.
    if (nonNull.length === 0) {
        return [{ kind: nullable ? 'none' : 'any' }];
    }

    const types = [];

    if (nonNull.some(value => typeof value === 'string')) {
        types.push({ kind: 'str' });
    }

    if (nonNull.some(value => typeof value === 'boolean')) {
        types.push({ kind: 'bool' });
    }

    if (nonNull.some(value =>
        typeof value === 'number' && Number.isInteger(value)
    )) {
        types.push({ kind: 'int' });
    }

    if (nonNull.some(value =>
        typeof value === 'number' && !Number.isInteger(value)
    )) {
        types.push({ kind: 'float' });
    }

    const objects = nonNull.filter(value =>
        typeof value === 'object' &&
        value !== null &&
        !Array.isArray(value)
    );

    if (objects.length) {
        const keys = [
            ...new Set(objects.flatMap(object => Object.keys(object))),
        ];

        types.push({
            kind: 'object',
            fields: keys.map(key => {
                const fieldValues = objects
                    .filter(object =>
                        Object.prototype.hasOwnProperty.call(object, key)
                    )
                    .map(object => object[key]);

                return {
                    key,
                    optional: objects.some(object =>
                        !Object.prototype.hasOwnProperty.call(object, key)
                    ),
                    types: inferType(fieldValues),
                };
            }),
        });
    }

    const arrays = nonNull.filter(Array.isArray);

    if (arrays.length) {
        const items = arrays.flat();

        types.push({
            kind: 'array',
            items: items.length
                ? inferType(items)
                : [{ kind: 'any' }],
        });
    }

    // Retain a fallback for values that cannot be represented more precisely.
    if (nonNull.some(value =>
        !['string', 'boolean', 'number', 'object'].includes(typeof value)
    )) {
        types.push({ kind: 'any' });
    }

    if (types.length === 0) {
        types.push({ kind: 'any' });
    }

    const result = uniqueTypes(types);

    if (
        nullable &&
        !result.some(type => type.kind === 'any') &&
        !result.some(type => type.kind === 'none')
    ) {
        result.push({ kind: 'none' });
    }

    return uniqueTypes(result);
}

function collectModels(type, suggestedName, state) {
    if (type.kind === 'union') {
        type.options.forEach(option => {
            collectModels(option, suggestedName, state);
        });
        return;
    }

    if (type.kind === 'array') {
        type.items.forEach(item => {
            collectModels(item, `${suggestedName}Item`, state);
        });
        return;
    }

    if (type.kind !== 'object' || state.visited.has(type)) {
        return;
    }

    state.visited.add(type);
    type.className = uniqueName(suggestedName, state.usedNames);

    type.fields.forEach(field => {
        field.types.forEach(fieldType => {
            collectModels(
                fieldType,
                pascalCase(field.key, 'NestedModel'),
                state
            );
        });
    });

    const names = uniqueFieldNames(type.fields.map(field => field.key));

    names.forEach(({ key, name }) => {
        const field = type.fields.find(item => item.key === key);
        field.pythonName = name;
    });

    state.models.push(type);
}

function pythonType(type, version) {
    if (type.kind === 'union') {
        return unionType(type.options, version);
    }

    switch (type.kind) {
        case 'str':
            return 'str';
        case 'int':
            return 'int';
        case 'float':
            return 'float';
        case 'bool':
            return 'bool';
        case 'none':
            return 'None';
        case 'any':
            return 'Any';
        case 'object':
            return type.className ?? 'Dict[str, Any]';
        case 'array': {
            const itemType = unionType(type.items, version);
            return `List[${itemType}]`;
        }
        default:
            return 'Any';
    }
}

function unionType(types, version) {
    const names = uniqueTypes(types).map(type =>
        pythonType(type, version)
    );
    const unique = [...new Set(names)];

    if (unique.length === 1) {
        return unique[0];
    }

    if (version === 'v2' && unique.every(name => name !== 'Any')) {
        return unique.join(' | ');
    }

    return `Union[${unique.join(', ')}]`;
}

function renderField(field, version, indent) {
    const type = unionType(field.types, version);
    const originalKey = field.key;
    const needsAlias = field.pythonName !== originalKey;
    const optional = field.optional;

    let annotation = type;

    // A missing property is optional; explicit JSON null is represented
    // separately in the inferred type union.
    if (
        optional &&
        !field.types.some(type => type.kind === 'none') &&
        !field.types.some(type => type.kind === 'any')
    ) {
        annotation = version === 'v2'
            ? `${type} | None`
            : `Optional[${type}]`;
    }

    const options = [];

    if (needsAlias) {
        options.push(`alias=${pythonString(originalKey)}`);
    }

    options.push(optional ? 'default=None' : 'default=...');

    return `${indent}${field.pythonName}: ${annotation} = Field(${options.join(', ')})`;
}

function generatePydanticCode(jsonValue, options = {}) {
    const version = options.version === 'v1' ? 'v1' : 'v2';
    const rootName = pascalCase(options.rootName || 'RootModel');
    const indentSize = Math.min(
        8,
        Math.max(2, Number(options.indentSize) || 4)
    );
    const indent = ' '.repeat(indentSize);

    const rootIsObject = jsonValue !== null &&
        typeof jsonValue === 'object' &&
        !Array.isArray(jsonValue);

    const rootTypes = inferType([jsonValue]);
    const rootType = rootTypes.length === 1
        ? rootTypes[0]
        : { kind: 'union', options: rootTypes };

    const state = {
        usedNames: new Set([rootName]),
        visited: new Set(),
        models: [],
    };

    if (rootIsObject) {
        state.usedNames.delete(rootName);
        collectModels(rootType, rootName, state);
    } else {
        collectModels(rootType, rootName, state);
    }

    const lines = [
        '"""Generated by AabiTech JSON to Pydantic Converter."""',
        '',
        'from typing import Any, Dict, List, Optional, Union',
        version === 'v2'
            ? 'from pydantic import BaseModel, Field, RootModel'
            : 'from pydantic import BaseModel, Field',
        '',
    ];

    state.models.forEach(model => {
        lines.push(`class ${model.className}(BaseModel):`);

        if (model.fields.length === 0) {
            lines.push(`${indent}pass`);
        } else {
            model.fields.forEach(field => {
                lines.push(renderField(field, version, indent));
            });
        }

        // Pydantic v1 can coerce values inside unions. smart_union reduces
        // unintended conversions when a value already matches a union member.
        if (version === 'v1') {
            lines.push('');
            lines.push(`${indent}class Config:`);
            lines.push(`${indent}${indent}smart_union = True`);
        }

        lines.push('');
    });

    if (!rootIsObject) {
        const rootAnnotation = unionType(rootTypes, version);

        if (version === 'v2') {
            lines.push(`class ${rootName}Root(RootModel[${rootAnnotation}]):`);
            lines.push(`${indent}"""Root model for the supplied JSON value."""`);
        } else {
            lines.push(`class ${rootName}Root(BaseModel):`);
            lines.push(`${indent}__root__: ${rootAnnotation}`);
            lines.push('');
            lines.push(`${indent}class Config:`);
            lines.push(`${indent}${indent}smart_union = True`);
        }

        lines.push('');
    }

    const actualRoot = rootIsObject ? rootName : `${rootName}Root`;

    if (version === 'v2') {
        lines.push('# Validate a Python object or decoded JSON value');
        lines.push(`# model = ${actualRoot}.model_validate(data)`);
        lines.push('');
        lines.push('# Serialize a validated model');
        lines.push('# result = model.model_dump(by_alias=True)');
    } else {
        lines.push('# Validate a Python object or decoded JSON value');
        lines.push(`# model = ${actualRoot}.parse_obj(data)`);
        lines.push('');
        lines.push('# Serialize a validated model');
        lines.push('# result = model.dict(by_alias=True)');
    }

    return lines.join('\n').replace(/[ \t]+$/gm, '').trimEnd() + '\n';
}


function escapeCodeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);
}

function highlightTokens(source, pattern, classify) {
    const text = String(source ?? '');
    let result = '';
    let lastIndex = 0;

    for (const match of text.matchAll(pattern)) {
        const token = match[0];
        const index = match.index;

        result += escapeCodeHtml(text.slice(lastIndex, index));
        result += `<span class="${classify(token)}">${escapeCodeHtml(token)}</span>`;
        lastIndex = index + token.length;
    }

    result += escapeCodeHtml(text.slice(lastIndex));

    return result;
}

function highlightJsonCode(source) {
    const tokenPattern =
        /"(?:\\.|[^"\\])*"(?=\s*:)|"(?:\\.|[^"\\])*"|-?\b\d+(?:\.\d+)?(?:[eE][+-]?\d+)?\b|\b(?:true|false|null)\b|[{}\[\],:]/g;

    return highlightTokens(source, tokenPattern, (token) => {
        if (token.startsWith('"')) {
            return /^\s*:/.test('') ? '' :
                'text-emerald-300';
        }

        if (/^-?\d/.test(token)) return 'text-amber-300';
        if (/^(true|false|null)$/.test(token)) return 'text-violet-300';

        return 'text-slate-400';
    }).replace(
        /<span class="text-emerald-300">("(?:\\.|[^"\\])*")<\/span>(?=\s*&amp;)/g,
        '<span class="text-sky-300">$1</span>'
    );
}

function highlightPythonCode(source) {
    const tokenPattern =
        /#[^\n]*|"""[\s\S]*?"""|'''[\s\S]*?'''|"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|\b(?:from|import|class|def|return|if|else|elif|pass|raise|try|except|as|for|in|is|not|and|or)\b|\b(?:None|True|False)\b|\b\d+(?:\.\d+)?\b|\b(?:str|int|float|bool|bytes|list|dict|set|tuple|Any|Optional|Union|Literal|BaseModel|RootModel|ConfigDict|Field)\b/g;

    return highlightTokens(source, tokenPattern, (token) => {
        if (token.startsWith('#')) return 'text-slate-500 italic';
        if (/^["']/.test(token)) return 'text-emerald-300';
        if (/^(None|True|False)$/.test(token)) return 'text-violet-300';
        if (/^\d/.test(token)) return 'text-amber-300';

        if (/^(str|int|float|bool|bytes|list|dict|set|tuple|Any|Optional|Union|Literal|BaseModel|RootModel|ConfigDict|Field)$/.test(token)) {
            return 'text-cyan-300';
        }

        return 'text-purple-300';
    });
}


window.aabiJsonToPydanticConverter = function () {
    return {
        input: '',
        output: '',
        version: 'v2',
        rootName: 'RootModel',
        indentSize: 4,
        error: '',
        fileName: '',
        isDragging: false,
        inputBytes: 0,

        jsonPlaceholder: '{\n  "userId": 101,\n  "name": "Ada",\n  "active": true\n}',
        pythonPlaceholder: '# Your generated Pydantic model will appear here.',

        highlightJson(source) {
            return highlightJsonCode(source);
        },

        highlightPython(source) {
            return highlightPythonCode(source);
        },

        syncInputScroll(event) {
            const highlight = this.$refs?.jsonHighlight;

            if (!highlight) return;

            highlight.scrollTop = event.target.scrollTop;
            highlight.scrollLeft = event.target.scrollLeft;
        },


        init() {
            this.loadSample();
        },

        get isValid() {
            return Boolean(this.input.trim()) && !this.error;
        },

        get inputLines() {
            return this.input ? this.input.split('\n').length : 0;
        },

        convert() {
            this.error = '';
            this.output = '';
            this.inputBytes = new Blob([this.input]).size;

            if (!this.input.trim()) {
                this.error = 'Paste JSON or load a sample to generate a model.';
                return;
            }

            try {
                const parsed = JSON.parse(this.input);

                this.output = generatePydanticCode(parsed, {
                    version: this.version,
                    rootName: this.rootName,
                    indentSize: this.indentSize,
                });
            } catch (error) {
                this.error = error instanceof SyntaxError
                    ? `Invalid JSON: ${error.message}`
                    : `Could not generate the model: ${error.message}`;
            }
        },

        updateSetting(key, value) {
            this[key] = value;
            this.convert();
        },

        loadSample() {
            this.input = JSON.stringify({
                userId: 101,
                name: 'Ada Lovelace',
                email: null,
                active: true,
                roles: ['admin', 'editor'],
                profile: {
                    city: 'London',
                    verified: true,
                },
                projects: [
                    { name: 'Analytical Engine', year: 1843 },
                    { name: 'Notes', year: 1843, archived: false },
                ],
            }, null, 2);

            this.fileName = '';
            this.convert();
        },

        clear() {
            this.input = '';
            this.output = '';
            this.error = '';
            this.fileName = '';
            this.inputBytes = 0;
        },

        async readFile(file) {
            if (!file) return;

            if (
                !/\.json$/i.test(file.name) &&
                file.type !== 'application/json' &&
                file.type !== 'text/json'
            ) {
                this.error = 'Please select a JSON (.json) file.';
                return;
            }

            const maxBytes = 5 * 1024 * 1024;

            if (file.size > maxBytes) {
                this.error = 'The file exceeds the 5 MB limit.';
                return;
            }

            try {
                this.input = await file.text();
                this.fileName = file.name;
                this.convert();
            } catch {
                this.error = 'The selected file could not be read.';
            }
        },

        async copyCode() {
            if (!this.output) return;

            try {
                await navigator.clipboard.writeText(this.output);
            } catch {
                this.error = 'Clipboard access failed. Select and copy the code manually.';
            }
        },

        downloadCode() {
            if (!this.output) return;

            const blob = new Blob([this.output], {
                type: 'text/x-python;charset=utf-8',
            });

            const url = URL.createObjectURL(blob);
            const anchor = document.createElement('a');

            anchor.href = url;
            anchor.download = `${snakeCase(this.rootName) || 'root_model'}.py`;
            anchor.click();

            URL.revokeObjectURL(url);
        },
    };
};
