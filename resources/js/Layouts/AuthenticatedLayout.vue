<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();

const canViewPositions = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('positions.view') ||
        permissions.includes('positions.manage')
    );
});

const canViewEmployees = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('maintainers.view') ||
        permissions.includes('maintainers.manage')
    );
});

const canViewTools = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('tools.view') ||
        permissions.includes('tools.manage')
    );
});

const canViewStandardKits = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('standard-tool-kits.view') ||
        permissions.includes('standard-tool-kits.manage')
    );
});

const canViewEmployeeToolLists = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('tool-lists.view') ||
        permissions.includes('tool-lists.manage') ||
        permissions.includes('tool-lists.view-own')
    );
});

const canViewRequests = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('requests.view') ||
        permissions.includes('requests.manage') ||
        permissions.includes('tool-requests.create-own')
    );
});

const canViewDeliveries = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('deliveries.view') ||
        permissions.includes('deliveries.manage') ||
        permissions.includes('deliveries.confirm-own')
    );
});

const canViewIncidents = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('incidents.view') ||
        permissions.includes('incidents.manage') ||
        permissions.includes('tool-incidents.report-own')
    );
});

const ownEmployeeProfileId = computed(
    () => page.props.auth.user?.employee_profile_id,
);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <nav
                class="border-b border-gray-100 bg-white dark:border-gray-700 dark:bg-gray-800"
            >
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200"
                                    />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div
                                class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex"
                            >
                                <NavLink
                                    :href="route('dashboard')"
                                    :active="route().current('dashboard')"
                                >
                                    Dashboard
                                </NavLink>
                                <NavLink
                                    v-if="canViewPositions"
                                    :href="route('positions.index')"
                                    :active="route().current('positions.*')"
                                >
                                    Cargos
                                </NavLink>
                                <NavLink
                                    v-if="canViewEmployees"
                                    :href="route('employees.index')"
                                    :active="route().current('employees.*')"
                                >
                                    Manutentores
                                </NavLink>
                                <NavLink
                                    v-else-if="ownEmployeeProfileId"
                                    :href="
                                        route(
                                            'employees.show',
                                            ownEmployeeProfileId,
                                        )
                                    "
                                    :active="route().current('employees.show')"
                                >
                                    Meu Perfil
                                </NavLink>
                                <NavLink
                                    v-if="canViewTools"
                                    :href="route('tool-categories.index')"
                                    :active="route().current('tool-categories.*')"
                                >
                                    Categorias
                                </NavLink>
                                <NavLink
                                    v-if="canViewTools"
                                    :href="route('tool-types.index')"
                                    :active="route().current('tool-types.*')"
                                >
                                    Ferramentas
                                </NavLink>
                                <NavLink
                                    v-if="canViewStandardKits"
                                    :href="route('standard-tool-kits.index')"
                                    :active="route().current('standard-tool-kits.*')"
                                >
                                    Listas padrao
                                </NavLink>
                                <NavLink
                                    v-if="canViewEmployeeToolLists"
                                    :href="route('employee-tool-lists.index')"
                                    :active="route().current('employee-tool-lists.*')"
                                >
                                    Listas individuais
                                </NavLink>
                                <NavLink
                                    v-if="canViewRequests"
                                    :href="route('tool-requests.index')"
                                    :active="route().current('tool-requests.*')"
                                >
                                    Requisicoes
                                </NavLink>
                                <NavLink
                                    v-if="canViewDeliveries"
                                    :href="route('tool-deliveries.index')"
                                    :active="route().current('tool-deliveries.*')"
                                >
                                    Entregas
                                </NavLink>
                                <NavLink
                                    v-if="canViewIncidents"
                                    :href="route('tool-incidents.index')"
                                    :active="route().current('tool-incidents.*')"
                                >
                                    Ocorrencias
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none dark:bg-gray-800 dark:text-gray-400 dark:hover:text-gray-300"
                                            >
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none dark:text-gray-500 dark:hover:bg-gray-900 dark:hover:text-gray-400 dark:focus:bg-gray-900 dark:focus:text-gray-400"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div
                    :class="{
                        block: showingNavigationDropdown,
                        hidden: !showingNavigationDropdown,
                    }"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            :href="route('dashboard')"
                            :active="route().current('dashboard')"
                        >
                            Dashboard
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewPositions"
                            :href="route('positions.index')"
                            :active="route().current('positions.*')"
                        >
                            Cargos
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewEmployees"
                            :href="route('employees.index')"
                            :active="route().current('employees.*')"
                        >
                            Manutentores
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-else-if="ownEmployeeProfileId"
                            :href="
                                route('employees.show', ownEmployeeProfileId)
                            "
                            :active="route().current('employees.show')"
                        >
                            Meu Perfil
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewTools"
                            :href="route('tool-categories.index')"
                            :active="route().current('tool-categories.*')"
                        >
                            Categorias
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewTools"
                            :href="route('tool-types.index')"
                            :active="route().current('tool-types.*')"
                        >
                            Ferramentas
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewStandardKits"
                            :href="route('standard-tool-kits.index')"
                            :active="route().current('standard-tool-kits.*')"
                        >
                            Listas padrao
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewEmployeeToolLists"
                            :href="route('employee-tool-lists.index')"
                            :active="route().current('employee-tool-lists.*')"
                        >
                            Listas individuais
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewRequests"
                            :href="route('tool-requests.index')"
                            :active="route().current('tool-requests.*')"
                        >
                            Requisicoes
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewDeliveries"
                            :href="route('tool-deliveries.index')"
                            :active="route().current('tool-deliveries.*')"
                        >
                            Entregas
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            v-if="canViewIncidents"
                            :href="route('tool-incidents.index')"
                            :active="route().current('tool-incidents.*')"
                        >
                            Ocorrencias
                        </ResponsiveNavLink>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4 dark:border-gray-600"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800 dark:text-gray-200"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white shadow dark:bg-gray-800"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
