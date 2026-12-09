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

    public function render()
    {
        $articles = Article::query()
            ->with(['category', 'creator'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%'.$this->search.'%');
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

        <flux:button variant="primary" icon="plus" disabled>
            Create Article
        </flux:button>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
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
    </div>

    <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-[#1B1D20]">
        @if ($articles->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <div class="mb-4 flex size-14 items-center justify-center rounded-full bg-neutral-100 dark:bg-neutral-800">
                    <flux:icon name="newspaper" class="size-7 text-neutral-500" />
                </div>

                <flux:heading size="lg">No articles found</flux:heading>

                <flux:text class="mt-2 max-w-sm">
                    Articles will appear here once you start creating journal content.
                </flux:text>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-neutral-200 px-5 py-4 dark:border-neutral-800">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>