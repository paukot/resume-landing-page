<script setup lang="ts">
import ProjectCard from '@/components/ProjectCard.vue';
import SectionHeading from '@/components/SectionHeading.vue';
import { vReveal } from '@/lib/reveal';
import type { ProjectSummary } from '@/types/portfolio';

defineProps<{
    heading: string;
    projects: ProjectSummary[];
}>();
</script>

<template>
    <section
        id="projects"
        aria-labelledby="projects-heading"
        class="page-frame section-gap"
    >
        <SectionHeading v-reveal id="projects-heading" :html="heading" />
        <ul class="mt-8 grid gap-6 md:mt-10 md:grid-cols-2">
            <li
                v-for="(project, index) in projects"
                :key="project.id"
                v-reveal="(index % 2) + 1"
            >
                <ProjectCard :project="project" />
            </li>
        </ul>
    </section>
</template>
