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
    toolType: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    tool_category_id: props.toolType.category.id,
    name: props.toolType.name,
    description: props.toolType.description ?? '',
    unit: props.toolType.unit,
    active: props.toolType.active,
    purchase_url: props.toolType.purchase_url ?? '',
    notes: props.toolType.notes ?? '',
});

const submit = () => {
    form.patch(route('tool-types.update', props.toolType.id));
};
</script>

<template>
    <Head title="Editar tipo de ferramenta" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Editar tipo de ferramenta
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="submit">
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

                    <div>
                        <InputLabel for="name" value="Nome" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Descricao" />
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

                    <label class="flex items-center gap-2">
                        <Checkbox v-model:checked="form.active" />
                        <span class="text-sm text-gray-700 dark:text-gray-300">Ativo</span>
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
                        <Link :href="route('tool-types.show', toolType.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
