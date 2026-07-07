<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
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

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const toolTypeLabel = (toolType) => `${categoryName(toolType)} - ${toolType.name}`;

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
    if (!window.confirm('Remover este item da lista padrão?')) {
        return;
    }

    removeForm.delete(route('standard-tool-kits.items.destroy', [props.kit.id, item.id]), {
        preserveScroll: true,
    });
};

const deactivate = () => {
    if (!window.confirm('Inativar esta lista padrão?')) {
        return;
    }

    deactivateForm.patch(route('standard-tool-kits.deactivate', props.kit.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="kit.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        {{ kit.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Lista padrão do cargo {{ kit.position.name }}. Ela define tipos e quantidades esperadas, sem código de manutentor.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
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

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Modelo por cargo</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                {{ kit.name }}
                            </p>
                            <p class="mt-3 max-w-3xl whitespace-pre-line text-sm text-gray-600 dark:text-gray-300">
                                {{ kit.description || 'Sem descrição adicional.' }}
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ kit.position.name }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Referência</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="
                                            kit.is_primary
                                                ? 'bg-indigo-100 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-900/40 dark:text-indigo-200 dark:ring-indigo-400/20'
                                                : 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20'
                                        "
                                    >
                                        {{ kit.is_primary ? 'Principal do cargo' : 'Alternativa' }}
                                    </span>
                                    <StatusBadge :value="kit.active" />
                                </div>
                            </div>

                            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Itens esperados</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ kit.items.length }}
                                </p>
                            </div>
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
                            Adicionar item esperado
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Informe o tipo de ferramenta e a quantidade esperada para este cargo.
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

                        <label class="flex items-end gap-2 pb-2 md:col-span-2">
                            <Checkbox v-model:checked="addForm.required" />
                            <span class="text-sm text-gray-700 dark:text-gray-300">Obrigatório</span>
                        </label>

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
                    v-if="kit.items.length === 0"
                    title="Nenhum item na lista padrão"
                    description="Adicione os tipos de ferramentas esperados para este cargo."
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Itens esperados
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Estes itens podem ser aplicados depois à lista individual de um manutentor do cargo.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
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
                                    Obrigatório
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Observações
                                </th>
                                <th v-if="can.manage" class="px-6 py-3" />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-for="item in kit.items" :key="item.id">
                                <td class="px-6 py-4 text-sm">
                                    <div v-if="can.manage">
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
                                    <span
                                        v-else
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="
                                            item.required
                                                ? 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-900/40 dark:text-amber-200 dark:ring-amber-400/20'
                                                : 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20'
                                        "
                                    >
                                        {{ item.required ? 'Obrigatório' : 'Opcional' }}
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
        </div>
    </AuthenticatedLayout>
</template>
