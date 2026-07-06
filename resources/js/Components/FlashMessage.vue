<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'success',
    },
    message: {
        type: String,
        required: true,
    },
});

const variants = {
    success: {
        title: 'Sucesso',
        classes: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200',
    },
    error: {
        title: 'Atenção',
        classes: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200',
    },
    status: {
        title: 'Informação',
        classes: 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-800 dark:bg-sky-950/50 dark:text-sky-200',
    },
};

const variant = computed(() => variants[props.type] ?? variants.status);
</script>

<template>
    <div
        class="rounded-md border px-4 py-3 text-sm shadow-sm"
        :class="variant.classes"
        role="status"
    >
        <span class="font-semibold">{{ variant.title }}:</span>
        <span class="ms-1">{{ message }}</span>
    </div>
</template>
