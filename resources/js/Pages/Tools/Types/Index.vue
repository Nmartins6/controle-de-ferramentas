<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    toolTypes: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const deactivate = (toolType) => {
    if (!window.confirm('Inativar este tipo de ferramenta?')) {
        return;
    }

    form.patch(route('tool-types.deactivate', toolType.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Tipos de ferramentas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Tipos de ferramentas
                </h2>

                <Link v-if="can.manage" :href="route('tool-types.create')">
                    <PrimaryButton>Novo tipo</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Nome
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Categoria
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Unidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Status
                                </th>
                                <th class="px-6 py-3" />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-if="toolTypes.length === 0">
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum tipo de ferramenta cadastrado.
                                </td>
                            </tr>

                            <tr v-for="toolType in toolTypes" :key="toolType.id">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ toolType.name }}
                                    </div>
                                    <div class="mt-1 text-gray-500 dark:text-gray-400">
                                        {{ toolType.description || '-' }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ toolType.category.name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ toolType.unit }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <span
                                        class="inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                                        :class="
                                            toolType.active
                                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300'
                                                : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
                                        "
                                    >
                                        {{ toolType.active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="route('tool-types.show', toolType.id)">
                                            <SecondaryButton>Ver</SecondaryButton>
                                        </Link>

                                        <Link v-if="can.manage" :href="route('tool-types.edit', toolType.id)">
                                            <SecondaryButton>Editar</SecondaryButton>
                                        </Link>

                                        <DangerButton
                                            v-if="can.manage && toolType.active"
                                            :disabled="form.processing"
                                            @click="deactivate(toolType)"
                                        >
                                            Inativar
                                        </DangerButton>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
