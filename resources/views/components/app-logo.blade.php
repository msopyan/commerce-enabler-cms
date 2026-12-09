
@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand
        name="Commerce Enabler CMS"
        {{ $attributes }}
    >
        <x-slot name="logo">
            <div class="flex size-8 items-center justify-center rounded-lg bg-[#A11116] text-white">
                <x-app-logo-icon class="size-5 fill-current text-white" />
            </div>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand
        name="Commerce Enabler CMS"
        {{ $attributes }}
    >
        <x-slot name="logo">
            <div class="flex size-8 items-center justify-center rounded-lg bg-[#A11116] text-white">
                <x-app-logo-icon class="size-5 fill-current text-white" />
            </div>
        </x-slot>
    </flux:brand>
@endif
