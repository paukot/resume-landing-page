/** Horizontal distance between two sampled points of a strand, in CSS pixels. */
const STEP = 10;
/** How far the ribbon drifts each second, in CSS pixels. */
const DRIFT = 16;
/** Ribbon height above its center line, relative to the distance between two pinches. Keeps its shape on every screen. */
const HEIGHT_RATIO = 0.357;

export interface StrandColors {
    start: string;
    middle: string;
    end: string;
}

export function strandColors(): StrandColors {
    const styles = getComputedStyle(document.documentElement);

    return {
        start: styles.getPropertyValue('--ink-secondary'),
        middle: styles.getPropertyValue('--accent-vermilion'),
        end: styles.getPropertyValue('--ink-primary'),
    };
}

/** Matches the canvas resolution to its size on the page, so the strands stay sharp. */
export function fitCanvas(
    canvas: HTMLCanvasElement,
    context: CanvasRenderingContext2D,
): void {
    const ratio = Math.min(window.devicePixelRatio, 2);
    canvas.width = Math.round(canvas.clientWidth * ratio);
    canvas.height = Math.round(canvas.clientHeight * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
}

/**
 * Draws one frame of a ribbon made of fine strands. Every strand is a sine wave with its own height but
 * shared zero crossings, so the ribbon fans out and pinches together at regular points.
 */
export function drawLightStrands(
    context: CanvasRenderingContext2D,
    width: number,
    height: number,
    seconds: number,
    colors: StrandColors,
): void {
    const center = height / 2;
    const isNarrow = width < 768;
    const pinchDistance = Math.min(
        620,
        width * (isNarrow ? 1.4 : 0.42),
        (height * 0.4) / HEIGHT_RATIO,
    );
    const amplitude = pinchDistance * HEIGHT_RATIO;
    const strandCount = isNarrow ? 56 : 76;

    const stroke = context.createLinearGradient(0, 0, width, 0);
    stroke.addColorStop(0, colors.start);
    stroke.addColorStop(0.55, colors.middle);
    stroke.addColorStop(1, colors.end);

    context.clearRect(0, 0, width, height);
    context.globalCompositeOperation = 'lighter';
    context.strokeStyle = stroke;
    context.lineWidth = 1;

    for (let strand = 0; strand < strandCount; strand++) {
        const spread = (strand / (strandCount - 1)) * 2 - 1;
        const breathing = 1 + 0.1 * Math.sin(seconds * 0.35 + strand * 0.3);
        const phase = 0.05 * Math.sin(strand * 0.45 + seconds * 0.2);

        context.globalAlpha = 0.14 + 0.12 * Math.abs(Math.sin(strand * 1.7));
        context.beginPath();
        for (let x = 0; x <= width + STEP; x += STEP) {
            const angle =
                (Math.PI * (x + seconds * DRIFT)) / pinchDistance + phase;
            const y =
                center +
                amplitude * spread * breathing * Math.sin(angle) +
                amplitude * 0.03 * Math.sin(angle * 2 + strand);
            context.lineTo(x, y);
        }
        context.stroke();
    }
}
