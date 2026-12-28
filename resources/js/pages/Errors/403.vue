<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
</script>

<template>
    <Head title="403 - Unauthorized" />

    <div class="flex flex-1 items-center justify-center p-4">
        <main class="w-full max-w-lg rounded-xl border border-sidebar-border/70 bg-card p-8 text-center shadow-sm">
            <p class="text-sm font-semibold tracking-wide text-muted-foreground">403</p>
            <h1 class="mt-2 text-2xl font-bold text-foreground">
                This action is unauthorized.
            </h1>
            <Link
                :href="dashboard()"
                class="mt-6 inline-flex rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
            >
                Back to Dashboard
            </Link>
        </main>
    </div>
</template>
