<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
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
            <div class="flex items-center justify-between gap-4">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    Manutentor
                </h2>

                <div class="flex gap-2">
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

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Nome
                            </p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ employee.user.name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                E-mail
                            </p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ employee.user.email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Cargo
                            </p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ employee.position.name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Codigo de ferramentas
                            </p>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">
                                {{ employee.tool_code }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Status
                            </p>
                            <span
                                class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                                :class="
                                    employee.active
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300'
                                        : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
                                "
                            >
                                {{ employee.active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Observacoes
                        </p>
                        <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">
                            {{ employee.notes || '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
