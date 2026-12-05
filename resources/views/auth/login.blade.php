@extends('layouts.auth')

@section('title', 'Sign in — HookSched')

@section('content')
    <h1 class="text-xl font-semibold tracking-tight">Sign in</h1>
    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Use the email you registered with.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" novalidate>
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="email"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm shadow-none outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
            @error('email')
                <p id="email-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm shadow-none outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
            @error('password')
                <p id="password-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
            <input name="remember" type="checkbox" value="1"
                   class="size-4 rounded border-zinc-300 text-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/40 dark:border-zinc-600 dark:bg-zinc-800">
            Keep me signed in
        </label>

        <button type="submit"
                class="inline-flex h-10 w-full items-center justify-center rounded-md bg-zinc-900 px-4 text-sm font-medium text-white hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-white dark:focus-visible:outline-zinc-100">
            Sign in
        </button>
    </form>

    <p class="mt-6 text-sm text-zinc-600 dark:text-zinc-400">
        No account yet?
        <a href="{{ route('register') }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-zinc-900 dark:text-zinc-100 dark:decoration-zinc-600 dark:hover:decoration-zinc-300">Create one</a>
    </p>
@endsection