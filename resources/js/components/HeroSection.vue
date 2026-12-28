<script setup lang="ts">
import LightStrands from '@/components/LightStrands.vue';
import type { PageContent } from '@/types/portfolio';

defineProps<{
    content: PageContent;
    hasProjects: boolean;
}>();
</script>

<template>
    <section
        aria-labelledby="hero-heading"
        class="relative flex min-h-svh flex-col justify-center py-24"
    >
        <LightStrands />
        <div class="relative page-frame flex flex-col items-start">
            <h1
                id="hero-heading"
                class="font-display max-w-[15ch] text-[clamp(min(2.75rem,11.4vw),min(7.4vw,11svh),5.25rem)] text-ink"
                v-html="content.heroHeadline"
            />
            <p
                v-if="content.heroSubhead"
                class="mt-7 max-w-[56ch] text-[1.0625rem] text-ink-soft"
            >
                {{ content.heroSubhead }}
            </p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a v-if="hasProjects" href="#projects" class="btn btn-primary"
                    >View Projects</a
                >
                <a href="#contact" class="btn btn-secondary">Contact Me</a>
            </div>
        </div>
    </section>
</template>
