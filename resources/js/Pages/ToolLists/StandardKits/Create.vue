<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    positions: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    position_id: '',
    name: '',
    description: '',
    is_primary: false,
});

const submit = () => {
    form.post(route('standard-tool-kits.store'));
};
</script>

<template>
    <Head title="Nova lista padrão" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Nova lista padrão por cargo
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Cadastre o modelo de ferramentas esperado para um cargo. O código das ferramentas continua vindo do manutentor.
                </p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-indigo-200 bg-indigo-50 p-5 dark:border-indigo-900/60 dark:bg-indigo-950/30">
                    <p class="text-sm font-semibold text-indigo-900 dark:text-indigo-100">
                        Lista padrão
                    </p>
                    <p class="mt-1 text-sm text-indigo-800 dark:text-indigo-200">
                        Esta lista é uma referência do cargo. Ela não representa ferramentas físicas individuais e não possui tool_code próprio.
                    </p>
                </div>

                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Dados da lista
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Use um nome fácil de reconhecer, como “Kit principal do eletricista”.
                        </p>
                    </div>

                    <div>
                        <InputLabel for="position_id" value="Cargo" />
                        <select
                            id="position_id"
                            v-model="form.position_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option value="">Selecione um cargo</option>
                            <option v-for="position in positions" :key="position.id" :value="position.id">
                                {{ position.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.position_id" class="mt-2" />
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

                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <label class="flex items-start gap-3">
                            <Checkbox v-model:checked="form.is_primary" class="mt-1" />
                            <span>
                                <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">
                                    Lista principal do cargo
                                </span>
                                <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">
                                    Quando marcada, esta lista será a referência para aplicar ao manutentor deste cargo.
                                </span>
                            </span>
                        </label>
                        <InputError :message="form.errors.is_primary" class="mt-2" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Link :href="route('standard-tool-kits.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar lista padrão</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
