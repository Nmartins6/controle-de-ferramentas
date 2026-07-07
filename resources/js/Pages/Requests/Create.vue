<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employees: {
        type: Array,
        required: true,
    },
    toolTypes: {
        type: Array,
        required: true,
    },
    reasons: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    employee_profile_id: props.employees[0]?.id ?? '',
    reason: props.reasons[0] ?? 'new_tool',
    notes: '',
    items: [
        {
            tool_type_id: '',
            quantity: 1,
            notes: '',
        },
    ],
});

const reasonLabels = {
    new_tool: 'Nova ferramenta',
    replacement: 'Reposição',
    damaged_tool: 'Ferramenta avariada',
    lost_tool: 'Ferramenta perdida',
    list_update: 'Atualização de lista',
    other: 'Outro',
};

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const toolTypeLabel = (toolType) => `${categoryName(toolType)} - ${toolType.name}`;

const addItem = () => {
    form.items.push({
        tool_type_id: '',
        quantity: 1,
        notes: '',
    });
};

const removeItem = (index) => {
    form.items.splice(index, 1);
};

const submit = () => {
    form.post(route('tool-requests.store'));
};
</script>

<template>
    <Head title="Nova requisição" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Nova requisição de ferramenta
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Registre o pedido do manutentor. A aprovação futura não entrega ferramenta automaticamente.
                    </p>
                </div>

                <Link :href="route('tool-requests.index')">
                    <SecondaryButton>Voltar</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/60 dark:bg-amber-950/30">
                    <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                        Fluxo da requisição
                    </p>
                    <p class="mt-1 text-sm text-amber-800 dark:text-amber-200">
                        A requisição é um pedido. Depois de aprovada, ainda será necessário registrar uma entrega e o manutentor confirmar o recebimento para a lista individual mudar.
                    </p>
                </div>

                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Dados do pedido
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Selecione o manutentor e informe por que a ferramenta está sendo solicitada.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <InputLabel for="employee_profile_id" value="Manutentor" />
                            <select
                                id="employee_profile_id"
                                v-model="form.employee_profile_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Selecione</option>
                                <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                                    {{ employee.name }} - {{ employee.tool_code }} - {{ employee.position }}
                                </option>
                            </select>
                            <InputError :message="form.errors.employee_profile_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="reason" value="Motivo" />
                            <select
                                id="reason"
                                v-model="form.reason"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option v-for="reason in reasons" :key="reason" :value="reason">
                                    {{ reasonLabels[reason] ?? reason }}
                                </option>
                            </select>
                            <InputError :message="form.errors.reason" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="notes" value="Observações" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="space-y-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                    Itens solicitados
                                </h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Informe tipos de ferramenta e quantidades. Não há código individual por ferramenta.
                                </p>
                            </div>

                            <SecondaryButton type="button" @click="addItem">
                                Adicionar item
                            </SecondaryButton>
                        </div>

                        <InputError :message="form.errors.items" />

                        <div
                            v-for="(item, index) in form.items"
                            :key="index"
                            class="grid gap-4 rounded-lg border border-gray-200 p-4 md:grid-cols-12 dark:border-gray-700"
                        >
                            <div class="md:col-span-5">
                                <InputLabel :for="`tool_type_id_${index}`" value="Tipo de ferramenta" />
                                <select
                                    :id="`tool_type_id_${index}`"
                                    v-model="item.tool_type_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                >
                                    <option value="">Selecione</option>
                                    <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                        {{ toolTypeLabel(toolType) }}
                                    </option>
                                </select>
                                <InputError :message="form.errors[`items.${index}.tool_type_id`]" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <InputLabel :for="`quantity_${index}`" value="Quantidade" />
                                <TextInput
                                    :id="`quantity_${index}`"
                                    v-model="item.quantity"
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors[`items.${index}.quantity`]" class="mt-2" />
                            </div>

                            <div class="md:col-span-4">
                                <InputLabel :for="`item_notes_${index}`" value="Observações" />
                                <TextInput
                                    :id="`item_notes_${index}`"
                                    v-model="item.notes"
                                    type="text"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors[`items.${index}.notes`]" class="mt-2" />
                            </div>

                            <div class="flex items-end justify-end md:col-span-1">
                                <DangerButton
                                    type="button"
                                    :disabled="form.items.length === 1"
                                    @click="removeItem(index)"
                                >
                                    Remover
                                </DangerButton>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3">
                        <Link :href="route('tool-requests.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar requisição</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
