<x-layouts::app :title="__('Overview')">
    <div class="flex flex-col gap-8 p-4 md:p-6 lg:p-8">

        {{-- Page Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">
                    Workspace / Overview
                </p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Dashboard Overview
                </h1>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">
                    Monitor your content and manage your digital presence.
                </p>
            </div>

            <button
                type="button"
                disabled
                title="Article module is coming soon"
                class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-lg bg-[#A11116] px-4 py-2.5 text-sm font-medium text-white opacity-60 shadow-sm"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Create New Article
            </button>
        </div>

        {{-- Welcome Banner --}}
        <section class="relative overflow-hidden rounded-2xl bg-[#A11116] p-6 text-white shadow-sm md:p-8">
            <div class="relative z-10 max-w-xl">
                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">
                    Commerce Enabler CMS
                </span>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight md:text-3xl">
                    Welcome to your workspace.
                </h2>
                <p class="mt-2 max-w-lg text-sm leading-6 text-white/75">
                    Manage your articles, website pages, brand portfolio, and digital content from one place.
                </p>
            </div>

            <div class="pointer-events-none absolute -right-12 -top-24 size-72 rounded-full border-[32px] border-white/5"></div>
            <div class="pointer-events-none absolute -right-2 -bottom-32 size-64 rounded-full border-[32px] border-white/5"></div>
        </section>

        {{-- Statistics --}}
        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-neutral-900 dark:text-neutral-100">Content Overview</h2>
                    <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Your content statistics at a glance.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Articles --}}
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Total Articles</span>
                        <span class="flex size-10 items-center justify-center rounded-lg bg-[#A11116]/10 text-[#A11116]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M7 3.75h7l5 5v11.5H7a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2Z"/>
                                <path d="M14 3.75v5h5M9 13h6M9 16.5h6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100">0</p>
                    <p class="mt-1 text-xs text-neutral-400 dark:text-neutral-500">All articles</p>
                </div>

                {{-- Published --}}
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Published</span>
                        <span class="flex size-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100">0</p>
                    <p class="mt-1 text-xs text-neutral-400 dark:text-neutral-500">Live articles</p>
                </div>

                {{-- Drafts --}}
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Drafts</span>
                        <span class="flex size-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m15.5 5.5 3 3M4 20l4.5-1 10.8-10.8a2.12 2.12 0 0 0-3-3L5.5 16 4 20Z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100">0</p>
                    <p class="mt-1 text-xs text-neutral-400 dark:text-neutral-500">Work in progress</p>
                </div>

                {{-- Brand Portfolio --}}
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Brand Portfolio</span>
                        <span class="flex size-10 items-center justify-center rounded-lg bg-orange-50 text-[#FF6B00]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke-linejoin="round"/>
                                <path d="m4.5 7.75 7.5 4.5 7.5-4.5M12 12.25V21" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100">0</p>
                    <p class="mt-1 text-xs text-neutral-400 dark:text-neutral-500">Managed brands</p>
                </div>

            </div>
        </section>

        {{-- Performance and Quick Actions --}}
        <div class="grid gap-6 xl:grid-cols-3">

            {{-- Content Performance --}}
            <section class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm xl:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-neutral-900 dark:text-neutral-100">Content Performance</h2>
                        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Overview of your website content activity.</p>
                    </div>
                    <span class="rounded-md bg-neutral-100 dark:bg-neutral-800 px-2.5 py-1 text-xs font-medium text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">
                        Analytics
                    </span>
                </div>

                <div class="flex min-h-64 flex-col items-center justify-center py-8 text-center">
                    <div class="flex size-14 items-center justify-center rounded-full bg-[#F5EFE6] dark:bg-[#29231F] text-[#A11116]">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M4 19V5M4 19h16"/>
                            <path d="m7 15 4-4 3 2 5-6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-neutral-800 dark:text-neutral-200">Analytics coming soon</h3>
                    <p class="mt-1 max-w-sm text-sm leading-6 text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">
                        Content performance data will appear here once analytics tracking is configured.
                    </p>
                </div>
            </section>

            {{-- Quick Actions --}}
            <section class="rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] p-5 shadow-sm">
                <h2 class="text-base font-semibold text-neutral-900 dark:text-neutral-100">Quick Actions</h2>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Shortcuts to manage your content.</p>

                <div class="mt-5 flex flex-col gap-3">
                    <button type="button" disabled class="flex cursor-not-allowed items-center gap-3 rounded-lg border border-neutral-200 dark:border-neutral-800 p-3 text-left opacity-60">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#A11116]/10 text-[#A11116]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Create Article</span>
                            <span class="mt-0.5 block text-xs text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Write a new article</span>
                        </span>
                    </button>

                    <button type="button" disabled class="flex cursor-not-allowed items-center gap-3 rounded-lg border border-neutral-200 dark:border-neutral-800 p-3 text-left opacity-60">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-[#FF6B00]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/>
                                <path d="m4.5 7.75 7.5 4.5 7.5-4.5M12 12.25V21"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Add Brand</span>
                            <span class="mt-0.5 block text-xs text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Manage brand portfolio</span>
                        </span>
                    </button>

                    <button type="button" disabled class="flex cursor-not-allowed items-center gap-3 rounded-lg border border-neutral-200 dark:border-neutral-800 p-3 text-left opacity-60">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-medium text-neutral-800 dark:text-neutral-200">Add Website Page</span>
                            <span class="mt-0.5 block text-xs text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Create a new page</span>
                        </span>
                    </button>
                </div>
            </section>
        </div>

        {{-- Recent Articles --}}
        <section class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-800 bg-white dark:bg-[#1B1D20] shadow-sm">
            <div class="flex flex-col justify-between gap-2 border-b border-neutral-200 dark:border-neutral-800 p-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-base font-semibold text-neutral-900 dark:text-neutral-100">Recent Articles</h2>
                    <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">Recently created and updated content.</p>
                </div>
                <span class="text-xs font-medium text-neutral-400 dark:text-neutral-500">Latest content</span>
            </div>

            <div class="flex min-h-52 flex-col items-center justify-center px-5 py-10 text-center">
                <div class="flex size-12 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800 text-neutral-400 dark:text-neutral-500">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M7 3.75h7l5 5v11.5H7a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2Z"/>
                        <path d="M14 3.75v5h5M9 13h6M9 16.5h6"/>
                    </svg>
                </div>
                <h3 class="mt-3 text-sm font-semibold text-neutral-800 dark:text-neutral-200">No articles yet</h3>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400 dark:text-neutral-500">
                    Your recently created articles will appear here.
                </p>
            </div>
        </section>

        {{-- Footer --}}
        <div class="flex flex-col justify-between gap-2 border-t border-neutral-200 dark:border-neutral-800 pt-5 text-xs text-neutral-400 dark:text-neutral-500 sm:flex-row">
            <span>Commerce Enabler CMS</span>
            <span>Content Management Workspace</span>
        </div>

    </div>
</x-layouts::app>

