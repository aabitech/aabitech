/**
 * AabiTech PDF compatibility layer.
 *
 * PDF.js 6.x can use newer ECMAScript APIs that may not exist
 * in every browser/runtime where AabiTech is served.
 */

if (typeof Math.sumPrecise !== 'function') {
    Math.sumPrecise = function sumPrecise(iterable) {
        if (
            iterable === null ||
            iterable === undefined ||
            typeof iterable[Symbol.iterator] !== 'function'
        ) {
            throw new TypeError(
                'Math.sumPrecise requires an iterable of numbers.'
            );
        }

        let sum = 0;
        let compensation = 0;
        let count = 0;

        for (const value of iterable) {
            if (typeof value !== 'number') {
                throw new TypeError(
                    'Math.sumPrecise requires an iterable of numbers.'
                );
            }

            count++;

            const next = sum + value;

            if (Math.abs(sum) >= Math.abs(value)) {
                compensation += (sum - next) + value;
            } else {
                compensation += (value - next) + sum;
            }

            sum = next;
        }

        if (count === 0) {
            return -0;
        }

        return sum + compensation;
    };
}