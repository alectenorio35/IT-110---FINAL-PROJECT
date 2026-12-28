<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookOpen,
    FolderGit2,
    FolderKanban,
    LayoutGrid,
    LogIn,
    UserPlus,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import { dashboard, home, login, register } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();
const { setOpenMobile } = useSidebar();
const isAuthenticated = computed(() => Boolean(page.props.auth.user));
const mainNavItems = computed<NavItem[]>(() => {
    if (isAuthenticated.value) {
        return [
            {
                title: 'Dashboard',
                href: dashboard(),
                icon: LayoutGrid,
            },
            {
                title: 'Manage Projects',
                href: '/projects',
                icon: FolderKanban,
            },
        ];
    }

    return [
        {
            title: 'Skills',
            href: `${home.url()}#skills`,
            icon: LayoutGrid,
        },
        {
            title: 'Projects',
            href: `${home.url()}#projects`,
            icon: FolderKanban,
        },
        {
            title: 'Login',
            href: login(),
            icon: LogIn,
        },
        {
            title: 'Register',
            href: register(),
            icon: UserPlus,
        },
    ];
});

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="home()" @click="setOpenMobile(false)">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser v-if="isAuthenticated" />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
