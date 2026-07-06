<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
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
    if (!window.confirm('Cancelar esta requisicao?')) {
        return;
    }

    cancelForm.patch(route('tool-requests.cancel', props.request.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Requisicao" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Requisicao
                </h2>

                <div class="flex gap-2">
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

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.employee.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Codigo das ferramentas</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ request.employee.tool_code }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.employee.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.status }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Motivo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.reason }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Solicitado por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.requested_by.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revisado por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ request.reviewed_by?.name || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Data da revisao</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ request.reviewed_at || '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observacoes</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ request.notes || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observacao da decisao</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ request.review_notes || '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.reject"
                    class="grid gap-4 bg-white p-6 shadow sm:rounded-lg md:grid-cols-12 dark:bg-gray-800"
                    @submit.prevent="reject"
                >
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
                            <tr v-if="request.items.length === 0">
                                <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum item cadastrado.
                                </td>
                            </tr>

                            <tr v-for="item in request.items" :key="item.id">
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
