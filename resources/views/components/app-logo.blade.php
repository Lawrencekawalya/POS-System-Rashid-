@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Palace Hotel" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-[#1D0002] ring-1 ring-[#D4AF37]/40">
            <x-app-logo-icon class="size-6" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="Palace Hotel" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-[#1D0002] ring-1 ring-[#D4AF37]/40">
            <x-app-logo-icon class="size-6" />
        </x-slot>
    </flux:brand>
@endif
