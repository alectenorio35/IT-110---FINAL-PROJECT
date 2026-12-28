<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { home } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Welcome',
                href: home(),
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

const skills = [
    {
        title: 'Data Analysis',
        description: 'Identifying trends, summarizing findings, and turning data into actionable insights.',
    },
    {
        title: 'Excel',
        description: 'Working with formulas, charts, pivot tables, and organized reporting workflows.',
    },
    {
        title: 'SQL',
        description: 'Querying databases, filtering records, and preparing clean, meaningful datasets.',
    },
    {
        title: 'Power BI',
        description: 'Creating dashboards and visualizations that communicate data clearly.',
    },
    {
        title: 'Business Thinking',
        description: 'Connecting analysis to business needs, strategy, and decision-making.',
    },
    {
        title: 'Problem Solving',
        description: 'Breaking down complex issues and finding practical solutions.',
    },
];
</script>

<template>
    <Head title="Welcome" />

    <div class="flex flex-1 flex-col gap-4 p-4">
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

        <section
            id="skills"
            class="scroll-mt-16 rounded-xl border border-sidebar-border/70 bg-card p-5"
        >
            <h2 class="mb-4 text-xl font-bold text-foreground">Skills</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="skill in skills"
                    :key="skill.title"
                    class="rounded-lg border border-border bg-background p-4"
                >
                    <h3 class="mb-2 font-semibold text-primary">{{ skill.title }}</h3>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {{ skill.description }}
                    </p>
                </article>
            </div>
        </section>

        <section
            id="projects"
            class="scroll-mt-16 rounded-xl border border-sidebar-border/70 bg-card p-5"
        >
            <h2 class="mb-4 text-xl font-bold text-foreground">Projects</h2>

            <div
                v-if="!projects.length"
                class="flex min-h-56 items-center justify-center rounded-lg border border-dashed border-border bg-muted/40 text-muted-foreground"
            >
                No projects yet.
            </div>

            <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="rounded-lg border border-border bg-background p-4"
                >
                    <p
                        v-if="project.category"
                        class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        {{ project.category }}
                    </p>
                    <h3 class="font-semibold text-primary">{{ project.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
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
        </section>
    </div>
</template>
