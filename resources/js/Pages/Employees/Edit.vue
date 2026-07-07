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
    employee: {
        type: Object,
        required: true,
    },
    positions: {
        type: Array,
        required: true,
    },
    teams: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    position_id: props.employee.position.id,
    maintenance_team_id: props.employee.maintenance_team?.id ?? '',
    active: props.employee.active,
    notes: props.employee.notes ?? '',
});

const submit = () => {
    form.patch(route('employees.update', props.employee.id));
};
</script>

<template>
    <Head title="Editar manutentor" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Manutentores
                    </p>
                    <h2
                        class="text-2xl font-semibold leading-tight text-gray-900 dark:text-gray-100"
                    >
                        Editar manutentor
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        O código do manutentor é preservado nesta tela.
                    </p>
                </div>

                <StatusBadge :value="form.active" />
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
                                Identificação
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Nome, e-mail e código aparecem apenas para conferência.
                            </p>
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <InputLabel for="name" value="Nome" />
                                <TextInput
                                    id="name"
                                    :model-value="employee.user.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    disabled
                                />
                            </div>

                            <div>
                                <InputLabel
                                    for="tool_code"
                                    value="Código do manutentor"
                                />
                                <TextInput
                                    id="tool_code"
                                    :model-value="employee.tool_code"
                                    type="text"
                                    class="mt-1 block w-full font-semibold uppercase tracking-wide"
                                    disabled
                                />
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Este código identifica as ferramentas do manutentor.
                                </p>
                            </div>
                        </div>

                        <div>
                            <InputLabel for="email" value="E-mail" />
                            <TextInput
                                id="email"
                                :model-value="employee.user.email"
                                type="email"
                                class="mt-1 block w-full"
                                disabled
                            />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                Dados operacionais
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Ajuste cargo, status e observações sem alterar o código.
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
                            <InputError
                                :message="form.errors.maintenance_team_id"
                                class="mt-2"
                            />
                        </div>

                        <label class="flex items-center gap-2">
                            <Checkbox v-model:checked="form.active" />
                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                Manutentor ativo
                            </span>
                        </label>
                        <InputError :message="form.errors.active" />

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
                        <Link :href="route('employees.show', employee.id)">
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
