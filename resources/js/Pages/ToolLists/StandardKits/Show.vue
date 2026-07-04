<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    kit: {
        type: Object,
        required: true,
    },
    toolTypes: {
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
    required: true,
    notes: '',
});

const itemForms = props.kit.items.reduce((forms, item) => {
    forms[item.id] = useForm({
        tool_type_id: item.tool_type.id,
        quantity: item.quantity,
        required: item.required,
        notes: item.notes ?? '',
    });

    return forms;
}, {});

const deactivateForm = useForm({});
const removeForm = useForm({});

const addItem = () => {
    addForm.post(route('standard-tool-kits.items.store', props.kit.id), {
        preserveScroll: true,
        onSuccess: () => {
            addForm.reset();
            addForm.quantity = 1;
            addForm.required = true;
        },
    });
};

const updateItem = (item) => {
    itemForms[item.id].patch(
        route('standard-tool-kits.items.update', [props.kit.id, item.id]),
        {
            preserveScroll: true,
        },
    );
};

const removeItem = (item) => {
    if (!window.confirm('Remover este item da lista padrao?')) {
        return;
    }

    removeForm.delete(route('standard-tool-kits.items.destroy', [props.kit.id, item.id]), {
        preserveScroll: true,
    });
};

const deactivate = () => {
    if (!window.confirm('Inativar esta lista padrao?')) {
        return;
    }

    deactivateForm.patch(route('standard-tool-kits.deactivate', props.kit.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Lista padrao" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Lista padrao
                </h2>

                <div class="flex gap-2">
                    <Link :href="route('standard-tool-kits.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link v-if="can.manage" :href="route('standard-tool-kits.edit', kit.id)">
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>

                    <DangerButton
                        v-if="can.manage && kit.active"
                        :disabled="deactivateForm.processing"
                        @click="deactivate"
                    >
                        Inativar
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ kit.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ kit.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Referencia</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ kit.is_primary ? 'Principal' : 'Alternativa' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <span
                                class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                                :class="
                                    kit.active
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300'
                                        : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
                                "
                            >
                                {{ kit.active ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descricao</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ kit.description || '-' }}
                        </p>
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

                    <label class="flex items-end gap-2 pb-2 md:col-span-2">
                        <Checkbox v-model:checked="addForm.required" />
                        <span class="text-sm text-gray-700 dark:text-gray-300">Obrigatorio</span>
                    </label>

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
                                    Obrigatorio
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Observacoes
                                </th>
                                <th v-if="can.manage" class="px-6 py-3" />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="kit.items.length === 0">
                                <td :colspan="can.manage ? 5 : 4" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum item cadastrado.
                                </td>
                            </tr>

                            <tr v-for="item in kit.items" :key="item.id">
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
                                    <label v-if="can.manage" class="flex items-center gap-2">
                                        <Checkbox v-model:checked="itemForms[item.id].required" />
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Sim</span>
                                    </label>
                                    <span v-else class="text-gray-700 dark:text-gray-300">
                                        {{ item.required ? 'Sim' : 'Nao' }}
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
