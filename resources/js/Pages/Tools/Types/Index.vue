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
    toolTypes: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activeToolTypes = computed(
    () => props.toolTypes.filter((toolType) => toolType.active).length,
);

const inactiveToolTypes = computed(
    () => props.toolTypes.length - activeToolTypes.value,
);

const categoriesCount = computed(
    () =>
        new Set(
            props.toolTypes.map((toolType) => toolType.category?.id),
        ).size,
);

const deactivate = (toolType) => {
    if (!window.confirm('Inativar este tipo de ferramenta?')) {
        return;
    }

    form.patch(route('tool-types.deactivate', toolType.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Tipos de ferramentas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Catálogo de ferramentas
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Tipos de ferramentas
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tipo de ferramenta é o modelo cadastral. O código físico continua pertencendo ao manutentor.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('tool-types.create')">
                    <PrimaryButton>Novo tipo</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-sky-200 bg-sky-50 p-5 text-sm text-sky-900 shadow-sm dark:border-sky-900/60 dark:bg-sky-950/30 dark:text-sky-100">
                    <strong class="font-semibold">Importante:</strong>
                    estes registros descrevem tipos/modelos genéricos, como “Alicate universal 8&quot;”.
                    Eles não possuem código físico individual; o código vem do manutentor.
                </div>

                <div class="grid gap-4 sm:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tipos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ toolTypes.length }}</p>
                    </div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ativos</p>
                        <p class="mt-2 text-3xl font-semibold text-emerald-950 dark:text-emerald-100">{{ activeToolTypes }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Inativos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ inactiveToolTypes }}</p>
                    </div>
                    <div class="rounded-lg border border-sky-200 bg-sky-50 p-5 shadow-sm dark:border-sky-900/60 dark:bg-sky-950/30">
                        <p class="text-sm font-medium text-sky-800 dark:text-sky-200">Categorias usadas</p>
                        <p class="mt-2 text-3xl font-semibold text-sky-950 dark:text-sky-100">{{ categoriesCount }}</p>
                    </div>
                </div>

                <EmptyState
                    v-if="toolTypes.length === 0"
                    title="Nenhum tipo de ferramenta cadastrado"
                    description="Cadastre modelos genéricos de ferramentas para usar em listas, requisições e entregas."
                    :action-label="can.manage ? 'Novo tipo' : ''"
                    :action-href="can.manage ? route('tool-types.create') : ''"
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
                                        Tipo de ferramenta
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Categoria
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Unidade
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="toolType in toolTypes" :key="toolType.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="min-w-80 px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ toolType.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ toolType.description || 'Sem descrição.' }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ toolType.category.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ toolType.unit }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="toolType.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="route('tool-types.show', toolType.id)">
                                                <SecondaryButton>Ver</SecondaryButton>
                                            </Link>

                                            <Link v-if="can.manage" :href="route('tool-types.edit', toolType.id)">
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="can.manage && toolType.active"
                                                :disabled="form.processing"
                                                @click="deactivate(toolType)"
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
