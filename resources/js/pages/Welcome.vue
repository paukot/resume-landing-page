<script setup lang="ts">
import AboutSection from '@/components/AboutSection.vue';
import ContactSection from '@/components/ContactSection.vue';
import HeroSection from '@/components/HeroSection.vue';
import ProjectsSection from '@/components/ProjectsSection.vue';
import SiteFooter from '@/components/SiteFooter.vue';
import SiteNav from '@/components/SiteNav.vue';
import { easedJump } from '@/lib/easedJump';
import type { PageContent, ProjectSummary } from '@/types/portfolio';

const props = defineProps<{
    title: string;
    content: PageContent;
    projects: ProjectSummary[];
}>();

document.title = props.title;
</script>

<template>
    <div @click="easedJump">
        <a
            href="#main"
            class="sr-only btn btn-primary focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-20 focus:px-6 focus:py-2.5"
            >Skip to content</a
        >
        <SiteNav :name="content.name" :has-projects="projects.length > 0" />
        <main id="main" tabindex="-1" class="outline-none">
            <HeroSection
                :content="content"
                :has-projects="projects.length > 0"
            />
            <AboutSection :content="content" />
            <ProjectsSection
                v-if="projects.length"
                :heading="content.projectsHeading"
                :projects="projects"
            />
            <ContactSection :content="content" />
        </main>
        <SiteFooter :content="content" />
    </div>
</template>
