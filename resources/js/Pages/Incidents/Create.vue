<script setup>
import { watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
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
    listItems: {
        type: Array,
        required: true,
    },
    types: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    employee_profile_id: props.employees[0]?.id ?? '',
    tool_type_id: '',
    employee_tool_list_item_id: '',
    type: props.types[0] ?? 'damaged',
    description: '',
});

const incidentTypeLabels = {
    damaged: 'Avaria',
    lost: 'Perda',
    worn: 'Desgaste',
    missing: 'Ausente',
    replacement_needed: 'Reposição necessária',
    list_update: 'Atualização de lista',
    other: 'Outro',
};

const categoryName = (toolType) =>
    toolType.category?.name ?? toolType.category ?? 'Sem categoria';

const toolTypeLabel = (toolType) => `${categoryName(toolType)} - ${toolType.name}`;

const listItemLabel = (item) =>
    `${item.category} - ${item.tool_type} - ${item.quantity} - ${item.condition}`;

watch(
    () => form.employee_tool_list_item_id,
    (listItemId) => {
        const item = props.listItems.find(
            (option) => String(option.id) === String(listItemId),
        );

        if (!item) {
            return;
        }

        form.employee_profile_id = item.employee_profile_id;
        form.tool_type_id = item.tool_type_id;
    },
);

const submit = () => {
    form.post(route('tool-incidents.store'));
};
</script>

<template>
    <Head title="Nova ocorrência" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Nova ocorrência de ferramenta
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Registre avaria, perda, desgaste ou necessidade de reposição sem alterar automaticamente a lista individual.
                    </p>
                </div>

                <Link :href="route('tool-incidents.index')">
                    <SecondaryButton>Voltar</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/60 dark:bg-amber-950/30">
                    <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                        Registro de problema
                    </p>
                    <p class="mt-1 text-sm text-amber-800 dark:text-amber-200">
                        A ocorrência documenta o problema e sua tratativa. Resolver a ocorrência não muda a lista individual automaticamente.
                    </p>
                </div>

                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Dados da ocorrência
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Vincule a um item da lista quando possível para facilitar a análise.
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
                            <InputLabel for="type" value="Tipo da ocorrência" />
                            <select
                                id="type"
                                v-model="form.type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option v-for="type in types" :key="type" :value="type">
                                    {{ incidentTypeLabels[type] ?? type }}
                                </option>
                            </select>
                            <InputError :message="form.errors.type" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="tool_type_id" value="Tipo de ferramenta" />
                            <select
                                id="tool_type_id"
                                v-model="form.tool_type_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Não informado</option>
                                <option v-for="toolType in toolTypes" :key="toolType.id" :value="toolType.id">
                                    {{ toolTypeLabel(toolType) }}
                                </option>
                            </select>
                            <InputError :message="form.errors.tool_type_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="employee_tool_list_item_id" value="Item da lista individual" />
                            <select
                                id="employee_tool_list_item_id"
                                v-model="form.employee_tool_list_item_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Não vincular item</option>
                                <option v-for="item in listItems" :key="item.id" :value="item.id">
                                    {{ listItemLabel(item) }}
                                </option>
                            </select>
                            <InputError :message="form.errors.employee_tool_list_item_id" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="description" value="Descrição" />
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="5"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Link :href="route('tool-incidents.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar ocorrência</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
