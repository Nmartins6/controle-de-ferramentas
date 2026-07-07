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

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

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
    if (!window.confirm('Cancelar esta ocorrência?')) {
        return;
    }

    cancelForm.patch(route('tool-incidents.cancel', props.incident.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Ocorrência #${incident.id}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Ocorrência #{{ incident.id }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Registro de problema de ferramenta para {{ incident.employee.name }}. Resolver não altera a lista individual automaticamente.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-incidents.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <PrimaryButton
                        v-if="can.markInReview"
                        :disabled="inReviewForm.processing"
                        @click="markInReview"
                    >
                        Em análise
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
                        Tratativa sem alteração automática
                    </p>
                    <p class="mt-1 text-sm text-amber-800 dark:text-amber-200">
                        A ocorrência registra e acompanha o problema. Qualquer mudança na lista individual deve seguir o fluxo operacional adequado.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 lg:grid-cols-[1.1fr_1.4fr]">
                        <div class="rounded-lg bg-gray-900 p-6 text-white dark:bg-gray-100 dark:text-gray-900">
                            <p class="text-sm font-medium opacity-75">Código do manutentor</p>
                            <p class="mt-2 text-5xl font-semibold tracking-wide">
                                {{ incident.employee.tool_code }}
                            </p>
                            <p class="mt-3 text-sm opacity-80">
                                O código vem do perfil do manutentor. A ocorrência não cria código individual por ferramenta.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ incident.employee.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ incident.employee.position.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                                <div class="mt-2">
                                    <StatusBadge :value="incident.status" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tipo</p>
                                <div class="mt-2">
                                    <StatusBadge :value="incident.type" kind="incidentType" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ferramenta</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ incident.tool_type?.name || incident.employee_tool_list_item?.tool_type?.name || '-' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Registrado por</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ incident.reported_by.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40 sm:col-span-2">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Resolvido por</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ incident.resolved_by?.name || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descrição</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ incident.description }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Resolução</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                                {{ incident.resolution_notes || 'Sem resolução registrada.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.resolve"
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="resolve"
                >
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Resolver ocorrência
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Registrar resolução encerra a ocorrência, mas não atualiza a lista individual automaticamente.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-12">
                        <div class="md:col-span-10">
                            <InputLabel for="resolution_notes" value="Observação da resolução" />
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
                    </div>
                </form>

                <EmptyState
                    v-if="!incident.employee_tool_list_item"
                    title="Ocorrência sem item individual vinculado"
                    description="Ela ainda registra o problema, mas não está vinculada diretamente a um item da lista individual."
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Item vinculado
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Referência do item da lista individual relacionado à ocorrência.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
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
                                    Condição
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr class="align-top">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ incident.employee_tool_list_item.tool_type.name }}
                                    </div>
                                    <div class="mt-1 text-gray-500 dark:text-gray-400">
                                        {{ categoryName(incident.employee_tool_list_item.tool_type) }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ incident.employee_tool_list_item.quantity }}
                                    {{ incident.employee_tool_list_item.tool_type.unit }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <StatusBadge :value="incident.employee_tool_list_item.condition" kind="condition" />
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
