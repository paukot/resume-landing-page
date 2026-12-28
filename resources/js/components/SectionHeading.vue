<script setup lang="ts">
defineProps<{
    id: string;
    html: string;
}>();
</script>

<template>
    <h2
        :id="id"
        class="font-display text-[2.25rem] text-ink md:text-[3rem]"
        v-html="html"
    />
</template>
