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
    employees: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activeEmployees = computed(
    () => props.employees.filter((employee) => employee.active).length,
);

const inactiveEmployees = computed(
    () => props.employees.length - activeEmployees.value,
);

const deactivate = (employee) => {
    if (!window.confirm('Inativar este manutentor?')) {
        return;
    }

    form.patch(route('employees.deactivate', employee.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Manutentores" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Pessoas e códigos
                    </p>
                    <h2
                        class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100"
                    >
                        Manutentores
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        O código físico das ferramentas pertence ao manutentor, não a cada item individual.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('employees.create')">
                    <PrimaryButton>Novo manutentor</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ employees.length }}</p>
                    </div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ativos</p>
                        <p class="mt-2 text-3xl font-semibold text-emerald-950 dark:text-emerald-100">{{ activeEmployees }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Inativos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ inactiveEmployees }}</p>
                    </div>
                </div>

                <EmptyState
                    v-if="employees.length === 0"
                    title="Nenhum manutentor cadastrado"
                    description="Cadastre manutentores para vincular cargos, listas individuais e o código físico das ferramentas."
                    :action-label="can.manage ? 'Novo manutentor' : ''"
                    :action-href="can.manage ? route('employees.create') : ''"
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
                                        Manutentor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Cargo
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Equipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Código do manutentor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="employee in employees" :key="employee.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ employee.user.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ employee.user.email }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ employee.position.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        <div>
                                            {{ employee.maintenance_team?.name || '-' }}
                                        </div>
                                        <div
                                            v-if="employee.maintenance_team"
                                            class="mt-1 text-xs text-gray-500 dark:text-gray-400"
                                        >
                                            {{ employee.maintenance_team.manager.name }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <div class="inline-flex rounded-md border border-gray-200 bg-gray-50 px-3 py-1.5 font-semibold tracking-wide text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                            {{ employee.tool_code }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="employee.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="route('employees.show', employee.id)">
                                                <SecondaryButton>Ver</SecondaryButton>
                                            </Link>

                                            <Link
                                                v-if="can.manage"
                                                :href="route('employees.edit', employee.id)"
                                            >
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="can.manage && employee.active"
                                                :disabled="form.processing"
                                                @click="deactivate(employee)"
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
