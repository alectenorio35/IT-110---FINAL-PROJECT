<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

defineProps<{
    projects: {
        id: number;
        title: string;
        description: string | null;
        category: string | null;
        project_url: string | null;
    }[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <section
            class="flex flex-col items-center gap-5 rounded-xl border border-sidebar-border/70 bg-card p-6 text-center sm:flex-row sm:text-left"
        >
            <img
                class="size-28 shrink-0 rounded-full border-4 border-background object-cover object-[center_35%] shadow-md"
                src="/images/profile.jpg"
                alt="Portrait of Alec Jo Niel A. Tenorio"
            />
            <div>
                <p class="text-sm font-semibold tracking-wide text-muted-foreground uppercase">
                    Information Systems Student
                </p>
                <h1 class="mt-2 text-3xl font-bold text-foreground">
                    Alec Jo Niel A. Tenorio
                </h1>
            </div>
        </section>

        <div
            class="relative min-h-80 flex-1 overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <template v-if="!projects.length">
                <PlaceholderPattern />
                <p
                    class="absolute inset-0 z-10 grid place-items-center text-muted-foreground"
                >
                    No projects yet.
                </p>
            </template>
            <div v-else class="relative z-10 grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="rounded-lg border border-border bg-card p-4"
                >
                    <p
                        v-if="project.category"
                        class="mb-2 text-xs font-semibold uppercase text-muted-foreground"
                    >
                        {{ project.category }}
                    </p>
                    <h2 class="font-semibold text-primary">{{ project.title }}</h2>
                    <p class="mt-2 text-sm text-muted-foreground">
                        {{ project.description || 'Project details coming soon.' }}
                    </p>
                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        class="mt-4 inline-flex rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View project
                    </a>
                </article>
            </div>
        </div>
    </div>
</template>
