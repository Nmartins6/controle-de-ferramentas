<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    positions: {
        type: Array,
        required: true,
    },
    teams: {
        type: Array,
        required: true,
    },
    users: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    user_id: '',
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    position_id: '',
    maintenance_team_id: '',
    tool_code: '',
    notes: '',
});

const creatingUser = computed(() => !form.user_id);

const submit = () => {
    form.post(route('employees.store'));
};
</script>

<template>
    <Head title="Novo manutentor" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Manutentores
                </p>
                <h2
                    class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100"
                >
                    Novo manutentor
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Vincule um usuário mantenedor, um cargo ativo e um código único de ferramentas.
                </p>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form
                    class="space-y-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <section class="space-y-6">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Usuário de acesso
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Use um usuário mantenedor existente ou crie um novo acesso nesta tela.
                            </p>
                        </div>

                        <div>
                            <InputLabel for="user_id" value="Usuário existente" />
                            <select
                                id="user_id"
                                v-model="form.user_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Criar novo usuário</option>
                                <option
                                    v-for="user in users"
                                    :key="user.id"
                                    :value="user.id"
                                >
                                    {{ user.name }} - {{ user.email }}
                                </option>
                            </select>
                            <InputError :message="form.errors.user_id" class="mt-2" />
                        </div>

                        <div v-if="creatingUser" class="space-y-6">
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

                            <div class="grid gap-6 sm:grid-cols-2">
                                <div>
                                    <InputLabel for="password" value="Senha inicial" />
                                    <TextInput
                                        id="password"
                                        v-model="form.password"
                                        type="password"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError
                                        :message="form.errors.password"
                                        class="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        for="password_confirmation"
                                        value="Confirmar senha"
                                    />
                                    <TextInput
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        type="password"
                                        class="mt-1 block w-full"
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Perfil operacional
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                O código do manutentor identifica fisicamente todas as ferramentas sob sua responsabilidade.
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
                                <option
                                    v-for="position in positions"
                                    :key="position.id"
                                    :value="position.id"
                                >
                                    {{ position.name }}
                                </option>
                            </select>
                            <InputError
                                :message="form.errors.position_id"
                                class="mt-2"
                            />
                        </div>

                        <div>
                            <InputLabel for="maintenance_team_id" value="Equipe" />
                            <select
                                id="maintenance_team_id"
                                v-model="form.maintenance_team_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            >
                                <option value="">Selecione uma equipe</option>
                                <option
                                    v-for="team in teams"
                                    :key="team.id"
                                    :value="team.id"
                                >
                                    {{ team.name }} - {{ team.manager }}
                                </option>
                            </select>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Gestores só podem criar manutentores para a própria equipe.
                            </p>
                            <InputError
                                :message="form.errors.maintenance_team_id"
                                class="mt-2"
                            />
                        </div>

                        <div>
                            <InputLabel for="tool_code" value="Código do manutentor" />
                            <TextInput
                                id="tool_code"
                                v-model="form.tool_code"
                                type="text"
                                class="mt-1 block w-full uppercase tracking-wide"
                                placeholder="Ex.: 18D"
                            />
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Este código pertence ao manutentor e será usado na identificação física das ferramentas.
                            </p>
                            <InputError
                                :message="form.errors.tool_code"
                                class="mt-2"
                            />
                        </div>

                        <div>
                            <InputLabel for="notes" value="Observações" />
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                            />
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>
                    </section>

                    <div class="flex items-center justify-end gap-3">
                        <Link :href="route('employees.index')">
                            <SecondaryButton type="button">Cancelar</SecondaryButton>
                        </Link>

                        <PrimaryButton :disabled="form.processing">
                            Salvar
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
