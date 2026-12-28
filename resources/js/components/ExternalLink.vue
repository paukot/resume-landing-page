<script setup lang="ts">
import IconExternal from '@/components/icons/IconExternal.vue';
import { computed } from 'vue';

const props = defineProps<{
    href: string;
    /** Extra words for screen readers, for links whose visible text repeats. */
    context?: string;
}>();

const hiddenText = computed(() =>
    ['', props.context, '(opens in a new tab)']
        .filter((part) => part !== undefined)
        .join(' '),
);
</script>

<template>
    <a
        :href="href"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-1.5 text-link"
    >
        <span>
            <slot /><span class="sr-only">{{ hiddenText }}</span>
        </span>
        <IconExternal class="size-3" />
    </a>
</template>
