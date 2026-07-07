<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activeCategories = computed(
    () => props.categories.filter((category) => category.active).length,
);

const inactiveCategories = computed(
    () => props.categories.length - activeCategories.value,
);

const toolTypesCount = computed(() =>
    props.categories.reduce(
        (total, category) => total + Number(category.tool_types_count ?? 0),
        0,
    ),
);

const deactivate = (category) => {
    if (!window.confirm('Inativar esta categoria?')) {
        return;
    }

    form.patch(route('tool-categories.deactivate', category.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Categorias de ferramentas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Catálogo de ferramentas
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Categorias de ferramentas
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Organize os tipos de ferramentas em grupos como Alicates, Chaves, Medição e EPI.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('tool-categories.create')">
                    <PrimaryButton>Nova categoria</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Categorias</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ categories.length }}</p>
                    </div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ativas</p>
                        <p class="mt-2 text-3xl font-semibold text-emerald-950 dark:text-emerald-100">{{ activeCategories }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Inativas</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ inactiveCategories }}</p>
                    </div>
                    <div class="rounded-lg border border-sky-200 bg-sky-50 p-5 shadow-sm dark:border-sky-900/60 dark:bg-sky-950/30">
                        <p class="text-sm font-medium text-sky-800 dark:text-sky-200">Tipos vinculados</p>
                        <p class="mt-2 text-3xl font-semibold text-sky-950 dark:text-sky-100">{{ toolTypesCount }}</p>
                    </div>
                </div>

                <EmptyState
                    v-if="categories.length === 0"
                    title="Nenhuma categoria cadastrada"
                    description="Crie categorias para organizar os tipos de ferramentas que serão usados nas listas e requisições."
                    :action-label="can.manage ? 'Nova categoria' : ''"
                    :action-href="can.manage ? route('tool-categories.create') : ''"
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/60">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Categoria
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Descrição
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tipos
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        {{ category.name }}
                                    </td>
                                    <td class="min-w-72 px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ category.description || 'Sem descrição.' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ category.tool_types_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="category.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="route('tool-categories.show', category.id)">
                                                <SecondaryButton>Ver</SecondaryButton>
                                            </Link>

                                            <Link v-if="can.manage" :href="route('tool-categories.edit', category.id)">
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="can.manage && category.active"
                                                :disabled="form.processing"
                                                @click="deactivate(category)"
                                            >
                                                Inativar
                                            </DangerButton>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
