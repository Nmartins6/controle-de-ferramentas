<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    incident: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const inReviewForm = useForm({});
const cancelForm = useForm({});
const resolveForm = useForm({
    resolution_notes: '',
});

const markInReview = () => {
    inReviewForm.patch(route('tool-incidents.mark-in-review', props.incident.id), {
        preserveScroll: true,
    });
};

const resolve = () => {
    resolveForm.patch(route('tool-incidents.resolve', props.incident.id), {
        preserveScroll: true,
    });
};

const cancel = () => {
    if (!window.confirm('Cancelar esta ocorrencia?')) {
        return;
    }

    cancelForm.patch(route('tool-incidents.cancel', props.incident.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Ocorrencia" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Ocorrencia
                </h2>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-incidents.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <PrimaryButton
                        v-if="can.markInReview"
                        :disabled="inReviewForm.processing"
                        @click="markInReview"
                    >
                        Em analise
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
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ incident.employee.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Codigo das ferramentas</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ incident.employee.tool_code }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ incident.employee.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ incident.status }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tipo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ incident.type }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ferramenta</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ incident.tool_type?.name || incident.employee_tool_list_item?.tool_type?.name || '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Registrado por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ incident.reported_by.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Resolvido por</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ incident.resolved_by?.name || '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descricao</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ incident.description }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Resolucao</p>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                                {{ incident.resolution_notes || '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.resolve"
                    class="grid gap-4 bg-white p-6 shadow sm:rounded-lg md:grid-cols-12 dark:bg-gray-800"
                    @submit.prevent="resolve"
                >
                    <div class="md:col-span-10">
                        <InputLabel for="resolution_notes" value="Observacao da resolucao" />
                        <textarea
                            id="resolution_notes"
                            v-model="resolveForm.resolution_notes"
                            rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="resolveForm.errors.resolution_notes" class="mt-2" />
                    </div>

                    <div class="flex items-end justify-end md:col-span-2">
                        <PrimaryButton :disabled="resolveForm.processing">Resolver</PrimaryButton>
                    </div>
                </form>

                <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Item da lista individual
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Condicao
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="!incident.employee_tool_list_item">
                                <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Ocorrencia sem item individual vinculado.
                                </td>
                            </tr>

                            <tr v-else>
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ incident.employee_tool_list_item.tool_type.name }}
                                    </div>
                                    <div class="mt-1 text-gray-500 dark:text-gray-400">
                                        {{ incident.employee_tool_list_item.tool_type.category.name }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ incident.employee_tool_list_item.quantity }}
                                    {{ incident.employee_tool_list_item.tool_type.unit }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ incident.employee_tool_list_item.condition }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
