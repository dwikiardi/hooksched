@extends('layouts.auth')

@section('title', 'Create account — HookSched')

@section('content')
    <h1 class="text-[17px] font-semibold tracking-tight">Create account</h1>
    <p class="mt-1 text-[13px] text-zinc-600 dark:text-zinc-400">You start on Trial with 3 video and 20 text credits.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4" novalidate>
        @csrf

        <x-field name="name" label="Name" :value="old('name')" autocomplete="name" autofocus maxlength="100" />
        <x-field name="email" label="Email" type="email" :value="old('email')" autocomplete="email" maxlength="255" />
        <x-field name="password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters." />
        <x-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />

        <button type="submit"
                class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-zinc-900 px-4 text-sm font-medium text-white transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-white dark:focus-visible:outline-zinc-100">
            >Create account
                    </button>
    </form>

    <p class="mt-5 border-t border-zinc-200 pt-4 text-[13px] text-zinc-600 dark:border-zinc-800 dark:text-zinc-400">
        Already registered?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-zinc-900 dark:text-zinc-100 dark:decoration-zinc-600 dark:hover:decoration-zinc-300">Sign in</a>
    </p>
@endsection