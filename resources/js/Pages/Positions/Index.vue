<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    positions: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activePositions = computed(
    () => props.positions.filter((position) => position.active).length,
);

const inactivePositions = computed(
    () => props.positions.length - activePositions.value,
);

const deactivate = (position) => {
    if (!window.confirm('Inativar este cargo?')) {
        return;
    }

    form.patch(route('positions.deactivate', position.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Cargos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Estrutura operacional
                    </p>
                    <h2
                        class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100"
                    >
                        Cargos
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Cadastre as funções usadas para vincular manutentores e listas padrão.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('positions.create')">
                    <PrimaryButton>Novo cargo</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ positions.length }}</p>
                    </div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ativos</p>
                        <p class="mt-2 text-3xl font-semibold text-emerald-950 dark:text-emerald-100">{{ activePositions }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Inativos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ inactivePositions }}</p>
                    </div>
                </div>

                <EmptyState
                    v-if="positions.length === 0"
                    title="Nenhum cargo cadastrado"
                    description="Crie cargos para organizar manutentores e preparar as listas padrão por função."
                    :action-label="can.manage ? 'Novo cargo' : ''"
                    :action-href="can.manage ? route('positions.create') : ''"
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
                                        Cargo
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Descrição
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th v-if="can.manage" class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="position in positions" :key="position.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        {{ position.name }}
                                    </td>
                                    <td class="min-w-72 px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ position.description || 'Sem descrição.' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="position.active" />
                                    </td>
                                    <td v-if="can.manage" class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="route('positions.edit', position.id)">
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="position.active"
                                                :disabled="form.processing"
                                                @click="deactivate(position)"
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
