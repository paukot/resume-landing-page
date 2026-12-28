<script setup lang="ts">
defineProps<{
    tags: string[];
}>();
</script>

<template>
    <ul aria-label="Stack" class="font-mono text-[0.78125rem] text-ink-soft">
        <li v-for="(tag, index) in tags" :key="tag" class="inline">
            <span class="whitespace-nowrap"
                >{{ tag
                }}<span
                    v-if="index < tags.length - 1"
                    aria-hidden="true"
                    class="text-ink-muted"
                    >&nbsp;·</span
                ></span
            >{{ ' ' }}
        </li>
    </ul>
</template>
