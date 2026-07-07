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
    <Head title="Editar lista padrão" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Editar lista padrão
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Ajuste o modelo usado como referência para o cargo, sem criar ferramenta física individual.
                </p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Lista padrão</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ kit.name }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ kit.position.name }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <StatusBadge :value="kit.active" />
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                                :class="
                                    kit.is_primary
                                        ? 'bg-indigo-100 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-900/40 dark:text-indigo-200 dark:ring-indigo-400/20'
                                        : 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20'
                                "
                            >
                                {{ kit.is_primary ? 'Principal do cargo' : 'Alternativa' }}
                            </span>
                        </div>
                    </div>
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
                            Mantenha a lista principal ativa quando ela for a referência atual do cargo.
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

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <label class="flex items-start gap-3">
                                <Checkbox v-model:checked="form.active" class="mt-1" />
                                <span>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Lista ativa
                                    </span>
                                    <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">
                                        Listas inativas deixam de ser usadas como referência.
                                    </span>
                                </span>
                            </label>
                            <InputError :message="form.errors.active" class="mt-2" />
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <label class="flex items-start gap-3">
                                <Checkbox v-model:checked="form.is_primary" class="mt-1" />
                                <span>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Lista principal do cargo
                                    </span>
                                    <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">
                                        Referência para aplicar ao manutentor deste cargo.
                                    </span>
                                </span>
                            </label>
                            <InputError :message="form.errors.is_primary" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Link :href="route('standard-tool-kits.show', kit.id)">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">Salvar alterações</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
