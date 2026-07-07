<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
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

const canViewMaintenanceTeams = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return (
        permissions.includes('maintenance-teams.view') ||
        permissions.includes('maintenance-teams.manage')
    );
});

const canManageAdministrativeUsers = computed(() => {
    const permissions = page.props.auth.user?.permissions ?? [];

    return permissions.includes('users.manage-managers');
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

const navItems = computed(() => {
    const items = [
        {
            label: 'Dashboard',
            href: route('dashboard'),
            active: route().current('dashboard'),
            show: true,
        },
        {
            label: 'Usuários',
            href: route('admin.users.index'),
            active: route().current('admin.users.*'),
            show: canManageAdministrativeUsers.value,
        },
        {
            label: 'Cargos',
            href: route('positions.index'),
            active: route().current('positions.*'),
            show: canViewPositions.value,
        },
        {
            label: 'Equipes',
            href: route('maintenance-teams.index'),
            active: route().current('maintenance-teams.*'),
            show: canViewMaintenanceTeams.value,
        },
        {
            label: 'Manutentores',
            href: route('employees.index'),
            active: route().current('employees.*'),
            show: canViewEmployees.value,
        },
        {
            label: 'Categorias',
            href: route('tool-categories.index'),
            active: route().current('tool-categories.*'),
            show: canViewTools.value,
        },
        {
            label: 'Ferramentas',
            href: route('tool-types.index'),
            active: route().current('tool-types.*'),
            show: canViewTools.value,
        },
        {
            label: 'Listas padrão',
            href: route('standard-tool-kits.index'),
            active: route().current('standard-tool-kits.*'),
            show: canViewStandardKits.value,
        },
        {
            label: 'Listas individuais',
            href: route('employee-tool-lists.index'),
            active: route().current('employee-tool-lists.*'),
            show: canViewEmployeeToolLists.value,
        },
        {
            label: 'Requisições',
            href: route('tool-requests.index'),
            active: route().current('tool-requests.*'),
            show: canViewRequests.value,
        },
        {
            label: 'Entregas',
            href: route('tool-deliveries.index'),
            active: route().current('tool-deliveries.*'),
            show: canViewDeliveries.value,
        },
        {
            label: 'Ocorrências',
            href: route('tool-incidents.index'),
            active: route().current('tool-incidents.*'),
            show: canViewIncidents.value,
        },
    ];

    if (!canViewEmployees.value && ownEmployeeProfileId.value) {
        items.splice(3, 0, {
            label: 'Meu perfil',
            href: route('employees.show', ownEmployeeProfileId.value),
            active: route().current('employees.show'),
            show: true,
        });
    }

    return items.filter((item) => item.show);
});

const flashMessages = computed(() =>
    Object.entries(page.props.flash ?? {})
        .filter(([, message]) => Boolean(message))
        .map(([type, message]) => ({ type, message })),
);
</script>

<template>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen">
            <nav
                class="border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex min-h-16 items-center justify-between gap-4 py-3">
                        <div class="flex min-w-0 flex-1 flex-col gap-3 lg:flex-row lg:items-center">
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo />
                                </Link>
                            </div>

                            <div
                                class="hidden flex-wrap items-center gap-2 sm:flex"
                            >
                                <NavLink
                                    v-for="item in navItems"
                                    :key="item.href"
                                    :href="item.href"
                                    :active="item.active"
                                >
                                    {{ item.label }}
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden shrink-0 sm:flex sm:items-center">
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
                                            Perfil
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Sair
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div class="-me-2 flex shrink-0 items-center sm:hidden">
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

                <div
                    :class="{
                        block: showingNavigationDropdown,
                        hidden: !showingNavigationDropdown,
                    }"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            v-for="item in navItems"
                            :key="item.href"
                            :href="item.href"
                            :active="item.active"
                        >
                            {{ item.label }}
                        </ResponsiveNavLink>
                    </div>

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
                                Perfil
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Sair
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <header
                class="bg-white shadow-sm dark:bg-gray-800"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <main>
                <div
                    v-if="flashMessages.length"
                    class="mx-auto max-w-7xl space-y-3 px-4 pt-6 sm:px-6 lg:px-8"
                >
                    <FlashMessage
                        v-for="message in flashMessages"
                        :key="`${message.type}-${message.message}`"
                        :type="message.type"
                        :message="message.message"
                    />
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>
