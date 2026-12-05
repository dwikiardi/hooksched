@extends('layouts.auth')

@section('title', 'Create account — HookSched')

@section('content')
    <h1 class="text-xl font-semibold tracking-tight">Create account</h1>
    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Starts on Trial: 3 video and 20 text credits.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" novalidate>
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   autocomplete="name" maxlength="100"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
            @error('name')
                <p id="name-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   autocomplete="email" maxlength="255"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
            @error('email')
                <p id="email-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   aria-describedby="password-hint @error('password') password-error @enderror"
                   @error('password') aria-invalid="true" @enderror
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
            <p id="password-hint" class="mt-1.5 text-xs text-zinc-500 dark:text-zinc-400">At least 8 characters.</p>
            @error('password')
                <p id="password-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm outline-none focus-visible:border-zinc-900 focus-visible:ring-2 focus-visible:ring-zinc-900/20 dark:border-zinc-700 dark:bg-zinc-900 dark:focus-visible:border-zinc-300 dark:focus-visible:ring-zinc-300/30">
        </div>

        <button type="submit"
                class="inline-flex h-10 w-full items-center justify-center rounded-md bg-zinc-900 px-4 text-sm font-medium text-white hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-white dark:focus-visible:outline-zinc-100">
            Create account
        </button>
    </form>

    <p class="mt-6 text-sm text-zinc-600 dark:text-zinc-400">
        Already registered?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-zinc-900 dark:text-zinc-100 dark:decoration-zinc-600 dark:hover:decoration-zinc-300">Sign in</a>
    </p>
@endsection