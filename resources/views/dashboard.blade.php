<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — HookSched</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-full bg-zinc-100 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex h-14 max-w-3xl items-center justify-between px-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('img/logo-mark.png') }}" alt="" width="32" height="32" class="size-8 rounded-lg">
                <span class="text-[15px] font-semibold tracking-tight">HookSched</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-lg px-3 py-1.5 text-[13px] text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100">
                    Sign out
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-10">
        <section class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-zinc-200 bg-white px-4 py-4 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="min-w-0">
                <h1 class="truncate text-[17px] font-semibold tracking-tight">{{ $user->name }}</h1>
                <p class="mt-0.5 truncate text-[13px] text-zinc-600 dark:text-zinc-400">{{ $user->email }}</p>
            </div>
            <span class="inline-flex shrink-0 items-center rounded-full border border-zinc-300 px-2.5 py-0.5 text-xs font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-300">
                {{ $user->plan_tier->label() }}
            </span>
        </section>

        <section class="mt-4 rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="border-b border-zinc-200 px-4 py-3 text-[13px] font-medium text-zinc-700 dark:border-zinc-800 dark:text-zinc-300">Credits</h2>
            <dl class="grid grid-cols-2 divide-x divide-zinc-200 dark:divide-zinc-800">
                <div class="px-4 py-4">
                    <dt class="text-[13px] text-zinc-600 dark:text-zinc-400">Video</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $user->video_credits }}</dd>
                </div>
                <div class="px-4 py-4">
                    <dt class="text-[13px] text-zinc-600 dark:text-zinc-400">Text</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $user->text_credits }}</dd>
                </div>
            </dl>
        </section>

        <section class="mt-4 rounded-xl border border-dashed border-zinc-300 px-4 py-10 text-center dark:border-zinc-700">
            <p class="text-sm font-medium">No content projects yet</p>
            <p class="mx-auto mt-1 max-w-sm text-[13px] text-zinc-600 dark:text-zinc-400">
                Script generation and video rendering come next. Your first project will show up here.
            </p>
        </section>
    </main>
</body>
</html>