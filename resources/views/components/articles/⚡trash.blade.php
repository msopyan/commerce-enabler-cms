<?php

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $articles = Article::onlyTrashed()
            ->with(['category', 'creator'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%'.$this->search.'%');
            })
            ->latest('deleted_at')
            ->paginate(10);

        return $this->view([
            'articles' => $articles,
        ]);
    }

    public function restore(int $articleId): void
    {
        $article = Article::onlyTrashed()->findOrFail($articleId);

        $article->restore();

        session()->flash('success', 'Article restored successfully.');
    }

    public function forceDelete(int $articleId): void
    {
        $article = Article::onlyTrashed()->findOrFail($articleId);

        $article->forceDelete();

        session()->flash('success', 'Article permanently deleted.');
    }
};
?>


<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Trash</flux:heading>
            <flux:text class="mt-1">
                View and restore deleted articles or permanently remove them.
            </flux:text>
        </div>

        <flux:button
            href="{{ route('articles.index') }}"
            variant="ghost"
            icon="arrow-left"
        >
            Back to Articles
        </flux:button>
    </div>

    {{-- Success Notification --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <div class="max-w-md flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Search deleted articles..."
                icon="magnifying-glass"
            />
        </div>

        @if ($search)
            <flux:button
                variant="ghost"
                wire:click="$set('search', '')"
            >
                Reset Search
            </flux:button>
        @endif
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-[#1B1D20]">
        @if ($articles->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <div class="mb-4 flex size-14 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                    <flux:icon name="trash" class="size-7 text-neutral-500" />
                </div>

                <flux:heading size="lg">Trash is empty</flux:heading>

                <flux:text class="mt-2 max-w-sm">
                    Deleted articles will appear here.
                </flux:text>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-left text-neutral-500 dark:border-neutral-800 dark:bg-neutral-900/50">
                        <tr>
                            <th class="px-5 py-3 font-medium">Title</th>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Deleted Date</th>
                            <th class="px-5 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                        @foreach ($articles as $article)
                            <tr wire:key="trashed-article-{{ $article->id }}">
                                <td class="px-5 py-4 font-medium text-neutral-900 dark:text-neutral-100">
                                    {{ $article->title }}
                                </td>

                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-400">
                                    {{ $article->category?->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-400">
                                    {{ $article->deleted_at?->format('d M Y H:i') ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <flux:button
                                        variant="ghost"
                                        color="green"
                                        size="sm"
                                        wire:click="restore({{ $article->id }})"
                                        wire:confirm="Are you sure you want to restore this article?"
                                    >
                                        Restore
                                    </flux:button>

                                    <flux:button
                                        variant="ghost"
                                        color="red"
                                        size="sm"
                                        icon="trash"
                                        wire:click="forceDelete({{ $article->id }})"
                                        wire:confirm="This will permanently delete the article. This action cannot be undone. Continue?"
                                    >
                                        Delete Permanently
                                    </flux:button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-neutral-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-neutral-800">
                <flux:text class="text-sm text-neutral-500 dark:text-neutral-400">
                    @if ($articles->total() > 0)
                        Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }}
                        of {{ $articles->total() }} articles
                    @else
                        No articles to display
                    @endif
                </flux:text>

                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
