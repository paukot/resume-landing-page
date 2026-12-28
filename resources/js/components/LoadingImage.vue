<script setup lang="ts">
import { onMounted, ref } from 'vue';
import type { ProjectImage } from '@/types/portfolio';

defineProps<{
    image: ProjectImage;
    alt: string;
    fit: 'cover' | 'contain';
    loading?: 'lazy' | 'eager';
}>();

const img = ref<HTMLImageElement | null>(null);
const isLoaded = ref(false);

/** An image the browser already has is shown at once, so the card and the page morph without a blurred step. */
onMounted(() => {
    isLoaded.value = Boolean(img.value?.complete && img.value.naturalWidth);
});
</script>

<template>
    <div class="overflow-hidden">
        <div class="relative size-full">
            <img
                v-if="image.preview"
                :src="image.preview"
                alt=""
                draggable="false"
                class="absolute inset-0 size-full scale-105 blur-sm transition-opacity delay-300 duration-300"
                :class="[
                    fit === 'cover'
                        ? 'object-cover object-top'
                        : 'object-contain',
                    { 'opacity-0': isLoaded },
                ]"
            />
            <img
                ref="img"
                :src="image.url"
                :alt="alt"
                :loading="loading"
                draggable="false"
                class="relative size-full transition-opacity duration-500"
                :class="[
                    fit === 'cover'
                        ? 'object-cover object-top'
                        : 'object-contain',
                    { 'opacity-0': !isLoaded },
                ]"
                @load="isLoaded = true"
            />
        </div>
    </div>
</template>
