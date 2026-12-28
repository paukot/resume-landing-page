<script setup lang="ts">
import CopyEmailButton from '@/components/CopyEmailButton.vue';
import ExternalLink from '@/components/ExternalLink.vue';
import SectionHeading from '@/components/SectionHeading.vue';
import { vReveal } from '@/lib/reveal';
import type { PageContent } from '@/types/portfolio';

defineProps<{
    content: PageContent;
}>();
</script>

<template>
    <section
        id="contact"
        aria-labelledby="contact-heading"
        class="page-frame section-gap"
    >
        <SectionHeading
            v-reveal
            id="contact-heading"
            :html="content.contactHeading"
        />
        <div
            v-if="content.contactText"
            v-reveal="1"
            class="rich-text mt-6"
            v-html="content.contactText"
        />
        <div
            v-reveal="2"
            class="mt-9 flex flex-wrap items-start gap-x-8 gap-y-5"
        >
            <CopyEmailButton :email="content.email" />
            <div class="flex flex-wrap gap-x-8 gap-y-3 py-2.5">
                <a :href="`mailto:${content.email}`" class="text-link"
                    >Write an email</a
                >
                <ExternalLink v-if="content.githubUrl" :href="content.githubUrl"
                    >GitHub</ExternalLink
                >
                <ExternalLink
                    v-if="content.linkedinUrl"
                    :href="content.linkedinUrl"
                    >LinkedIn</ExternalLink
                >
            </div>
        </div>
    </section>
</template>
