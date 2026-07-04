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
    kit: {
        type: Object,
        required: true,
    },
    positions: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    position_id: props.kit.position.id,
    name: props.kit.name,
    description: props.kit.description ?? '',
    active: props.kit.active,
    is_primary: props.kit.is_primary,
});

const submit = () => {
    form.patch(route('standard-tool-kits.update', props.kit.id));
};
</script>

<template>
    <Head title="Editar lista padrao" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Editar lista padrao
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <form class="space-y-6 bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800" @submit.prevent="submit">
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
                        <InputLabel for="description" value="Descricao" />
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

                    <label class="flex items-center gap-2">
                        <Checkbox v-model:checked="form.is_primary" />
                        <span class="text-sm text-gray-700 dark:text-gray-300">Lista principal do cargo</span>
                    </label>
                    <InputError :message="form.errors.is_primary" />

                    <div class="flex items-center justify-end gap-3">
                        <Link :href="route('standard-tool-kits.show', kit.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
