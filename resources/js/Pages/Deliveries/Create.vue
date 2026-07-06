<script setup>
import { watch } from 'vue';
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
    approvedRequests: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    employee_profile_id: props.employees[0]?.id ?? '',
    tool_request_id: '',
    notes: '',
    items: [
        {
            tool_type_id: '',
            quantity: 1,
            notes: '',
        },
    ],
});

watch(
    () => form.tool_request_id,
    (toolRequestId) => {
        const request = props.approvedRequests.find(
            (approvedRequest) => String(approvedRequest.id) === String(toolRequestId),
        );

        if (request) {
            form.employee_profile_id = request.employee.id;
        }
    },
);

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
    form.post(route('tool-deliveries.store'));
};
</script>

<template>
    <Head title="Nova entrega" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Nova entrega
                </h2>

                <Link :href="route('tool-deliveries.index')">
                    <SecondaryButton>Voltar</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="submit">
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <InputLabel for="tool_request_id" value="Requisicao aprovada" />
                            <select
                                id="tool_request_id"
                                v-model="form.tool_request_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Entrega manual</option>
                                <option v-for="request in approvedRequests" :key="request.id" :value="request.id">
                                    #{{ request.id }} - {{ request.employee.name }} - {{ request.employee.tool_code }}
                                </option>
                            </select>
                            <InputError :message="form.errors.tool_request_id" class="mt-2" />
                        </div>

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
                    </div>

                    <div>
                        <InputLabel for="notes" value="Observacoes" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Itens
                            </h3>

                            <SecondaryButton type="button" @click="addItem">
                                Adicionar item
                            </SecondaryButton>
                        </div>

                        <InputError :message="form.errors.items" />

                        <div
                            v-for="(item, index) in form.items"
                            :key="index"
                            class="grid gap-4 border-t border-gray-200 pt-4 md:grid-cols-12 dark:border-gray-700"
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
                                        {{ toolType.category }} - {{ toolType.name }}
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
                                <InputLabel :for="`item_notes_${index}`" value="Observacoes" />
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
                        <Link :href="route('tool-deliveries.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
