<script setup lang="ts">
defineProps<{
    name: string;
    hasProjects: boolean;
}>();
</script>

<template>
    <header
        class="absolute inset-x-0 top-0 z-1 page-frame flex items-center justify-between gap-4 py-6 md:py-8"
    >
        <a href="/" class="font-medium text-ink hover:text-vermilion">{{
            name
        }}</a>
        <nav aria-label="Main">
            <ul class="flex gap-4 sm:gap-8">
                <li><a href="#about" class="text-link">About</a></li>
                <li v-if="hasProjects">
                    <a href="#projects" class="text-link">Projects</a>
                </li>
                <li><a href="#contact" class="text-link">Contact</a></li>
            </ul>
        </nav>
    </header>
</template>
