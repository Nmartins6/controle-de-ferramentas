<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: '',
    },
    actionLabel: {
        type: String,
        default: '',
    },
    actionHref: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="rounded-lg border border-dashed border-gray-300 bg-white px-6 py-10 text-center dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
            {{ title }}
        </p>

        <p
            v-if="description"
            class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400"
        >
            {{ description }}
        </p>

        <Link
            v-if="actionLabel && actionHref"
            :href="actionHref"
            class="mt-5 inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-gray-950 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-white dark:focus:ring-offset-gray-800"
        >
            {{ actionLabel }}
        </Link>
    </div>
</template>
