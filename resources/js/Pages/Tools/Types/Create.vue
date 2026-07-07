<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    tool_category_id: '',
    name: '',
    description: '',
    unit: 'un',
    purchase_url: '',
    notes: '',
});

const submit = () => {
    form.post(route('tool-types.store'));
};
</script>

<template>
    <Head title="Novo tipo de ferramenta" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Tipos de ferramentas
                </p>
                <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                    Novo tipo de ferramenta
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Cadastre o modelo genérico da ferramenta. O código físico pertence ao manutentor.
                </p>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form
                    class="space-y-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <section class="space-y-6">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Classificação
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Todo tipo de ferramenta deve pertencer a uma categoria ativa.
                            </p>
                        </div>

                        <div>
                            <InputLabel for="tool_category_id" value="Categoria" />
                            <select
                                id="tool_category_id"
                                v-model="form.tool_category_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Selecione uma categoria</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.tool_category_id" class="mt-2" />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Dados do tipo
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Descreva o tipo/modelo. Não cadastre código individual de ferramenta aqui.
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
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            />
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <InputLabel for="unit" value="Unidade" />
                                <TextInput id="unit" v-model="form.unit" type="text" class="mt-1 block w-full" />
                                <InputError :message="form.errors.unit" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="purchase_url" value="Link de compra" />
                                <TextInput id="purchase_url" v-model="form.purchase_url" type="url" class="mt-1 block w-full" />
                                <InputError :message="form.errors.purchase_url" class="mt-2" />
                            </div>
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
                    </section>

                    <div class="flex items-center justify-end gap-3">
                        <Link :href="route('tool-types.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
