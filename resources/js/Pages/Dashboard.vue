<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    dashboard: {
        type: Object,
        required: true,
    },
});

const indicatorLabels = {
    active_maintainers: 'Manutentores ativos',
    maintainers_without_active_tool_list: 'Sem lista ativa',
    tool_lists_pending_initial_setup: 'Configuracao inicial',
    tool_lists_outdated: 'Listas desatualizadas',
    tool_lists_under_review: 'Listas em revisao',
    pending_tool_requests: 'Requisicoes pendentes',
    deliveries_pending_confirmation: 'Entregas aguardando',
    refused_deliveries: 'Entregas recusadas',
    open_tool_incidents: 'Ocorrencias abertas',
    tool_incidents_in_review: 'Ocorrencias em analise',
    overdue_tool_lists: 'Revisao vencida',
    tool_lists_due_soon: 'Revisao proximos 7 dias',
};

const ownLabels = {
    tool_list_status: 'Status da minha lista',
    pending_tool_requests: 'Minhas requisicoes pendentes',
    deliveries_pending_confirmation: 'Minhas entregas aguardando',
    open_tool_incidents: 'Minhas ocorrencias abertas',
};

const managerCards = computed(() =>
    Object.entries(props.dashboard.indicators ?? {}).map(([key, value]) => ({
        key,
        label: indicatorLabels[key] ?? key,
        value,
    })),
);

const maintainerCards = computed(() => [
    {
        key: 'tool_list_status',
        label: ownLabels.tool_list_status,
        value: props.dashboard.own?.tool_list_status ?? '-',
    },
    {
        key: 'pending_tool_requests',
        label: ownLabels.pending_tool_requests,
        value: props.dashboard.own?.pending_tool_requests ?? 0,
    },
    {
        key: 'deliveries_pending_confirmation',
        label: ownLabels.deliveries_pending_confirmation,
        value: props.dashboard.own?.deliveries_pending_confirmation ?? 0,
    },
    {
        key: 'open_tool_incidents',
        label: ownLabels.open_tool_incidents,
        value: props.dashboard.own?.open_tool_incidents ?? 0,
    },
]);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div
                    v-if="dashboard.mode === 'maintainer' && dashboard.employee"
                    class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Manutentor
                            </p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ dashboard.employee.name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Codigo das ferramentas
                            </p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                {{ dashboard.employee.tool_code }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Cargo
                            </p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ dashboard.employee.position.name }}
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    v-if="dashboard.mode === 'manager'"
                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div
                        v-for="card in managerCards"
                        :key="card.key"
                        class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800"
                    >
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ card.label }}
                        </p>
                        <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ card.value }}
                        </p>
                    </div>
                </div>

                <div
                    v-else
                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div
                        v-for="card in maintainerCards"
                        :key="card.key"
                        class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800"
                    >
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ card.label }}
                        </p>
                        <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ card.value }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
