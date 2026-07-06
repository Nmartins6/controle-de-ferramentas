<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    dashboard: {
        type: Object,
        required: true,
    },
});

const indicatorMeta = {
    active_maintainers: {
        label: 'Manutentores ativos',
        description: 'Perfis ativos disponíveis para operação.',
        tone: 'info',
    },
    maintainers_without_active_tool_list: {
        label: 'Sem lista ativa',
        description: 'Manutentores ativos que ainda precisam de lista.',
        tone: 'warning',
    },
    tool_lists_pending_initial_setup: {
        label: 'Configuração inicial',
        description: 'Listas criadas e ainda não validadas.',
        tone: 'warning',
    },
    tool_lists_outdated: {
        label: 'Listas desatualizadas',
        description: 'Listas marcadas para revisão pelo gestor.',
        tone: 'danger',
    },
    tool_lists_under_review: {
        label: 'Listas em revisão',
        description: 'Listas em conferência operacional.',
        tone: 'warning',
    },
    pending_tool_requests: {
        label: 'Requisições pendentes',
        description: 'Solicitações aguardando decisão.',
        tone: 'warning',
    },
    deliveries_pending_confirmation: {
        label: 'Entregas aguardando',
        description: 'Entregas esperando confirmação do manutentor.',
        tone: 'warning',
    },
    refused_deliveries: {
        label: 'Entregas recusadas',
        description: 'Entregas recusadas e pendentes de análise.',
        tone: 'danger',
    },
    open_tool_incidents: {
        label: 'Ocorrências abertas',
        description: 'Ocorrências ainda sem tratativa.',
        tone: 'danger',
    },
    tool_incidents_in_review: {
        label: 'Ocorrências em análise',
        description: 'Ocorrências em avaliação pelo gestor.',
        tone: 'warning',
    },
    overdue_tool_lists: {
        label: 'Revisão vencida',
        description: 'Listas com prazo de revisão ultrapassado.',
        tone: 'danger',
    },
    tool_lists_due_soon: {
        label: 'Revisão nos próximos 7 dias',
        description: 'Listas próximas do prazo de revisão.',
        tone: 'warning',
    },
};

const ownLabels = {
    tool_list_status: 'Status da minha lista',
    pending_tool_requests: 'Minhas requisições pendentes',
    deliveries_pending_confirmation: 'Minhas entregas aguardando',
    open_tool_incidents: 'Minhas ocorrências abertas',
};

const indicatorGroups = [
    {
        title: 'Manutentores e listas',
        description: 'Situação da base de manutentores e listas individuais.',
        items: [
            'active_maintainers',
            'maintainers_without_active_tool_list',
            'tool_lists_pending_initial_setup',
            'tool_lists_outdated',
            'tool_lists_under_review',
        ],
    },
    {
        title: 'Fluxo operacional',
        description: 'Pendências de solicitações, entregas e ocorrências.',
        items: [
            'pending_tool_requests',
            'deliveries_pending_confirmation',
            'refused_deliveries',
            'open_tool_incidents',
            'tool_incidents_in_review',
        ],
    },
    {
        title: 'Prazos de revisão',
        description: 'Listas vencidas ou próximas de vencer.',
        items: ['overdue_tool_lists', 'tool_lists_due_soon'],
    },
];

const toneClasses = {
    info: 'border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-900/60 dark:bg-sky-950/30 dark:text-sky-100',
    warning: 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-100',
    danger: 'border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-900/60 dark:bg-rose-950/30 dark:text-rose-100',
    neutral: 'border-gray-200 bg-white text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100',
};

const managerCards = computed(() => {
    const indicators = props.dashboard.indicators ?? {};

    return Object.entries(indicators).map(([key, value]) => ({
        key,
        label: indicatorMeta[key]?.label ?? key,
        description: indicatorMeta[key]?.description ?? '',
        tone: indicatorMeta[key]?.tone ?? 'neutral',
        value: Number(value ?? 0),
    }));
});

const managerGroups = computed(() =>
    indicatorGroups.map((group) => ({
        ...group,
        cards: group.items
            .map((key) => managerCards.value.find((card) => card.key === key))
            .filter(Boolean),
    })),
);

const maintainerCards = computed(() => [
    {
        key: 'tool_list_status',
        label: ownLabels.tool_list_status,
        value: props.dashboard.own?.tool_list_status ?? '-',
        type: 'status',
        description: 'Situação atual da sua lista individual.',
    },
    {
        key: 'pending_tool_requests',
        label: ownLabels.pending_tool_requests,
        value: props.dashboard.own?.pending_tool_requests ?? 0,
        description: 'Solicitações suas ainda pendentes.',
    },
    {
        key: 'deliveries_pending_confirmation',
        label: ownLabels.deliveries_pending_confirmation,
        value: props.dashboard.own?.deliveries_pending_confirmation ?? 0,
        description: 'Entregas aguardando sua confirmação.',
    },
    {
        key: 'open_tool_incidents',
        label: ownLabels.open_tool_incidents,
        value: props.dashboard.own?.open_tool_incidents ?? 0,
        description: 'Ocorrências suas ainda abertas.',
    },
]);

const generatedAt = computed(() =>
    props.dashboard.generated_at
        ? props.dashboard.generated_at.replace(' ', ' às ')
        : null,
);

const cardClass = (card) => {
    if (card.value === 0 && card.tone !== 'info') {
        return toneClasses.neutral;
    }

    return toneClasses[card.tone] ?? toneClasses.neutral;
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Visão operacional
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Dashboard
                    </h2>
                </div>

                <p
                    v-if="generatedAt"
                    class="text-sm text-gray-500 dark:text-gray-400"
                >
                    Atualizado em {{ generatedAt }}
                </p>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                <div
                    v-if="dashboard.mode === 'maintainer' && dashboard.employee"
                    class="space-y-6"
                >
                    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                    Meu controle
                                </p>
                                <h3 class="mt-1 text-xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ dashboard.employee.name }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ dashboard.employee.position.name }}
                                </p>
                            </div>

                            <div class="rounded-md border border-gray-200 px-4 py-3 dark:border-gray-700">
                                <p class="text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                    Código das ferramentas
                                </p>
                                <p class="mt-1 text-2xl font-semibold tracking-wide text-gray-900 dark:text-gray-100">
                                    {{ dashboard.employee.tool_code }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <section>
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Minhas pendências
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Dados calculados no backend apenas para o manutentor autenticado.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <article
                                v-for="card in maintainerCards"
                                :key="card.key"
                                class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                            >
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                    {{ card.label }}
                                </p>

                                <div class="mt-3">
                                    <StatusBadge
                                        v-if="card.type === 'status' && card.value !== '-'"
                                        :value="card.value"
                                    />
                                    <span
                                        v-else-if="card.type === 'status'"
                                        class="text-sm font-semibold text-gray-500 dark:text-gray-400"
                                    >
                                        Sem lista ativa
                                    </span>
                                    <p
                                        v-else
                                        class="text-3xl font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ card.value }}
                                    </p>
                                </div>

                                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                                    {{ card.description }}
                                </p>
                            </article>
                        </div>
                    </section>
                </div>

                <div
                    v-else-if="dashboard.mode === 'maintainer'"
                >
                    <EmptyState
                        title="Perfil de manutentor não encontrado"
                        description="Seu usuário não possui um perfil de manutentor vinculado. Procure o gestor para concluir o cadastro."
                    />
                </div>

                <div v-else class="space-y-8">
                    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="max-w-3xl">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Admin, gestor e PCM
                            </p>
                            <h3 class="mt-1 text-xl font-semibold text-gray-900 dark:text-gray-100">
                                Indicadores gerais do controle de ferramentas
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Os números abaixo usam os mesmos dados enviados pelo backend e não alteram registros.
                            </p>
                        </div>
                    </section>

                    <section
                        v-for="group in managerGroups"
                        :key="group.title"
                        class="space-y-4"
                    >
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ group.title }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ group.description }}
                            </p>
                        </div>

                        <div
                            v-if="group.cards.length"
                            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
                        >
                            <article
                                v-for="card in group.cards"
                                :key="card.key"
                                class="rounded-lg border p-5 shadow-sm"
                                :class="cardClass(card)"
                            >
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium opacity-75">
                                            {{ card.label }}
                                        </p>
                                        <p class="mt-2 text-3xl font-semibold">
                                            {{ card.value }}
                                        </p>
                                    </div>
                                </div>

                                <p class="mt-4 text-sm opacity-75">
                                    {{ card.description }}
                                </p>
                            </article>
                        </div>

                        <EmptyState
                            v-else
                            title="Nenhum indicador disponível"
                            description="O backend não retornou dados para este grupo."
                        />
                    </section>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
