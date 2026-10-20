import { parse as parseToml } from 'smol-toml';

const MAX_FILE_SIZE = 2 * 1024 * 1024;
const MAX_INPUT_LENGTH = 2 * 1024 * 1024;

const BACKENDS = {
    setuptools: {
        label: 'Setuptools',
        requires: ['setuptools>=68'],
        backend: 'setuptools.build_meta',
        description: 'Standard Python packaging backend (PEP 517 / PEP 621)',
    },
    hatchling: {
        label: 'Hatchling (Hatch)',
        requires: ['hatchling'],
        backend: 'hatchling.build',
        description: 'Fast, modern standards-compliant backend used by Hatch',
    },
    flit: {
        label: 'Flit Core',
        requires: ['flit_core>=3.9'],
        backend: 'flit_core.buildapi',
        description: 'Zero-config build backend for pure Python packages',
    },
    poetry: {
        label: 'Poetry Core',
        requires: ['poetry-core>=1.9.0'],
        backend: 'poetry.core.masonry.api',
        description: 'PEP 621 compatible Poetry masonry build backend',
    },
    pdm: {
        label: 'PDM Backend',
        requires: ['pdm-backend'],
        backend: 'pdm.backend',
        description: 'Standards-first PEP 621 build backend from PDM',
    },
    maturin: {
        label: 'Maturin (Rust / PyO3)',
        requires: ['maturin>=1.7,<2.0'],
        backend: 'maturin',
        description: 'Build and publish Rust-based Python extensions',
    },
    uv: {
        label: 'uv_build (Astral uv)',
        requires: ['uv_build>=0.6.0,<0.7.0'],
        backend: 'uv_build',
        description: 'Standalone fast Python build backend for uv workspaces',
    },
};

const OPERATORS = ['===', '==', '~=', '!=', '<=', '>=', '<', '>'];

const DEV_PACKAGE_GROUPS = {
    test: new Set([
        'pytest', 'pytest-cov', 'pytest-asyncio', 'pytest-django', 'pytest-mock',
        'pytest-xdist', 'coverage', 'hypothesis', 'tox', 'nox', 'faker', 'factory-boy',
        'responses', 'respx', 'freezegun',
    ]),
    lint: new Set([
        'ruff', 'black', 'isort', 'flake8', 'pylint', 'mypy', 'pyright', 'bandit',
        'pre-commit', 'autopep8', 'pyupgrade', 'codespell', 'deptry',
    ]),
    docs: new Set([
        'sphinx', 'sphinx-rtd-theme', 'furo', 'myst-parser', 'mkdocs',
        'mkdocs-material', 'mkdocstrings', 'pdoc',
    ]),
    dev: new Set([
        'ipython', 'ipdb', 'ipykernel', 'jupyter', 'jupyterlab', 'debugpy',
        'watchdog', 'python-dotenv', ' bump2version', 'commitizen', 'twine', 'build',
    ]),
};

const EXAMPLES = {
    fastapi: {
        label: 'FastAPI Service',
        badge: 'Web API',
        projectName: 'acme-Order-api',
        projectVersion: '0.4.0',
        description: 'Async FastAPI microservice with SQLAlchemy 2.0 and Pydantic v2',
        pythonVersion: '>=3.11',
        backend: 'hatchling',
        license: 'MIT',
        readme: 'README.md',
        keywords: 'fastapi, async, api, microservice',
        authorName: 'Platform Engineering',
        authorEmail: 'platform@example.com',
        homepageUrl: 'https://api.example.com',
        repositoryUrl: 'https://github.com/example/acme-order-api',
        cliScriptName: 'order-api',
        cliEntryPoint: 'acme_order_api.cli:main',
        input: `# Core Web & Async Framework
fastapi[standard]>=0.115.0,<1.0.0
uvicorn[standard]>=0.30.0
pydantic>=2.9.0,<3.0.0
pydantic-settings~=2.5.2

# Database & Caching
sqlalchemy[asyncio]>=2.0.35
asyncpg>=0.29.0 ; sys_platform != "win32"
alembic>=1.13.2
redis[hiredis]>=5.0.8

# Observability & HTTP Client
httpx>=0.27.2
structlog>=24.4.0
opentelemetry-sdk>=1.27.0

# Test & Lint Tooling
pytest>=8.3.3
pytest-asyncio>=0.24.0
ruff>=0.6.8
mypy>=1.11.2`,
    },
    datascience: {
        label: 'Data Science & ML',
        badge: 'ML / AI',
        projectName: 'customer-churn-ml',
        projectVersion: '1.2.0',
        description: 'Feature engineering and gradient boosting pipeline for tabular churn prediction',
        pythonVersion: '>=3.10,<3.13',
        backend: 'setuptools',
        license: 'Apache-2.0',
        readme: 'README.md',
        keywords: 'machine-learning, data-science, scikit-learn, pandas',
        authorName: 'Data Science Team',
        authorEmail: 'ds-team@example.com',
        homepageUrl: '',
        repositoryUrl: 'https://github.com/example/customer-churn-ml',
        cliScriptName: 'train-model',
        cliEntryPoint: 'churn_ml.pipeline:run',
        input: `# Scientific Computing & Tabular Data
numpy>=1.26.4,<2.1.0
pandas[parquet,excel]~=2.2.2
scipy>=1.13.1
polars>=1.7.0

# Machine Learning & Experiment Tracking
scikit-learn>=1.5.2
lightgbm>=4.5.0
optuna>=4.0.0
mlflow>=2.16.0

# Visualization & Notebooks
matplotlib>=3.9.2
seaborn>=0.13.2
jupyterlab>=4.2.5
ipykernel>=6.29.5`,
    },
    django: {
        label: 'Django Production',
        badge: 'Full-Stack',
        projectName: 'commerce-portal',
        projectVersion: '2.0.1',
        description: 'Enterprise Django web application with Celery background workers',
        pythonVersion: '>=3.11',
        backend: 'setuptools',
        license: 'BSD-3-Clause',
        readme: 'README.md',
        keywords: 'django, web, celery, postgres',
        authorName: 'Web Core Team',
        authorEmail: 'web@example.com',
        homepageUrl: 'https://portal.example.com',
        repositoryUrl: 'https://github.com/example/commerce-portal',
        cliScriptName: '',
        cliEntryPoint: '',
        input: `# Django Core & REST API
Django>=5.1.1,<5.2.0
djangorestframework>=3.15.2
django-cors-headers>=4.4.0
django-environ>=0.11.2

# Database, Queue & Server
psycopg[binary,pool]>=3.2.2
celery[redis]>=5.4.0
gunicorn>=23.0.0 ; sys_platform != "win32"
whitenoise[brotli]>=6.7.0

# Security & Monitoring
sentry-sdk[django]>=2.14.0
cryptography>=43.0.1
pytest-django>=4.9.0`,
    },
    cli: {
        label: 'CLI Utility',
        badge: 'CLI Tool',
        projectName: 'cloud-deploy-cli',
        projectVersion: '0.9.0',
        description: 'Cross-platform developer CLI for managing cloud deployments',
        pythonVersion: '>=3.9',
        backend: 'flit',
        license: 'MIT',
        readme: 'README.md',
        keywords: 'cli, terminal, typer, rich, devops',
        authorName: 'DevOps Tooling',
        authorEmail: 'devops@example.com',
        homepageUrl: '',
        repositoryUrl: 'https://github.com/example/cloud-deploy-cli',
        cliScriptName: 'cdeploy',
        cliEntryPoint: 'cloud_deploy.main:app',
        input: `# CLI Interface & Terminal Rendering
typer>=0.12.5
rich>=13.8.1
click>=8.1.7
shellingham>=1.5.4

# Configuration & Platform Compatibility
platformdirs>=4.3.6
pyyaml>=6.0.2
tomli>=2.0.1 ; python_version < "3.11"
colorama>=0.4.6 ; platform_system == "Windows"
uvloop>=0.20.0 ; platform_system != "Windows"`,
    },
    edgecases: {
        label: 'Migration Audit (Edge Cases)',
        badge: 'Diagnostics',
        projectName: 'legacy-migration-demo',
        projectVersion: '0.1.0rc1',
        description: 'Demonstrates line continuations, hashes, VCS URLs, duplicates, and pip flags',
        pythonVersion: '>=3.10,<4',
        backend: 'hatchling',
        license: 'MIT',
        readme: 'README.md',
        keywords: 'migration, pep621, audit',
        authorName: '',
        authorEmail: '',
        homepageUrl: '',
        repositoryUrl: '',
        cliScriptName: '',
        cliEntryPoint: '',
        input: `--extra-index-url https://download.pytorch.org/whl/cu121
-r requirements-common.txt
-e ./packages/internal-auth

# Line continuation with pip --hash option
requests[security]>=2.31.0,<3.0.0 \\
    --hash=sha256:942c5a758f98d790eaed1a29cb6eefc7ffb0d1cf7af05c3d2791656dbd6ad1e1

# Direct VCS reference with environment marker
internal-proto @ git+https://github.com/example/internal-proto.git@v1.4.2 ; python_version >= "3.10"

# Duplicate package constraint to trigger audit warning
requests==2.32.3
urllib3~=2.2.3 # inline comment stripped safely

# Unrecognized requirement syntax example
invalid requirement line === ???`,
    },
};

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function tomlString(value) {
    return JSON.stringify(String(value));
}

function tomlArray(values, indent = '    ') {
    if (values.length === 0) {
        return '[]';
    }

    return `[\n${values
        .map((value) => `${indent}${tomlString(value)},`)
        .join('\n')}\n]`;
}

function normalizePackageName(name) {
    return name.toLowerCase().replace(/[-_.]+/g, '-');
}

function stripInlineComment(line) {
    // A # without preceding whitespace may belong to a URL fragment.
    return line.replace(/\s+#.*$/, '').trim();
}

function joinContinuations(input) {
    const result = [];
    const lines = input.replace(/\r\n?/g, '\n').split('\n');

    let buffer = '';
    let startLine = 1;
    let currentSection = null;

    for (let index = 0; index < lines.length; index += 1) {
        const lineNumber = index + 1;
        const line = lines[index];

        if (!buffer) {
            startLine = lineNumber;
        }

        const trimmed = line.trimEnd();

        if (!buffer && /^\s*#/.test(trimmed)) {
            const sectionMatch = trimmed.match(/^\s*#\s*(?:\[([a-z0-9_-]+)\]|([a-z0-9_-]+)\s*(?:dependencies|requirements|packages|tools)?\s*:?)\s*$/i);
            if (sectionMatch) {
                const rawGroup = (sectionMatch[1] || sectionMatch[2] || '').toLowerCase();
                if (['dev', 'development', 'test', 'testing', 'tests', 'lint', 'linting', 'docs', 'documentation', 'typing', 'typecheck'].includes(rawGroup)) {
                    if (rawGroup.startsWith('test')) currentSection = 'test';
                    else if (rawGroup.startsWith('lint') || rawGroup.startsWith('typ')) currentSection = 'lint';
                    else if (rawGroup.startsWith('doc')) currentSection = 'docs';
                    else currentSection = 'dev';
                } else if (['core', 'main', 'prod', 'production', 'runtime'].includes(rawGroup)) {
                    currentSection = null;
                }
            }
        }

        if (/\\\s*$/.test(trimmed)) {
            buffer += `${trimmed.replace(/\\\s*$/, ' ')} `;
            continue;
        }

        result.push({
            line: startLine,
            text: `${buffer}${line}`.trim(),
            section: currentSection,
        });

        buffer = '';
    }

    if (buffer.trim()) {
        result.push({
            line: startLine,
            text: buffer.trim(),
            section: currentSection,
        });
    }

    return result;
}

function getRequirementName(requirement) {
    const match = requirement.match(
        /^([A-Za-z0-9][A-Za-z0-9._-]*)/
    );

    return match ? match[1] : null;
}

function dissectRequirement(requirement) {
    const nameMatch = requirement.match(/^([A-Za-z0-9][A-Za-z0-9._-]*)/);
    if (!nameMatch) return null;

    const name = nameMatch[1];
    let rest = requirement.slice(name.length).trim();

    let extras = '';
    const extrasMatch = rest.match(/^(\[\s*[A-Za-z0-9][A-Za-z0-9._-]*(?:\s*,\s*[A-Za-z0-9][A-Za-z0-9._-]*)*\s*\])/);
    if (extrasMatch) {
        extras = extrasMatch[1].replace(/\s+/g, '');
        rest = rest.slice(extrasMatch[1].length).trim();
    }

    let marker = '';
    const semicolonIndex = rest.indexOf(';');
    if (semicolonIndex !== -1) {
        marker = rest.slice(semicolonIndex + 1).trim();
        rest = rest.slice(0, semicolonIndex).trim();
    }

    const isDirectUrl = rest.startsWith('@');
    let versionSpec = rest;
    if (isDirectUrl) {
        versionSpec = `@ ${rest.slice(1).trim()}`;
    } else if (versionSpec) {
        versionSpec = versionSpec
            .split(',')
            .map((part) => part.trim().replace(/\s+/g, ''))
            .filter(Boolean)
            .join(',');
    }

    return {
        name,
        normalizedName: normalizePackageName(name),
        extras,
        versionSpec,
        marker,
        isDirectUrl,
    };
}

function transformRequirement(requirement, options = {}) {
    const parts = dissectRequirement(requirement);
    if (!parts) return requirement;

    const pkgName = options.normalizeNames ? parts.normalizedName : parts.name;
    let spec = parts.versionSpec;

    if (!parts.isDirectUrl && spec) {
        if (options.versionStrategy === 'unpin') {
            spec = '';
        } else if (options.versionStrategy === 'compatible') {
            spec = spec
                .split(',')
                .map((clause) => {
                    const m = clause.match(/^==\s*([0-9]+(?:\.[0-9]+)+.*)$/);
                    return m ? `~=${m[1]}` : clause;
                })
                .join(',');
        } else if (options.versionStrategy === 'minimum') {
            spec = spec
                .split(',')
                .map((clause) => {
                    const m = clause.match(/^==\s*([0-9]+(?:\.[0-9]+)*.*)$/);
                    return m ? `>=${m[1]}` : clause;
                })
                .join(',');
        }
    }

    if (!options.normalizeNames && (!options.versionStrategy || options.versionStrategy === 'preserve')) {
        return requirement;
    }

    let rebuilt = `${pkgName}${parts.extras}`;
    if (spec) {
        rebuilt += parts.isDirectUrl ? ` ${spec}` : spec;
    }
    if (parts.marker) {
        rebuilt += `; ${parts.marker}`;
    }
    return rebuilt;
}

function classifyPackageGroup(normalizedName, sectionHint = null) {
    if (sectionHint) return sectionHint;
    if (DEV_PACKAGE_GROUPS.test.has(normalizedName)) return 'test';
    if (DEV_PACKAGE_GROUPS.lint.has(normalizedName)) return 'lint';
    if (DEV_PACKAGE_GROUPS.docs.has(normalizedName)) return 'docs';
    if (DEV_PACKAGE_GROUPS.dev.has(normalizedName)) return 'dev';
    return 'core';
}

function validateRequirement(requirement) {
    const directUrlPattern =
        /^[A-Za-z0-9][A-Za-z0-9._-]*(?:\[\s*[A-Za-z0-9][A-Za-z0-9._-]*(?:\s*,\s*[A-Za-z0-9][A-Za-z0-9._-]*)*\s*\])?\s*@\s*\S+(?:\s*;\s*.+)?$/;

    const versionPattern = new RegExp(
        `^(?:${OPERATORS.map((operator) => operator.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})\\s*[^,;\\s]+$`
    );

    const normalPattern =
        /^[A-Za-z0-9][A-Za-z0-9._-]*(?:\[\s*[A-Za-z0-9][A-Za-z0-9._-]*(?:\s*,\s*[A-Za-z0-9][A-Za-z0-9._-]*)*\s*\])?(?:\s*(?:(?:===|==|~=|!=|<=|>=|<|>)\s*[^,;\s]+)(?:\s*,\s*(?:===|==|~=|!=|<=|>=|<|>)\s*[^,;\s]+)*)?(?:\s*;\s*.+)?$/;

    if (directUrlPattern.test(requirement)) {
        return { valid: true, name: getRequirementName(requirement) };
    }

    if (!normalPattern.test(requirement)) {
        return { valid: false, name: getRequirementName(requirement) };
    }

    const versionPart = requirement
        .replace(/^[A-Za-z0-9][A-Za-z0-9._-]*(?:\[\s*[A-Za-z0-9][A-Za-z0-9._-]*(?:\s*,\s*[A-Za-z0-9][A-Za-z0-9._-]*)*\s*\])?/, '')
        .split(';')[0]
        .trim();

    if (versionPart && !versionPattern.test(versionPart.split(',')[0].trim())) {
        return { valid: false, name: getRequirementName(requirement) };
    }

    return { valid: true, name: getRequirementName(requirement) };
}

function parseRequirements(input, options = {}) {
    const dependencies = [];
    const warnings = [];
    const unconverted = [];
    const detailedItems = [];
    const optionalGroups = {};
    const seen = new Map();

    const lines = joinContinuations(input);

    for (const entry of lines) {
        const original = entry.text;

        if (!original || original.startsWith('#')) {
            continue;
        }

        const hashOptions = original.match(/(?:^|\s)--hash(?:=|\s+)\S+/g) ?? [];

        let line = stripInlineComment(original);

        if (!line) {
            continue;
        }

        if (hashOptions.length > 0) {
            warnings.push({
                line: entry.line,
                level: 'warning',
                message:
                    'Hash-checking options are not represented in PEP 621 dependencies. Review the original line.',
            });

            line = line.replace(/(?:^|\s)--hash(?:=|\s+)\S+/g, '').trim();
        }

        if (/^(?:-r|--requirement|-c|--constraint)(?:\s|=)/i.test(line)) {
            warnings.push({
                line: entry.line,
                level: 'warning',
                message:
                    'Included or constraint files are not expanded automatically. Add their dependencies separately.',
            });

            unconverted.push({ line: entry.line, text: original });
            continue;
        }

        if (/^(?:-e|--editable)(?:\s|=)/i.test(line)) {
            warnings.push({
                line: entry.line,
                level: 'warning',
                message:
                    'Editable installs require project-specific configuration and were not added to dependencies.',
            });

            unconverted.push({ line: entry.line, text: original });
            continue;
        }

        if (line.startsWith('-') || line.startsWith('--')) {
            warnings.push({
                line: entry.line,
                level: 'warning',
                message:
                    'This pip option or directive is not a project dependency and cannot be translated directly.',
            });

            unconverted.push({ line: entry.line, text: original });
            continue;
        }

        const validation = validateRequirement(line);

        if (!validation.valid || !validation.name) {
            warnings.push({
                line: entry.line,
                level: 'error',
                message:
                    'This line could not be recognized as a supported PEP 508 requirement. It was not converted.',
            });

            unconverted.push({ line: entry.line, text: original });
            continue;
        }

        const normalizedName = normalizePackageName(validation.name);
        const formattedLine = transformRequirement(line, options);
        const dissected = dissectRequirement(formattedLine) || {
            name: validation.name,
            normalizedName,
            extras: '',
            versionSpec: '',
            marker: '',
            isDirectUrl: false,
        };

        const group = options.autoSplitDev
            ? classifyPackageGroup(normalizedName, entry.section)
            : 'core';

        if (seen.has(normalizedName)) {
            const dedup = options.deduplicateMode || 'keep';
            if (dedup === 'first') {
                warnings.push({
                    line: entry.line,
                    level: 'warning',
                    message: `Duplicate dependency "${validation.name}" skipped (kept first occurrence on line ${seen.get(normalizedName).line}).`,
                });
                continue;
            } else if (dedup === 'last') {
                const prev = seen.get(normalizedName);
                warnings.push({
                    line: entry.line,
                    level: 'warning',
                    message: `Duplicate dependency "${validation.name}" replaced earlier constraint from line ${prev.line}.`,
                });
                const prevIdx = detailedItems.findIndex((item) => item.normalizedName === normalizedName);
                if (prevIdx !== -1) detailedItems.splice(prevIdx, 1);
            } else {
                warnings.push({
                    line: entry.line,
                    level: 'warning',
                    message:
                        `Possible duplicate dependency "${validation.name}". The original entry is retained; review both constraints.`,
                });
            }
        }

        const itemRecord = {
            line: entry.line,
            raw: original,
            converted: formattedLine,
            name: dissected.name,
            normalizedName,
            extras: dissected.extras,
            versionSpec: dissected.versionSpec,
            marker: dissected.marker,
            isDirectUrl: dissected.isDirectUrl,
            hasHash: hashOptions.length > 0,
            group,
        };

        seen.set(normalizedName, { line: entry.line });
        detailedItems.push(itemRecord);
    }

    if (options.devInput && options.devInput.trim()) {
        const devParsed = parseRequirements(options.devInput, {
            ...options,
            devInput: '',
            autoSplitDev: false,
        });
        warnings.push(
            ...devParsed.warnings.map((w) => ({
                ...w,
                message: `[Dev requirements] ${w.message}`,
            }))
        );
        unconverted.push(...devParsed.unconverted);
        for (const devItem of devParsed.detailedItems) {
            detailedItems.push({
                ...devItem,
                group: 'dev',
            });
        }
    }

    let orderedItems = [...detailedItems];
    if (options.sortDependencies) {
        orderedItems.sort((a, b) => a.normalizedName.localeCompare(b.normalizedName));
    }

    for (const item of orderedItems) {
        if (item.group === 'core') {
            dependencies.push(item.converted);
        } else {
            if (!optionalGroups[item.group]) {
                optionalGroups[item.group] = [];
            }
            optionalGroups[item.group].push(item.converted);
        }
    }

    return {
        dependencies,
        optionalGroups,
        warnings,
        unconverted,
        detailedItems: orderedItems,
    };
}

function validateProjectName(value) {
    return /^[A-Za-z0-9](?:[A-Za-z0-9._-]*[A-Za-z0-9])?$/.test(value);
}

function validateProjectVersion(value) {
    // Deliberately conservative. Full PEP 440 validation is best done by Python packaging.
    return /^\d+(?:\.\d+)*(?:(?:a|b|rc)\d+)?(?:\.post\d+)?(?:\.dev\d+)?(?:\+[A-Za-z0-9.-]+)?$/i.test(
        value
    );
}

function buildToml(state, parsed) {
    const backend = BACKENDS[state.backend];

    if (!backend) {
        throw new Error('Select a supported build backend.');
    }

    const projectName = state.projectName.trim();
    const projectVersion = state.projectVersion.trim();
    const pythonVersion = state.pythonVersion.trim();

    if (!validateProjectName(projectName)) {
        throw new Error(
            'Project name must use letters, numbers, dots, underscores, or hyphens.'
        );
    }

    if (!validateProjectVersion(projectVersion)) {
        throw new Error(
            'Enter a simple valid-looking version, for example 0.1.0 or 1.2.0rc1.'
        );
    }

    if (
        !pythonVersion ||
        !/^(?:===|==|~=|!=|<=|>=|<|>)\s*\d+(?:\.\d+)*(?:[A-Za-z0-9.*+-]*)?(?:\s*,\s*(?:===|==|~=|!=|<=|>=|<|>)\s*\d+(?:\.\d+)*(?:[A-Za-z0-9.*+-]*)?)*$/.test(
            pythonVersion
        )
    ) {
        throw new Error(
            'Enter Python version specifiers such as >=3.10 or >=3.10,<4.'
        );
    }

    const lines = [
        '[build-system]',
        `requires = ${tomlArray(backend.requires, '')}`,
        `build-backend = ${tomlString(backend.backend)}`,
        '',
        '[project]',
        `name = ${tomlString(projectName)}`,
        `version = ${tomlString(projectVersion)}`,
    ];

    const description = state.description.trim();

    if (description) {
        lines.push(`description = ${tomlString(description)}`);
    }

    const readme = (state.readme || '').trim();
    if (readme) {
        lines.push(`readme = ${tomlString(readme)}`);
    }

    lines.push(`requires-python = ${tomlString(pythonVersion)}`);

    const license = (state.license || '').trim();
    if (license) {
        lines.push(`license = { text = ${tomlString(license)} }`);
    }

    const authorName = state.authorName.trim();
    const authorEmail = state.authorEmail.trim();

    if (authorName || authorEmail) {
        const author = [];

        if (authorName) {
            author.push(`name = ${tomlString(authorName)}`);
        }

        if (authorEmail) {
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(authorEmail)) {
                throw new Error('Enter a valid author email address.');
            }

            author.push(`email = ${tomlString(authorEmail)}`);
        }

        lines.push(`authors = [{ ${author.join(', ')} }]`);
    }

    const keywords = String(state.keywords || '')
        .split(',')
        .map((k) => k.trim())
        .filter(Boolean);

    if (keywords.length > 0) {
        lines.push(`keywords = [${keywords.map((k) => tomlString(k)).join(', ')}]`);
    }

    lines.push('dependencies = ');

    const dependencyArray = tomlArray(parsed.dependencies);
    lines[lines.length - 1] += dependencyArray;

    const optionalGroups = parsed.optionalGroups || {};
    const groupNames = Object.keys(optionalGroups).filter(
        (key) => Array.isArray(optionalGroups[key]) && optionalGroups[key].length > 0
    );

    if (groupNames.length > 0) {
        const groupHeader = state.devGroupFormat === 'pep735'
            ? '[dependency-groups]'
            : '[project.optional-dependencies]';
        lines.push('', groupHeader);
        for (const groupName of groupNames) {
            lines.push(`${groupName} = ${tomlArray(optionalGroups[groupName])}`);
        }
    }

    const homepageUrl = (state.homepageUrl || '').trim();
    const repositoryUrl = (state.repositoryUrl || '').trim();
    const documentationUrl = (state.documentationUrl || '').trim();

    if (homepageUrl || repositoryUrl || documentationUrl) {
        lines.push('', '[project.urls]');
        if (homepageUrl) lines.push(`Homepage = ${tomlString(homepageUrl)}`);
        if (repositoryUrl) lines.push(`Repository = ${tomlString(repositoryUrl)}`);
        if (documentationUrl) lines.push(`Documentation = ${tomlString(documentationUrl)}`);
    }

    const cliScriptName = (state.cliScriptName || '').trim();
    const cliEntryPoint = (state.cliEntryPoint || '').trim();

    if (cliScriptName && cliEntryPoint) {
        if (!/^[A-Za-z0-9][A-Za-z0-9._-]*$/.test(cliScriptName)) {
            throw new Error('CLI script name must contain only letters, numbers, dots, underscores, or hyphens.');
        }
        lines.push('', '[project.scripts]', `${cliScriptName} = ${tomlString(cliEntryPoint)}`);
    }

    if (state.includeRuffConfig) {
        const pyTarget = pythonVersion.match(/3\.(\d+)/);
        const targetVer = pyTarget ? `py3${pyTarget[1]}` : 'py310';
        lines.push(
            '',
            '[tool.ruff]',
            'line-length = 100',
            `target-version = ${tomlString(targetVer)}`
        );
    }

    if (state.includePytestConfig) {
        lines.push(
            '',
            '[tool.pytest.ini_options]',
            'testpaths = ["tests"]',
            'addopts = "-ra -q"'
        );
    }

    if (parsed.unconverted.length > 0) {
        lines.push(
            '',
            '# Review these requirements manually; they were not added to dependencies.'
        );

        for (const item of parsed.unconverted) {
            const safeText = item.text.replace(/[\r\n]/g, ' ');
            lines.push(`# Line ${item.line}: ${safeText}`);
        }
    }

    const output = `${lines.join('\n')}\n`;

    // Parsing the generated document catches malformed TOML before it is shown as valid.
    parseToml(output);

    return output;
}

function highlightTomlDependencyString(rawContent) {
    // Highlights inside a quoted PEP 508 string: "fastapi[standard]>=0.115.0; sys_platform != 'win32'"
    const inner = rawContent.slice(1, -1);
    const semiIdx = inner.indexOf(';');
    const reqPart = semiIdx !== -1 ? inner.slice(0, semiIdx) : inner;
    const markerPart = semiIdx !== -1 ? inner.slice(semiIdx) : '';

    const match = reqPart.match(/^([A-Za-z0-9][A-Za-z0-9._-]*)(\[[^\]]*\])?(.*)$/);
    if (!match) {
        return `<span class="text-emerald-600 dark:text-emerald-300">${escapeHtml(rawContent)}</span>`;
    }

    const [, pkg, extras = '', rest = ''] = match;
    let html = `<span class="text-slate-400 dark:text-zinc-500">&quot;</span>`;
    html += `<span class="font-semibold text-emerald-700 dark:text-emerald-300">${escapeHtml(pkg)}</span>`;
    if (extras) {
        html += `<span class="font-medium text-violet-600 dark:text-violet-300">${escapeHtml(extras)}</span>`;
    }
    if (rest) {
        html += `<span class="text-amber-700 dark:text-amber-300">${escapeHtml(rest)}</span>`;
    }
    if (markerPart) {
        html += `<span class="italic text-sky-600 dark:text-sky-300">${escapeHtml(markerPart)}</span>`;
    }
    html += `<span class="text-slate-400 dark:text-zinc-500">&quot;</span>`;
    return html;
}

function highlightTomlLine(line) {
    const trimmed = line.trim();

    if (!trimmed) {
        return '&nbsp;';
    }

    if (trimmed.startsWith('#')) {
        return `<span class="italic text-slate-400 dark:text-zinc-500">${escapeHtml(line)}</span>`;
    }

    if (/^\[[^\]]+\]$/.test(trimmed)) {
        return `<span class="font-bold text-indigo-600 dark:text-indigo-400">${escapeHtml(line)}</span>`;
    }

    // Array item line e.g.     "requests>=2.31",
    const arrayItemMatch = line.match(/^(\s*)("(?:[^"\\]|\\.)*")(\s*,?\s*)$/);
    if (arrayItemMatch) {
        const [, indent, strToken, trailing] = arrayItemMatch;
        return `${escapeHtml(indent)}${highlightTomlDependencyString(strToken)}<span class="text-slate-400 dark:text-zinc-500">${escapeHtml(trailing)}</span>`;
    }

    // Closing bracket line
    if (/^\s*\],?\s*$/.test(line)) {
        return `<span class="font-semibold text-slate-500 dark:text-zinc-400">${escapeHtml(line)}</span>`;
    }

    // Key = value line
    const kvMatch = line.match(/^(\s*[A-Za-z0-9_.-]+)(\s*=\s*)(.*)$/);
    if (kvMatch) {
        const [, key, eq, rhs] = kvMatch;
        const rhsTrim = rhs.trim();

        let formattedRhs = '';
        if (rhsTrim === '[' || rhsTrim === '[]') {
            formattedRhs = `<span class="font-semibold text-slate-500 dark:text-zinc-400">${escapeHtml(rhs)}</span>`;
        } else if (/^"(?:[^"\\]|\\.)*"$/.test(rhsTrim)) {
            formattedRhs = `<span class="text-emerald-700 dark:text-emerald-300">${escapeHtml(rhs)}</span>`;
        } else if (/^\d+$/.test(rhsTrim) || /^(?:true|false)$/.test(rhsTrim)) {
            formattedRhs = `<span class="font-semibold text-amber-600 dark:text-amber-400">${escapeHtml(rhs)}</span>`;
        } else {
            // Inline table or inline array
            formattedRhs = escapeHtml(rhs)
                .replace(/(&quot;(?:[^&]|&(?!quot;))*&quot;)/g, '<span class="text-emerald-700 dark:text-emerald-300">$1</span>')
                .replace(/\b(name|email|text)\b(?=\s*=)/g, '<span class="font-medium text-violet-600 dark:text-violet-300">$1</span>');
        }

        return `<span class="font-semibold text-sky-700 dark:text-sky-300">${escapeHtml(key)}</span><span class="text-slate-400 dark:text-zinc-500">${escapeHtml(eq)}</span>${formattedRhs}`;
    }

    return escapeHtml(line);
}

export default function requirementsTxtToPyprojectTomlConverter() {
    return {
        input: '',
        devInput: '',
        output: '',
        projectName: 'my-project',
        projectVersion: '0.1.0',
        description: '',
        pythonVersion: '>=3.10',
        authorName: '',
        authorEmail: '',
        backend: 'setuptools',
        license: '',
        readme: '',
        keywords: '',
        homepageUrl: '',
        repositoryUrl: '',
        documentationUrl: '',
        cliScriptName: '',
        cliEntryPoint: '',
        sortDependencies: false,
        deduplicateMode: 'keep',
        versionStrategy: 'preserve',
        normalizeNames: false,
        autoSplitDev: false,
        devGroupFormat: 'optional',
        includeRuffConfig: false,
        includePytestConfig: false,
        selectedExample: '',
        outputViewMode: 'highlighted',
        showAdvancedConfig: false,
        showDevInput: false,
        dependencyFilter: '',
        activeInstallTool: 'uv',
        warnings: [],
        error: '',
        success: '',
        fileName: '',
        isDragging: false,
        isConverting: false,

        get backendOptions() {
            return Object.entries(BACKENDS).map(([id, meta]) => ({
                id,
                ...meta,
            }));
        },

        get exampleOptions() {
            return Object.entries(EXAMPLES).map(([id, item]) => ({
                id,
                label: item.label,
                badge: item.badge,
                description: item.description,
            }));
        },

        get parseOptions() {
            return {
                sortDependencies: this.sortDependencies,
                deduplicateMode: this.deduplicateMode,
                versionStrategy: this.versionStrategy,
                normalizeNames: this.normalizeNames,
                autoSplitDev: this.autoSplitDev,
                devGroupFormat: this.devGroupFormat,
                devInput: this.devInput,
            };
        },

        get parsedSnapshot() {
            if (!this.input && !this.devInput) {
                return {
                    dependencies: [],
                    optionalGroups: {},
                    warnings: [],
                    unconverted: [],
                    detailedItems: [],
                };
            }
            return parseRequirements(this.input, this.parseOptions);
        },

        get dependencyCount() {
            if (!this.input && !this.devInput) {
                return 0;
            }
            const snap = this.parsedSnapshot;
            const optionalCount = Object.values(snap.optionalGroups).reduce(
                (sum, list) => sum + list.length,
                0
            );
            return snap.dependencies.length + optionalCount;
        },

        get errorCount() {
            return this.warnings.filter((item) => item.level === 'error').length;
        },

        get warningCount() {
            return this.warnings.filter((item) => item.level === 'warning').length;
        },

        get highlightedOutputLines() {
            if (!this.output) return [];
            return this.output
                .replace(/\n$/, '')
                .split('\n')
                .map((raw, idx) => ({
                    number: idx + 1,
                    raw,
                    html: highlightTomlLine(raw),
                    isSection: /^\[[^\]]+\]$/.test(raw.trim()),
                }));
        },

        get parsedPackages() {
            const items = this.parsedSnapshot.detailedItems || [];
            const query = this.dependencyFilter.trim().toLowerCase();
            if (!query) return items;
            return items.filter(
                (item) =>
                    item.name.toLowerCase().includes(query) ||
                    item.converted.toLowerCase().includes(query) ||
                    item.group.toLowerCase().includes(query)
            );
        },

        get packageStats() {
            const items = this.parsedSnapshot.detailedItems || [];
            const unconverted = this.parsedSnapshot.unconverted || [];
            return {
                total: items.length,
                core: items.filter((i) => i.group === 'core').length,
                optional: items.filter((i) => i.group !== 'core').length,
                pinnedExact: items.filter((i) => /^==/.test(i.versionSpec)).length,
                rangeConstrained: items.filter((i) => i.versionSpec && !/^==/.test(i.versionSpec) && !i.isDirectUrl).length,
                unpinned: items.filter((i) => !i.versionSpec && !i.isDirectUrl).length,
                withExtras: items.filter((i) => Boolean(i.extras)).length,
                withMarkers: items.filter((i) => Boolean(i.marker)).length,
                directUrls: items.filter((i) => i.isDirectUrl).length,
                unconverted: unconverted.length,
            };
        },

        get installSnippet() {
            const hasOptional = this.packageStats.optional > 0;
            if (this.activeInstallTool === 'pip') {
                return hasOptional
                    ? 'pip install -e ".[dev,test,lint]"'
                    : 'pip install -e .';
            }
            if (this.activeInstallTool === 'poetry') {
                return 'poetry install';
            }
            if (this.activeInstallTool === 'pdm') {
                return 'pdm install';
            }
            return hasOptional
                ? 'uv sync --all-extras'
                : 'uv sync';
        },

        init() {
            this.convert();
        },

        convert() {
            this.error = '';
            this.success = '';
            this.warnings = [];
            this.output = '';

            if (this.input.length > MAX_INPUT_LENGTH) {
                this.error = 'Input exceeds the 2 MB limit.';
                return;
            }

            const parsed = parseRequirements(this.input, this.parseOptions);
            this.warnings = parsed.warnings;

            try {
                this.output = buildToml(this, parsed);

                if (parsed.warnings.length > 0) {
                    this.success =
                        'TOML generated. Review the warnings before using this file.';
                } else {
                    this.success = 'Valid TOML generated successfully.';
                }
            } catch (error) {
                this.error = error instanceof Error
                    ? error.message
                    : 'Unable to generate TOML.';
            }
        },

        loadExample(key, applyMetadata = true) {
            const preset = EXAMPLES[key];
            if (!preset) return;

            this.selectedExample = key;
            this.input = preset.input;
            this.fileName = '';

            if (applyMetadata) {
                this.projectName = preset.projectName;
                this.projectVersion = preset.projectVersion;
                this.description = preset.description;
                this.pythonVersion = preset.pythonVersion;
                this.backend = preset.backend;
                this.license = preset.license || '';
                this.readme = preset.readme || '';
                this.keywords = preset.keywords || '';
                this.authorName = preset.authorName || '';
                this.authorEmail = preset.authorEmail || '';
                this.homepageUrl = preset.homepageUrl || '';
                this.repositoryUrl = preset.repositoryUrl || '';
                this.cliScriptName = preset.cliScriptName || '';
                this.cliEntryPoint = preset.cliEntryPoint || '';
            }

            if (key === 'fastapi') {
                this.autoSplitDev = true;
            } else if (key === 'edgecases') {
                this.autoSplitDev = false;
                this.deduplicateMode = 'keep';
            }

            this.convert();
        },

        clearInput() {
            this.input = '';
            this.devInput = '';
            this.fileName = '';
            this.selectedExample = '';
            this.convert();
        },

        formatInput() {
            if (!this.input.trim()) return;
            const parsed = parseRequirements(this.input, {
                ...this.parseOptions,
                autoSplitDev: false,
            });
            const formattedLines = parsed.detailedItems.map((item) => item.converted);
            for (const unc of parsed.unconverted) {
                formattedLines.push(unc.text);
            }
            this.input = formattedLines.join('\n');
            this.convert();
            this.success = 'Normalized and formatted requirements input.';
        },

        async readFile(file) {
            this.error = '';
            this.success = '';

            if (!file) {
                return;
            }

            if (file.size > MAX_FILE_SIZE) {
                this.error = 'File exceeds the 2 MB limit.';
                return;
            }

            if (!/\.txt$/i.test(file.name)) {
                this.error = 'Choose a .txt requirements file.';
                return;
            }

            try {
                this.input = await file.text();
                this.fileName = file.name;
                this.selectedExample = '';
                this.convert();
            } catch {
                this.error = 'The selected file could not be read.';
            }
        },

        onFileChange(event) {
            const file = event.target.files?.[0];

            this.readFile(file);
            event.target.value = '';
        },

        onDrop(event) {
            this.isDragging = false;

            const file = event.dataTransfer?.files?.[0];

            if (file) {
                this.readFile(file);
            }
        },

        async copyText(text, message = 'Copied to clipboard.') {
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                this.success = message;
            } catch {
                this.error =
                    'Clipboard access was blocked. Select the output and copy it manually.';
            }
        },

        async copyOutput() {
            if (!this.output) {
                return;
            }

            try {
                await navigator.clipboard.writeText(this.output);
                this.success = 'Copied to clipboard.';
            } catch {
                this.error =
                    'Clipboard access was blocked. Select the output and copy it manually.';
            }
        },

        downloadOutput() {
            if (!this.output) {
                return;
            }

            const blob = new Blob([this.output], {
                type: 'text/plain;charset=utf-8',
            });

            const url = URL.createObjectURL(blob);
            const anchor = document.createElement('a');

            anchor.href = url;
            anchor.download = 'pyproject.toml';
            anchor.hidden = true;

            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();

            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        },

        reset() {
            this.input = '';
            this.devInput = '';
            this.output = '';
            this.projectName = 'my-project';
            this.projectVersion = '0.1.0';
            this.description = '';
            this.pythonVersion = '>=3.10';
            this.authorName = '';
            this.authorEmail = '';
            this.backend = 'setuptools';
            this.license = '';
            this.readme = '';
            this.keywords = '';
            this.homepageUrl = '';
            this.repositoryUrl = '';
            this.documentationUrl = '';
            this.cliScriptName = '';
            this.cliEntryPoint = '';
            this.sortDependencies = false;
            this.deduplicateMode = 'keep';
            this.versionStrategy = 'preserve';
            this.normalizeNames = false;
            this.autoSplitDev = false;
            this.devGroupFormat = 'optional';
            this.includeRuffConfig = false;
            this.includePytestConfig = false;
            this.selectedExample = '';
            this.dependencyFilter = '';
            this.warnings = [];
            this.error = '';
            this.success = '';
            this.fileName = '';
            this.convert();
        },
    };
}

if (typeof document !== 'undefined') {
    document.addEventListener('alpine:init', () => {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data(
                'requirementsTxtToPyprojectTomlConverter',
                requirementsTxtToPyprojectTomlConverter
            );
        }
    });
}