<script setup lang="ts">
/**
 * The shared look of the icon set: a 16px grid, one round-ended line weight and the colour of the text
 * around it. Resize with a class such as `size-3`. Icons are decorative, so the link or button names itself.
 */
</script>

<template>
    <svg
        aria-hidden="true"
        viewBox="0 0 16 16"
        width="16"
        height="16"
        class="shrink-0"
        fill="none"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"
    >
        <slot />
    </svg>
</template>
