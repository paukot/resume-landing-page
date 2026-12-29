<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import IconArrowRight from '@/components/icons/IconArrowRight.vue';
import ProjectCover from '@/components/ProjectCover.vue';
import TagList from '@/components/TagList.vue';
import {
    canMorph,
    prepareOpening,
    transitionName,
    welcomeBack,
} from '@/lib/projectTransition';
import { show } from '@/routes/projects';
import type { ProjectSummary } from '@/types/portfolio';

const props = defineProps<{
    project: ProjectSummary;
}>();

const card = ref<HTMLElement | null>(null);

onMounted(() => {
    if (card.value) {
        welcomeBack(props.project.id, card.value);
    }
});
</script>

<template>
    <article
        ref="card"
        class="group relative flex h-full satin-card flex-col p-3 active:scale-[0.99]"
        :style="transitionName(project.id, 'page')"
    >
        <!-- Only a real image has a counterpart on the page to grow into. -->
        <ProjectCover
            :image="project.cover"
            :seed="project.id"
            :style="
                project.cover ? transitionName(project.id, 'image') : undefined
            "
        />
        <div class="flex grow flex-col p-3 pt-6 md:p-5 md:pt-7">
            <h3 class="font-display text-[1.75rem] text-ink">
                <!-- The link covers the whole card. -->
                <Link
                    :href="show.url(project.slug)"
                    :view-transition="canMorph()"
                    prefetch
                    class="after:absolute after:inset-0 after:rounded-card focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-4 focus-visible:after:outline-pass"
                    @click="prepareOpening(project.id)"
                    >{{ project.title }}</Link
                >
            </h3>
            <div
                v-if="project.summary"
                class="rich-text mt-3"
                v-html="project.summary"
            />
            <div class="mt-auto">
                <TagList
                    v-if="project.tags.length"
                    :tags="project.tags"
                    class="mt-5"
                />
                <p
                    aria-hidden="true"
                    class="mt-6 inline-flex items-center gap-2 text-link group-hover:text-vermilion"
                >
                    View project
                    <IconArrowRight class="size-3.5" />
                </p>
            </div>
        </div>
    </article>
</template>
