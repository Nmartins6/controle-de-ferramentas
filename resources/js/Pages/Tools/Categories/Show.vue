<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const deactivate = () => {
    if (!window.confirm('Inativar esta categoria?')) {
        return;
    }

    form.patch(route('tool-categories.deactivate', props.category.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Categoria de ferramentas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Categoria de ferramentas
                </h2>

                <div class="flex gap-2">
                    <Link :href="route('tool-categories.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link v-if="can.manage" :href="route('tool-categories.edit', category.id)">
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>

                    <DangerButton
                        v-if="can.manage && category.active"
                        :disabled="form.processing"
                        @click="deactivate"
                    >
                        Inativar
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ category.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <span
                                class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                                :class="
                                    category.active
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300'
                                        : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
                                "
                            >
                                {{ category.active ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tipos vinculados</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ category.tool_types_count }}</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descricao</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ category.description || '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
