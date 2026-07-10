<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';

const props = defineProps({
    list: {
        type: Object,
        required: true,
    },
    toolTypes: {
        type: Array,
        required: true,
    },
    conditions: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const toolTypeLabel = (toolType) => `${categoryName(toolType)} - ${toolType.name}`;

const conditionLabels = {
    good: 'Boa',
    worn: 'Desgastada',
    damaged: 'Avariada',
    missing: 'Ausente',
};

const addForm = useForm({
    tool_type_id: '',
    quantity: 1,
    condition: 'good',
    notes: '',
});

const itemForms = reactive({});

const createItemForm = (item) => useForm({
    tool_type_id: item.tool_type?.id ?? '',
    quantity: item.quantity,
    condition: item.condition,
    notes: item.notes ?? '',
});

const syncItemForms = (items) => {
    const currentItemIds = new Set(items.map((item) => String(item.id)));

    Object.keys(itemForms).forEach((itemId) => {
        if (!currentItemIds.has(itemId)) {
            delete itemForms[itemId];
        }
    });

    items.forEach((item) => {
        if (!itemForms[item.id]) {
            itemForms[item.id] = createItemForm(item);
        }
    });
};

watch(
    () => props.list.items,
    (items) => syncItemForms(items),
    {
        immediate: true,
        deep: true,
    },
);

const updatedForm = useForm({});
const outdatedForm = useForm({
    review_due_at: props.list.review_due_at ?? '',
});
const removeForm = useForm({});

const addItem = () => {
    addForm.post(route('employee-tool-lists.items.store', props.list.id), {
        preserveScroll: true,
        onSuccess: () => {
            addForm.reset();
            addForm.quantity = 1;
            addForm.condition = 'good';
        },
    });
};

const updateItem = (item) => {
    if (!itemForms[item.id]) {
        return;
    }

    itemForms[item.id].patch(
        route('employee-tool-lists.items.update', [props.list.id, item.id]),
        {
            preserveScroll: true,
        },
    );
};

const removeItem = (item) => {
    if (!window.confirm('Remover este item da lista individual?')) {
        return;
    }

    removeForm.delete(route('employee-tool-lists.items.destroy', [props.list.id, item.id]), {
        preserveScroll: true,
    });
};

const markUpdated = () => {
    updatedForm.patch(route('employee-tool-lists.mark-updated', props.list.id), {
        preserveScroll: true,
    });
};

const markOutdated = () => {
    outdatedForm.patch(route('employee-tool-lists.mark-outdated', props.list.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Lista de ${list.employee.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Lista individual de {{ list.employee.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Ferramentas sob responsabilidade do manutentor. O código exibido vem do EmployeeProfile.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('employee-tool-lists.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <a
                        v-if="can.generatePdf"
                        :href="route('employee-tool-lists.pdf', list.id)"
                    >
                        <SecondaryButton>Gerar PDF da lista</SecondaryButton>
                    </a>

                    <Link v-if="can.manage" :href="route('employee-tool-lists.edit', list.id)">
                        <SecondaryButton>Editar status</SecondaryButton>
                    </Link>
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
                                {{ list.employee.tool_code }}
                            </p>
                            <p class="mt-3 text-sm opacity-80">
                                Este código identifica fisicamente as ferramentas do manutentor; os itens da lista não possuem código individual.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ list.employee.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ list.employee.position.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status da lista</p>
                                <div class="mt-2">
                                    <StatusBadge :value="list.status" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Itens na lista</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ list.items.length }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Última revisão</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ list.last_reviewed_at || '-' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Próxima revisão</p>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ list.review_due_at || '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observações da lista</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">
                            {{ list.notes || 'Sem observações adicionais.' }}
                        </p>
                    </div>
                </div>

                <div
                    v-if="can.manage"
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Revisão da lista
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Marque a lista como atualizada após conferência ou sinalize desatualização com um prazo de revisão.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-12">
                        <div class="flex items-end md:col-span-3">
                            <PrimaryButton :disabled="updatedForm.processing" @click="markUpdated">
                                Marcar atualizada
                            </PrimaryButton>
                        </div>

                        <div class="md:col-span-4">
                            <InputLabel for="review_due_at" value="Prazo de revisão" />
                            <input
                                id="review_due_at"
                                v-model="outdatedForm.review_due_at"
                                type="date"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            />
                            <InputError :message="outdatedForm.errors.review_due_at" class="mt-2" />
                        </div>

                        <div class="flex items-end md:col-span-3">
                            <SecondaryButton :disabled="outdatedForm.processing" @click="markOutdated">
                                Marcar desatualizada
                            </SecondaryButton>
                        </div>
                    </div>
                </div>

                <form
                    v-if="can.manage"
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="addItem"
                >
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Adicionar item à lista individual
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            O item representa um tipo de ferramenta sob responsabilidade do manutentor, identificado fisicamente pelo código dele.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-12">
                        <div class="md:col-span-4">
                            <InputLabel for="tool_type_id" value="Tipo de ferramenta" />
                            <select
                                id="tool_type_id"
                                v-model="addForm.tool_type_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Selecione</option>
                                <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                    {{ toolTypeLabel(toolType) }}
                                </option>
                            </select>
                            <InputError :message="addForm.errors.tool_type_id" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="quantity" value="Quantidade" />
                            <TextInput id="quantity" v-model="addForm.quantity" type="number" step="0.01" min="0.01" class="mt-1 block w-full" />
                            <InputError :message="addForm.errors.quantity" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel for="condition" value="Condição" />
                            <select
                                id="condition"
                                v-model="addForm.condition"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option v-for="condition in conditions" :key="condition" :value="condition">
                                    {{ conditionLabels[condition] ?? condition }}
                                </option>
                            </select>
                            <InputError :message="addForm.errors.condition" class="mt-2" />
                        </div>

                        <div class="md:col-span-3">
                            <InputLabel for="notes" value="Observações" />
                            <TextInput id="notes" v-model="addForm.notes" type="text" class="mt-1 block w-full" />
                            <InputError :message="addForm.errors.notes" class="mt-2" />
                        </div>

                        <div class="flex items-end justify-end md:col-span-1">
                            <PrimaryButton :disabled="addForm.processing">Adicionar</PrimaryButton>
                        </div>
                    </div>
                </form>

                <EmptyState
                    v-if="list.items.length === 0"
                    title="Nenhum item na lista individual"
                    description="Adicione ferramentas manualmente ou aplique a lista padrão principal do cargo."
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Itens sob responsabilidade
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Quantidades, condições e observações da lista individual de {{ list.employee.name }}.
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
                                        Condição
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Observações
                                    </th>
                                    <th v-if="can.manage" class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="item in list.items" :key="item.id" class="align-top">
                                    <td class="px-6 py-4 text-sm">
                                        <div v-if="can.manage && itemForms[item.id]">
                                            <select
                                                v-model="itemForms[item.id].tool_type_id"
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                            >
                                                <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                                    {{ toolTypeLabel(toolType) }}
                                                </option>
                                            </select>
                                            <InputError :message="itemForms[item.id].errors.tool_type_id" class="mt-2" />
                                        </div>
                                        <div v-else>
                                            <div class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ item.tool_type.name }}
                                            </div>
                                            <div class="mt-1 text-gray-500 dark:text-gray-400">
                                                {{ categoryName(item.tool_type) }}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <div v-if="can.manage && itemForms[item.id]">
                                            <TextInput v-model="itemForms[item.id].quantity" type="number" step="0.01" min="0.01" class="block w-28" />
                                            <InputError :message="itemForms[item.id].errors.quantity" class="mt-2" />
                                        </div>
                                        <span v-else class="font-medium text-gray-700 dark:text-gray-300">
                                            {{ item.quantity }} {{ item.tool_type.unit }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <div v-if="can.manage && itemForms[item.id]">
                                            <select
                                                v-model="itemForms[item.id].condition"
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                            >
                                                <option v-for="condition in conditions" :key="condition" :value="condition">
                                                    {{ conditionLabels[condition] ?? condition }}
                                                </option>
                                            </select>
                                            <InputError :message="itemForms[item.id].errors.condition" class="mt-2" />
                                        </div>
                                        <StatusBadge v-else :value="item.condition" kind="condition" />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <div v-if="can.manage && itemForms[item.id]">
                                            <TextInput v-model="itemForms[item.id].notes" type="text" class="block w-full" />
                                            <InputError :message="itemForms[item.id].errors.notes" class="mt-2" />
                                        </div>
                                        <span v-else class="text-gray-700 dark:text-gray-300">
                                            {{ item.notes || '-' }}
                                        </span>
                                    </td>

                                    <td v-if="can.manage && itemForms[item.id]" class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <SecondaryButton
                                                :disabled="!itemForms[item.id] || itemForms[item.id].processing"
                                                @click="updateItem(item)"
                                            >
                                                Salvar
                                            </SecondaryButton>
                                            <DangerButton
                                                :disabled="removeForm.processing"
                                                @click="removeItem(item)"
                                            >
                                                Remover
                                            </DangerButton>
                                        </div>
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
