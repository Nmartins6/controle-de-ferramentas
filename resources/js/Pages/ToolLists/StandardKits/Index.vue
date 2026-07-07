<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    kits: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const activeKitsCount = computed(() =>
    props.kits.filter((kit) => kit.active).length,
);

const primaryKitsCount = computed(() =>
    props.kits.filter((kit) => kit.is_primary).length,
);

const totalItemsCount = computed(() =>
    props.kits.reduce(
        (total, kit) => total + Number(kit.items_count ?? 0),
        0,
    ),
);

const deactivate = (kit) => {
    if (!window.confirm('Inativar esta lista padrão?')) {
        return;
    }

    form.patch(route('standard-tool-kits.deactivate', kit.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Listas padrão" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        Listas padrão por cargo
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Modelos de ferramentas esperadas para cada cargo. Elas não carregam código de manutentor.
                    </p>
                </div>

                <Link v-if="can.manage" :href="route('standard-tool-kits.create')">
                    <PrimaryButton>Nova lista padrão</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Listas ativas</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ activeKitsCount }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Principais</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ primaryKitsCount }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Itens esperados</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ totalItemsCount }}
                        </p>
                    </div>
                </div>

                <EmptyState
                    v-if="kits.length === 0"
                    title="Nenhuma lista padrão cadastrada"
                    description="Crie um modelo por cargo para acelerar a montagem das listas individuais dos manutentores."
                    :action-label="can.manage ? 'Criar lista padrão' : ''"
                    :action-href="can.manage ? route('standard-tool-kits.create') : ''"
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Modelos cadastrados
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            A lista principal ativa de cada cargo será usada como referência para aplicar ao manutentor.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Lista padrão
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Cargo
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Itens
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="kit in kits" :key="kit.id" class="align-top">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ kit.name }}
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span
                                                v-if="kit.is_primary"
                                                class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20 dark:bg-indigo-900/40 dark:text-indigo-200 dark:ring-indigo-400/20"
                                            >
                                                Principal do cargo
                                            </span>
                                            <span
                                                v-else
                                                class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-inset ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20"
                                            >
                                                Alternativa
                                            </span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ kit.position.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ kit.items_count }} item{{ Number(kit.items_count) === 1 ? '' : 's' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="kit.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <Link :href="route('standard-tool-kits.show', kit.id)">
                                                <SecondaryButton>Ver</SecondaryButton>
                                            </Link>

                                            <Link v-if="can.manage" :href="route('standard-tool-kits.edit', kit.id)">
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="can.manage && kit.active"
                                                :disabled="form.processing"
                                                @click="deactivate(kit)"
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
        </div>
    </AuthenticatedLayout>
</template>
