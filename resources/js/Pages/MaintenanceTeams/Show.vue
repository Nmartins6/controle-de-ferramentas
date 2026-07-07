<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    team: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Equipe de manutenção" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Equipe de manutenção
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        {{ team.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Manutentores desta equipe compõem o escopo operacional do gestor responsável.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('maintenance-teams.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link
                        v-if="can.manage"
                        :href="route('maintenance-teams.edit', team.id)"
                    >
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Gestor responsável</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                {{ team.manager.name }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ team.manager.email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentores</p>
                            <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                                {{ team.employees_count }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <div class="mt-2">
                                <StatusBadge :value="team.active" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observações</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ team.notes || '-' }}
                        </p>
                    </div>
                </section>

                <EmptyState
                    v-if="team.employees.length === 0"
                    title="Nenhum manutentor nesta equipe"
                    description="Ao cadastrar ou editar manutentores, vincule-os a esta equipe para que o gestor possa operar sobre eles."
                />

                <section
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Manutentores vinculados
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/60">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Manutentor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Cargo
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Código
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="employee in team.employees" :key="employee.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ employee.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ employee.email }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                        {{ employee.position.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-md border border-gray-200 bg-gray-50 px-3 py-1.5 font-semibold tracking-wide text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                            {{ employee.tool_code }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="employee.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <Link :href="route('employees.show', employee.id)">
                                            <SecondaryButton>Ver</SecondaryButton>
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
