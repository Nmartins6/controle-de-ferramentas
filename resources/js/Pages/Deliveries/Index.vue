<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    deliveries: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const pendingConfirmationCount = computed(() =>
    props.deliveries.filter((delivery) => delivery.status === 'pending_confirmation').length,
);

const confirmedCount = computed(() =>
    props.deliveries.filter((delivery) => delivery.status === 'confirmed').length,
);

const refusedCount = computed(() =>
    props.deliveries.filter((delivery) => delivery.status === 'refused').length,
);
</script>

<template>
    <Head title="Entregas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Entregas de ferramentas
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Entregas registradas aguardam confirmação do manutentor dono antes de atualizar a lista individual.
                    </p>
                </div>

                <Link v-if="can.create" :href="route('tool-deliveries.create')">
                    <PrimaryButton>Nova entrega</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Aguardando confirmação</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ pendingConfirmationCount }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmadas</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ confirmedCount }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Recusadas</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ refusedCount }}
                        </p>
                    </div>
                </div>

                <EmptyState
                    v-if="deliveries.length === 0"
                    title="Nenhuma entrega registrada"
                    description="Registre uma entrega manual ou vinculada a uma requisição aprovada. A lista individual só muda após confirmação do manutentor."
                    :action-label="can.create ? 'Criar entrega' : ''"
                    :action-href="can.create ? route('tool-deliveries.create') : ''"
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Entregas registradas
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Somente o manutentor dono pode confirmar ou recusar o recebimento.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Manutentor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Código do manutentor
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Itens
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Entregue por
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="delivery in deliveries" :key="delivery.id" class="align-top">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ delivery.employee.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ delivery.employee.position.name }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-md bg-gray-900 px-2.5 py-1 font-semibold tracking-wide text-white dark:bg-gray-100 dark:text-gray-900">
                                            {{ delivery.employee.tool_code }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ delivery.items_count }} item{{ Number(delivery.items_count) === 1 ? '' : 's' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ delivery.delivered_by.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="delivery.status" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <Link :href="route('tool-deliveries.show', delivery.id)">
                                            <SecondaryButton>Ver entrega</SecondaryButton>
                                        </Link>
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
