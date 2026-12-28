<script setup lang="ts">
import IconCheck from '@/components/icons/IconCheck.vue';
import IconCopy from '@/components/icons/IconCopy.vue';
import { computed, ref } from 'vue';
import { useClipboard } from '@/composables/useClipboard';

const props = defineProps<{
    email: string;
}>();

const { copied, copy } = useClipboard();
const failed = ref(false);

const message = computed(() => {
    if (copied.value) {
        return 'Email address copied';
    }

    return failed.value ? "Couldn't copy. Use the email link instead." : '';
});

const copyEmail = async () => {
    failed.value = !(await copy(props.email));
};
</script>

<template>
    <div>
        <button
            type="button"
            class="btn btn-primary font-mono text-[0.8125rem]"
            @click="copyEmail"
        >
            <!-- Both labels share one grid cell, so the button keeps its width. -->
            <span
                class="grid *:col-start-1 *:row-start-1 *:flex *:items-center *:justify-center *:gap-2.5"
            >
                <span :class="{ invisible: copied }">
                    <span>
                        <span class="sr-only">Copy email address</span>
                        {{ email }}
                    </span>
                    <IconCopy />
                </span>
                <span :class="{ invisible: !copied }">Copied<IconCheck /></span>
            </span>
        </button>
        <p
            role="status"
            :class="failed ? 'mt-3 text-ink-soft' : 'sr-only'"
            data-testid="copy-status"
        >
            {{ message }}
        </p>
    </div>
</template>
