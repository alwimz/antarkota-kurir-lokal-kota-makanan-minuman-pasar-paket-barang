@props([
    'id',
    'name',
    'label' => null,
    'required' => false,
])

<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold tracking-wide text-slate-600 uppercase">
            {{ $label }} @if ($required)<span class="text-rose-600">*</span>@endif
        </label>
    @endif
    <div class="relative">
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            @if($required) required @endif
            {{ $attributes->merge(['class' => 'ak-input appearance-none pr-10 cursor-pointer']) }}
        >
            {{ $slot }}
        </select>
        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-500">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </span>
    </div>
</div>
