<script setup lang="ts">
import type { FormKitNode } from '@formkit/core';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
}

defineProps<{ projects: Project[] }>();

const editing = ref<Project | null>(null);

function save(data: Record<string, string>, node?: FormKitNode) {
    const options = {
        onError: (errors: Record<string, string>) => node?.setErrors([], errors),
        onSuccess: () => {
            node?.reset();
            editing.value = null;
        },
    };

    if (editing.value) {
        router.put(`/projects/${editing.value.id}`, data, options);
    } else {
        router.post('/projects', data, options);
    }
}

function remove(project: Project) {
    if (confirm(`Delete "${project.title}"?`)) {
        router.delete(`/projects/${project.id}`, {
            onSuccess: () => (editing.value = null),
        });
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-1 flex-col gap-4 p-4">
        <h1 class="text-2xl font-bold text-foreground">Manage Projects</h1>

        <section class="max-w-2xl rounded-xl border border-sidebar-border/70 bg-card p-5">
            <h2 class="mb-4 text-lg font-semibold text-foreground">
                {{ editing ? 'Edit project' : 'Add a project' }}
            </h2>
            <FormKit
                :key="editing?.id ?? 'new'"
                type="form"
                :value="editing ? { ...editing } : {}"
                :submit-label="editing ? 'Save Changes' : 'Add Project'"
                @submit="save"
            >
                <FormKit type="text" name="title" label="Title" validation="required" />
                <FormKit type="textarea" name="description" label="Description" />
                <FormKit type="text" name="category" label="Category" validation="required" />
                <FormKit type="text" name="project_url" label="Project URL" validation="required|url" />
            </FormKit>
            <button
                v-if="editing"
                type="button"
                class="mt-2 text-sm text-primary underline"
                @click="editing = null"
            >
                Cancel
            </button>
        </section>

        <div
            v-if="!projects.length"
            class="flex min-h-64 items-center justify-center rounded-xl border border-sidebar-border/70 bg-card text-muted-foreground"
        >
            No projects yet.
        </div>

        <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <article
                v-for="project in projects"
                :key="project.id"
                class="rounded-xl border border-sidebar-border/70 bg-card p-5"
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
                <div class="mt-4 flex gap-3">
                    <button
                        type="button"
                        class="text-sm text-primary underline"
                        @click="editing = project"
                    >
                        Edit
                    </button>
                    <button
                        type="button"
                        class="text-sm text-destructive underline"
                        @click="remove(project)"
                    >
                        Delete
                    </button>
                </div>
            </article>
        </div>
    </div>
</template>
