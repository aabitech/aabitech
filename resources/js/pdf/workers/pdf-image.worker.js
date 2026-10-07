/**
 * AabiTech Browser PDF Image Worker
 *
 * Input:
 * {
 *   id,
 *   bytes: ArrayBuffer,
 *   width,
 *   height,
 *   jpegQuality,
 *   maxImageResolution,
 *   grayscale
 * }
 *
 * Output:
 * {
 *   id,
 *   ok,
 *   bytes,
 *   width,
 *   height,
 *   originalBytes,
 *   optimizedBytes
 * }
 */

function clamp(value, min, max) {
    return Math.min(
        max,
        Math.max(min, value),
    );
}

function calculateTargetDimensions(
    width,
    height,
    maxImageResolution,
) {
    const sourceWidth = Math.max(
        1,
        Math.round(width),
    );

    const sourceHeight = Math.max(
        1,
        Math.round(height),
    );

    if (
        !Number.isFinite(maxImageResolution) ||
        maxImageResolution <= 0
    ) {
        return {
            width: sourceWidth,
            height: sourceHeight,
        };
    }

    const longestSide = Math.max(
        sourceWidth,
        sourceHeight,
    );

    if (longestSide <= maxImageResolution) {
        return {
            width: sourceWidth,
            height: sourceHeight,
        };
    }

    const scale =
        maxImageResolution /
        longestSide;

    return {
        width: Math.max(
            1,
            Math.round(sourceWidth * scale),
        ),

        height: Math.max(
            1,
            Math.round(sourceHeight * scale),
        ),
    };
}

function applyGrayscale(
    context,
    width,
    height,
) {
    const imageData = context.getImageData(
        0,
        0,
        width,
        height,
    );

    const pixels = imageData.data;

    for (let index = 0; index < pixels.length; index += 4) {
        const r = pixels[index];
        const g = pixels[index + 1];
        const b = pixels[index + 2];

        const luminance =
            Math.round(
                (0.2126 * r) +
                (0.7152 * g) +
                (0.0722 * b),
            );

        pixels[index] = luminance;
        pixels[index + 1] = luminance;
        pixels[index + 2] = luminance;
    }

    context.putImageData(
        imageData,
        0,
        0,
    );
}

async function optimizeImage(payload) {
    if (
        typeof createImageBitmap !== 'function'
    ) {
        throw new Error(
            'Browser image decoding is unavailable in this worker.',
        );
    }

    if (
        typeof OffscreenCanvas === 'undefined'
    ) {
        throw new Error(
            'OffscreenCanvas is unavailable in this worker.',
        );
    }

    const bytes = new Uint8Array(
        payload.bytes,
    );

    const originalBytes = bytes.byteLength;

    const blob = new Blob(
        [bytes],
        {
            type: 'image/jpeg',
        },
    );

    const bitmap = await createImageBitmap(
        blob,
    );

    try {
        const sourceWidth = bitmap.width;
        const sourceHeight = bitmap.height;

        const target = calculateTargetDimensions(
            sourceWidth,
            sourceHeight,
            Number(payload.maxImageResolution),
        );

        const canvas = new OffscreenCanvas(
            target.width,
            target.height,
        );

        const context = canvas.getContext(
            '2d',
            {
                alpha: false,
                willReadFrequently:
                    Boolean(payload.grayscale),
            },
        );

        if (!context) {
            throw new Error(
                'The browser could not create an image rendering context.',
            );
        }

        context.imageSmoothingEnabled = true;
        context.imageSmoothingQuality = 'high';

        context.drawImage(
            bitmap,
            0,
            0,
            target.width,
            target.height,
        );

        if (payload.grayscale) {
            applyGrayscale(
                context,
                target.width,
                target.height,
            );
        }

        const quality = clamp(
            Number(payload.jpegQuality) / 100,
            0.01,
            1,
        );

        const outputBlob = await canvas.convertToBlob({
            type: 'image/jpeg',
            quality,
        });

        const outputBuffer =
            await outputBlob.arrayBuffer();

        const optimizedBytes =
            new Uint8Array(outputBuffer);

        return {
            bytes: optimizedBytes,
            width: target.width,
            height: target.height,
            originalBytes,
            optimizedBytes:
                optimizedBytes.byteLength,
        };
    } finally {
        if (
            typeof bitmap.close === 'function'
        ) {
            bitmap.close();
        }
    }
}

self.addEventListener(
    'message',
    async (event) => {
        const payload = event.data;

        if (!payload || !payload.id) {
            return;
        }

        try {
            const result = await optimizeImage(
                payload,
            );

            self.postMessage(
                {
                    id: payload.id,
                    ok: true,
                    ...result,
                },
                [
                    result.bytes.buffer,
                ],
            );
        } catch (error) {
            self.postMessage({
                id: payload.id,
                ok: false,
                error:
                    error instanceof Error
                        ? error.message
                        : String(error),
            });
        }
    },
);