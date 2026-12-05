<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HookSched')</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-dvh bg-zinc-100 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <div class="flex min-h-dvh flex-col items-center justify-center px-4 py-10">
        <div class="w-full max-w-[22rem]">
            <a href="/" class="mb-6 flex items-center gap-2.5">
                <img src="{{ asset('img/logo-mark.png') }}" alt="" width="32" height="32" class="size-8 rounded-lg">
                <span class="text-[15px] font-semibold tracking-tight">HookSched</span>
            </a>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                @yield('content')
            </div>

            <p class="mt-6 text-center text-xs text-zinc-500">Write the hook, render the video, hit publish.</p>
        </div>
    </div>
</body>
</html>