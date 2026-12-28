<script setup lang="ts">
import type { PageContent } from '@/types/portfolio';

defineProps<{
    content: PageContent;
}>();
</script>

<template>
    <footer class="page-frame section-gap pb-8">
        <div
            class="flex flex-wrap items-center justify-between gap-4 border-t border-soft pt-6 text-ink-soft"
        >
            <p>© {{ content.name }}</p>
            <p class="flex gap-2.5">
                <a
                    v-if="content.githubUrl"
                    :href="content.githubUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-link"
                    >GitHub<span class="sr-only"> (opens in a new tab)</span></a
                >
                <span
                    v-if="content.githubUrl && content.linkedinUrl"
                    aria-hidden="true"
                    class="text-ink-muted"
                    >·</span
                >
                <a
                    v-if="content.linkedinUrl"
                    :href="content.linkedinUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-link"
                    >LinkedIn<span class="sr-only">
                        (opens in a new tab)</span
                    ></a
                >
            </p>
        </div>
    </footer>
</template>
