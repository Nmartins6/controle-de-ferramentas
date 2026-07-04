<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    list: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    status: props.list.status,
    review_due_at: props.list.review_due_at ?? '',
    notes: props.list.notes ?? '',
});

const submit = () => {
    form.patch(route('employee-tool-lists.update', props.list.id));
};
</script>

<template>
    <Head title="Editar lista individual" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Editar lista individual
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="submit">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Manutentor</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ list.employee.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Codigo</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ list.employee.tool_code }}</p>
                        </div>
                    </div>

                    <div>
                        <InputLabel for="status" value="Status" />
                        <select
                            id="status"
                            v-model="form.status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option v-for="status in statuses" :key="status" :value="status">
                                {{ status }}
                            </option>
                        </select>
                        <InputError :message="form.errors.status" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="review_due_at" value="Proxima revisao" />
                        <input
                            id="review_due_at"
                            v-model="form.review_due_at"
                            type="date"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.review_due_at" class="mt-2" />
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
                        <Link :href="route('employee-tool-lists.show', list.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
