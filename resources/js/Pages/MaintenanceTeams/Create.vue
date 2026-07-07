<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    managers: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    name: '',
    manager_user_id: '',
    notes: '',
});

const submit = () => {
    form.post(route('maintenance-teams.store'));
};
</script>

<template>
    <Head title="Nova equipe" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Equipes de manutenção
                </p>
                <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                    Nova equipe
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Defina a equipe e o gestor responsável. Apenas usuários manager podem assumir uma equipe.
                </p>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <InputLabel for="name" value="Nome da equipe" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            autofocus
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="manager_user_id" value="Gestor responsável" />
                        <select
                            id="manager_user_id"
                            v-model="form.manager_user_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione um gestor</option>
                            <option
                                v-for="manager in managers"
                                :key="manager.id"
                                :value="manager.id"
                            >
                                {{ manager.name }} - {{ manager.email }}
                            </option>
                        </select>
                        <InputError :message="form.errors.manager_user_id" class="mt-2" />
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
                        <Link :href="route('maintenance-teams.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">
                            Salvar equipe
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
