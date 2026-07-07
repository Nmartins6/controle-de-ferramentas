<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    users: {
        type: Array,
        required: true,
    },
    roles: {
        type: Array,
        required: true,
    },
});

const form = useForm({});

const activeUsers = computed(
    () => props.users.filter((user) => user.active).length,
);

const inactiveUsers = computed(() => props.users.length - activeUsers.value);

const managers = computed(
    () => props.users.filter((user) => user.role === 'manager').length,
);

const deactivate = (user) => {
    if (!window.confirm('Inativar este usuário?')) {
        return;
    }

    form.patch(route('admin.users.deactivate', user.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Usuários administrativos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Administração
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Usuários administrativos
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Crie e mantenha contas de admin, gestores e PCM. Manutentores continuam no fluxo de cadastro de manutentor.
                    </p>
                </div>

                <Link :href="route('admin.users.create')">
                    <PrimaryButton>Novo usuário</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ativos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ activeUsers }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Inativos</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ inactiveUsers }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Gestores</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ managers }}
                        </p>
                    </div>
                </div>

                <EmptyState
                    v-if="users.length === 0"
                    title="Nenhum usuário administrativo cadastrado"
                    description="Crie contas internas para admin, gestor ou PCM. O registro público permanece desativado."
                    action-label="Novo usuário"
                    :action-href="route('admin.users.create')"
                />

                <div
                    v-else
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Contas internas
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Usuários inativos não conseguem acessar o sistema.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/60">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Usuário
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Perfil
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3" />
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ user.name }}
                                        </div>
                                        <div class="mt-1 text-gray-500 dark:text-gray-400">
                                            {{ user.email }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                        {{ user.role_label }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <StatusBadge :value="user.active" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <Link :href="route('admin.users.edit', user.id)">
                                                <SecondaryButton>Editar</SecondaryButton>
                                            </Link>

                                            <DangerButton
                                                v-if="user.active && !user.is_current_user"
                                                :disabled="form.processing"
                                                @click="deactivate(user)"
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
