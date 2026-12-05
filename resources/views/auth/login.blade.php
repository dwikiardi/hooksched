@extends('layouts.auth')

@section('title', 'Sign in — HookSched')

@section('content')
    <h1 class="text-[17px] font-semibold tracking-tight">Welcome back</h1>
    <p class="mt-1 text-[13px] text-zinc-600 dark:text-zinc-400">Sign in with the email you registered.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4" novalidate>
        @csrf

        <x-field name="email" label="Email" type="email" :value="old('email')" autocomplete="email" autofocus />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" />

        <label class="flex items-center gap-2 text-[13px] text-zinc-700 dark:text-zinc-300">
            <input name="remember" type="checkbox" value="1"
                   class="size-4 rounded border-zinc-300 text-zinc-900 focus-visible:ring-[3px] focus-visible:ring-zinc-900/20 dark:border-zinc-600 dark:bg-zinc-950">
            Keep me signed in
        </label>

        <button type="submit"
                class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-zinc-900 px-4 text-sm font-medium text-white transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-white dark:focus-visible:outline-zinc-100">
            Sign in
        </button>
    </form>

    <p class="mt-5 border-t border-zinc-200 pt-4 text-[13px] text-zinc-600 dark:border-zinc-800 dark:text-zinc-400">
        No account yet?
        <a href="{{ route('register') }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-zinc-900 dark:text-zinc-100 dark:decoration-zinc-600 dark:hover:decoration-zinc-300">Create one</a>
    </p>
@endsection