<?php

use App\Models\Article;
use App\Models\ArticleCategory;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';

    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'status']);
        $this->resetPage();
    }

    public function render()
    {
        $articles = Article::query()
            ->with(['category', 'creator'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('summary', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->category, function ($query) {
                $query->where('category_id', $this->category);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return $this->view([
            'articles' => $articles,
            'categories' => ArticleCategory::where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }
    public function delete(int $articleId): void
    {
        $article = Article::findOrFail($articleId);

        $article->delete();

        session()->flash('success', 'Article moved to trash successfully.');
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <flux:heading size="xl">Blog & Articles</flux:heading>
            <flux:text class="mt-1">
                Manage journal articles and content published on the website.
            </flux:text>
        </div>

        <div class="flex items-center gap-2">
            <flux:button
                href="{{ route('articles.trash') }}"
                variant="ghost"
                icon="trash"
            >
                Trash
            </flux:button>

            <flux:button
                href="{{ route('articles.create') }}"
                variant="primary"
                icon="plus"
            >
                Create Article
            </flux:button>
        </div>
    </div>

    {{-- Success Notification --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Filters --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Search articles..."
                icon="magnifying-glass"
            />
        </div>

        <div class="sm:w-48">
            <flux:select wire:model.live="category">
                <option value="">All Categories</option>
                @foreach ($categories as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->name }}
                    </option>
                @endforeach
            </flux:select>
        </div>

        <div class="sm:w-40">
            <flux:select wire:model.live="status">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="scheduled">Scheduled</option>
                <option value="published">Published</option>
            </flux:select>
        </div>

        @if ($search || $category || $status)
            <flux:button
                variant="ghost"
                wire:click="resetFilters"
            >
                Reset Filters
            </flux:button>
        @endif
    </div>

    <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-[#1B1D20]">
        @if ($articles->isEmpty())
        <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
            <div class="mb-4 flex size-14 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                <flux:icon name="newspaper" class="size-7 text-neutral-500" />
            </div>

            @if ($search || $category || $status)
                <flux:heading size="lg">No matching articles</flux:heading>

                <flux:text class="mt-2 max-w-sm">
                    No articles match your current search or filters. Try adjusting your filters.
                </flux:text>

                <flux:button
                    class="mt-4"
                    variant="ghost"
                    wire:click="resetFilters"
                >
                    Reset Filters
                </flux:button>
            @else
                <flux:heading size="lg">No articles yet</flux:heading>

                <flux:text class="mt-2 max-w-sm">
                    Get started by creating your first journal article.
                </flux:text>

                <flux:button
                    class="mt-4"
                    variant="primary"
                    icon="plus"
                    href="{{ route('articles.create') }}"
                >
                    Create Article
                </flux:button>
            @endif
        </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-left text-neutral-500 dark:border-neutral-800 dark:bg-neutral-900/50">
                        <tr>
                            <th class="px-5 py-3 font-medium">Title</th>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Author</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Published Date</th>
                            <th class="px-5 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                        @foreach ($articles as $article)
                            <tr wire:key="article-{{ $article->id }}">
                                <td class="px-5 py-4 font-medium text-neutral-900 dark:text-neutral-100">
                                    {{ $article->title }}
                                </td>
                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-400">
                                    {{ $article->category?->name ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-400">
                                    {{ $article->author_name ?: '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <flux:badge
                                        color="{{ match ($article->status) {
                                            'published' => 'green',
                                            'scheduled' => 'blue',
                                            default => 'zinc',
                                        } }}"
                                    >
                                        {{ ucfirst($article->status) }}
                                    </flux:badge>
                                </td>
                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-400">
                                    {{ $article->published_at?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <flux:button
                                        :href="route('articles.edit', $article)"
                                        variant="ghost"
                                        size="sm"
                                        icon="pencil"
                                    >
                                        Edit
                                    </flux:button>
                                    <flux:button
                                        variant="ghost"
                                        color="red"
                                        size="sm"
                                        icon="trash"
                                        wire:click="delete({{ $article->id }})"
                                        wire:confirm="Are you sure you want to delete this article?"
                                    >
                                        Delete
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