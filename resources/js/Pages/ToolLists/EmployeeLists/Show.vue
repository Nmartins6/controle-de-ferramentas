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

const addForm = useForm({
    tool_type_id: '',
    quantity: 1,
    condition: 'good',
    notes: '',
});

const itemForms = props.list.items.reduce((forms, item) => {
    forms[item.id] = useForm({
        tool_type_id: item.tool_type.id,
        quantity: item.quantity,
        condition: item.condition,
        notes: item.notes ?? '',
    });

    return forms;
}, {});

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
    <Head title="Lista individual" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Lista individual
                </h2>

                <div class="flex gap-2">
                    <Link :href="route('employee-tool-lists.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <a
                        v-if="can.generatePdf"
                        :href="route('employee-tool-lists.pdf', list.id)"
                    >
                        <SecondaryButton>Gerar PDF</SecondaryButton>
                    </a>

                    <Link v-if="can.manage" :href="route('employee-tool-lists.edit', list.id)">
                        <SecondaryButton>Editar status</SecondaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.employee.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Codigo das ferramentas</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ list.employee.tool_code }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.employee.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.status }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ultima revisao</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.last_reviewed_at || '-' }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Proxima revisao</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.review_due_at || '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observacoes</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ list.notes || '-' }}
                        </p>
                    </div>
                </div>

                <div v-if="can.manage" class="grid gap-4 bg-white p-6 shadow sm:rounded-lg md:grid-cols-12 dark:bg-gray-800">
                    <div class="flex items-end md:col-span-3">
                        <PrimaryButton :disabled="updatedForm.processing" @click="markUpdated">
                            Marcar atualizada
                        </PrimaryButton>
                    </div>

                    <div class="md:col-span-4">
                        <InputLabel for="review_due_at" value="Prazo de revisao" />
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

                <form
                    v-if="can.manage"
                    class="grid gap-4 bg-white p-6 shadow sm:rounded-lg md:grid-cols-12 dark:bg-gray-800"
                    @submit.prevent="addItem"
                >
                    <div class="md:col-span-4">
                        <InputLabel for="tool_type_id" value="Tipo de ferramenta" />
                        <select
                            id="tool_type_id"
                            v-model="addForm.tool_type_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione</option>
                            <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                {{ toolType.category }} - {{ toolType.name }}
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
                        <InputLabel for="condition" value="Condicao" />
                        <select
                            id="condition"
                            v-model="addForm.condition"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option v-for="condition in conditions" :key="condition" :value="condition">
                                {{ condition }}
                            </option>
                        </select>
                        <InputError :message="addForm.errors.condition" class="mt-2" />
                    </div>

                    <div class="md:col-span-3">
                        <InputLabel for="notes" value="Observacoes" />
                        <TextInput id="notes" v-model="addForm.notes" type="text" class="mt-1 block w-full" />
                        <InputError :message="addForm.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex items-end justify-end md:col-span-1">
                        <PrimaryButton :disabled="addForm.processing">Adicionar</PrimaryButton>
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
                                    Condicao
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Observacoes
                                </th>
                                <th v-if="can.manage" class="px-6 py-3" />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="list.items.length === 0">
                                <td :colspan="can.manage ? 5 : 4" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum item cadastrado.
                                </td>
                            </tr>

                            <tr v-for="item in list.items" :key="item.id">
                                <td class="px-6 py-4 text-sm">
                                    <div v-if="can.manage">
                                        <select
                                            v-model="itemForms[item.id].tool_type_id"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                        >
                                            <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                                {{ toolType.category }} - {{ toolType.name }}
                                            </option>
                                        </select>
                                        <InputError :message="itemForms[item.id].errors.tool_type_id" class="mt-2" />
                                    </div>
                                    <div v-else>
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ item.tool_type.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ item.tool_type.category.name }}
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <div v-if="can.manage">
                                        <TextInput v-model="itemForms[item.id].quantity" type="number" step="0.01" min="0.01" class="block w-28" />
                                        <InputError :message="itemForms[item.id].errors.quantity" class="mt-2" />
                                    </div>
                                    <span v-else class="text-gray-700 dark:text-gray-300">
                                        {{ item.quantity }} {{ item.tool_type.unit }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <div v-if="can.manage">
                                        <select
                                            v-model="itemForms[item.id].condition"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                        >
                                            <option v-for="condition in conditions" :key="condition" :value="condition">
                                                {{ condition }}
                                            </option>
                                        </select>
                                        <InputError :message="itemForms[item.id].errors.condition" class="mt-2" />
                                    </div>
                                    <span v-else class="text-gray-700 dark:text-gray-300">
                                        {{ item.condition }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <div v-if="can.manage">
                                        <TextInput v-model="itemForms[item.id].notes" type="text" class="block w-full" />
                                        <InputError :message="itemForms[item.id].errors.notes" class="mt-2" />
                                    </div>
                                    <span v-else class="text-gray-700 dark:text-gray-300">
                                        {{ item.notes || '-' }}
                                    </span>
                                </td>

                                <td v-if="can.manage" class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex justify-end gap-2">
                                        <SecondaryButton
                                            :disabled="itemForms[item.id].processing"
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
    </AuthenticatedLayout>
</template>
