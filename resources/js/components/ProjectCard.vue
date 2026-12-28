<script setup lang="ts">
import ExternalLink from '@/components/ExternalLink.vue';
import type { Project } from '@/types/portfolio';

defineProps<{
    project: Project;
}>();
</script>

<template>
    <article class="flex h-full satin-card flex-col p-6 md:p-8">
        <h3 class="font-display text-[1.75rem] text-ink">
            {{ project.title }}
        </h3>
        <div
            v-if="project.summary"
            class="rich-text mt-4"
            v-html="project.summary"
        />
        <div class="mt-auto pt-6">
            <div
                v-if="project.e2eNote"
                class="rounded-panel bg-elevated px-5 py-4"
            >
                <p class="font-medium text-ink">Playwright E2E suite</p>
                <div class="rich-text mt-1.5" v-html="project.e2eNote" />
            </div>
            <ul
                v-if="project.tags.length"
                aria-label="Stack"
                class="mt-5 font-mono text-[0.78125rem] text-ink-soft"
            >
                <li
                    v-for="(tag, index) in project.tags"
                    :key="tag"
                    class="inline"
                >
                    <span class="whitespace-nowrap"
                        >{{ tag
                        }}<span
                            v-if="index < project.tags.length - 1"
                            aria-hidden="true"
                            class="text-ink-muted"
                            >&nbsp;·</span
                        ></span
                    >{{ ' ' }}
                </li>
            </ul>
            <div
                class="mt-6 flex flex-wrap gap-x-4 gap-y-3 border-t border-soft pt-5 sm:gap-x-6"
            >
                <ExternalLink
                    v-if="project.appRepoUrl"
                    :href="project.appRepoUrl"
                    :context="`for ${project.title}`"
                    >App Repo</ExternalLink
                >
                <ExternalLink
                    v-if="project.e2eRepoUrl"
                    :href="project.e2eRepoUrl"
                    :context="`for ${project.title}`"
                    >E2E Suite</ExternalLink
                >
                <ExternalLink
                    v-if="project.liveDemoUrl"
                    :href="project.liveDemoUrl"
                    :context="`of ${project.title}`"
                    >Live Demo</ExternalLink
                >
            </div>
        </div>
    </article>
</template>
