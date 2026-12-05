<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — HookSched</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="h-full bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex h-14 max-w-3xl items-center justify-between px-4">
            <span class="text-sm font-semibold tracking-tight">HookSched</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-md px-3 py-1.5 text-sm text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100">
                    Sign out
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-xl font-semibold tracking-tight">Halo, {{ $user->name }}</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $user->email }} · plan {{ $user->plan_tier->label() }}</p>

        <dl class="mt-8 grid grid-cols-1 gap-px overflow-hidden rounded-lg border border-zinc-200 bg-zinc-200 sm:grid-cols-2 dark:border-zinc-800 dark:bg-zinc-800">
            <div class="bg-white px-4 py-5 dark:bg-zinc-900">
                <dt class="text-sm text-zinc-600 dark:text-zinc-400">Video credits</dt>
                <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $user->video_credits }}</dd>
            </div>
            <div class="bg-white px-4 py-5 dark:bg-zinc-900">
                <dt class="text-sm text-zinc-600 dark:text-zinc-400">Text credits</dt>
                <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $user->text_credits }}</dd>
            </div>
        </dl>

        <p class="mt-8 text-sm text-zinc-600 dark:text-zinc-400">
            Belum ada content project. Generator script dan render video menyusul di task berikutnya.
        </p>
    </main>
</body>
</html>