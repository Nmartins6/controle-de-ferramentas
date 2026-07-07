<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    toolType: {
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
    if (!window.confirm('Inativar este tipo de ferramenta?')) {
        return;
    }

    form.patch(route('tool-types.deactivate', props.toolType.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Tipo de ferramenta" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Tipo de ferramenta
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        {{ toolType.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Registro de catálogo para listas e requisições, não uma ferramenta física individual.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link :href="route('tool-types.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link v-if="can.manage" :href="route('tool-types.edit', toolType.id)">
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>

                    <DangerButton
                        v-if="can.manage && toolType.active"
                        :disabled="form.processing"
                        @click="deactivate"
                    >
                        Inativar
                    </DangerButton>
                </div>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                <section class="rounded-lg border border-sky-200 bg-sky-50 p-5 text-sm text-sky-900 shadow-sm dark:border-sky-900/60 dark:bg-sky-950/30 dark:text-sky-100">
                    <strong class="font-semibold">Sem código individual:</strong>
                    este tipo descreve o modelo da ferramenta. O código exibido nas listas e entregas vem do manutentor responsável.
                </section>

                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome</p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ toolType.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Categoria</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ toolType.category.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Unidade</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ toolType.unit }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <div class="mt-1">
                                <StatusBadge :value="toolType.active" />
                            </div>
                        </div>

                        <div v-if="toolType.purchase_url">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Link de compra</p>
                            <a
                                :href="toolType.purchase_url"
                                target="_blank"
                                rel="noreferrer"
                                class="mt-1 block break-all text-base text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                            >
                                {{ toolType.purchase_url }}
                            </a>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Descrição</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ toolType.description || 'Sem descrição.' }}
                        </p>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Observações</p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ toolType.notes || 'Sem observações.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
