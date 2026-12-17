<?php

use App\Models\ArticleCategory;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $activeTab = 'categories';

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public bool $is_active = true;

    public function updatedActiveTab(): void
    {
        $this->reset(['search', 'showModal', 'editingId']);
        $this->resetPage();
        $this->resetForm();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedName(): void
    {
        if (! $this->editingId || $this->slug === '') {
            $this->slug = Str::slug($this->name);
        }
    }

    private function currentModel()
    {
        return $this->activeTab === 'categories'
            ? ArticleCategory::class
            : Tag::class;
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'name',
            'slug',
            'description',
        ]);

        $this->is_active = true;
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $model = $this->currentModel()::findOrFail($id);

        $this->editingId = $model->id;
        $this->name = $model->name;
        $this->slug = $model->slug;
        $this->description = $model->description ?? '';
        $this->is_active = $model->is_active;

        $this->showModal = true;
    }

    public function save(): void
    {
        $modelClass = $this->currentModel();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique((new $modelClass)->getTable(), 'slug')
                    ->ignore($this->editingId),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $modelClass::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'Updated successfully.');
        } else {
            $modelClass::create($validated);
            session()->flash('success', 'Created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $model = $this->currentModel()::findOrFail($id);

        $model->update([
            'is_active' => ! $model->is_active,
        ]);
    }

    public function delete(int $id): void
    {
        $modelClass = $this->currentModel();
        $model = $modelClass::findOrFail($id);

        if ($this->activeTab === 'categories' && $model->articles()->exists()) {
            session()->flash('error', 'Cannot delete a category that is assigned to articles.');
            return;
        }

        if ($this->activeTab === 'tags' && $model->articles()->exists()) {
            session()->flash('error', 'Cannot delete a tag that is assigned to articles.');
            return;
        }

        $model->delete();

        session()->flash('success', 'Deleted successfully.');
    }

    public function render()
    {
        $modelClass = $this->currentModel();

        $items = $modelClass::query()
            ->withCount('articles')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return $this->view([
            'items' => $items,
        ]);
    }
};
?>

<div>
    <div class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <flux:heading size="xl">Categories & Tags</flux:heading>
                <flux:text class="mt-1 text-neutral-500">
                    Organize your Journal articles with categories and tags.
                </flux:text>
            </div>

            <flux:button variant="primary" wire:click="create" icon="plus">
                Add {{ $activeTab === 'categories' ? 'Category' : 'Tag' }}
            </flux:button>
        </div>

        {{-- Notifications --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabs --}}
        <div class="border-b border-neutral-200 dark:border-neutral-800">
            <nav class="-mb-px flex gap-6">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'categories')"
                    class="border-b-2 px-1 pb-3 text-sm font-medium transition
                        {{ $activeTab === 'categories'
                            ? 'border-[#A11116] text-[#A11116] dark:text-red-400'
                            : 'border-transparent text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}"
                >
                    Categories
                </button>

                <button
                    type="button"
                    wire:click="$set('activeTab', 'tags')"
                    class="border-b-2 px-1 pb-3 text-sm font-medium transition
                        {{ $activeTab === 'tags'
                            ? 'border-[#A11116] text-[#A11116] dark:text-red-400'
                            : 'border-transparent text-neutral-500 hover:text-neutral-800 dark:hover:text-neutral-200' }}"
                >
                    Tags
                </button>
            </nav>
        </div>

        {{-- Search --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-md flex-1">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search {{ $activeTab }}..."
                    icon="magnifying-glass"
                />
            </div>

            @if ($search)
                <flux:button variant="ghost" wire:click="$set('search', '')">
                    Reset Search
                </flux:button>
            @endif
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-800 dark:bg-[#1B1D20]">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-xs uppercase tracking-wide text-neutral-500 dark:border-neutral-800 dark:bg-neutral-900/50">
                        <tr>
                            <th class="px-5 py-4 font-medium">Name</th>
                            <th class="px-5 py-4 font-medium">Slug</th>
                            <th class="px-5 py-4 font-medium">Articles</th>
                            <th class="px-5 py-4 font-medium">Status</th>
                            <th class="px-5 py-4 text-right font-medium">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                        @forelse ($items as $item)
                            <tr wire:key="{{ $activeTab }}-{{ $item->id }}" class="hover:bg-neutral-50 dark:hover:bg-neutral-900/40">
                                <td class="px-5 py-4">
                                    <div class="font-medium text-neutral-900 dark:text-neutral-100">
                                        {{ $item->name }}
                                    </div>
                                    @if ($item->description)
                                        <div class="mt-1 max-w-md truncate text-xs text-neutral-500">
                                            {{ $item->description }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-neutral-500">
                                    {{ $item->slug }}
                                </td>

                                <td class="px-5 py-4 text-neutral-700 dark:text-neutral-300">
                                    {{ $item->articles_count }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($item->is_active)
                                        <flux:badge color="green">Active</flux:badge>
                                    @else
                                        <flux:badge color="zinc">Inactive</flux:badge>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            wire:click="toggleStatus({{ $item->id }})"
                                        >
                                            {{ $item->is_active ? 'Deactivate' : 'Activate' }}
                                        </flux:button>

                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            wire:click="edit({{ $item->id }})"
                                        >
                                            Edit
                                        </flux:button>

                                        <flux:button
                                            size="sm"
                                            variant="danger"
                                            wire:click="delete({{ $item->id }})"
                                            wire:confirm="Are you sure you want to delete this {{ $activeTab === 'categories' ? 'category' : 'tag' }}?"
                                        >
                                            Delete
                                        </flux:button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-14 text-center">
                                    <div class="font-medium text-neutral-900 dark:text-neutral-100">
                                        No {{ $activeTab }} found
                                    </div>
                                    <p class="mt-1 text-sm text-neutral-500">
                                        @if ($search)
                                            Try another search term.
                                        @else
                                            Create your first {{ $activeTab === 'categories' ? 'category' : 'tag' }} to organize articles.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex flex-col gap-3 border-t border-neutral-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-neutral-800">
                <flux:text class="text-sm text-neutral-500 dark:text-neutral-400">
                    @if ($items->total() > 0)
                        Showing {{ $items->firstItem() }}–{{ $items->lastItem() }}
                        of {{ $items->total() }} {{ $activeTab }}
                    @else
                        No {{ $activeTab }} to display
                    @endif
                </flux:text>

                {{ $items->links() }}
            </div>
        </div>

        {{-- Create / Edit Modal --}}
        <flux:modal wire:model="showModal" class="md:w-[500px]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">
                        {{ $editingId ? 'Edit' : 'Create' }}
                        {{ $activeTab === 'categories' ? 'Category' : 'Tag' }}
                    </flux:heading>

                    <flux:text class="mt-1">
                        Manage the name, slug, and description.
                    </flux:text>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <flux:field>
                        <flux:label>Name</flux:label>
                        <flux:input wire:model.live.debounce.300ms="name" placeholder="Enter name" />
                        <flux:error name="name" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Slug</flux:label>
                        <flux:input wire:model="slug" placeholder="url-friendly-slug" />
                        <flux:error name="slug" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Description</flux:label>
                        <flux:textarea wire:model="description" rows="3" placeholder="Optional description" />
                        <flux:error name="description" />
                    </flux:field>

                    <flux:checkbox wire:model="is_active" label="Active" />

                    <div class="flex justify-end gap-2 pt-2">
                        <flux:modal.close>
                            <flux:button type="button" variant="ghost">
                                Cancel
                            </flux:button>
                        </flux:modal.close>

                        <flux:button type="submit" variant="primary">
                            {{ $editingId ? 'Save Changes' : 'Create' }}
                        </flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>

    </div>
</div>