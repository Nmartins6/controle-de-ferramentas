<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employee: {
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
    if (!window.confirm('Inativar este manutentor?')) {
        return;
    }

    form.patch(route('employees.deactivate', props.employee.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Manutentor" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Manutentor
                    </p>
                    <h2
                        class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100"
                    >
                        {{ employee.user.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        O código abaixo pertence ao manutentor e identifica suas ferramentas.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link v-if="can.viewAny" :href="route('employees.index')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>
                    <Link v-else :href="route('dashboard')">
                        <SecondaryButton>Voltar</SecondaryButton>
                    </Link>

                    <Link
                        v-if="can.manage"
                        :href="route('employees.edit', employee.id)"
                    >
                        <SecondaryButton>Editar</SecondaryButton>
                    </Link>

                    <DangerButton
                        v-if="can.manage && employee.active"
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
                <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Código do manutentor
                            </p>
                            <p class="mt-2 inline-flex rounded-md border border-gray-200 bg-gray-50 px-4 py-2 text-3xl font-semibold tracking-wide text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                {{ employee.tool_code }}
                            </p>
                            <p class="mt-3 max-w-xl text-sm text-gray-500 dark:text-gray-400">
                                Caixa, carrinho, alicates e demais ferramentas sob responsabilidade deste manutentor devem usar este mesmo código físico.
                            </p>
                        </div>

                        <div class="flex flex-col items-start gap-2 lg:items-end">
                            <StatusBadge :value="employee.active" />
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ employee.position.name }}
                            </p>
                        </div>
                    </div>
                </section>

                <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ employee.user.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">E-mail</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ employee.user.email }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cargo</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ employee.position.name }}</p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Equipe</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ employee.maintenance_team?.name || '-' }}
                            </p>
                            <p
                                v-if="employee.maintenance_team"
                                class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                            >
                                Gestor: {{ employee.maintenance_team.manager.name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <div class="mt-1">
                                <StatusBadge :value="employee.active" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Observações
                        </p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ employee.notes || '-' }}
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
