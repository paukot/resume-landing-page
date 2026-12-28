<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import LoadingImage from '@/components/LoadingImage.vue';
import { drawLightStrands, fitCanvas, strandColors } from '@/lib/lightStrands';
import type { ProjectImage } from '@/types/portfolio';

const props = defineProps<{
    image: ProjectImage | null;
    /** Gives each project without an image its own still of the light strands. */
    seed: number;
}>();

/** The still is always drawn at this size and scaled, so it looks the same on the card and on the larger page. */
const WIDTH = 640;
const HEIGHT = 360;

const canvas = ref<HTMLCanvasElement | null>(null);
let resizeObserver: ResizeObserver | null = null;

onMounted(() => {
    const element = canvas.value;
    const context = element?.getContext('2d');
    if (!element || !context) {
        return;
    }

    resizeObserver = new ResizeObserver(() => {
        fitCanvas(element, context);
        context.scale(
            element.clientWidth / WIDTH,
            element.clientHeight / HEIGHT,
        );
        drawLightStrands(
            context,
            WIDTH,
            HEIGHT,
            props.seed * 12,
            strandColors(),
        );
    });
    resizeObserver.observe(element);
});

onUnmounted(() => resizeObserver?.disconnect());
</script>

<template>
    <div
        class="aspect-video overflow-hidden rounded-panel border border-soft bg-ground"
    >
        <LoadingImage
            v-if="image"
            :image="image"
            alt=""
            fit="cover"
            loading="lazy"
            class="size-full"
        />
        <canvas v-else ref="canvas" aria-hidden="true" class="size-full" />
    </div>
</template>
