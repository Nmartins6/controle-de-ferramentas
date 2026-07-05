<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    employees: {
        type: Array,
        required: true,
    },
    employeesForStandardKit: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    employee_profile_id: '',
    notes: '',
});

const applyForm = useForm({
    employee_profile_id: '',
});

const submit = () => {
    form.post(route('employee-tool-lists.store'));
};

const applyStandard = () => {
    applyForm.post(route('employee-tool-lists.apply-standard'));
};
</script>

<template>
    <Head title="Nova lista individual" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Nova lista individual
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">
                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="applyStandard">
                    <div>
                        <InputLabel for="apply_employee_profile_id" value="Aplicar lista padrao ao manutentor" />
                        <select
                            id="apply_employee_profile_id"
                            v-model="applyForm.employee_profile_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione um manutentor</option>
                            <option v-for="employee in employeesForStandardKit" :key="employee.id" :value="employee.id">
                                {{ employee.name }} - {{ employee.tool_code }} - {{ employee.position }}
                            </option>
                        </select>
                        <InputError :message="applyForm.errors.employee_profile_id" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <PrimaryButton :disabled="applyForm.processing">
                            Aplicar lista padrao
                        </PrimaryButton>
                    </div>
                </form>

                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="submit">
                    <div>
                        <InputLabel for="employee_profile_id" value="Manutentor" />
                        <select
                            id="employee_profile_id"
                            v-model="form.employee_profile_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione um manutentor</option>
                            <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                                {{ employee.name }} - {{ employee.tool_code }} - {{ employee.position }}
                            </option>
                        </select>
                        <InputError :message="form.errors.employee_profile_id" class="mt-2" />
                    </div>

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
                        <Link :href="route('employee-tool-lists.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
