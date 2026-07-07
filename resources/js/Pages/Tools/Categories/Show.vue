<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const deactivate = () => {
    if (!window.confirm('Inativar esta categoria?')) {
        return;
    }

    form.patch(route('tool-categories.deactivate', props.category.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Categoria de ferramentas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Categoria de ferramentas
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        {{ category.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Categoria usada para organizar tipos de ferramentas no catálogo.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-categories.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link v-if="can.manage" :href="route('tool-categories.edit', category.id)">
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>

                    <DangerButton
                        v-if="can.manage && category.active"
                        :disabled="form.processing"
                        @click="deactivate"
                    >
                        Inativar
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ category.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <div class="mt-1">
                                <StatusBadge :value="category.active" />
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tipos vinculados</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ category.tool_types_count }}</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descrição</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ category.description || 'Sem descrição.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
