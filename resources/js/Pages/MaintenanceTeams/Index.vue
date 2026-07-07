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
    teams: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activeTeams = computed(
    () => props.teams.filter((team) => team.active).length,
);

const deactivate = (team) => {
    if (!window.confirm('Inativar esta equipe?')) {
        return;
    }

    form.patch(route('maintenance-teams.deactivate', team.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Equipes de manutenção" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Operação
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Equipes de manutenção
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Equipes definem o perímetro de atuação de cada gestor.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('maintenance-teams.create')">
                    <PrimaryButton>Nova equipe</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ teams.length }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ativas</p>
                        <p class="mt-2 text-3xl font-semibold text-emerald-950 dark:text-emerald-100">
                            {{ activeTeams }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentores</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ teams.reduce((total, team) => total + team.employees_count, 0) }}
                        </p>
                    </div>
                </div>

                <EmptyState
                    v-if="teams.length === 0"
                    title="Nenhuma equipe cadastrada"
                    description="Crie equipes para limitar a atuação dos gestores aos próprios manutentores."
                    :action-label="can.manage ? 'Nova equipe' : ''"
                    :action-href="can.manage ? route('maintenance-teams.create') : ''"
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
                                        Equipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Gestor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Manutentores
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="team in teams" :key="team.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ team.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ team.notes || '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ team.manager.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ team.manager.email }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                        {{ team.employees_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="team.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <Link :href="route('maintenance-teams.show', team.id)">
                                                <SecondaryButton>Ver</SecondaryButton>
                                            </Link>

                                            <Link
                                                v-if="can.manage"
                                                :href="route('maintenance-teams.edit', team.id)"
                                            >
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="can.manage && team.active"
                                                :disabled="form.processing"
                                                @click="deactivate(team)"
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
