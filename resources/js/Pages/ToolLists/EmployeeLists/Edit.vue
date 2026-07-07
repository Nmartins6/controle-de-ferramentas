<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    list: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    status: props.list.status,
    review_due_at: props.list.review_due_at ?? '',
    notes: props.list.notes ?? '',
});

const statusLabels = {
    pending_initial_setup: 'Configuração inicial',
    updated: 'Atualizada',
    outdated: 'Desatualizada',
    under_review: 'Em revisão',
};

const submit = () => {
    form.patch(route('employee-tool-lists.update', props.list.id));
};
</script>

<template>
    <Head title="Editar lista individual" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Editar status da lista individual
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Atualize o estado de revisão da lista sem alterar o código do manutentor.
                </p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ list.employee.name }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ list.employee.position.name }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-md bg-gray-900 px-3 py-1.5 text-sm font-semibold tracking-wide text-white dark:bg-gray-100 dark:text-gray-900">
                                Código {{ list.employee.tool_code }}
                            </span>
                            <StatusBadge :value="list.status" />
                        </div>
                    </div>
                </div>

                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Revisão da lista
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            O status indica se a lista já está válida, pendente de configuração, desatualizada ou em revisão.
                        </p>
                    </div>

                    <div>
                        <InputLabel for="status" value="Status" />
                        <select
                            id="status"
                            v-model="form.status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option v-for="status in statuses" :key="status" :value="status">
                                {{ statusLabels[status] ?? status }}
                            </option>
                        </select>
                        <InputError :message="form.errors.status" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="review_due_at" value="Próxima revisão" />
                        <input
                            id="review_due_at"
                            v-model="form.review_due_at"
                            type="date"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.review_due_at" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="notes" value="Observações" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Link :href="route('employee-tool-lists.show', list.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar status</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
