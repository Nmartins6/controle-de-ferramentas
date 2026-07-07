<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Checkbox from '@/Components/Checkbox.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    roles: {
        type: Array,
        required: true,
    },
    can: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    role: props.user.role,
    active: props.user.active,
});

const passwordForm = useForm({
    password: '',
    password_confirmation: '',
});

const deactivateForm = useForm({});

const submit = () => {
    form.patch(route('admin.users.update', props.user.id));
};

const resetPassword = () => {
    passwordForm.patch(route('admin.users.reset-password', props.user.id), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
};

const deactivate = () => {
    if (!window.confirm('Inativar este usuário?')) {
        return;
    }

    deactivateForm.patch(route('admin.users.deactivate', props.user.id));
};
</script>

<template>
    <Head title="Editar usuário administrativo" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Usuários administrativos
                    </p>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100">
                        Editar usuário
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Atualize perfil, status e senha de contas internas.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <StatusBadge :value="form.active" />
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-inset ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20">
                        {{ user.role_label }}
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <form
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Dados do usuário
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Usuários inativos não conseguem acessar o sistema.
                        </p>
                    </div>

                    <div>
                        <InputLabel for="name" value="Nome" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            autofocus
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="email" value="E-mail" />
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="form.errors.email" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="role" value="Perfil" />
                        <select
                            id="role"
                            v-model="form.role"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                        >
                            <option v-for="role in roles" :key="role.value" :value="role.value">
                                {{ role.label }}
                            </option>
                        </select>
                        <InputError :message="form.errors.role" class="mt-2" />
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <label class="flex items-start gap-3">
                            <Checkbox
                                v-model:checked="form.active"
                                class="mt-1"
                                :disabled="user.is_current_user"
                            />
                            <span>
                                <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">
                                    Usuário ativo
                                </span>
                                <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">
                                    A própria conta não pode ser inativada por segurança.
                                </span>
                            </span>
                        </label>
                        <InputError :message="form.errors.active" class="mt-2" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <DangerButton
                            v-if="can.deactivate"
                            type="button"
                            :disabled="deactivateForm.processing"
                            @click="deactivate"
                        >
                            Inativar usuário
                        </DangerButton>
                        <div v-else />

                        <div class="flex justify-end gap-3">
                            <Link :href="route('admin.users.index')">
                                <SecondaryButton type="button">Cancelar</SecondaryButton>
                            </Link>

                            <PrimaryButton :disabled="form.processing">
                                Salvar alterações
                            </PrimaryButton>
                        </div>
                    </div>
                </form>

                <form
                    v-if="can.resetPassword"
                    class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="resetPassword"
                >
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            Redefinir senha
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Defina uma nova senha inicial para o usuário acessar o sistema.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <InputLabel for="reset_password" value="Nova senha" />
                            <TextInput
                                id="reset_password"
                                v-model="passwordForm.password"
                                type="password"
                                class="mt-1 block w-full"
                                autocomplete="new-password"
                            />
                            <InputError :message="passwordForm.errors.password" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="reset_password_confirmation" value="Confirmar senha" />
                            <TextInput
                                id="reset_password_confirmation"
                                v-model="passwordForm.password_confirmation"
                                type="password"
                                class="mt-1 block w-full"
                                autocomplete="new-password"
                            />
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <PrimaryButton :disabled="passwordForm.processing">
                            Redefinir senha
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
