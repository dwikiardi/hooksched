@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'hint' => null,
    'autofocus' => false,
])

@php
    $errorId = $name.'-error';
    $hintId = $name.'-hint';
    $describedBy = trim(($hint ? $hintId.' ' : '').($errors->has($name) ? $errorId : ''));
@endphp

<div>
    <label for="{{ $name }}" class="block text-[13px] font-medium text-zinc-700 dark:text-zinc-300">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($value !== null) value="{{ $value }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($autofocus) autofocus @endif
        @error($name) aria-invalid="true" @enderror
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge(['class' => 'mt-1.5 block h-10 w-full rounded-lg border border-zinc-300 bg-white px-3 text-sm text-zinc-900 outline-none transition-colors placeholder:text-zinc-400 focus-visible:border-zinc-900 focus-visible:ring-[3px] focus-visible:ring-zinc-900/10 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus-visible:border-zinc-400 dark:focus-visible:ring-zinc-100/15']) }}
    >

    @if ($hint)
        <p id="{{ $hintId }}" class="mt-1.5 text-xs text-zinc-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $errorId }}" class="mt-1.5 text-[13px] text-red-700 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>