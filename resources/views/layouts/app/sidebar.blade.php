
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-[#F8F8F7] text-neutral-900 dark:bg-[#111315] dark:text-neutral-100">
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-[#E8DED0] bg-[#F5EFE6] dark:border-neutral-800 dark:bg-[#1B1D20]"
        >
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group heading="WORKSPACE" class="grid">
                    <flux:sidebar.item
                        icon="layout-grid"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate
                    >
                        Overview
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group heading="CONTENT MANAGEMENT" class="grid">
                    <flux:sidebar.item
                        icon="book-open-text"
                        :href="route('articles.index')"
                        :current="request()->routeIs('articles.*')"
                        wire:navigate
                    >
                        Blog & Articles
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="tag"
                        :href="route('categories.index')"
                        :current="request()->routeIs('categories.*')"
                        wire:navigate
                    >
                        Categories & Tags
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="book-open-text" href="#">
                        Website Pages
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="folder-git-2" href="#">
                        Media Library
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group heading="BUSINESS MANAGEMENT" class="grid">
                    <flux:sidebar.item icon="folder-git-2" href="#">
                        Brand Portfolio
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="book-open-text" href="#">
                        Services & Solutions
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group heading="SYSTEM" class="grid">
                    <flux:sidebar.item icon="layout-grid" href="#">
                        SEO Management
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="folder-git-2" href="#">
                        Users & Permissions
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="chevrons-up-down"
                        :href="route('profile.edit')"
                        :current="request()->routeIs('profile.*')"
                        wire:navigate
                    >
                        Settings
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu
                class="hidden lg:block"
                :name="auth()->user()->name"
            />
        </flux:sidebar>

        <flux:header class="border-b border-[#E8DED0] bg-[#F5EFE6] dark:border-neutral-800 dark:bg-[#1B1D20] lg:hidden">
            <flux:sidebar.toggle icon="layout-grid" />
            <flux:spacer />
            <x-app-logo />
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
