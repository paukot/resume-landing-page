<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import ExternalLink from '@/components/ExternalLink.vue';
import IconClose from '@/components/icons/IconClose.vue';
import ProjectGallery from '@/components/ProjectGallery.vue';
import TagList from '@/components/TagList.vue';
import {
    activeProjectId,
    closeProject,
    transitionName,
} from '@/lib/projectTransition';
import { skipReveals } from '@/lib/reveal';
import { home } from '@/routes';
import type { Project } from '@/types/portfolio';

const props = defineProps<{
    title: string;
    name: string;
    project: Project;
}>();

const heading = ref<HTMLElement | null>(null);

const onKeydown = (event: KeyboardEvent) => {
    // While an image is enlarged, Escape only closes that image.
    if (event.key === 'Escape' && !document.querySelector('dialog[open]')) {
        closeProject();
    }
};

activeProjectId.value = props.project.id;
skipReveals();
document.title = props.title;

onMounted(() => {
    heading.value?.focus({ preventScroll: true });
    window.addEventListener('keydown', onKeydown);
});
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div
        class="min-h-svh bg-ground"
        :style="transitionName(project.id, 'page')"
    >
        <div
            class="pointer-events-none sticky top-0 z-2 page-frame flex h-0 justify-end"
        >
            <a
                :href="home.url()"
                aria-label="Close project"
                class="pointer-events-auto mt-4 btn size-11 shrink-0 btn-secondary p-0 md:mt-6"
                @click.exact.prevent="closeProject"
            >
                <IconClose />
            </a>
        </div>
        <header class="page-frame py-6 md:py-8">
            <a
                :href="home.url()"
                class="font-medium text-ink hover:text-vermilion"
                @click.exact.prevent="closeProject"
                >{{ name }}</a
            >
        </header>
        <main>
            <div class="page-frame pt-10 md:pt-14">
                <h1
                    ref="heading"
                    tabindex="-1"
                    class="font-display text-[clamp(2.5rem,6vw,4rem)] text-ink outline-none"
                >
                    {{ project.title }}
                </h1>
                <div
                    v-if="project.summary"
                    class="rich-text mt-6 text-[1.0625rem]"
                    v-html="project.summary"
                />
                <div class="mt-7 flex flex-wrap gap-x-6 gap-y-3">
                    <ExternalLink
                        v-if="project.appRepoUrl"
                        :href="project.appRepoUrl"
                        >App repo</ExternalLink
                    >
                    <ExternalLink
                        v-if="project.e2eRepoUrl"
                        :href="project.e2eRepoUrl"
                        >E2E suite</ExternalLink
                    >
                    <ExternalLink
                        v-if="project.liveDemoUrl"
                        :href="project.liveDemoUrl"
                        >Live demo</ExternalLink
                    >
                </div>
            </div>
            <ProjectGallery
                v-if="project.images.length"
                :images="project.images"
                :project-id="project.id"
                :project-title="project.title"
                class="mt-12 md:mt-16"
            />
            <div
                class="page-frame mt-14 grid gap-10 pb-20 md:mt-20 md:gap-16 md:pb-28"
                :class="{
                    'md:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]':
                        project.description,
                }"
            >
                <section
                    v-if="project.description"
                    aria-label="About the project"
                >
                    <div class="rich-text" v-html="project.description" />
                </section>
                <div
                    class="grid content-start gap-8"
                    :class="{
                        'md:grid-cols-2 md:gap-16': !project.description,
                    }"
                >
                    <section
                        v-if="project.e2eNote"
                        aria-labelledby="e2e-heading"
                        class="rounded-panel bg-elevated px-6 py-5"
                    >
                        <h2 id="e2e-heading" class="font-medium text-ink">
                            Playwright E2E suite
                        </h2>
                        <div
                            class="rich-text mt-1.5"
                            v-html="project.e2eNote"
                        />
                    </section>
                    <section
                        v-if="project.tags.length"
                        aria-labelledby="stack-heading"
                    >
                        <h2 id="stack-heading" class="font-medium text-ink">
                            Stack
                        </h2>
                        <TagList :tags="project.tags" class="mt-2" />
                    </section>
                </div>
            </div>
        </main>
    </div>
</template>
