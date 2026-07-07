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
    request: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const approveForm = useForm({});
const cancelForm = useForm({});
const rejectForm = useForm({
    review_notes: '',
});

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const approve = () => {
    approveForm.patch(route('tool-requests.approve', props.request.id), {
        preserveScroll: true,
    });
};

const reject = () => {
    rejectForm.patch(route('tool-requests.reject', props.request.id), {
        preserveScroll: true,
    });
};

const cancel = () => {
    if (!window.confirm('Cancelar esta requisição?')) {
        return;
    }

    cancelForm.patch(route('tool-requests.cancel', props.request.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Requisição #${request.id}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Requisição #{{ request.id }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Pedido de ferramenta para {{ request.employee.name }}. Aprovação não entrega ferramenta nem altera a lista individual.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-requests.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <PrimaryButton
                        v-if="can.approve"
                        :disabled="approveForm.processing"
                        @click="approve"
                    >
                        Aprovar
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
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 lg:grid-cols-[1.1fr_1.4fr]">
                        <div class="rounded-lg bg-gray-900 p-6 text-white dark:bg-gray-100 dark:text-gray-900">
                            <p class="text-sm font-medium opacity-75">Código do manutentor</p>
                            <p class="mt-2 text-5xl font-semibold tracking-wide">
                                {{ request.employee.tool_code }}
                            </p>
                            <p class="mt-3 text-sm opacity-80">
                                O código vem do perfil do manutentor. A requisição não cria código individual por ferramenta.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ request.employee.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ request.employee.position.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                                <div class="mt-2">
                                    <StatusBadge :value="request.status" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Motivo</p>
                                <div class="mt-2">
                                    <StatusBadge :value="request.reason" kind="reason" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Solicitado por</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ request.requested_by.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revisão</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ request.reviewed_by?.name || '-' }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ request.reviewed_at || 'Sem data de revisão' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observações do pedido</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ request.notes || 'Sem observações adicionais.' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observação da decisão</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ request.review_notes || 'Sem observação de decisão.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.reject"
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="reject"
                >
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Recusar requisição
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Informe a justificativa da recusa para manter rastreabilidade da decisão.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-12">
                        <div class="md:col-span-10">
                            <InputLabel for="review_notes" value="Motivo da recusa" />
                            <textarea
                                id="review_notes"
                                v-model="rejectForm.review_notes"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            />
                            <InputError :message="rejectForm.errors.review_notes" class="mt-2" />
                        </div>

                        <div class="flex items-end justify-end md:col-span-2">
                            <DangerButton :disabled="rejectForm.processing">Recusar</DangerButton>
                        </div>
                    </div>
                </form>

                <EmptyState
                    v-if="request.items.length === 0"
                    title="Nenhum item nesta requisição"
                    description="A requisição precisa de itens para orientar uma entrega futura."
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Itens solicitados
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Quantidades solicitadas para orientar aprovação e futura entrega.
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
                            <tr v-for="item in request.items" :key="item.id" class="align-top">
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
