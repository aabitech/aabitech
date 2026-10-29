// const BOOTSTRAP_TO_TAILWIND_EXAMPLE = `<div class="container">
//   <div class="row">
//     <div class="col-md-6 mb-3">
//       <div class="d-flex justify-content-between align-items-center">
//         <span class="fw-bold text-primary">Hello</span>
//         <span class="badge bg-success">Ready</span>
//       </div>
//     </div>
//     <div class="col-md-6">
//       <p class="text-center text-muted">A responsive Bootstrap example.</p>
//     </div>
//   </div>
// </div>`;

// const BASE_MAPPINGS = {
//     // Display
//     'd-none': ['hidden', 'exact'],
//     'd-block': ['block', 'exact'],
//     'd-inline': ['inline', 'exact'],
//     'd-inline-block': ['inline-block', 'exact'],
//     'd-flex': ['flex', 'exact'],
//     'd-inline-flex': ['inline-flex', 'exact'],
//     'd-grid': ['grid', 'exact'],
//     'd-table': ['table', 'approximate'],
//     'd-table-row': ['table-row', 'exact'],
//     'd-table-cell': ['table-cell', 'exact'],
//     'd-print-none': ['print:hidden', 'exact'],
//     'd-print-inline': ['print:inline', 'exact'],
//     'd-print-inline-block': ['print:inline-block', 'exact'],
//     'd-print-block': ['print:block', 'exact'],
//     'd-print-table': ['print:table', 'exact'],
//     'd-print-table-row': ['print:table-row', 'exact'],
//     'd-print-table-cell': ['print:table-cell', 'exact'],
//     'd-print-flex': ['print:flex', 'exact'],
//     'd-print-inline-flex': ['print:inline-flex', 'exact'],

//     // Flexbox
//     'flex-fill': ['flex-1', 'approximate'],
//     'flex-grow-0': ['grow-0', 'exact'],
//     'flex-grow-1': ['grow', 'exact'],
//     'flex-shrink-0': ['shrink-0', 'exact'],
//     'flex-shrink-1': ['shrink', 'exact'],
//     'flex-row': ['flex-row', 'exact'],
//     'flex-row-reverse': ['flex-row-reverse', 'exact'],
//     'flex-column': ['flex-col', 'exact'],
//     'flex-column-reverse': ['flex-col-reverse', 'exact'],
//     'flex-wrap': ['flex-wrap', 'exact'],
//     'flex-nowrap': ['flex-nowrap', 'exact'],
//     'flex-wrap-reverse': ['flex-wrap-reverse', 'exact'],

//     // Justify & Align
//     'justify-content-start': ['justify-start', 'exact'],
//     'justify-content-end': ['justify-end', 'exact'],
//     'justify-content-center': ['justify-center', 'exact'],
//     'justify-content-between': ['justify-between', 'exact'],
//     'justify-content-around': ['justify-around', 'exact'],
//     'justify-content-evenly': ['justify-evenly', 'exact'],

//     'align-items-start': ['items-start', 'exact'],
//     'align-items-end': ['items-end', 'exact'],
//     'align-items-center': ['items-center', 'exact'],
//     'align-items-baseline': ['items-baseline', 'exact'],
//     'align-items-stretch': ['items-stretch', 'exact'],

//     'align-content-start': ['content-start', 'exact'],
//     'align-content-end': ['content-end', 'exact'],
//     'align-content-center': ['content-center', 'exact'],
//     'align-content-between': ['content-between', 'exact'],
//     'align-content-around': ['content-around', 'exact'],
//     'align-content-stretch': ['content-stretch', 'exact'],

//     'align-self-auto': ['self-auto', 'exact'],
//     'align-self-start': ['self-start', 'exact'],
//     'align-self-end': ['self-end', 'exact'],
//     'align-self-center': ['self-center', 'exact'],
//     'align-self-baseline': ['self-baseline', 'exact'],
//     'align-self-stretch': ['self-stretch', 'exact'],

//     // Vertical Alignment
//     'align-baseline': ['align-baseline', 'exact'],
//     'align-top': ['align-top', 'exact'],
//     'align-middle': ['align-middle', 'exact'],
//     'align-bottom': ['align-bottom', 'exact'],
//     'align-text-top': ['align-text-top', 'exact'],
//     'align-text-bottom': ['align-text-bottom', 'exact'],

//     // Typography & Text
//     'text-left': ['text-left', 'exact'],
//     'text-center': ['text-center', 'exact'],
//     'text-right': ['text-right', 'exact'],
//     'text-start': ['text-left', 'exact'],
//     'text-end': ['text-right', 'exact'],
//     'text-justify': ['text-justify', 'approximate'],
//     'text-wrap': ['text-wrap', 'exact'],
//     'text-nowrap': ['whitespace-nowrap', 'exact'],
//     'text-truncate': ['truncate', 'approximate'],
//     'text-break': ['break-words', 'approximate'],
//     'text-lowercase': ['lowercase', 'exact'],
//     'text-uppercase': ['uppercase', 'exact'],
//     'text-capitalize': ['capitalize', 'exact'],
//     'text-decoration-none': ['no-underline', 'exact'],
//     'text-decoration-underline': ['underline', 'exact'],
//     'text-decoration-line-through': ['line-through', 'exact'],
//     'text-monospace': ['font-mono', 'exact'],

//     'font-weight-light': ['font-light', 'exact'],
//     'font-weight-lighter': ['font-light', 'approximate'],
//     'font-weight-normal': ['font-normal', 'exact'],
//     'font-weight-bold': ['font-bold', 'exact'],
//     'font-weight-bolder': ['font-extrabold', 'approximate'],
//     'font-italic': ['italic', 'exact'],
//     'font-weight-italic': ['italic', 'exact'],
//     'font-monospace': ['font-mono', 'exact'],

//     'fw-light': ['font-light', 'exact'],
//     'fw-lighter': ['font-light', 'approximate'],
//     'fw-normal': ['font-normal', 'exact'],
//     'fw-medium': ['font-medium', 'exact'],
//     'fw-semibold': ['font-semibold', 'exact'],
//     'fw-bold': ['font-bold', 'exact'],
//     'fw-bolder': ['font-extrabold', 'approximate'],
//     'fst-italic': ['italic', 'exact'],
//     'fst-normal': ['not-italic', 'exact'],

//     // Links
//     'link-underline': ['underline', 'approximate'],
//     'link-underline-opacity-0': ['no-underline', 'approximate'],
//     'link-offset-1': ['underline-offset-1', 'approximate'],
//     'link-offset-2': ['underline-offset-2', 'approximate'],
//     'link-offset-3': ['underline-offset-4', 'approximate'],

//     // Float & Clearfix
//     'float-left': ['float-left', 'exact'],
//     'float-right': ['float-right', 'exact'],
//     'float-start': ['float-left', 'exact'],
//     'float-end': ['float-right', 'exact'],
//     'float-none': ['float-none', 'exact'],
//     'clearfix': ['flow-root', 'approximate'],

//     // Position
//     'position-static': ['static', 'exact'],
//     'position-relative': ['relative', 'exact'],
//     'position-absolute': ['absolute', 'exact'],
//     'position-fixed': ['fixed', 'exact'],
//     'position-sticky': ['sticky', 'exact'],

//     // Overflow & Visibility
//     'overflow-auto': ['overflow-auto', 'exact'],
//     'overflow-hidden': ['overflow-hidden', 'exact'],
//     'overflow-visible': ['overflow-visible', 'exact'],
//     'overflow-scroll': ['overflow-scroll', 'exact'],
//     'overflow-x-auto': ['overflow-x-auto', 'exact'],
//     'overflow-y-auto': ['overflow-y-auto', 'exact'],
//     'overflow-x-hidden': ['overflow-x-hidden', 'exact'],
//     'overflow-y-hidden': ['overflow-y-hidden', 'exact'],
//     'overflow-x-visible': ['overflow-x-visible', 'exact'],
//     'overflow-y-visible': ['overflow-y-visible', 'exact'],
//     'overflow-x-scroll': ['overflow-x-scroll', 'exact'],
//     'overflow-y-scroll': ['overflow-y-scroll', 'exact'],
//     'visible': ['visible', 'exact'],
//     'invisible': ['invisible', 'exact'],

//     // Borders
//     'border': ['border', 'approximate'],
//     'border-0': ['border-0', 'exact'],
//     'border-top': ['border-t', 'approximate'],
//     'border-bottom': ['border-b', 'approximate'],
//     'border-left': ['border-l', 'approximate'],
//     'border-right': ['border-r', 'approximate'],
//     'border-start': ['border-s', 'approximate'],
//     'border-end': ['border-e', 'approximate'],
//     'border-top-0': ['border-t-0', 'exact'],
//     'border-bottom-0': ['border-b-0', 'exact'],
//     'border-left-0': ['border-l-0', 'exact'],
//     'border-right-0': ['border-r-0', 'exact'],
//     'border-start-0': ['border-s-0', 'exact'],
//     'border-end-0': ['border-e-0', 'exact'],
//     'border-1': ['border', 'exact'],
//     'border-2': ['border-2', 'exact'],
//     'border-3': ['border-[3px]', 'exact'],
//     'border-4': ['border-4', 'exact'],
//     'border-5': ['border-[5px]', 'exact'],
//     'border-primary': ['border-indigo-600', 'approximate'],
//     'border-secondary': ['border-slate-600', 'approximate'],
//     'border-success': ['border-green-600', 'approximate'],
//     'border-danger': ['border-red-600', 'approximate'],
//     'border-warning': ['border-amber-500', 'approximate'],
//     'border-info': ['border-cyan-600', 'approximate'],
//     'border-light': ['border-slate-200', 'approximate'],
//     'border-dark': ['border-slate-900', 'approximate'],
//     'border-white': ['border-white', 'exact'],
//     'border-transparent': ['border-transparent', 'exact'],

//     // Border Radius
//     'rounded': ['rounded', 'approximate'],
//     'rounded-0': ['rounded-none', 'exact'],
//     'rounded-1': ['rounded-sm', 'approximate'],
//     'rounded-2': ['rounded', 'approximate'],
//     'rounded-3': ['rounded-md', 'approximate'],
//     'rounded-4': ['rounded-lg', 'approximate'],
//     'rounded-5': ['rounded-xl', 'approximate'],
//     'rounded-sm': ['rounded-sm', 'approximate'],
//     'rounded-lg': ['rounded-lg', 'approximate'],
//     'rounded-xl': ['rounded-xl', 'approximate'],
//     'rounded-circle': ['rounded-full', 'exact'],
//     'rounded-pill': ['rounded-full', 'exact'],
//     'rounded-top': ['rounded-t', 'approximate'],
//     'rounded-bottom': ['rounded-b', 'approximate'],
//     'rounded-left': ['rounded-l', 'approximate'],
//     'rounded-right': ['rounded-r', 'approximate'],
//     'rounded-start': ['rounded-s', 'approximate'],
//     'rounded-end': ['rounded-e', 'approximate'],

//     // Shadows & Opacity
//     'shadow-none': ['shadow-none', 'exact'],
//     'shadow-sm': ['shadow-sm', 'approximate'],
//     'shadow': ['shadow', 'approximate'],
//     'shadow-lg': ['shadow-lg', 'approximate'],
//     'opacity-0': ['opacity-0', 'exact'],
//     'opacity-25': ['opacity-25', 'exact'],
//     'opacity-50': ['opacity-50', 'exact'],
//     'opacity-75': ['opacity-75', 'exact'],
//     'opacity-100': ['opacity-100', 'exact'],

//     // Sizing
//     'w-25': ['w-1/4', 'exact'],
//     'w-50': ['w-1/2', 'exact'],
//     'w-75': ['w-3/4', 'exact'],
//     'w-100': ['w-full', 'exact'],
//     'w-auto': ['w-auto', 'exact'],
//     'mw-100': ['max-w-full', 'exact'],
//     'h-25': ['h-1/4', 'exact'],
//     'h-50': ['h-1/2', 'exact'],
//     'h-75': ['h-3/4', 'exact'],
//     'h-100': ['h-full', 'exact'],
//     'h-auto': ['h-auto', 'exact'],
//     'mh-100': ['max-h-full', 'exact'],
//     'vh-100': ['h-screen', 'approximate'],
//     'min-vh-100': ['min-h-screen', 'approximate'],
//     'vw-100': ['w-screen', 'approximate'],
//     'min-vw-100': ['min-w-screen', 'approximate'],

//     // Margin Auto
//     'm-auto': ['m-auto', 'exact'],
//     'mx-auto': ['mx-auto', 'exact'],
//     'my-auto': ['my-auto', 'exact'],

//     // Grid & Containers
//     'container': [
//         'mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl',
//         'approximate'
//     ],
//     'container-fluid': ['w-full px-4', 'approximate'],
//     'row': ['flex flex-wrap -mx-3', 'approximate'],
//     'col': ['min-w-0 flex-1 px-3', 'approximate'],
//     'col-auto': ['w-auto flex-none px-3', 'approximate'],

//     // Text Colors
//     'text-primary': ['text-indigo-600', 'approximate'],
//     'text-secondary': ['text-slate-600', 'approximate'],
//     'text-success': ['text-green-600', 'approximate'],
//     'text-danger': ['text-red-600', 'approximate'],
//     'text-warning': ['text-amber-500', 'approximate'],
//     'text-info': ['text-cyan-600', 'approximate'],
//     'text-light': ['text-slate-100', 'approximate'],
//     'text-dark': ['text-slate-900', 'approximate'],
//     'text-muted': ['text-slate-500', 'approximate'],
//     'text-body': ['text-slate-900', 'approximate'],
//     'text-black': ['text-black', 'exact'],
//     'text-white': ['text-white', 'exact'],
//     'text-black-50': ['text-black/50', 'approximate'],
//     'text-white-50': ['text-white/50', 'approximate'],
//     'text-reset': ['text-inherit', 'approximate'],

//     // Background Colors
//     'bg-primary': ['bg-indigo-600', 'approximate'],
//     'bg-secondary': ['bg-slate-600', 'approximate'],
//     'bg-success': ['bg-green-600', 'approximate'],
//     'bg-danger': ['bg-red-600', 'approximate'],
//     'bg-warning': ['bg-amber-400', 'approximate'],
//     'bg-info': ['bg-cyan-500', 'approximate'],
//     'bg-light': ['bg-slate-100', 'approximate'],
//     'bg-dark': ['bg-slate-900', 'approximate'],
//     'bg-body': ['bg-white', 'approximate'],
//     'bg-body-secondary': ['bg-slate-100', 'approximate'],
//     'bg-body-tertiary': ['bg-slate-50', 'approximate'],
//     'bg-black': ['bg-black', 'exact'],
//     'bg-white': ['bg-white', 'exact'],
//     'bg-transparent': ['bg-transparent', 'exact'],
//     'bg-gradient': ['bg-gradient-to-b', 'approximate'],

//     // Interactivity & Misc
//     'user-select-none': ['select-none', 'exact'],
//     'user-select-all': ['select-all', 'exact'],
//     'user-select-auto': ['select-auto', 'exact'],
//     'pe-none': ['pointer-events-none', 'exact'],
//     'pe-auto': ['pointer-events-auto', 'exact'],
//     'img-fluid': ['h-auto max-w-full', 'exact'],
//     'list-unstyled': ['list-none', 'exact'],
//     'list-inline': ['list-none', 'approximate'],
//     'ratio': ['aspect-video', 'approximate']
// };

// const BOOTSTRAP_BREAKPOINTS = ['sm', 'md', 'lg', 'xl', 'xxl'];

// const BOOTSTRAP_PREFIX = {
//     sm: 'sm',
//     md: 'md',
//     lg: 'lg',
//     xl: 'xl',
//     xxl: '2xl'
// };

// const SPACING_VALUES = {
//     '0': '0',
//     '1': '1',
//     '2': '2',
//     '3': '4',
//     '4': '6',
//     '5': '12',
//     auto: 'auto'
// };

// const DISPLAY_VALUES = {
//     none: 'hidden',
//     inline: 'inline',
//     'inline-block': 'inline-block',
//     block: 'block',
//     flex: 'flex',
//     'inline-flex': 'inline-flex',
//     grid: 'grid',
//     table: 'table',
//     'table-row': 'table-row',
//     'table-cell': 'table-cell'
// };

// const ALIGNMENT_VALUES = {
//     start: 'start',
//     end: 'end',
//     center: 'center',
//     between: 'between',
//     around: 'around',
//     evenly: 'evenly',
//     stretch: 'stretch',
//     baseline: 'baseline',
//     auto: 'auto'
// };

// function bootstrapLikeClass(name) {
//     return /^(container(?:-|$)|row$|col(?:-|$)|g[xy]?-|gap-|d-|-?[mp][trblxyse]?-(?:n?[0-5]|auto)|text-|bg-|border(?:-|$)|rounded(?:-|$)|fw-|fst-|fs-|lh-|font-weight-|font-italic$|font-monospace$|justify-content-|align-(?:items|content|self)-|flex-|order-|float-|position-|top-|bottom-|start-|end-|z-|overflow-|w-(?:25|50|75|100|auto)$|h-(?:25|50|75|100|auto)$|m[wh]-100$|min-v[wh]-100$|v[wh]-100$|shadow(?:-|$)|opacity-|visible$|invisible$|user-select-|pe-|link-|ratio$|btn(?:-|$)|alert(?:-|$)|badge$|card(?:-|$)|navbar(?:-|$)|nav(?:-|$)|form(?:-|$)|input-group(?:-|$)|table(?:-|$)|breadcrumb(?:-|$)|pagination(?:-|$)|modal(?:-|$)|dropdown(?:-|$)|accordion(?:-|$)|spinner(?:-|$)|progress(?:-|$)|list-group(?:-|$)|carousel(?:-|$)|collapse$|tooltip$|popover$|img-fluid$|list-unstyled$|list-inline$)/.test(name);
// }

// function validBootstrapBreakpoint(breakpoint, bootstrapVersion) {
//     return BOOTSTRAP_BREAKPOINTS.includes(breakpoint)
//         && !(bootstrapVersion === '4' && breakpoint === 'xxl');
// }

// function breakpointsWarning(bootstrapVersion, tailwindVersion) {
//     const differences = [];

//     if (bootstrapVersion === '4') {
//         differences.push('Bootstrap 4 uses 576/768/992/1200px breakpoints by default; Tailwind defaults differ.');
//     } else {
//         differences.push('Bootstrap 5 uses 576/768/992/1200/1400px breakpoints by default; Tailwind defaults differ.');
//     }

//     if (tailwindVersion === '3' || tailwindVersion === '4') {
//         differences.push('Responsive prefixes were preserved, but their pixel thresholds may change in Tailwind.');
//     }

//     return differences;
// }

// function dynamicMapping(name, bootstrapVersion, tailwindVersion) {
//     let match;

//     // 1. Responsive containers: container-sm, container-md, etc.
//     match = name.match(/^container-(sm|md|lg|xl|xxl)$/);
//     if (match) {
//         const [, bp] = match;
//         if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
//         return {
//             replacement: 'mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl',
//             status: 'approximate',
//             message: 'Responsive container mapped to standard Tailwind container classes.'
//         };
//     }

//     // 2. Bootstrap grid columns: col-6, col-md-6, col-lg-auto, col-md.
//     match = name.match(/^col(?:-([a-z]+))?(?:-(\d+|auto))?$/);
//     if (match) {
//         const [, breakpoint, size] = match;
//         const prefix = breakpoint ? BOOTSTRAP_PREFIX[breakpoint] : null;

//         if (breakpoint && (!prefix || !validBootstrapBreakpoint(breakpoint, bootstrapVersion))) {
//             return null;
//         }

//         if (size && size !== 'auto' && (Number(size) < 1 || Number(size) > 12)) {
//             return null;
//         }

//         const responsivePrefix = prefix ? `${prefix}:` : '';
//         let utilities;

//         if (size === 'auto') {
//             utilities = `${responsivePrefix}w-auto ${responsivePrefix}flex-none`;
//         } else if (size) {
//             const commonFractions = {
//                 1: 'w-1/12', 2: 'w-1/6', 3: 'w-1/4', 4: 'w-1/3',
//                 5: 'w-5/12', 6: 'w-1/2', 7: 'w-7/12', 8: 'w-2/3',
//                 9: 'w-3/4', 10: 'w-5/6', 11: 'w-11/12', 12: 'w-full'
//             };
//             const widthClass = commonFractions[Number(size)];
//             utilities = `${responsivePrefix}${widthClass} ${responsivePrefix}flex-none`;
//         } else {
//             utilities = `${responsivePrefix}min-w-0 ${responsivePrefix}flex-1`;
//         }

//         return {
//             replacement: `${utilities} px-3`,
//             status: 'approximate',
//             message: 'Grid conversion is approximate. Check row gutters, nested columns, and responsive behavior.'
//         };
//     }

//     // 3. Display utilities: d-md-flex, d-lg-none, etc.
//     match = name.match(/^d-([a-z]+)-(.+)$/);
//     if (match) {
//         const [, breakpoint, value] = match;
//         if (!validBootstrapBreakpoint(breakpoint, bootstrapVersion) || !DISPLAY_VALUES[value]) {
//             return null;
//         }
//         const prefix = BOOTSTRAP_PREFIX[breakpoint];
//         return {
//             replacement: `${prefix}:${DISPLAY_VALUES[value]}`,
//             status: 'exact',
//             message: 'The utility name maps directly. Confirm that the breakpoint thresholds match.'
//         };
//     }

//     // 4. Responsive flexbox direction, wrap, fill, grow, shrink: flex-md-row, flex-lg-column, flex-md-grow-1, etc.
//     match = name.match(/^flex-(sm|md|lg|xl|xxl)-(row|row-reverse|column|column-reverse|wrap|nowrap|wrap-reverse|fill|grow-0|grow-1|shrink-0|shrink-1)$/);
//     if (match) {
//         const [, bp, action] = match;
//         if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
//         const prefix = BOOTSTRAP_PREFIX[bp];
//         const map = {
//             'row': 'flex-row',
//             'row-reverse': 'flex-row-reverse',
//             'column': 'flex-col',
//             'column-reverse': 'flex-col-reverse',
//             'wrap': 'flex-wrap',
//             'nowrap': 'flex-nowrap',
//             'wrap-reverse': 'flex-wrap-reverse',
//             'fill': 'flex-1',
//             'grow-0': 'grow-0',
//             'grow-1': 'grow',
//             'shrink-0': 'shrink-0',
//             'shrink-1': 'shrink'
//         };
//         return {
//             replacement: `${prefix}:${map[action]}`,
//             status: action === 'fill' ? 'approximate' : 'exact',
//             message: 'Responsive flex utility mapped; verify breakpoint thresholds.'
//         };
//     }

//     // 5. Responsive alignment: justify-content-md-center, align-items-lg-end, align-self-sm-stretch
//     match = name.match(/^(justify-content|align-items|align-content|align-self)-(sm|md|lg|xl|xxl)-(start|end|center|between|around|evenly|stretch|baseline|auto)$/);
//     if (match) {
//         const [, prop, bp, val] = match;
//         if (!validBootstrapBreakpoint(bp, bootstrapVersion) || !ALIGNMENT_VALUES[val]) return null;
//         const propPrefix = {
//             'justify-content': 'justify',
//             'align-items': 'items',
//             'align-content': 'content',
//             'align-self': 'self'
//         }[prop];
//         return {
//             replacement: `${BOOTSTRAP_PREFIX[bp]}:${propPrefix}-${ALIGNMENT_VALUES[val]}`,
//             status: 'exact',
//             message: 'Responsive alignment utility mapped; review breakpoint differences.'
//         };
//     }

//     // 6. Responsive text alignment: text-md-center, text-lg-start.
//     match = name.match(/^text-(sm|md|lg|xl|xxl)-(left|center|right|start|end)$/);
//     if (match) {
//         const [, breakpoint, alignment] = match;
//         if (!validBootstrapBreakpoint(breakpoint, bootstrapVersion)) return null;
//         const value = alignment === 'start' ? 'left' : alignment === 'end' ? 'right' : alignment;

//         return {
//             replacement: `${BOOTSTRAP_PREFIX[breakpoint]}:text-${value}`,
//             status: 'exact',
//             message: 'Responsive prefix preserved; review breakpoint differences.'
//         };
//     }

//     // 7. Responsive float: float-md-start, float-lg-none
//     match = name.match(/^float-(sm|md|lg|xl|xxl)-(left|right|start|end|none)$/);
//     if (match) {
//         const [, bp, dir] = match;
//         if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
//         const value = dir === 'start' ? 'left' : dir === 'end' ? 'right' : dir;
//         return {
//             replacement: `${BOOTSTRAP_PREFIX[bp]}:float-${value}`,
//             status: 'exact',
//             message: 'Responsive float mapped.'
//         };
//     }

//     // 8. Responsive and non-responsive positive/negative spacing:
//     // Supports mt-3, mt-md-3, mt-n3, mt-md-n3, and -mt-3.
//     match = name.match(/^(-)?([mp])([trblxyse]?)(?:-(sm|md|lg|xl|xxl))?-(n)?([0-5]|auto)$/);
//     if (match) {
//         const [, leadingMinus, kind, side, breakpoint, negPrefix, size] = match;
//         const isNegative = Boolean(leadingMinus || negPrefix);

//         // Padding cannot be negative, and '0' / 'auto' cannot be negative
//         if (isNegative && (kind === 'p' || size === '0' || size === 'auto')) {
//             return null;
//         }

//         if (breakpoint && !validBootstrapBreakpoint(breakpoint, bootstrapVersion)) {
//             return null;
//         }

//         const spacing = SPACING_VALUES[size];
//         if (spacing === undefined) return null;

//         const prefix = breakpoint ? `${BOOTSTRAP_PREFIX[breakpoint]}:` : '';
//         const minus = isNegative ? '-' : '';

//         return {
//             replacement: `${prefix}${minus}${kind}${side}-${spacing}`,
//             status: isNegative ? 'approximate' : 'exact',
//             message: 'Mapped using the default Bootstrap and Tailwind spacing scales.'
//         };
//     }

//     // 9. Bootstrap 4 and 5 order utilities (responsive & non-responsive).
//     match = name.match(/^order(?:-(sm|md|lg|xl|xxl))?-(first|last|0|1|2|3|4|5)$/);
//     if (match) {
//         const [, bp, order] = match;
//         if (bp && !validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
//         const prefix = bp ? `${BOOTSTRAP_PREFIX[bp]}:` : '';
//         return {
//             replacement: `${prefix}order-${order}`,
//             status: 'exact',
//             message: 'Order utility mapped. Verify behavior in your layout.'
//         };
//     }

//     // 10. Bootstrap's numeric flex-grow/shrink utilities.
//     match = name.match(/^flex-(grow|shrink)(?:-(0|1))?$/);
//     if (match) {
//         const [, kind, amount = '1'] = match;
//         return {
//             replacement: `${kind === 'grow' ? 'grow' : 'shrink'}${amount === '0' ? '-0' : ''}`,
//             status: 'exact',
//             message: 'Flex growth/shrink utility mapped.'
//         };
//     }

//     // 11. Bootstrap background and text opacity utilities are theme-dependent.
//     match = name.match(/^(bg|text)-(opacity|black|white)-(\d+)$/);
//     if (match) {
//         return {
//             replacement: '',
//             status: 'unsupported',
//             message: 'Opacity utility needs a version- and theme-aware mapping; class was preserved.'
//         };
//     }

//     // 12. Typography sizes, line height, z-index and inset utilities.
//     match = name.match(/^fs-(1|2|3|4|5|6)$/);
//     if (match) {
//         const sizes = { 1: 'text-4xl', 2: 'text-3xl', 3: 'text-2xl', 4: 'text-xl', 5: 'text-lg', 6: 'text-base' };
//         return {
//             replacement: sizes[match[1]],
//             status: 'approximate',
//             message: 'Bootstrap font-size scale differs from Tailwind defaults; verify typography.'
//         };
//     }

//     match = name.match(/^lh-(1|sm|base|lg)$/);
//     if (match) {
//         const values = { '1': 'leading-none', sm: 'leading-tight', base: 'leading-normal', lg: 'leading-relaxed' };
//         return {
//             replacement: values[match[1]],
//             status: 'approximate',
//             message: 'Line-height scale translated to a nearby Tailwind utility.'
//         };
//     }

//     match = name.match(/^z-(n1|0|1|2|3)$/);
//     if (match) {
//         const values = { n1: '-z-10', 0: 'z-0', 1: 'z-10', 2: 'z-20', 3: 'z-30' };
//         return {
//             replacement: values[match[1]],
//             status: 'approximate',
//             message: 'Bootstrap z-index values may differ from Tailwind configuration.'
//         };
//     }

//     match = name.match(/^(top|bottom|start|end)-(0|50|100)$/);
//     if (match) {
//         const [, side, pos] = match;
//         const posMap = { '0': '0', '50': '1/2', '100': 'full' };
//         return {
//             replacement: `${side}-${posMap[pos]}`,
//             status: 'exact',
//             message: 'Inset utility mapped; ensure the element has a positioning context.'
//         };
//     }

//     // 13. Bootstrap spacing aliases: g-*, gx-*, gy-* and gap utilities.
//     match = name.match(/^(g|gx|gy|gap|column-gap|row-gap)(?:-(sm|md|lg|xl|xxl))?-(0|1|2|3|4|5)$/);
//     if (match) {
//         const [, kind, breakpoint, size] = match;
//         if (breakpoint && !validBootstrapBreakpoint(breakpoint, bootstrapVersion)) return null;
//         const prefix = breakpoint ? `${BOOTSTRAP_PREFIX[breakpoint]}:` : '';
//         const value = SPACING_VALUES[size];
//         const utility = (kind === 'gx' || kind === 'column-gap') ? `gap-x-${value}`
//             : (kind === 'gy' || kind === 'row-gap') ? `gap-y-${value}`
//             : `gap-${value}`;
//         return {
//             replacement: `${prefix}${utility}`,
//             status: 'approximate',
//             message: 'Gutter/gap conversion may differ from Bootstrap row gutters. Review spacing in the preview.'
//         };
//     }

//     // 14. Responsive widths and heights.
//     match = name.match(/^(w|h)-(sm|md|lg|xl|xxl)-(25|50|75|100|auto)$/);
//     if (match) {
//         const [, kind, bp, value] = match;
//         if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
//         const mapped = value === '25' ? '1/4' : value === '50' ? '1/2' : value === '75' ? '3/4' : value === '100' ? 'full' : 'auto';
//         return {
//             replacement: `${BOOTSTRAP_PREFIX[bp]}:${kind}-${mapped}`,
//             status: 'approximate',
//             message: 'Responsive sizing utility mapped; verify dimensions and breakpoint behavior.'
//         };
//     }

//     // 15. General responsive fallback for any base utility (e.g., border-md-0, shadow-lg-none)
//     match = name.match(/^([a-z]+(?:-[a-z]+)*)-(sm|md|lg|xl|xxl)-([a-z0-9]+)$/);
//     if (match) {
//         const [, family, bp, suffix] = match;
//         const baseKey = `${family}-${suffix}`;
//         if (validBootstrapBreakpoint(bp, bootstrapVersion) && BASE_MAPPINGS[baseKey]) {
//             const [baseReplacement, baseStatus] = BASE_MAPPINGS[baseKey];
//             if (baseReplacement) {
//                 const prefixed = baseReplacement
//                     .split(/\s+/)
//                     .map((cls) => `${BOOTSTRAP_PREFIX[bp]}:${cls}`)
//                     .join(' ');
//                 return {
//                     replacement: prefixed,
//                     status: baseStatus,
//                     message: 'Responsive variant mapped from base utility.'
//                 };
//             }
//         }
//     }

//     return null;
// }

// function getClassMapping(name, bootstrapVersion, tailwindVersion) {
//     if (BASE_MAPPINGS[name]) {
//         const [replacement, status] = BASE_MAPPINGS[name];

//         return {
//             replacement,
//             status,
//             message: status === 'exact'
//                 ? 'Recognized utility with an equivalent Tailwind utility.'
//                 : status === 'approximate'
//                     ? 'The result is a best-effort approximation; compare the rendered layout.'
//                     : 'No verified mapping exists. The original class has been preserved.'
//         };
//     }

//     const dynamic = dynamicMapping(name, bootstrapVersion, tailwindVersion);

//     if (dynamic) {
//         return dynamic;
//     }

//     if (bootstrapLikeClass(name)) {
//         return {
//             replacement: '',
//             status: 'unsupported',
//             message: 'No verified V1 mapping exists. The original class has been preserved.'
//         };
//     }

//     return null;
// }

// function bootstrapToTailwindConverter() {
//     return {
//         bootstrapVersion: '5',
//         tailwindVersion: '3',
//         source: BOOTSTRAP_TO_TAILWIND_EXAMPLE,
//         output: '',
//         activeTab: 'converter',
//         previewWidth: 'desktop',
//         diagnosticFilter: 'all',
//         mappingReference: [
//             { from: 'd-none', to: 'hidden', status: 'exact' },
//             { from: 'd-flex', to: 'flex', status: 'exact' },
//             { from: 'justify-content-between', to: 'justify-between', status: 'exact' },
//             { from: 'align-items-center', to: 'items-center', status: 'exact' },
//             { from: 'fw-bold', to: 'font-bold', status: 'exact' },
//             { from: 'text-center', to: 'text-center', status: 'exact' },
//             { from: 'mt-3', to: 'mt-4', status: 'exact' },
//             { from: 'p-4', to: 'p-6', status: 'exact' },
//             { from: 'w-50', to: 'w-1/2', status: 'exact' },
//             { from: 'col-md-6', to: 'md:w-1/2 md:flex-none px-3', status: 'approximate' },
//             { from: 'container', to: 'mx-auto w-full px-4 ...', status: 'approximate' },
//             { from: 'text-primary', to: 'text-indigo-600', status: 'approximate' },
//             { from: 'bg-success', to: 'bg-green-600', status: 'approximate' },
//             { from: 'card', to: 'manual component rewrite', status: 'unsupported' }
//         ],
//         diagnostics: [],
//         sourceScrollTop: 0,
//         outputScrollTop: 0,
//         copyMessage: '',
//         sourceCopyMessage: '',
//         errorMessage: '',
//         stats: {
//             recognized: 0,
//             exact: 0,
//             approximate: 0,
//             unsupported: 0,
//             confidence: null
//         },

//         get filteredDiagnostics() {
//             return this.diagnosticFilter === 'all'
//                 ? this.diagnostics
//                 : this.diagnostics.filter((item) => item.status === this.diagnosticFilter);
//         },

//         init() {
//             this.convert();
//         },

//         setTab(tab) {
//             this.activeTab = tab;
//         },

//         highlightHtml(value) {
//             const escape = (text) => String(text)
//                 .replace(/&/g, '&amp;').replace(/</g, '&lt;')
//                 .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
//                 .replace(/'/g, '&#39;');
//             const source = String(value ?? '');
//             const tokenPattern = /<!--[\s\S]*?-->|<!DOCTYPE[^>]*>|<\/?[A-Za-z][^>]*>|\s+/gi;
//             let result = '';
//             let cursor = 0;
//             for (const match of source.matchAll(tokenPattern)) {
//                 result += escape(source.slice(cursor, match.index));
//                 const token = match[0];
//                 if (/^<!--/.test(token)) {
//                     result += `<span class="bt-syntax-comment">${escape(token)}</span>`;
//                 } else if (/^<!DOCTYPE/i.test(token)) {
//                     result += `<span class="bt-syntax-doctype">${escape(token)}</span>`;
//                 } else if (/^\s+$/.test(token)) {
//                     result += escape(token);
//                 } else {
//                     const tagMatch = token.match(/^(<\/?)([A-Za-z][\w:-]*)/);
//                     if (!tagMatch) {
//                         result += escape(token);
//                     } else {
//                         const open = tagMatch[1];
//                         const tag = tagMatch[2];
//                         const rest = token.slice(tagMatch[0].length);
//                         result += `<span class="bt-syntax-punctuation">${escape(open)}</span><span class="bt-syntax-tag">${escape(tag)}</span>`;
//                         let restCursor = 0;
//                         const attrPattern = /([\w:@.\-]+)(\s*=\s*)("[^"]*"|'[^']*'|[^\s>]+)/g;
//                         for (const attr of rest.matchAll(attrPattern)) {
//                             result += escape(rest.slice(restCursor, attr.index));
//                             result += `<span class="bt-syntax-attr">${escape(attr[1])}</span>${escape(attr[2])}`;
//                             const val = attr[3];
//                             if (/^class$/i.test(attr[1])) {
//                                 result += `<span class="bt-syntax-class">${escape(val)}</span>`;
//                             } else if (/^['"]/.test(val)) {
//                                 result += `<span class="bt-syntax-string">${escape(val)}</span>`;
//                             } else {
//                                 result += `<span class="bt-syntax-value">${escape(val)}</span>`;
//                             }
//                             restCursor = attr.index + attr[0].length;
//                         }
//                         result += escape(rest.slice(restCursor));
//                     }
//                 }
//                 cursor = match.index + token.length;
//             }
//             result += escape(source.slice(cursor));
//             return result + (source.endsWith('\n') ? ' ' : '');
//         },

//         syncEditorScroll(event, target) {
//             const overlay = this.$refs[`${target}Highlight`];
//             if (overlay) {
//                 overlay.scrollTop = event.target.scrollTop;
//                 overlay.scrollLeft = event.target.scrollLeft;
//             }
//         },

//         formatHtml() {
//             const input = this.source.trim();
//             if (!input) return;
//             const doc = new DOMParser().parseFromString(input, 'text/html');
//             const voidTags = new Set(['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr']);
//             const rawTextTags = new Set(['pre', 'textarea', 'script', 'style']);
//             const indent = (node, depth = 0) => {
//                 const pad = '  '.repeat(depth);
//                 if (node.nodeType === Node.TEXT_NODE) {
//                     const text = node.textContent.trim();
//                     return text ? `${pad}${text}` : '';
//                 }
//                 if (node.nodeType === Node.COMMENT_NODE) {
//                     return `${pad}<!--${node.textContent}-->`;
//                 }
//                 if (node.nodeType !== Node.ELEMENT_NODE) return '';
//                 const tag = node.tagName.toLowerCase();
//                 const attrs = Array.from(node.attributes).map((attr) => {
//                     const value = attr.value.replace(/&/g, '&amp;').replace(/"/g, '&quot;');
//                     return ` ${attr.name}="${value}"`;
//                 }).join('');
//                 const opening = `<${tag}${attrs}>`;
//                 if (voidTags.has(tag)) return `${pad}${opening}`;
//                 if (rawTextTags.has(tag)) {
//                     return `${pad}${opening}${node.textContent}</${tag}>`;
//                 }
//                 const children = Array.from(node.childNodes);
//                 const hasElementChildren = children.some((child) => child.nodeType === Node.ELEMENT_NODE || child.nodeType === Node.COMMENT_NODE);
//                 if (!hasElementChildren) {
//                     const text = children.map((child) => child.textContent).join('');
//                     return `${pad}${opening}${text}</${tag}>`;
//                 }
//                 const formattedChildren = children.map((child) => indent(child, depth + 1)).filter(Boolean);
//                 return `${pad}${opening}\n${formattedChildren.join('\n')}\n${pad}</${tag}>`;
//             };
//             this.source = Array.from(doc.body.childNodes).map((node) => indent(node)).filter(Boolean).join('\n');
//             this.convert();
//         },

//         downloadOutput() {
//             if (!this.output) return;
//             const blob = new Blob([this.output], { type: 'text/html;charset=utf-8' });
//             const url = URL.createObjectURL(blob);
//             const link = document.createElement('a');
//             link.href = url;
//             link.download = 'tailwind-converted.html';
//             document.body.appendChild(link);
//             link.click();
//             link.remove();
//             URL.revokeObjectURL(url);
//         },

//         get previewSrcdoc() {
//             const safeOutput = String(this.output || '')
//                 .replace(/<script\b[^>]*>[\s\S]*?<\/script\s*>/gi, '')
//                 .replace(/<(iframe|object|embed|form)\b[^>]*>[\s\S]*?<\/\1\s*>/gi, '')
//                 .replace(/<(iframe|object|embed|form)\b[^>]*\/?\s*>/gi, '')
//                 .replace(/\son[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
//                 .replace(/\s(srcdoc|formaction)\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
//                 .replace(/javascript\s*:/gi, '');
//             return `<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"><\/script><style>body{font-family:ui-sans-serif,system-ui;padding:1rem;color:#0f172a}*{box-sizing:border-box}</style></head><body>${safeOutput}</body></html>`;
//         },

//         loadExample() {
//             this.source = BOOTSTRAP_TO_TAILWIND_EXAMPLE;
//             this.convert();
//         },

//         clearAll() {
//             this.source = '';
//             this.output = '';
//             this.diagnostics = [];
//             this.copyMessage = '';
//             this.sourceCopyMessage = '';
//             this.errorMessage = '';
//             this.diagnosticFilter = 'all';
//             this.activeTab = 'converter';
//             this.stats = {
//                 recognized: 0,
//                 exact: 0,
//                 approximate: 0,
//                 unsupported: 0,
//                 confidence: null
//             };
//         },

//         convert() {
//             this.copyMessage = '';
//             this.errorMessage = '';

//             if (!this.source.trim()) {
//                 this.output = '';
//                 this.diagnostics = [];
//                 this.stats = {
//                     recognized: 0,
//                     exact: 0,
//                     approximate: 0,
//                     unsupported: 0,
//                     confidence: null
//                 };
//                 return;
//             }

//             if (this.source.length > 250000) {
//                 this.errorMessage = 'Please keep the HTML snippet under 250,000 characters for V1.';
//                 this.output = '';
//                 this.diagnostics = [];
//                 return;
//             }

//             try {
//                 const parser = new DOMParser();
//                 const doc = parser.parseFromString(this.source, 'text/html');

//                 const diagnostics = [];
//                 const seenDiagnostics = new Set();

//                 const counts = {
//                     recognized: 0,
//                     exact: 0,
//                     approximate: 0,
//                     unsupported: 0,
//                     confidence: null
//                 };

//                 const addDiagnostic = (original, mapping) => {
//                     const key = `${original}:${mapping.status}:${mapping.replacement}`;

//                     if (seenDiagnostics.has(key)) return;

//                     seenDiagnostics.add(key);
//                     diagnostics.push({
//                         key,
//                         original,
//                         replacement: mapping.replacement,
//                         status: mapping.status,
//                         message: mapping.message
//                     });

//                     counts.recognized += 1;
//                     counts[mapping.status] += 1;
//                 };

//                 doc.body.querySelectorAll('[class]').forEach((element) => {
//                     const originalClasses = Array.from(element.classList);
//                     const outputClasses = [];

//                     for (const original of originalClasses) {
//                         const mapping = getClassMapping(
//                             original,
//                             this.bootstrapVersion,
//                             this.tailwindVersion
//                         );

//                         if (!mapping) {
//                             outputClasses.push(original);
//                             continue;
//                         }

//                         addDiagnostic(original, mapping);

//                         if (mapping.replacement) {
//                             outputClasses.push(...mapping.replacement.split(/\s+/).filter(Boolean));
//                         } else {
//                             // Unsupported classes are preserved for safe review.
//                             outputClasses.push(original);
//                         }
//                     }

//                     // Remove duplicate utilities without disturbing class order.
//                     element.setAttribute('class', [...new Set(outputClasses)].join(' '));
//                 });

//                 counts.confidence = counts.recognized > 0
//                     ? Math.round((counts.exact / counts.recognized) * 100)
//                     : null;

//                 this.output = doc.body.innerHTML.trim();
//                 this.diagnostics = diagnostics;
//                 this.stats = counts;

//                 // Trigger breakpoint warning whenever any responsive class or container is mapped
//                 const hasResponsiveClass = diagnostics.some((item) =>
//                     item.original === 'container' || /(?:^|-)(sm|md|lg|xl|xxl)(?:-|$)/.test(item.original)
//                 );

//                 if (hasResponsiveClass) {
//                     for (const warning of breakpointsWarning(this.bootstrapVersion, this.tailwindVersion)) {
//                         const key = `warning:${warning}`;

//                         if (!seenDiagnostics.has(key)) {
//                             seenDiagnostics.add(key);
//                             this.diagnostics.push({
//                                 key,
//                                 original: 'Responsive breakpoint',
//                                 replacement: '',
//                                 status: 'approximate',
//                                 message: warning
//                             });
//                         }
//                     }
//                 }
//             } catch (error) {
//                 this.errorMessage = 'Unable to parse this HTML snippet. Check the markup and try again.';
//                 this.output = '';
//                 this.diagnostics = [];
//             }
//         },

//         async copySource() {
//             if (!this.source) return;
//             try {
//                 await navigator.clipboard.writeText(this.source);
//                 this.sourceCopyMessage = 'Copied';
//                 window.setTimeout(() => { this.sourceCopyMessage = ''; }, 1600);
//             } catch (error) {
//                 this.errorMessage = 'Clipboard access failed. Select the input and copy it manually.';
//             }
//         },

//         async copyOutput() {
//             if (!this.output) return;

//             try {
//                 await navigator.clipboard.writeText(this.output);
//                 this.copyMessage = 'Copied to clipboard';

//                 window.setTimeout(() => {
//                     this.copyMessage = '';
//                 }, 1800);
//             } catch (error) {
//                 this.errorMessage = 'Clipboard access failed. Select the output and copy it manually.';
//             }
//         }
//     };
// }

// document.addEventListener('alpine:init', () => {
//     window.Alpine.data('bootstrapToTailwindConverter', bootstrapToTailwindConverter);
// });

const BOOTSTRAP_TO_TAILWIND_PRESETS = {
    grid: `<div class="container py-4">
  <div class="row g-3 align-items-center">
    <div class="col-12 col-md-6">
      <div class="d-flex justify-content-between align-items-center rounded border bg-white p-3 shadow-sm">
        <span class="fw-bold text-primary">Bootstrap 5 Grid</span>
        <span class="badge rounded-pill bg-success">Ready</span>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <p class="mb-0 text-center text-md-start text-muted">Responsive Bootstrap columns converted to Tailwind CSS utilities.</p>
    </div>
  </div>
</div>`,
    card: `<div class="card shadow-sm" style="max-width: 24rem;">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold text-dark">Pro Plan</span>
    <span class="badge bg-primary">Popular</span>
  </div>
  <div class="card-body">
    <h5 class="card-title fw-bold">$29 / month</h5>
    <p class="card-text text-muted mb-4">Includes unlimited Bootstrap to Tailwind CSS conversions, live preview, and React JSX export.</p>
    <a href="#" class="btn btn-primary w-100">Start Free Migration</a>
  </div>
</div>`,
    navbar: `<header class="border-bottom bg-white py-3 px-4 shadow-sm">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <a href="#" class="fw-bold fs-4 text-dark text-decoration-none">AabiTech UI</a>
    <nav class="d-flex align-items-center gap-3">
      <a href="#" class="text-secondary text-decoration-none fw-medium">Features</a>
      <a href="#" class="text-secondary text-decoration-none fw-medium">Docs</a>
      <button type="button" class="btn btn-sm btn-outline-primary">Sign In</button>
    </nav>
  </div>
</header>`,
    alert: `<div class="alert alert-warning d-flex align-items-start gap-3" role="alert">
  <div class="flex-grow-1">
    <h6 class="fw-bold mb-1">Breakpoint Threshold Notice</h6>
    <p class="mb-0 small">Bootstrap sm starts at 576px while Tailwind sm starts at 640px. Verify mobile-first layouts in the preview tab.</p>
  </div>
  <span class="badge bg-warning text-dark">Review</span>
</div>`,
    form: `<form class="rounded border bg-white p-4 shadow-sm">
  <div class="mb-3">
    <label for="dev-email" class="form-label">Work Email</label>
    <input type="email" id="dev-email" class="form-control" placeholder="you@example.com">
    <div class="form-text">Your markup stays 100% local in your browser.</div>
  </div>
  <div class="form-check mb-3">
    <input type="checkbox" id="jsx-opt" class="form-check-input">
    <label for="jsx-opt" class="form-check-label">Export React className attributes</label>
  </div>
  <button type="submit" class="btn btn-success w-100">Convert Snippet</button>
</form>`,
    table: `<div class="table-responsive rounded border bg-white shadow-sm">
  <table class="table table-striped table-hover mb-0">
    <thead class="bg-light">
      <tr>
        <th class="p-3 fw-semibold">Bootstrap Class</th>
        <th class="p-3 fw-semibold">Spacing (rem)</th>
        <th class="p-3 fw-semibold text-end">Tailwind Equivalent</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="p-3 font-monospace">mb-3</td>
        <td class="p-3">1.0rem (16px)</td>
        <td class="p-3 font-monospace text-end text-primary fw-bold">mb-4</td>
      </tr>
      <tr>
        <td class="p-3 font-monospace">p-5</td>
        <td class="p-3">3.0rem (48px)</td>
        <td class="p-3 font-monospace text-end text-primary fw-bold">p-12</td>
      </tr>
    </tbody>
  </table>
</div>`
};

const BOOTSTRAP_TO_TAILWIND_EXAMPLE = BOOTSTRAP_TO_TAILWIND_PRESETS.grid;

const BASE_MAPPINGS = {
    // Display
    'd-none': ['hidden', 'exact'],
    'd-block': ['block', 'exact'],
    'd-inline': ['inline', 'exact'],
    'd-inline-block': ['inline-block', 'exact'],
    'd-flex': ['flex', 'exact'],
    'd-inline-flex': ['inline-flex', 'exact'],
    'd-grid': ['grid', 'exact'],
    'd-table': ['table', 'approximate'],
    'd-table-row': ['table-row', 'exact'],
    'd-table-cell': ['table-cell', 'exact'],
    'd-print-none': ['print:hidden', 'exact'],
    'd-print-inline': ['print:inline', 'exact'],
    'd-print-inline-block': ['print:inline-block', 'exact'],
    'd-print-block': ['print:block', 'exact'],
    'd-print-table': ['print:table', 'exact'],
    'd-print-table-row': ['print:table-row', 'exact'],
    'd-print-table-cell': ['print:table-cell', 'exact'],
    'd-print-flex': ['print:flex', 'exact'],
    'd-print-inline-flex': ['print:inline-flex', 'exact'],

    // Screen Reader / Accessibility
    'visually-hidden': ['sr-only', 'exact'],
    'visually-hidden-focusable': ['sr-only focus:not-sr-only', 'exact'],
    'sr-only': ['sr-only', 'exact'],
    'sr-only-focusable': ['sr-only focus:not-sr-only', 'exact'],

    // Flexbox
    'flex-fill': ['flex-1', 'approximate'],
    'flex-grow-0': ['grow-0', 'exact'],
    'flex-grow-1': ['grow', 'exact'],
    'flex-shrink-0': ['shrink-0', 'exact'],
    'flex-shrink-1': ['shrink', 'exact'],
    'flex-row': ['flex-row', 'exact'],
    'flex-row-reverse': ['flex-row-reverse', 'exact'],
    'flex-column': ['flex-col', 'exact'],
    'flex-column-reverse': ['flex-col-reverse', 'exact'],
    'flex-wrap': ['flex-wrap', 'exact'],
    'flex-nowrap': ['flex-nowrap', 'exact'],
    'flex-wrap-reverse': ['flex-wrap-reverse', 'exact'],

    // Justify & Align
    'justify-content-start': ['justify-start', 'exact'],
    'justify-content-end': ['justify-end', 'exact'],
    'justify-content-center': ['justify-center', 'exact'],
    'justify-content-between': ['justify-between', 'exact'],
    'justify-content-around': ['justify-around', 'exact'],
    'justify-content-evenly': ['justify-evenly', 'exact'],

    'align-items-start': ['items-start', 'exact'],
    'align-items-end': ['items-end', 'exact'],
    'align-items-center': ['items-center', 'exact'],
    'align-items-baseline': ['items-baseline', 'exact'],
    'align-items-stretch': ['items-stretch', 'exact'],

    'align-content-start': ['content-start', 'exact'],
    'align-content-end': ['content-end', 'exact'],
    'align-content-center': ['content-center', 'exact'],
    'align-content-between': ['content-between', 'exact'],
    'align-content-around': ['content-around', 'exact'],
    'align-content-stretch': ['content-stretch', 'exact'],

    'align-self-auto': ['self-auto', 'exact'],
    'align-self-start': ['self-start', 'exact'],
    'align-self-end': ['self-end', 'exact'],
    'align-self-center': ['self-center', 'exact'],
    'align-self-baseline': ['self-baseline', 'exact'],
    'align-self-stretch': ['self-stretch', 'exact'],

    // Vertical Alignment
    'align-baseline': ['align-baseline', 'exact'],
    'align-top': ['align-top', 'exact'],
    'align-middle': ['align-middle', 'exact'],
    'align-bottom': ['align-bottom', 'exact'],
    'align-text-top': ['align-text-top', 'exact'],
    'align-text-bottom': ['align-text-bottom', 'exact'],

    // Typography & Text
    'text-left': ['text-left', 'exact'],
    'text-center': ['text-center', 'exact'],
    'text-right': ['text-right', 'exact'],
    'text-start': ['text-left', 'exact'],
    'text-end': ['text-right', 'exact'],
    'text-justify': ['text-justify', 'approximate'],
    'text-wrap': ['text-wrap', 'exact'],
    'text-nowrap': ['whitespace-nowrap', 'exact'],
    'text-truncate': ['truncate', 'approximate'],
    'text-break': ['break-words', 'approximate'],
    'text-lowercase': ['lowercase', 'exact'],
    'text-uppercase': ['uppercase', 'exact'],
    'text-capitalize': ['capitalize', 'exact'],
    'text-decoration-none': ['no-underline', 'exact'],
    'text-decoration-underline': ['underline', 'exact'],
    'text-decoration-line-through': ['line-through', 'exact'],
    'text-monospace': ['font-mono', 'exact'],

    'font-weight-light': ['font-light', 'exact'],
    'font-weight-lighter': ['font-light', 'approximate'],
    'font-weight-normal': ['font-normal', 'exact'],
    'font-weight-bold': ['font-bold', 'exact'],
    'font-weight-bolder': ['font-extrabold', 'approximate'],
    'font-italic': ['italic', 'exact'],
    'font-weight-italic': ['italic', 'exact'],
    'font-monospace': ['font-mono', 'exact'],

    'fw-light': ['font-light', 'exact'],
    'fw-lighter': ['font-light', 'approximate'],
    'fw-normal': ['font-normal', 'exact'],
    'fw-medium': ['font-medium', 'exact'],
    'fw-semibold': ['font-semibold', 'exact'],
    'fw-bold': ['font-bold', 'exact'],
    'fw-bolder': ['font-extrabold', 'approximate'],
    'fst-italic': ['italic', 'exact'],
    'fst-normal': ['not-italic', 'exact'],

    // Headings, Display & Inline Text Utilities
    'h1': ['text-4xl font-semibold leading-tight', 'approximate'],
    'h2': ['text-3xl font-semibold leading-tight', 'approximate'],
    'h3': ['text-2xl font-semibold leading-snug', 'approximate'],
    'h4': ['text-xl font-semibold leading-snug', 'approximate'],
    'h5': ['text-lg font-medium leading-normal', 'approximate'],
    'h6': ['text-base font-medium leading-normal', 'approximate'],
    'display-1': ['text-7xl font-light leading-none', 'approximate'],
    'display-2': ['text-6xl font-light leading-none', 'approximate'],
    'display-3': ['text-5xl font-light leading-tight', 'approximate'],
    'display-4': ['text-4xl font-light leading-tight', 'approximate'],
    'display-5': ['text-3xl font-light leading-snug', 'approximate'],
    'display-6': ['text-2xl font-light leading-snug', 'approximate'],
    'lead': ['text-lg font-normal leading-relaxed', 'approximate'],
    'small': ['text-xs', 'approximate'],
    'mark': ['bg-amber-100 px-1 py-0.5', 'approximate'],
    'initialism': ['text-xs uppercase tracking-wider', 'approximate'],
    'blockquote': ['border-l-4 border-slate-300 pl-4 italic text-slate-700', 'approximate'],
    'blockquote-footer': ['mt-2 text-xs text-slate-500', 'approximate'],

    // Links
    'link-underline': ['underline', 'approximate'],
    'link-underline-opacity-0': ['no-underline', 'approximate'],
    'link-offset-1': ['underline-offset-1', 'approximate'],
    'link-offset-2': ['underline-offset-2', 'approximate'],
    'link-offset-3': ['underline-offset-4', 'approximate'],

    // Float & Clearfix
    'float-left': ['float-left', 'exact'],
    'float-right': ['float-right', 'exact'],
    'float-start': ['float-left', 'exact'],
    'float-end': ['float-right', 'exact'],
    'float-none': ['float-none', 'exact'],
    'clearfix': ['flow-root', 'approximate'],

    // Position
    'position-static': ['static', 'exact'],
    'position-relative': ['relative', 'exact'],
    'position-absolute': ['absolute', 'exact'],
    'position-fixed': ['fixed', 'exact'],
    'position-sticky': ['sticky', 'exact'],
    'fixed-top': ['fixed inset-x-0 top-0 z-50', 'approximate'],
    'fixed-bottom': ['fixed inset-x-0 bottom-0 z-50', 'approximate'],
    'sticky-top': ['sticky top-0 z-40', 'approximate'],

    // Overflow & Visibility
    'overflow-auto': ['overflow-auto', 'exact'],
    'overflow-hidden': ['overflow-hidden', 'exact'],
    'overflow-visible': ['overflow-visible', 'exact'],
    'overflow-scroll': ['overflow-scroll', 'exact'],
    'overflow-x-auto': ['overflow-x-auto', 'exact'],
    'overflow-y-auto': ['overflow-y-auto', 'exact'],
    'overflow-x-hidden': ['overflow-x-hidden', 'exact'],
    'overflow-y-hidden': ['overflow-y-hidden', 'exact'],
    'overflow-x-visible': ['overflow-x-visible', 'exact'],
    'overflow-y-visible': ['overflow-y-visible', 'exact'],
    'overflow-x-scroll': ['overflow-x-scroll', 'exact'],
    'overflow-y-scroll': ['overflow-y-scroll', 'exact'],
    'visible': ['visible', 'exact'],
    'invisible': ['invisible', 'exact'],

    // Borders
    'border': ['border border-slate-200', 'approximate'],
    'border-0': ['border-0', 'exact'],
    'border-top': ['border-t border-slate-200', 'approximate'],
    'border-bottom': ['border-b border-slate-200', 'approximate'],
    'border-left': ['border-l border-slate-200', 'approximate'],
    'border-right': ['border-r border-slate-200', 'approximate'],
    'border-start': ['border-s border-slate-200', 'approximate'],
    'border-end': ['border-e border-slate-200', 'approximate'],
    'border-top-0': ['border-t-0', 'exact'],
    'border-bottom-0': ['border-b-0', 'exact'],
    'border-left-0': ['border-l-0', 'exact'],
    'border-right-0': ['border-r-0', 'exact'],
    'border-start-0': ['border-s-0', 'exact'],
    'border-end-0': ['border-e-0', 'exact'],
    'border-1': ['border', 'exact'],
    'border-2': ['border-2', 'exact'],
    'border-3': ['border-[3px]', 'exact'],
    'border-4': ['border-4', 'exact'],
    'border-5': ['border-[5px]', 'exact'],
    'border-primary': ['border-indigo-600', 'approximate'],
    'border-secondary': ['border-slate-600', 'approximate'],
    'border-success': ['border-green-600', 'approximate'],
    'border-danger': ['border-red-600', 'approximate'],
    'border-warning': ['border-amber-500', 'approximate'],
    'border-info': ['border-cyan-600', 'approximate'],
    'border-light': ['border-slate-200', 'approximate'],
    'border-dark': ['border-slate-900', 'approximate'],
    'border-white': ['border-white', 'exact'],
    'border-transparent': ['border-transparent', 'exact'],

    // Border Radius
    'rounded': ['rounded', 'approximate'],
    'rounded-0': ['rounded-none', 'exact'],
    'rounded-1': ['rounded-sm', 'approximate'],
    'rounded-2': ['rounded', 'approximate'],
    'rounded-3': ['rounded-md', 'approximate'],
    'rounded-4': ['rounded-lg', 'approximate'],
    'rounded-5': ['rounded-xl', 'approximate'],
    'rounded-sm': ['rounded-sm', 'approximate'],
    'rounded-lg': ['rounded-lg', 'approximate'],
    'rounded-xl': ['rounded-xl', 'approximate'],
    'rounded-circle': ['rounded-full', 'exact'],
    'rounded-pill': ['rounded-full', 'exact'],
    'rounded-top': ['rounded-t', 'approximate'],
    'rounded-bottom': ['rounded-b', 'approximate'],
    'rounded-left': ['rounded-l', 'approximate'],
    'rounded-right': ['rounded-r', 'approximate'],
    'rounded-start': ['rounded-s', 'approximate'],
    'rounded-end': ['rounded-e', 'approximate'],

    // Shadows & Opacity
    'shadow-none': ['shadow-none', 'exact'],
    'shadow-sm': ['shadow-sm', 'approximate'],
    'shadow': ['shadow', 'approximate'],
    'shadow-lg': ['shadow-lg', 'approximate'],
    'opacity-0': ['opacity-0', 'exact'],
    'opacity-25': ['opacity-25', 'exact'],
    'opacity-50': ['opacity-50', 'exact'],
    'opacity-75': ['opacity-75', 'exact'],
    'opacity-100': ['opacity-100', 'exact'],

    // Sizing
    'w-25': ['w-1/4', 'exact'],
    'w-50': ['w-1/2', 'exact'],
    'w-75': ['w-3/4', 'exact'],
    'w-100': ['w-full', 'exact'],
    'w-auto': ['w-auto', 'exact'],
    'mw-100': ['max-w-full', 'exact'],
    'h-25': ['h-1/4', 'exact'],
    'h-50': ['h-1/2', 'exact'],
    'h-75': ['h-3/4', 'exact'],
    'h-100': ['h-full', 'exact'],
    'h-auto': ['h-auto', 'exact'],
    'mh-100': ['max-h-full', 'exact'],
    'vh-100': ['h-screen', 'approximate'],
    'min-vh-100': ['min-h-screen', 'approximate'],
    'vw-100': ['w-screen', 'approximate'],
    'min-vw-100': ['min-w-screen', 'approximate'],

    // Margin Auto
    'm-auto': ['m-auto', 'exact'],
    'mx-auto': ['mx-auto', 'exact'],
    'my-auto': ['my-auto', 'exact'],

    // Grid & Containers
    'container': [
        'mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl',
        'approximate'
    ],
    'container-fluid': ['w-full px-4', 'approximate'],
    'row': ['flex flex-wrap -mx-3', 'approximate'],
    'col': ['min-w-0 flex-1 px-3', 'approximate'],
    'col-auto': ['w-auto flex-none px-3', 'approximate'],

    // Text Colors
    'text-primary': ['text-indigo-600', 'approximate'],
    'text-secondary': ['text-slate-600', 'approximate'],
    'text-success': ['text-green-600', 'approximate'],
    'text-danger': ['text-red-600', 'approximate'],
    'text-warning': ['text-amber-500', 'approximate'],
    'text-info': ['text-cyan-600', 'approximate'],
    'text-light': ['text-slate-100', 'approximate'],
    'text-dark': ['text-slate-900', 'approximate'],
    'text-muted': ['text-slate-500', 'approximate'],
    'text-body': ['text-slate-900', 'approximate'],
    'text-black': ['text-black', 'exact'],
    'text-white': ['text-white', 'exact'],
    'text-black-50': ['text-black/50', 'approximate'],
    'text-white-50': ['text-white/50', 'approximate'],
    'text-reset': ['text-inherit', 'approximate'],

    // Background Colors
    'bg-primary': ['bg-indigo-600', 'approximate'],
    'bg-secondary': ['bg-slate-600', 'approximate'],
    'bg-success': ['bg-green-600', 'approximate'],
    'bg-danger': ['bg-red-600', 'approximate'],
    'bg-warning': ['bg-amber-400', 'approximate'],
    'bg-info': ['bg-cyan-500', 'approximate'],
    'bg-light': ['bg-slate-100', 'approximate'],
    'bg-dark': ['bg-slate-900', 'approximate'],
    'bg-body': ['bg-white', 'approximate'],
    'bg-body-secondary': ['bg-slate-100', 'approximate'],
    'bg-body-tertiary': ['bg-slate-50', 'approximate'],
    'bg-black': ['bg-black', 'exact'],
    'bg-white': ['bg-white', 'exact'],
    'bg-transparent': ['bg-transparent', 'exact'],
    'bg-gradient': ['bg-gradient-to-b', 'approximate'],

    // Common UI Component Approximations (Badges, Buttons, Cards, Alerts, Forms, Tables)
    'badge': ['inline-flex items-center rounded px-2 py-0.5 text-xs font-semibold text-white', 'approximate'],
    'btn': ['inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-1', 'approximate'],
    'btn-sm': ['px-2.5 py-1.5 text-xs', 'approximate'],
    'btn-lg': ['px-6 py-3 text-base', 'approximate'],
    'btn-block': ['block w-full', 'exact'],
    'btn-primary': ['bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500', 'approximate'],
    'btn-secondary': ['bg-slate-600 text-white hover:bg-slate-700 focus:ring-slate-500', 'approximate'],
    'btn-success': ['bg-green-600 text-white hover:bg-green-700 focus:ring-green-500', 'approximate'],
    'btn-danger': ['bg-red-600 text-white hover:bg-red-700 focus:ring-red-500', 'approximate'],
    'btn-warning': ['bg-amber-400 text-slate-950 hover:bg-amber-500 focus:ring-amber-400', 'approximate'],
    'btn-info': ['bg-cyan-500 text-white hover:bg-cyan-600 focus:ring-cyan-500', 'approximate'],
    'btn-light': ['bg-slate-100 text-slate-900 hover:bg-slate-200 focus:ring-slate-300', 'approximate'],
    'btn-dark': ['bg-slate-900 text-white hover:bg-slate-800 focus:ring-slate-700', 'approximate'],
    'btn-link': ['text-indigo-600 underline hover:text-indigo-800', 'approximate'],
    'btn-outline-primary': ['border border-indigo-600 text-indigo-600 hover:bg-indigo-50', 'approximate'],
    'btn-outline-secondary': ['border border-slate-400 text-slate-700 hover:bg-slate-50', 'approximate'],
    'btn-outline-success': ['border border-green-600 text-green-700 hover:bg-green-50', 'approximate'],
    'btn-outline-danger': ['border border-red-600 text-red-700 hover:bg-red-50', 'approximate'],
    'btn-outline-dark': ['border border-slate-800 text-slate-900 hover:bg-slate-100', 'approximate'],

    'card': ['overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm', 'approximate'],
    'card-header': ['border-b border-slate-200 bg-slate-50 px-5 py-3 font-semibold', 'approximate'],
    'card-body': ['p-5', 'approximate'],
    'card-footer': ['border-t border-slate-200 bg-slate-50 px-5 py-3', 'approximate'],
    'card-title': ['mb-2 text-lg font-semibold text-slate-900', 'approximate'],
    'card-subtitle': ['mb-3 text-sm text-slate-500', 'approximate'],
    'card-text': ['text-sm leading-relaxed text-slate-600', 'approximate'],
    'card-img-top': ['w-full object-cover', 'approximate'],

    'alert': ['relative mb-4 rounded-lg border p-4 text-sm', 'approximate'],
    'alert-primary': ['border-indigo-200 bg-indigo-50 text-indigo-900', 'approximate'],
    'alert-secondary': ['border-slate-200 bg-slate-50 text-slate-800', 'approximate'],
    'alert-success': ['border-green-200 bg-green-50 text-green-900', 'approximate'],
    'alert-danger': ['border-red-200 bg-red-50 text-red-900', 'approximate'],
    'alert-warning': ['border-amber-200 bg-amber-50 text-amber-900', 'approximate'],
    'alert-info': ['border-cyan-200 bg-cyan-50 text-cyan-900', 'approximate'],

    'form-label': ['mb-1.5 block text-sm font-medium text-slate-700', 'approximate'],
    'form-control': ['block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20', 'approximate'],
    'form-control-sm': ['px-2.5 py-1.5 text-xs', 'approximate'],
    'form-control-lg': ['px-4 py-2.5 text-base', 'approximate'],
    'form-select': ['block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20', 'approximate'],
    'form-check': ['flex items-center gap-2', 'approximate'],
    'form-check-input': ['h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500', 'approximate'],
    'form-check-label': ['text-sm text-slate-700', 'approximate'],
    'form-text': ['mt-1 text-xs text-slate-500', 'approximate'],
    'input-group': ['flex w-full items-stretch', 'approximate'],
    'input-group-text': ['inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-3 text-sm text-slate-600', 'approximate'],

    'table': ['w-full border-collapse text-left text-sm', 'approximate'],
    'table-responsive': ['w-full overflow-x-auto', 'exact'],
    'table-striped': ['even:[&_tbody_tr]:bg-slate-50', 'approximate'],
    'table-hover': ['[&_tbody_tr:hover]:bg-slate-100/80', 'approximate'],
    'table-bordered': ['border border-slate-200 [&_td]:border [&_td]:border-slate-200 [&_th]:border [&_th]:border-slate-200', 'approximate'],
    'list-group': ['divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white', 'approximate'],
    'list-group-item': ['px-4 py-3 text-sm text-slate-700', 'approximate'],

    // Interactivity & Misc
    'user-select-none': ['select-none', 'exact'],
    'user-select-all': ['select-all', 'exact'],
    'user-select-auto': ['select-auto', 'exact'],
    'pe-none': ['pointer-events-none', 'exact'],
    'pe-auto': ['pointer-events-auto', 'exact'],
    'img-fluid': ['h-auto max-w-full', 'exact'],
    'img-thumbnail': ['rounded border border-slate-200 bg-white p-1', 'approximate'],
    'figure': ['inline-block', 'approximate'],
    'figure-img': ['mb-2 leading-none', 'approximate'],
    'figure-caption': ['text-xs text-slate-500', 'approximate'],
    'list-unstyled': ['list-none', 'exact'],
    'list-inline': ['list-none', 'approximate'],
    'list-inline-item': ['inline-block mr-2', 'approximate'],
    'ratio': ['aspect-video', 'approximate'],
    'ratio-16x9': ['aspect-video', 'exact'],
    'ratio-1x1': ['aspect-square', 'exact'],
    'ratio-4x3': ['aspect-[4/3]', 'exact']
};

const BOOTSTRAP_BREAKPOINTS = ['sm', 'md', 'lg', 'xl', 'xxl'];

const BOOTSTRAP_PREFIX = {
    sm: 'sm',
    md: 'md',
    lg: 'lg',
    xl: 'xl',
    xxl: '2xl'
};

const SPACING_VALUES = {
    '0': '0',
    '1': '1',
    '2': '2',
    '3': '4',
    '4': '6',
    '5': '12',
    auto: 'auto'
};

const DISPLAY_VALUES = {
    none: 'hidden',
    inline: 'inline',
    'inline-block': 'inline-block',
    block: 'block',
    flex: 'flex',
    'inline-flex': 'inline-flex',
    grid: 'grid',
    table: 'table',
    'table-row': 'table-row',
    'table-cell': 'table-cell'
};

const ALIGNMENT_VALUES = {
    start: 'start',
    end: 'end',
    center: 'center',
    between: 'between',
    around: 'around',
    evenly: 'evenly',
    stretch: 'stretch',
    baseline: 'baseline',
    auto: 'auto'
};

function bootstrapLikeClass(name) {
    return /^(container(?:-|$)|row$|col(?:-|$)|g[xy]?-|gap-|d-|-?[mp][trblxyse]?-(?:n?[0-5]|auto)|text-|bg-|border(?:-|$)|rounded(?:-|$)|fw-|fst-|fs-|lh-|h[1-6]$|display-[1-6]$|lead$|small$|mark$|initialism$|blockquote(?:-|$)|font-weight-|font-italic$|font-monospace$|justify-content-|align-(?:items|content|self)-|flex-|order-|float-|position-|fixed-|sticky-|top-|bottom-|start-|end-|z-|overflow-|w-(?:25|50|75|100|auto)$|h-(?:25|50|75|100|auto)$|m[wh]-100$|min-v[wh]-100$|v[wh]-100$|shadow(?:-|$)|opacity-|visible$|invisible$|visually-hidden(?:-|$)|sr-only(?:-|$)|user-select-|pe-|link-|ratio(?:-|$)|btn(?:-|$)|alert(?:-|$)|badge$|card(?:-|$)|navbar(?:-|$)|nav(?:-|$)|form(?:-|$)|input-group(?:-|$)|table(?:-|$)|breadcrumb(?:-|$)|pagination(?:-|$)|modal(?:-|$)|dropdown(?:-|$)|accordion(?:-|$)|spinner(?:-|$)|progress(?:-|$)|list-group(?:-|$)|carousel(?:-|$)|collapse$|tooltip$|popover$|offcanvas(?:-|$)|img-fluid$|img-thumbnail$|figure(?:-|$)|list-unstyled$|list-inline(?:-|$))/.test(name);
}

function validBootstrapBreakpoint(breakpoint, bootstrapVersion) {
    return BOOTSTRAP_BREAKPOINTS.includes(breakpoint)
        && !(bootstrapVersion === '4' && breakpoint === 'xxl');
}

function breakpointsWarning(bootstrapVersion, tailwindVersion) {
    const differences = [];

    if (bootstrapVersion === '4') {
        differences.push('Bootstrap 4 uses 576/768/992/1200px breakpoints by default; Tailwind defaults (640/768/1024/1280px) differ.');
    } else {
        differences.push('Bootstrap 5 uses 576/768/992/1200/1400px breakpoints by default; Tailwind defaults (640/768/1024/1280/1536px) differ.');
    }

    if (tailwindVersion === '4') {
        differences.push('Tailwind CSS v4 uses CSS-first @theme configuration; verify custom breakpoint and container tokens in your stylesheet.');
    } else if (tailwindVersion === '3') {
        differences.push('Responsive prefixes were preserved, but their pixel thresholds may change in Tailwind CSS v3.');
    }

    return differences;
}

function dynamicMapping(name, bootstrapVersion, tailwindVersion) {
    let match;

    // 1. Responsive containers: container-sm, container-md, etc.
    match = name.match(/^container-(sm|md|lg|xl|xxl)$/);
    if (match) {
        const [, bp] = match;
        if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
        return {
            replacement: 'mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl',
            status: 'approximate',
            message: 'Responsive container mapped to standard Tailwind container max-width classes.'
        };
    }

    // 2. Bootstrap grid columns: col-6, col-md-6, col-lg-auto, col-md.
    match = name.match(/^col(?:-([a-z]+))?(?:-(\d+|auto))?$/);
    if (match) {
        const [, breakpoint, size] = match;
        const prefix = breakpoint ? BOOTSTRAP_PREFIX[breakpoint] : null;

        if (breakpoint && (!prefix || !validBootstrapBreakpoint(breakpoint, bootstrapVersion))) {
            return null;
        }

        if (size && size !== 'auto' && (Number(size) < 1 || Number(size) > 12)) {
            return null;
        }

        const responsivePrefix = prefix ? `${prefix}:` : '';
        let utilities;

        if (size === 'auto') {
            utilities = `${responsivePrefix}w-auto ${responsivePrefix}flex-none`;
        } else if (size) {
            const commonFractions = {
                1: 'w-1/12', 2: 'w-1/6', 3: 'w-1/4', 4: 'w-1/3',
                5: 'w-5/12', 6: 'w-1/2', 7: 'w-7/12', 8: 'w-2/3',
                9: 'w-3/4', 10: 'w-5/6', 11: 'w-11/12', 12: 'w-full'
            };
            const widthClass = commonFractions[Number(size)];
            utilities = `${responsivePrefix}${widthClass} ${responsivePrefix}flex-none`;
        } else {
            utilities = `${responsivePrefix}min-w-0 ${responsivePrefix}flex-1`;
        }

        return {
            replacement: `${utilities} px-3`,
            status: 'approximate',
            message: 'Grid conversion is approximate. Check row gutters, nested columns, and responsive behavior.'
        };
    }

    // 3. Display utilities: d-md-flex, d-lg-none, etc.
    match = name.match(/^d-([a-z]+)-(.+)$/);
    if (match) {
        const [, breakpoint, value] = match;
        if (!validBootstrapBreakpoint(breakpoint, bootstrapVersion) || !DISPLAY_VALUES[value]) {
            return null;
        }
        const prefix = BOOTSTRAP_PREFIX[breakpoint];
        return {
            replacement: `${prefix}:${DISPLAY_VALUES[value]}`,
            status: 'exact',
            message: 'The utility name maps directly. Confirm that the breakpoint thresholds match.'
        };
    }

    // 4. Responsive flexbox direction, wrap, fill, grow, shrink: flex-md-row, flex-lg-column, flex-md-grow-1, etc.
    match = name.match(/^flex-(sm|md|lg|xl|xxl)-(row|row-reverse|column|column-reverse|wrap|nowrap|wrap-reverse|fill|grow-0|grow-1|shrink-0|shrink-1)$/);
    if (match) {
        const [, bp, action] = match;
        if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
        const prefix = BOOTSTRAP_PREFIX[bp];
        const map = {
            'row': 'flex-row',
            'row-reverse': 'flex-row-reverse',
            'column': 'flex-col',
            'column-reverse': 'flex-col-reverse',
            'wrap': 'flex-wrap',
            'nowrap': 'flex-nowrap',
            'wrap-reverse': 'flex-wrap-reverse',
            'fill': 'flex-1',
            'grow-0': 'grow-0',
            'grow-1': 'grow',
            'shrink-0': 'shrink-0',
            'shrink-1': 'shrink'
        };
        return {
            replacement: `${prefix}:${map[action]}`,
            status: action === 'fill' ? 'approximate' : 'exact',
            message: 'Responsive flex utility mapped; verify breakpoint thresholds.'
        };
    }

    // 5. Responsive alignment: justify-content-md-center, align-items-lg-end, align-self-sm-stretch
    match = name.match(/^(justify-content|align-items|align-content|align-self)-(sm|md|lg|xl|xxl)-(start|end|center|between|around|evenly|stretch|baseline|auto)$/);
    if (match) {
        const [, prop, bp, val] = match;
        if (!validBootstrapBreakpoint(bp, bootstrapVersion) || !ALIGNMENT_VALUES[val]) return null;
        const propPrefix = {
            'justify-content': 'justify',
            'align-items': 'items',
            'align-content': 'content',
            'align-self': 'self'
        }[prop];
        return {
            replacement: `${BOOTSTRAP_PREFIX[bp]}:${propPrefix}-${ALIGNMENT_VALUES[val]}`,
            status: 'exact',
            message: 'Responsive alignment utility mapped; review breakpoint differences.'
        };
    }

    // 6. Responsive text alignment: text-md-center, text-lg-start.
    match = name.match(/^text-(sm|md|lg|xl|xxl)-(left|center|right|start|end)$/);
    if (match) {
        const [, breakpoint, alignment] = match;
        if (!validBootstrapBreakpoint(breakpoint, bootstrapVersion)) return null;
        const value = alignment === 'start' ? 'left' : alignment === 'end' ? 'right' : alignment;

        return {
            replacement: `${BOOTSTRAP_PREFIX[breakpoint]}:text-${value}`,
            status: 'exact',
            message: 'Responsive prefix preserved; review breakpoint differences.'
        };
    }

    // 7. Responsive float: float-md-start, float-lg-none
    match = name.match(/^float-(sm|md|lg|xl|xxl)-(left|right|start|end|none)$/);
    if (match) {
        const [, bp, dir] = match;
        if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
        const value = dir === 'start' ? 'left' : dir === 'end' ? 'right' : dir;
        return {
            replacement: `${BOOTSTRAP_PREFIX[bp]}:float-${value}`,
            status: 'exact',
            message: 'Responsive float mapped.'
        };
    }

    // 8. Responsive and non-responsive positive/negative spacing:
    // Supports mt-3, mt-md-3, mt-n3, mt-md-n3, and -mt-3.
    match = name.match(/^(-)?([mp])([trblxyse]?)(?:-(sm|md|lg|xl|xxl))?-(n)?([0-5]|auto)$/);
    if (match) {
        const [, leadingMinus, kind, side, breakpoint, negPrefix, size] = match;
        const isNegative = Boolean(leadingMinus || negPrefix);

        // Padding cannot be negative, and '0' / 'auto' cannot be negative
        if (isNegative && (kind === 'p' || size === '0' || size === 'auto')) {
            return null;
        }

        if (breakpoint && !validBootstrapBreakpoint(breakpoint, bootstrapVersion)) {
            return null;
        }

        const spacing = SPACING_VALUES[size];
        if (spacing === undefined) return null;

        const prefix = breakpoint ? `${BOOTSTRAP_PREFIX[breakpoint]}:` : '';
        const minus = isNegative ? '-' : '';

        return {
            replacement: `${prefix}${minus}${kind}${side}-${spacing}`,
            status: isNegative ? 'approximate' : 'exact',
            message: 'Mapped using the default Bootstrap (1rem base) and Tailwind (0.25rem base) spacing scales.'
        };
    }

    // 9. Bootstrap 4 and 5 order utilities (responsive & non-responsive).
    match = name.match(/^order(?:-(sm|md|lg|xl|xxl))?-(first|last|0|1|2|3|4|5)$/);
    if (match) {
        const [, bp, order] = match;
        if (bp && !validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
        const prefix = bp ? `${BOOTSTRAP_PREFIX[bp]}:` : '';
        return {
            replacement: `${prefix}order-${order}`,
            status: 'exact',
            message: 'Order utility mapped. Verify behavior in your layout.'
        };
    }

    // 10. Bootstrap's numeric flex-grow/shrink utilities.
    match = name.match(/^flex-(grow|shrink)(?:-(0|1))?$/);
    if (match) {
        const [, kind, amount = '1'] = match;
        return {
            replacement: `${kind === 'grow' ? 'grow' : 'shrink'}${amount === '0' ? '-0' : ''}`,
            status: 'exact',
            message: 'Flex growth/shrink utility mapped.'
        };
    }

    // 11. Bootstrap background and text opacity utilities (bg-opacity-*, text-opacity-*).
    match = name.match(/^(bg|text)-(opacity|black|white)-(\d+)$/);
    if (match) {
        const [, type, target, pct] = match;
        if (target === 'black' || target === 'white') {
            return {
                replacement: `${type}-${target}/${pct}`,
                status: 'approximate',
                message: 'Mapped color opacity shorthand to Tailwind slash-alpha syntax.'
            };
        }
        return {
            replacement: '',
            status: 'unsupported',
            message: 'Standalone opacity utility needs a combined color utility in Tailwind v3/v4; class was preserved.'
        };
    }

    // 12. Typography sizes, line height, z-index and inset utilities.
    match = name.match(/^fs-(1|2|3|4|5|6)$/);
    if (match) {
        const sizes = { 1: 'text-4xl', 2: 'text-3xl', 3: 'text-2xl', 4: 'text-xl', 5: 'text-lg', 6: 'text-base' };
        return {
            replacement: sizes[match[1]],
            status: 'approximate',
            message: 'Bootstrap font-size scale differs slightly from Tailwind defaults; verify typography.'
        };
    }

    match = name.match(/^lh-(1|sm|base|lg)$/);
    if (match) {
        const values = { '1': 'leading-none', sm: 'leading-tight', base: 'leading-normal', lg: 'leading-relaxed' };
        return {
            replacement: values[match[1]],
            status: 'approximate',
            message: 'Line-height scale translated to a nearby Tailwind utility.'
        };
    }

    match = name.match(/^z-(n1|0|1|2|3)$/);
    if (match) {
        const values = { n1: '-z-10', 0: 'z-0', 1: 'z-10', 2: 'z-20', 3: 'z-30' };
        return {
            replacement: values[match[1]],
            status: 'approximate',
            message: 'Bootstrap z-index values may differ from Tailwind configuration.'
        };
    }

    match = name.match(/^(top|bottom|start|end)-(0|50|100)$/);
    if (match) {
        const [, side, pos] = match;
        const posMap = { '0': '0', '50': '1/2', '100': 'full' };
        return {
            replacement: `${side}-${posMap[pos]}`,
            status: 'exact',
            message: 'Inset utility mapped; ensure the element has a positioning context.'
        };
    }

    // 13. Bootstrap spacing aliases: g-*, gx-*, gy-* and gap utilities.
    match = name.match(/^(g|gx|gy|gap|column-gap|row-gap)(?:-(sm|md|lg|xl|xxl))?-(0|1|2|3|4|5)$/);
    if (match) {
        const [, kind, breakpoint, size] = match;
        if (breakpoint && !validBootstrapBreakpoint(breakpoint, bootstrapVersion)) return null;
        const prefix = breakpoint ? `${BOOTSTRAP_PREFIX[breakpoint]}:` : '';
        const value = SPACING_VALUES[size];
        const utility = (kind === 'gx' || kind === 'column-gap') ? `gap-x-${value}`
            : (kind === 'gy' || kind === 'row-gap') ? `gap-y-${value}`
            : `gap-${value}`;
        return {
            replacement: `${prefix}${utility}`,
            status: 'approximate',
            message: 'Gutter/gap conversion works directly on flex/grid containers; check negative row margins.'
        };
    }

    // 14. Responsive widths and heights.
    match = name.match(/^(w|h)-(sm|md|lg|xl|xxl)-(25|50|75|100|auto)$/);
    if (match) {
        const [, kind, bp, value] = match;
        if (!validBootstrapBreakpoint(bp, bootstrapVersion)) return null;
        const mapped = value === '25' ? '1/4' : value === '50' ? '1/2' : value === '75' ? '3/4' : value === '100' ? 'full' : 'auto';
        return {
            replacement: `${BOOTSTRAP_PREFIX[bp]}:${kind}-${mapped}`,
            status: 'approximate',
            message: 'Responsive sizing utility mapped; verify dimensions and breakpoint behavior.'
        };
    }

    // 15. General responsive fallback for any base utility (e.g., border-md-0, shadow-lg-none)
    match = name.match(/^([a-z]+(?:-[a-z]+)*)-(sm|md|lg|xl|xxl)-([a-z0-9]+)$/);
    if (match) {
        const [, family, bp, suffix] = match;
        const baseKey = `${family}-${suffix}`;
        if (validBootstrapBreakpoint(bp, bootstrapVersion) && BASE_MAPPINGS[baseKey]) {
            const [baseReplacement, baseStatus] = BASE_MAPPINGS[baseKey];
            if (baseReplacement) {
                const prefixed = baseReplacement
                    .split(/\s+/)
                    .map((cls) => `${BOOTSTRAP_PREFIX[bp]}:${cls}`)
                    .join(' ');
                return {
                    replacement: prefixed,
                    status: baseStatus,
                    message: 'Responsive variant mapped from base utility.'
                };
            }
        }
    }

    return null;
}

function getClassMapping(name, bootstrapVersion, tailwindVersion) {
    if (name === 'bg-gradient' && tailwindVersion === '4') {
        return {
            replacement: 'bg-linear-to-b',
            status: 'approximate',
            message: 'Mapped to Tailwind CSS v4 bg-linear-to-b gradient syntax.'
        };
    }

    if (BASE_MAPPINGS[name]) {
        const [replacement, status] = BASE_MAPPINGS[name];

        return {
            replacement,
            status,
            message: status === 'exact'
                ? 'Recognized utility with an equivalent Tailwind CSS utility.'
                : status === 'approximate'
                    ? 'Best-effort Tailwind utility approximation; compare the rendered layout in preview.'
                    : 'No verified mapping exists. The original class has been preserved.'
        };
    }

    const dynamic = dynamicMapping(name, bootstrapVersion, tailwindVersion);

    if (dynamic) {
        return dynamic;
    }

    if (bootstrapLikeClass(name)) {
        return {
            replacement: '',
            status: 'unsupported',
            message: 'Interactive or complex Bootstrap component class; preserved for manual refactoring or a Tailwind UI library.'
        };
    }

    return null;
}

function bootstrapToTailwindConverter() {
    return {
        bootstrapVersion: '5',
        tailwindVersion: '4',
        jsxMode: false,
        activePreset: 'grid',
        source: BOOTSTRAP_TO_TAILWIND_EXAMPLE,
        output: '',
        rawHtmlOutput: '',
        activeTab: 'converter',
        previewWidth: 'desktop',
        diagnosticFilter: 'all',
        mappingCategory: 'all',
        mappingReference: [
            // Spacing Scale (Bootstrap 0-5 to Tailwind 0-12)
            { category: 'spacing', from: 'm-0 / p-0', to: 'm-0 / p-0 (0px)', status: 'exact' },
            { category: 'spacing', from: 'm-1 / p-1', to: 'm-1 / p-1 (0.25rem / 4px)', status: 'exact' },
            { category: 'spacing', from: 'm-2 / p-2', to: 'm-2 / p-2 (0.5rem / 8px)', status: 'exact' },
            { category: 'spacing', from: 'm-3 / p-3', to: 'm-4 / p-4 (1.0rem / 16px)', status: 'exact' },
            { category: 'spacing', from: 'm-4 / p-4', to: 'm-6 / p-6 (1.5rem / 24px)', status: 'exact' },
            { category: 'spacing', from: 'm-5 / p-5', to: 'm-12 / p-12 (3.0rem / 48px)', status: 'exact' },
            { category: 'spacing', from: 'ms-3 / me-3 (BS5)', to: 'ms-4 / me-4', status: 'exact' },
            { category: 'spacing', from: 'ml-3 / mr-3 (BS4)', to: 'ml-4 / mr-4', status: 'exact' },
            { category: 'spacing', from: 'g-3 / gap-3', to: 'gap-4 (1rem)', status: 'approximate' },

            // Grid, Container & Flexbox
            { category: 'grid', from: 'container', to: 'mx-auto w-full px-4 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl', status: 'approximate' },
            { category: 'grid', from: 'row', to: 'flex flex-wrap -mx-3', status: 'approximate' },
            { category: 'grid', from: 'col-12 col-md-6', to: 'w-full flex-none px-3 md:w-1/2 md:flex-none', status: 'approximate' },
            { category: 'grid', from: 'd-none / d-md-block', to: 'hidden / md:block', status: 'exact' },
            { category: 'grid', from: 'd-flex', to: 'flex', status: 'exact' },
            { category: 'grid', from: 'justify-content-between', to: 'justify-between', status: 'exact' },
            { category: 'grid', from: 'align-items-center', to: 'items-center', status: 'exact' },
            { category: 'grid', from: 'w-50 / w-100', to: 'w-1/2 / w-full', status: 'exact' },

            // Typography & Colors
            { category: 'typography', from: 'fs-1 / h1', to: 'text-4xl font-semibold leading-tight', status: 'approximate' },
            { category: 'typography', from: 'fs-2 / h2', to: 'text-3xl font-semibold leading-tight', status: 'approximate' },
            { category: 'typography', from: 'fs-4 / h4', to: 'text-xl font-semibold leading-snug', status: 'approximate' },
            { category: 'typography', from: 'fs-6 / h6', to: 'text-base font-medium leading-normal', status: 'approximate' },
            { category: 'typography', from: 'fw-bold / fw-semibold', to: 'font-bold / font-semibold', status: 'exact' },
            { category: 'typography', from: 'text-center / text-md-start', to: 'text-center / md:text-left', status: 'exact' },
            { category: 'typography', from: 'text-primary / bg-success', to: 'text-indigo-600 / bg-green-600', status: 'approximate' },
            { category: 'typography', from: 'text-muted', to: 'text-slate-500', status: 'approximate' },
            { category: 'typography', from: 'visually-hidden / sr-only', to: 'sr-only', status: 'exact' },

            // Components
            { category: 'components', from: 'badge', to: 'inline-flex items-center rounded px-2 py-0.5 text-xs font-semibold text-white', status: 'approximate' },
            { category: 'components', from: 'btn btn-primary', to: 'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-indigo-600 text-white hover:bg-indigo-700', status: 'approximate' },
            { category: 'components', from: 'card / card-body', to: 'overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm / p-5', status: 'approximate' },
            { category: 'components', from: 'alert alert-warning', to: 'relative mb-4 rounded-lg border p-4 text-sm border-amber-200 bg-amber-50 text-amber-900', status: 'approximate' },
            { category: 'components', from: 'form-control', to: 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm', status: 'approximate' },
            { category: 'components', from: 'modal / navbar / dropdown', to: 'preserved for Headless UI, Flowbite, or daisyUI component rewrite', status: 'unsupported' }
        ],
        diagnostics: [],
        sourceScrollTop: 0,
        outputScrollTop: 0,
        copyMessage: '',
        sourceCopyMessage: '',
        errorMessage: '',
        stats: {
            recognized: 0,
            exact: 0,
            approximate: 0,
            unsupported: 0,
            confidence: null
        },

        get filteredDiagnostics() {
            return this.diagnosticFilter === 'all'
                ? this.diagnostics
                : this.diagnostics.filter((item) => item.status === this.diagnosticFilter);
        },

        get filteredMappings() {
            return this.mappingCategory === 'all'
                ? this.mappingReference
                : this.mappingReference.filter((item) => item.category === this.mappingCategory);
        },

        init() {
            this.convert();
        },

        setTab(tab) {
            this.activeTab = tab;
        },

        toggleJsxMode() {
            this.jsxMode = !this.jsxMode;
            this.convert();
        },

        loadPreset(presetKey) {
            if (!BOOTSTRAP_TO_TAILWIND_PRESETS[presetKey]) return;
            this.activePreset = presetKey;
            this.source = BOOTSTRAP_TO_TAILWIND_PRESETS[presetKey];
            this.convert();
        },

        highlightHtml(value) {
            const escape = (text) => String(text)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
            const source = String(value ?? '');
            const tokenPattern = /<!--[\s\S]*?-->|<!DOCTYPE[^>]*>|<\/?[A-Za-z][^>]*>|\s+/gi;
            let result = '';
            let cursor = 0;
            for (const match of source.matchAll(tokenPattern)) {
                result += escape(source.slice(cursor, match.index));
                const token = match[0];
                if (/^<!--/.test(token)) {
                    result += `<span class="bt-syntax-comment">${escape(token)}</span>`;
                } else if (/^<!DOCTYPE/i.test(token)) {
                    result += `<span class="bt-syntax-doctype">${escape(token)}</span>`;
                } else if (/^\s+$/.test(token)) {
                    result += escape(token);
                } else {
                    const tagMatch = token.match(/^(<\/?)([A-Za-z][\w:-]*)/);
                    if (!tagMatch) {
                        result += escape(token);
                    } else {
                        const open = tagMatch[1];
                        const tag = tagMatch[2];
                        const rest = token.slice(tagMatch[0].length);
                        result += `<span class="bt-syntax-punctuation">${escape(open)}</span><span class="bt-syntax-tag">${escape(tag)}</span>`;
                        let restCursor = 0;
                        const attrPattern = /([\w:@.\-]+)(\s*=\s*)("[^"]*"|'[^']*'|[^\s>]+)/g;
                        for (const attr of rest.matchAll(attrPattern)) {
                            result += escape(rest.slice(restCursor, attr.index));
                            result += `<span class="bt-syntax-attr">${escape(attr[1])}</span>${escape(attr[2])}`;
                            const val = attr[3];
                            if (/^class(?:Name)?$/i.test(attr[1])) {
                                result += `<span class="bt-syntax-class">${escape(val)}</span>`;
                            } else if (/^['"]/.test(val)) {
                                result += `<span class="bt-syntax-string">${escape(val)}</span>`;
                            } else {
                                result += `<span class="bt-syntax-value">${escape(val)}</span>`;
                            }
                            restCursor = attr.index + attr[0].length;
                        }
                        result += escape(rest.slice(restCursor));
                    }
                }
                cursor = match.index + token.length;
            }
            result += escape(source.slice(cursor));
            return result + (source.endsWith('\n') ? ' ' : '');
        },

        syncEditorScroll(event, target) {
            const overlay = this.$refs[`${target}Highlight`];
            if (overlay) {
                overlay.scrollTop = event.target.scrollTop;
                overlay.scrollLeft = event.target.scrollLeft;
            }
        },

        formatHtml() {
            const input = this.source.trim();
            if (!input) return;
            const doc = new DOMParser().parseFromString(input, 'text/html');
            const voidTags = new Set(['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr']);
            const rawTextTags = new Set(['pre', 'textarea', 'script', 'style']);
            const indent = (node, depth = 0) => {
                const pad = '  '.repeat(depth);
                if (node.nodeType === Node.TEXT_NODE) {
                    const text = node.textContent.trim();
                    return text ? `${pad}${text}` : '';
                }
                if (node.nodeType === Node.COMMENT_NODE) {
                    return `${pad}<!--${node.textContent}-->`;
                }
                if (node.nodeType !== Node.ELEMENT_NODE) return '';
                const tag = node.tagName.toLowerCase();
                const attrs = Array.from(node.attributes).map((attr) => {
                    const value = attr.value.replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                    return ` ${attr.name}="${value}"`;
                }).join('');
                const opening = `<${tag}${attrs}>`;
                if (voidTags.has(tag)) return `${pad}${opening}`;
                if (rawTextTags.has(tag)) {
                    return `${pad}${opening}${node.textContent}</${tag}>`;
                }
                const children = Array.from(node.childNodes);
                const hasElementChildren = children.some((child) => child.nodeType === Node.ELEMENT_NODE || child.nodeType === Node.COMMENT_NODE);
                if (!hasElementChildren) {
                    const text = children.map((child) => child.textContent).join('');
                    return `${pad}${opening}${text}</${tag}>`;
                }
                const formattedChildren = children.map((child) => indent(child, depth + 1)).filter(Boolean);
                return `${pad}${opening}\n${formattedChildren.join('\n')}\n${pad}</${tag}>`;
            };
            this.source = Array.from(doc.body.childNodes).map((node) => indent(node)).filter(Boolean).join('\n');
            this.convert();
        },

        downloadOutput() {
            if (!this.output) return;
            const ext = this.jsxMode ? 'jsx' : 'html';
            const mime = this.jsxMode ? 'text/jsx;charset=utf-8' : 'text/html;charset=utf-8';
            const blob = new Blob([this.output], { type: mime });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `tailwind-converted.${ext}`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        },

        get previewSrcdoc() {
            const htmlForPreview = String(this.rawHtmlOutput || this.output || '')
                .replace(/\bclassName=/g, 'class=')
                .replace(/\bhtmlFor=/g, 'for=');
            const safeOutput = htmlForPreview
                .replace(/<script\b[^>]*>[\s\S]*?<\/script\s*>/gi, '')
                .replace(/<(iframe|object|embed|form)\b[^>]*>[\s\S]*?<\/\1\s*>/gi, '')
                .replace(/<(iframe|object|embed|form)\b[^>]*\/?\s*>/gi, '')
                .replace(/\son[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
                .replace(/\s(srcdoc|formaction)\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
                .replace(/javascript\s*:/gi, '');
            return `<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"><\/script><style>body{font-family:ui-sans-serif,system-ui;padding:1rem;color:#0f172a}*{box-sizing:border-box}</style></head><body>${safeOutput}</body></html>`;
        },

        loadExample() {
            this.activePreset = 'grid';
            this.source = BOOTSTRAP_TO_TAILWIND_EXAMPLE;
            this.convert();
        },

        clearAll() {
            this.source = '';
            this.output = '';
            this.rawHtmlOutput = '';
            this.diagnostics = [];
            this.copyMessage = '';
            this.sourceCopyMessage = '';
            this.errorMessage = '';
            this.diagnosticFilter = 'all';
            this.activeTab = 'converter';
            this.stats = {
                recognized: 0,
                exact: 0,
                approximate: 0,
                unsupported: 0,
                confidence: null
            };
        },

        applyJsxAttributes(htmlString) {
            if (!this.jsxMode) return htmlString;
            return htmlString
                .replace(/(<[A-Za-z][^>]*?\s)class=/g, '$1className=')
                .replace(/(<[A-Za-z][^>]*?\s)for=/g, '$1htmlFor=');
        },

        convert() {
            this.copyMessage = '';
            this.errorMessage = '';

            if (!this.source.trim()) {
                this.output = '';
                this.rawHtmlOutput = '';
                this.diagnostics = [];
                this.stats = {
                    recognized: 0,
                    exact: 0,
                    approximate: 0,
                    unsupported: 0,
                    confidence: null
                };
                return;
            }

            if (this.source.length > 250000) {
                this.errorMessage = 'Please keep the HTML snippet under 250,000 characters for browser conversion.';
                this.output = '';
                this.rawHtmlOutput = '';
                this.diagnostics = [];
                return;
            }

            try {
                const parser = new DOMParser();
                const doc = parser.parseFromString(this.source, 'text/html');

                const diagnostics = [];
                const seenDiagnostics = new Set();

                const counts = {
                    recognized: 0,
                    exact: 0,
                    approximate: 0,
                    unsupported: 0,
                    confidence: null
                };

                const addDiagnostic = (original, mapping) => {
                    const key = `${original}:${mapping.status}:${mapping.replacement}`;

                    if (seenDiagnostics.has(key)) return;

                    seenDiagnostics.add(key);
                    diagnostics.push({
                        key,
                        original,
                        replacement: mapping.replacement,
                        status: mapping.status,
                        message: mapping.message
                    });

                    counts.recognized += 1;
                    counts[mapping.status] += 1;
                };

                doc.body.querySelectorAll('[class]').forEach((element) => {
                    const originalClasses = Array.from(element.classList);
                    const outputClasses = [];

                    for (const original of originalClasses) {
                        const mapping = getClassMapping(
                            original,
                            this.bootstrapVersion,
                            this.tailwindVersion
                        );

                        if (!mapping) {
                            outputClasses.push(original);
                            continue;
                        }

                        addDiagnostic(original, mapping);

                        if (mapping.replacement) {
                            outputClasses.push(...mapping.replacement.split(/\s+/).filter(Boolean));
                        } else {
                            // Unsupported classes are preserved for safe review.
                            outputClasses.push(original);
                        }
                    }

                    // Remove duplicate utilities without disturbing class order.
                    element.setAttribute('class', [...new Set(outputClasses)].join(' '));
                });

                counts.confidence = counts.recognized > 0
                    ? Math.round((counts.exact / counts.recognized) * 100)
                    : null;

                const cleanHtml = doc.body.innerHTML.trim();
                this.rawHtmlOutput = cleanHtml;
                this.output = this.applyJsxAttributes(cleanHtml);
                this.diagnostics = diagnostics;
                this.stats = counts;

                // Trigger breakpoint warning whenever any responsive class or container is mapped
                const hasResponsiveClass = diagnostics.some((item) =>
                    item.original === 'container' || /(?:^|-)(sm|md|lg|xl|xxl)(?:-|$)/.test(item.original)
                );

                if (hasResponsiveClass) {
                    for (const warning of breakpointsWarning(this.bootstrapVersion, this.tailwindVersion)) {
                        const key = `warning:${warning}`;

                        if (!seenDiagnostics.has(key)) {
                            seenDiagnostics.add(key);
                            this.diagnostics.push({
                                key,
                                original: 'Responsive breakpoint',
                                replacement: '',
                                status: 'approximate',
                                message: warning
                            });
                        }
                    }
                }
            } catch (error) {
                this.errorMessage = 'Unable to parse this HTML snippet. Check the markup and try again.';
                this.output = '';
                this.rawHtmlOutput = '';
                this.diagnostics = [];
            }
        },

        async copySource() {
            if (!this.source) return;
            try {
                await navigator.clipboard.writeText(this.source);
                this.sourceCopyMessage = 'Copied';
                window.setTimeout(() => { this.sourceCopyMessage = ''; }, 1600);
            } catch (error) {
                this.errorMessage = 'Clipboard access failed. Select the input and copy it manually.';
            }
        },

        async copyOutput() {
            if (!this.output) return;

            try {
                await navigator.clipboard.writeText(this.output);
                this.copyMessage = 'Copied to clipboard';

                window.setTimeout(() => {
                    this.copyMessage = '';
                }, 1800);
            } catch (error) {
                this.errorMessage = 'Clipboard access failed. Select the output and copy it manually.';
            }
        }
    };
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('bootstrapToTailwindConverter', bootstrapToTailwindConverter);
});