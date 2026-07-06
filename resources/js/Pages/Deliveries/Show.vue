<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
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
    <Head title="Entrega" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Entrega
                </h2>

                <div class="flex gap-2">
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

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.employee.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Codigo das ferramentas</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ delivery.employee.tool_code }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.employee.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.status }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Entregue por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.delivered_by.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Data da entrega</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.delivered_at }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Requisicao</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ delivery.tool_request ? `#${delivery.tool_request.id}` : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmado por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ delivery.confirmed_by?.name || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmado em</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.confirmed_at || '-' }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Recusado por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ delivery.refused_by?.name || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Recusado em</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ delivery.refused_at || '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observacoes</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ delivery.notes || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Motivo da recusa</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ delivery.refusal_reason || '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.refuse"
                    class="grid gap-4 bg-white p-6 shadow sm:rounded-lg md:grid-cols-12 dark:bg-gray-800"
                    @submit.prevent="refuse"
                >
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
                </form>

                <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Ferramenta
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Observacoes
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="delivery.items.length === 0">
                                <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum item cadastrado.
                                </td>
                            </tr>

                            <tr v-for="item in delivery.items" :key="item.id">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ item.tool_type.name }}
                                    </div>
                                    <div class="mt-1 text-gray-500 dark:text-gray-400">
                                        {{ item.tool_type.category.name }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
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
    </AuthenticatedLayout>
</template>
