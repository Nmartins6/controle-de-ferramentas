<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employee: {
        type: Object,
        required: true,
    },
    positions: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    position_id: props.employee.position.id,
    active: props.employee.active,
    notes: props.employee.notes ?? '',
});

const submit = () => {
    form.patch(route('employees.update', props.employee.id));
};
</script>

<template>
    <Head title="Editar manutentor" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Editar manutentor
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form
                    class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <InputLabel for="name" value="Nome" />
                            <TextInput
                                id="name"
                                :model-value="employee.user.name"
                                type="text"
                                class="mt-1 block w-full"
                                disabled
                            />
                        </div>

                        <div>
                            <InputLabel
                                for="tool_code"
                                value="Codigo de ferramentas"
                            />
                            <TextInput
                                id="tool_code"
                                :model-value="employee.tool_code"
                                type="text"
                                class="mt-1 block w-full"
                                disabled
                            />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="email" value="E-mail" />
                        <TextInput
                            id="email"
                            :model-value="employee.user.email"
                            type="email"
                            class="mt-1 block w-full"
                            disabled
                        />
                    </div>

                    <div>
                        <InputLabel for="position_id" value="Cargo" />
                        <select
                            id="position_id"
                            v-model="form.position_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione um cargo</option>
                            <option
                                v-for="position in positions"
                                :key="position.id"
                                :value="position.id"
                            >
                                {{ position.name }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.position_id"
                            class="mt-2"
                        />
                    </div>

                    <label class="flex items-center gap-2">
                        <Checkbox v-model:checked="form.active" />
                        <span class="text-sm text-gray-700 dark:text-gray-300">
                            Ativo
                        </span>
                    </label>
                    <InputError :message="form.errors.active" />

                    <div>
                        <InputLabel for="notes" value="Observacoes" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <Link :href="route('employees.show', employee.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">
                            Salvar
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
