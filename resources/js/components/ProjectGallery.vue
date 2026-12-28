<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import IconArrowLeft from '@/components/icons/IconArrowLeft.vue';
import IconArrowRight from '@/components/icons/IconArrowRight.vue';
import IconEnlarge from '@/components/icons/IconEnlarge.vue';
import ImageDialog from '@/components/ImageDialog.vue';
import LoadingImage from '@/components/LoadingImage.vue';
import { transitionName } from '@/lib/projectTransition';
import type { ProjectImage } from '@/types/portfolio';

const props = defineProps<{
    images: ProjectImage[];
    projectId: number;
    projectTitle: string;
}>();

/** How far a finger has to travel to change the image, in CSS pixels. */
const SWIPE_DISTANCE = 40;

const active = ref(0);
const enlarged = ref<InstanceType<typeof ImageDialog> | null>(null);
const dragStart = ref<number | null>(null);
const dragged = ref(0);

const track = computed(() => ({
    '--active': active.value,
    '--dragged': `${dragged.value}px`,
}));

const go = (index: number) => {
    active.value = Math.min(Math.max(index, 0), props.images.length - 1);
};

const select = (index: number) => {
    if (index === active.value) {
        enlarged.value?.open();
    } else {
        go(index);
    }
};

const onKeydown = (event: KeyboardEvent) => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
        return;
    }
    if (event.key === 'ArrowRight') {
        go(active.value + 1);
    } else if (event.key === 'ArrowLeft') {
        go(active.value - 1);
    }
};

const startDrag = (event: PointerEvent) => {
    if (event.pointerType !== 'mouse') {
        dragStart.value = event.clientX;
    }
};

const drag = (event: PointerEvent) => {
    if (dragStart.value !== null) {
        dragged.value = event.clientX - dragStart.value;
    }
};

const endDrag = () => {
    if (Math.abs(dragged.value) > SWIPE_DISTANCE) {
        go(active.value - Math.sign(dragged.value));
    }
    dragStart.value = null;
    dragged.value = 0;
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div
        role="group"
        aria-roledescription="carousel"
        :aria-label="`Images of ${projectTitle}`"
    >
        <div
            class="touch-pan-y overflow-x-clip"
            @pointerdown="startDrag"
            @pointermove="drag"
            @pointerup="endDrag"
            @pointercancel="endDrag"
        >
            <ul
                class="gallery-track"
                :class="{ 'is-dragged': dragStart !== null }"
                :style="track"
            >
                <li
                    v-for="(image, index) in images"
                    :key="image.url"
                    class="gallery-slide"
                    :class="{
                        'is-before': index < active,
                        'is-after': index > active,
                    }"
                    @click="select(index)"
                >
                    <LoadingImage
                        :image="image"
                        :alt="image.caption"
                        fit="contain"
                        class="aspect-video rounded-card border border-soft bg-surface"
                        :style="
                            index === active
                                ? transitionName(projectId, 'image')
                                : undefined
                        "
                    />
                </li>
            </ul>
        </div>
        <div class="page-frame mt-6 flex flex-col items-center gap-4">
            <p
                aria-live="polite"
                class="max-w-[60ch] text-center text-ink-soft"
            >
                {{ images[active].caption }}
            </p>
            <div class="flex items-center gap-4">
                <button
                    v-if="images.length > 1"
                    type="button"
                    class="btn size-11 btn-secondary p-0"
                    aria-label="Previous image"
                    :aria-disabled="active === 0"
                    @click="go(active - 1)"
                >
                    <IconArrowLeft />
                </button>
                <p
                    v-if="images.length > 1"
                    class="min-w-14 text-center text-ink-soft tabular-nums"
                >
                    {{ active + 1 }} of {{ images.length }}
                </p>
                <button
                    v-if="images.length > 1"
                    type="button"
                    class="btn size-11 btn-secondary p-0"
                    aria-label="Next image"
                    :aria-disabled="active === images.length - 1"
                    @click="go(active + 1)"
                >
                    <IconArrowRight />
                </button>
                <button
                    type="button"
                    class="btn gap-2.5 btn-secondary px-5"
                    @click="enlarged?.open()"
                >
                    <IconEnlarge class="size-3.5" />
                    Enlarge
                </button>
            </div>
        </div>
        <ImageDialog
            ref="enlarged"
            :image="images[active]"
            :position="active + 1"
            :total="images.length"
            @previous="go(active - 1)"
            @next="go(active + 1)"
        />
    </div>
</template>
