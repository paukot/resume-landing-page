<script setup lang="ts">
import { ref } from 'vue';
import IconArrowLeft from '@/components/icons/IconArrowLeft.vue';
import IconArrowRight from '@/components/icons/IconArrowRight.vue';
import IconClose from '@/components/icons/IconClose.vue';
import LoadingImage from '@/components/LoadingImage.vue';
import type { ProjectImage } from '@/types/portfolio';

defineProps<{
    image: ProjectImage;
    position: number;
    total: number;
}>();

const emit = defineEmits<{ previous: []; next: [] }>();

const dialog = ref<HTMLDialogElement | null>(null);

defineExpose({ open: () => dialog.value?.showModal() });
</script>

<template>
    <dialog
        ref="dialog"
        class="image-dialog"
        :aria-label="`Enlarged image: ${image.caption}`"
        @click.self="dialog?.close()"
    >
        <div class="flex h-full flex-col">
            <div class="flex justify-end p-4">
                <button
                    type="button"
                    class="btn size-11 btn-secondary p-0"
                    aria-label="Close enlarged image"
                    @click="dialog?.close()"
                >
                    <IconClose />
                </button>
            </div>
            <!-- On narrow screens the image is wider than the screen, so its details are readable and it can be panned. -->
            <div
                class="flex min-h-0 grow overflow-x-auto overscroll-contain px-4"
                @click.self="dialog?.close()"
            >
                <LoadingImage
                    :key="image.url"
                    :image="image"
                    :alt="image.caption"
                    fit="contain"
                    class="m-auto aspect-video w-[max(52rem,min(100%,(100svh-11rem)*16/9))] shrink-0"
                />
            </div>
            <div class="flex items-center justify-center gap-4 p-4">
                <button
                    v-if="total > 1"
                    type="button"
                    class="btn size-11 shrink-0 btn-secondary p-0"
                    aria-label="Previous enlarged image"
                    :aria-disabled="position === 1"
                    @click="emit('previous')"
                >
                    <IconArrowLeft />
                </button>
                <p class="max-w-[60ch] text-center text-ink-soft">
                    {{ image.caption }}
                </p>
                <button
                    v-if="total > 1"
                    type="button"
                    class="btn size-11 shrink-0 btn-secondary p-0"
                    aria-label="Next enlarged image"
                    :aria-disabled="position === total"
                    @click="emit('next')"
                >
                    <IconArrowRight />
                </button>
            </div>
        </div>
    </dialog>
</template>
