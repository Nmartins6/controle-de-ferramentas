<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.category.name,
    description: props.category.description ?? '',
    active: props.category.active,
});

const submit = () => {
    form.patch(route('tool-categories.update', props.category.id));
};
</script>

<template>
    <Head title="Editar categoria" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Categorias de ferramentas
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Editar categoria
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Atualize a organização do catálogo sem alterar regras operacionais.
                    </p>
                </div>

                <StatusBadge :value="form.active" />
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Dados da categoria
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Categorias inativas deixam de ser usadas na criação de novos tipos.
                        </p>
                    </div>

                    <div>
                        <InputLabel for="name" value="Nome" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Descrição" />
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        />
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <label class="flex items-center gap-2">
                        <Checkbox v-model:checked="form.active" />
                        <span class="text-sm text-gray-700 dark:text-gray-300">Ativa</span>
                    </label>
                    <InputError :message="form.errors.active" />

                    <div class="flex items-center justify-end gap-3">
                        <Link :href="route('tool-categories.show', category.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
