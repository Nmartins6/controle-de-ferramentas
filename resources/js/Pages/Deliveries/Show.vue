<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    delivery: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const cancelForm = useForm({});
const confirmForm = useForm({});
const refuseForm = useForm({
    refusal_reason: '',
});

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const confirm = () => {
    confirmForm.patch(route('tool-deliveries.confirm', props.delivery.id), {
        preserveScroll: true,
    });
};

const refuse = () => {
    refuseForm.patch(route('tool-deliveries.refuse', props.delivery.id), {
        preserveScroll: true,
    });
};

const cancel = () => {
    if (!window.confirm('Cancelar esta entrega?')) {
        return;
    }

    cancelForm.patch(route('tool-deliveries.cancel', props.delivery.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Entrega #${delivery.id}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Entrega #{{ delivery.id }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Entrega física para {{ delivery.employee.name }}. A lista individual só muda se o manutentor confirmar recebimento.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-deliveries.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <PrimaryButton
                        v-if="can.confirm"
                        :disabled="confirmForm.processing"
                        @click="confirm"
                    >
                        Confirmar recebimento
                    </PrimaryButton>

                    <DangerButton
                        v-if="can.cancel"
                        :disabled="cancelForm.processing"
                        @click="cancel"
                    >
                        Cancelar
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/60 dark:bg-amber-950/30">
                    <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                        Aceite do manutentor
                    </p>
                    <p class="mt-1 text-sm text-amber-800 dark:text-amber-200">
                        Somente o manutentor dono da entrega pode confirmar ou recusar. Enquanto pendente, a ferramenta ainda não entra na lista individual.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 lg:grid-cols-[1.1fr_1.4fr]">
                        <div class="rounded-lg bg-gray-900 p-6 text-white dark:bg-gray-100 dark:text-gray-900">
                            <p class="text-sm font-medium opacity-75">Código do manutentor</p>
                            <p class="mt-2 text-5xl font-semibold tracking-wide">
                                {{ delivery.employee.tool_code }}
                            </p>
                            <p class="mt-3 text-sm opacity-80">
                                O código vem do perfil do manutentor. A entrega não cria código individual por ferramenta.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ delivery.employee.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ delivery.employee.position.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                                <div class="mt-2">
                                    <StatusBadge :value="delivery.status" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Requisição</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ delivery.tool_request ? `#${delivery.tool_request.id}` : 'Entrega manual' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Entregue por</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ delivery.delivered_by.name }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ delivery.delivered_at }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmação</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ delivery.confirmed_by?.name || '-' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ delivery.confirmed_at || 'Aguardando confirmação' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Recusa</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ delivery.refused_by?.name || '-' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ delivery.refused_at || 'Sem recusa registrada' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observações da entrega</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ delivery.notes || 'Sem observações adicionais.' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Motivo da recusa</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ delivery.refusal_reason || 'Sem motivo de recusa.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.refuse"
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="refuse"
                >
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Recusar recebimento
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            A recusa deve ser registrada pelo manutentor dono da entrega e não altera a lista individual.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-12">
                        <div class="md:col-span-10">
                            <InputLabel for="refusal_reason" value="Motivo da recusa" />
                            <textarea
                                id="refusal_reason"
                                v-model="refuseForm.refusal_reason"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            />
                            <InputError :message="refuseForm.errors.refusal_reason" class="mt-2" />
                        </div>

                        <div class="flex items-end justify-end md:col-span-2">
                            <DangerButton :disabled="refuseForm.processing">Recusar</DangerButton>
                        </div>
                    </div>
                </form>

                <EmptyState
                    v-if="delivery.items.length === 0"
                    title="Nenhum item nesta entrega"
                    description="A entrega precisa de itens para orientar a confirmação do recebimento."
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Itens entregues
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Estes itens entram na lista individual somente após confirmação do manutentor.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Tipo de ferramenta
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Observações
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-for="item in delivery.items" :key="item.id" class="align-top">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ item.tool_type.name }}
                                    </div>
                                    <div class="mt-1 text-gray-500 dark:text-gray-400">
                                        {{ categoryName(item.tool_type) }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ item.quantity }} {{ item.tool_type.unit }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ item.notes || '-' }}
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
