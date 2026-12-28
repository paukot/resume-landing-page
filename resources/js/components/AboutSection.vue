<script setup lang="ts">
import SectionHeading from '@/components/SectionHeading.vue';
import { vReveal } from '@/lib/reveal';
import type { PageContent } from '@/types/portfolio';

defineProps<{
    content: PageContent;
}>();
</script>

<template>
    <section
        id="about"
        aria-labelledby="about-heading"
        class="page-frame section-gap"
    >
        <SectionHeading
            v-reveal
            id="about-heading"
            :html="content.aboutHeading"
        />
        <div
            class="mt-8 grid gap-12 md:mt-10 md:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)] md:gap-20"
        >
            <div
                v-if="content.aboutText"
                v-reveal="1"
                class="rich-text"
                v-html="content.aboutText"
            />
            <dl v-if="content.stackGroups.length" class="flex flex-col gap-6">
                <div
                    v-for="(group, index) in content.stackGroups"
                    :key="group.label"
                    v-reveal="index + 2"
                >
                    <dt class="font-medium text-ink">
                        {{ group.label }}
                    </dt>
                    <dd class="mt-1 text-ink-soft">
                        {{ group.items.join(', ') }}
                    </dd>
                </div>
            </dl>
        </div>
    </section>
</template>
