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
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Nova lista individual
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Crie a lista oficial de ferramentas sob responsabilidade de um manutentor.
                </p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        Código das ferramentas
                    </p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        A lista individual exibe o código do manutentor. Os itens da lista não recebem código próprio.
                    </p>
                </div>

                <form
                    class="space-y-6 rounded-lg border border-indigo-200 bg-indigo-50 p-6 shadow-sm dark:border-indigo-900/60 dark:bg-indigo-950/30"
                    @submit.prevent="applyStandard"
                >
                    <div>
                        <h3 class="text-base font-semibold text-indigo-950 dark:text-indigo-100">
                            Aplicar lista padrão principal
                        </h3>
                        <p class="mt-1 text-sm text-indigo-800 dark:text-indigo-200">
                            Use o modelo ativo do cargo para criar ou completar a lista individual do manutentor.
                        </p>
                    </div>

                    <div>
                        <InputLabel for="apply_employee_profile_id" value="Manutentor" />
                        <select
                            id="apply_employee_profile_id"
                            v-model="applyForm.employee_profile_id"
                            class="mt-1 block w-full rounded-md border-indigo-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-indigo-900 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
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
                            Aplicar lista padrão
                        </PrimaryButton>
                    </div>
                </form>

                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Criar lista manualmente
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Cria uma lista vazia em configuração inicial para o gestor adicionar os itens depois.
                        </p>
                    </div>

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
                        <InputLabel for="notes" value="Observações" />
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.notes" class="mt-2" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Link :href="route('employee-tool-lists.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Criar lista manual</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
