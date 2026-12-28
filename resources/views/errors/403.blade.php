<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>403 - Unauthorized</title>
        @vite('resources/css/app.css')
    </head>
    <body class="grid min-h-screen place-items-center bg-background px-6 text-foreground">
        <main class="w-full max-w-lg rounded-xl border border-border bg-card p-8 text-center shadow-sm">
            <p class="text-sm font-semibold tracking-wide text-muted-foreground">403</p>
            <h1 class="mt-2 text-2xl font-bold">This action is unauthorized.</h1>
            <a
                href="{{ route('dashboard', absolute: false) }}"
                target="_top"
                class="mt-6 inline-flex rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
            >
                Back to Dashboard
            </a>
        </main>
    </body>
</html>
