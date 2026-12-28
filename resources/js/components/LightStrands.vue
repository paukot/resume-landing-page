<script setup lang="ts">
import IconPause from '@/components/icons/IconPause.vue';
import IconPlay from '@/components/icons/IconPlay.vue';
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { drawLightStrands, type StrandColors } from '@/lib/lightStrands';

const canvas = ref<HTMLCanvasElement | null>(null);
const paused = ref(false);

let context: CanvasRenderingContext2D | null = null;
let colors: StrandColors;
let resizeObserver: ResizeObserver | null = null;
let visibilityObserver: IntersectionObserver | null = null;
let reducedMotion: MediaQueryList | null = null;
let isVisible = true;
let frame = 0;
let previousTime: number | null = null;
let seconds = 0;

const draw = () => {
    if (context && canvas.value) {
        const { clientWidth, clientHeight } = canvas.value;
        drawLightStrands(context, clientWidth, clientHeight, seconds, colors);
    }
};

const tick = (time: number) => {
    // Capping the gap avoids a jump after the browser tab was in the background.
    seconds += Math.min(time - (previousTime ?? time), 50) / 1000;
    previousTime = time;
    draw();
    frame = requestAnimationFrame(tick);
};

const updatePlayback = () => {
    cancelAnimationFrame(frame);
    previousTime = null;
    if (context && isVisible && !paused.value) {
        frame = requestAnimationFrame(tick);
    }
};

const followMotionPreference = () => {
    paused.value = reducedMotion?.matches ?? false;
};

const resize = () => {
    if (!context || !canvas.value) {
        return;
    }
    const ratio = Math.min(window.devicePixelRatio, 2);
    canvas.value.width = Math.round(canvas.value.clientWidth * ratio);
    canvas.value.height = Math.round(canvas.value.clientHeight * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    draw();
};

onMounted(() => {
    context = canvas.value?.getContext('2d') ?? null;
    if (!context || !canvas.value) {
        return;
    }

    const styles = getComputedStyle(document.documentElement);
    colors = {
        start: styles.getPropertyValue('--ink-secondary'),
        middle: styles.getPropertyValue('--accent-rose'),
        end: styles.getPropertyValue('--ink-primary'),
    };

    reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    reducedMotion.addEventListener('change', followMotionPreference);
    followMotionPreference();

    resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(canvas.value);

    visibilityObserver = new IntersectionObserver(([entry]) => {
        isVisible = entry.isIntersecting;
        updatePlayback();
    });
    visibilityObserver.observe(canvas.value);
});

watch(paused, updatePlayback);

onUnmounted(() => {
    cancelAnimationFrame(frame);
    resizeObserver?.disconnect();
    visibilityObserver?.disconnect();
    reducedMotion?.removeEventListener('change', followMotionPreference);
});
</script>

<template>
    <div>
        <canvas
            ref="canvas"
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 size-full strands-fade"
        />
        <div class="absolute inset-x-0 bottom-3 md:bottom-6">
            <div class="page-frame flex justify-end">
                <button
                    type="button"
                    class="grid size-11 cursor-pointer place-items-center text-link"
                    :aria-label="
                        paused
                            ? 'Play background animation'
                            : 'Pause background animation'
                    "
                    @click="paused = !paused"
                >
                    <component :is="paused ? IconPlay : IconPause" />
                </button>
            </div>
        </div>
    </div>
</template>
