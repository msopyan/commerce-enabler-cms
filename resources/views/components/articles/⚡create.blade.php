
<?php

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public string $title = '';

    public string $slug = '';

    public string $summary = '';

    public string $content = '';

    public string $category_id = '';

    public $cover_image = null;

    public string $cover_alt = '';

    public string $author_name = '';

    public string $status = 'draft';

    public ?string $scheduled_at = null;

    public string $meta_title = '';

    public string $meta_description = '';

    public function updatedTitle(): void
    {
        if ($this->slug === '') {
            $this->slug = Str::slug($this->title);
        }
    }

    public function updatedSlug(): void
    {
        $this->slug = Str::slug($this->slug);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('articles', 'slug'),
            ],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'category_id' => [
                'required',
                'exists:article_categories,id',
            ],
            'cover_image' => [
                'required',
                'image',
                'max:5120',
            ],
            'cover_alt' => ['nullable', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in(['draft', 'scheduled', 'published']),
            ],
            'scheduled_at' => [
                Rule::requiredIf($this->status === 'scheduled'),
                'nullable',
                'date',
                'after:now',
            ],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['cover_image'] = $this->cover_image->store(
            'articles/covers',
            'public'
        );

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if ($validated['status'] === 'scheduled') {
            $validated['published_at'] = null;
        }

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        $validated['meta_title'] = $validated['meta_title']
            ?: $validated['title'];

        $validated['meta_description'] = $validated['meta_description']
            ?: $validated['summary'];

        Article::create($validated);

        session()->flash('success', 'Article created successfully.');

        $this->redirectRoute('articles.index');
    }

    public function render()
    {
        return $this->view([
            'categories' => ArticleCategory::where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }
};
?>


<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Create Article</flux:heading>
            <flux:text class="mt-1">
                Create and manage a new journal article.
            </flux:text>
        </div>

        <flux:button href="{{ route('articles.index') }}" variant="ghost" icon="arrow-left">
            Back to Articles
        </flux:button>
    </div>

    @if (session('success'))
        <flux:badge color="green">{{ session('success') }}</flux:badge>
    @endif

    <form wire:submit="save" class="space-y-6">
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-[#1B1D20] space-y-5">
                    <flux:heading size="lg">Article Content</flux:heading>

                    <flux:input
                        wire:model.live.debounce.500ms="title"
                        label="Article Title"
                        placeholder="Enter article title"
                        required
                    />
                    @error('title') <flux:text color="red">{{ $message }}</flux:text> @enderror

                    <flux:input
                        wire:model.blur="slug"
                        label="URL Slug"
                        placeholder="article-url-slug"
                        required
                    />
                    @error('slug') <flux:text color="red">{{ $message }}</flux:text> @enderror

                    <flux:textarea
                        wire:model="summary"
                        label="Summary"
                        placeholder="Write a short article summary..."
                        rows="3"
                        required
                    />
                    @error('summary') <flux:text color="red">{{ $message }}</flux:text> @enderror

                    <div class="space-y-2">
                        <flux:label>Article Body</flux:label>

                        <div
                            wire:ignore
                            x-data="tiptapEditor($wire)"
                            class="overflow-hidden rounded-lg border border-neutral-300 dark:border-neutral-700"
                        >
                            <div class="flex flex-wrap gap-1 border-b border-neutral-200 p-2 dark:border-neutral-700">
                                <button type="button" @click="editor.chain().focus().toggleBold().run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800"><strong>B</strong></button>
                                <button type="button" @click="editor.chain().focus().toggleItalic().run()" class="rounded px-3 py-2 text-sm italic hover:bg-neutral-100 dark:hover:bg-neutral-800">I</button>
                                <button type="button" @click="editor.chain().focus().toggleHeading({level: 2}).run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800">H2</button>
                                <button type="button" @click="editor.chain().focus().toggleHeading({level: 3}).run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800">H3</button>
                                <button type="button" @click="editor.chain().focus().toggleBulletList().run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800">• List</button>
                                <button type="button" @click="editor.chain().focus().toggleOrderedList().run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800">1. List</button>
                                <button type="button" @click="editor.chain().focus().toggleBlockquote().run()" class="rounded px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800">Quote</button>
                            </div>

                            <div
                                x-ref="editor"
                                class="tiptap-editor min-h-[350px] p-5 text-sm outline-none"
                            ></div>
                        </div>

                        @error('content') <flux:text color="red">{{ $message }}</flux:text> @enderror
                    </div>
                </div>

                <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-[#1B1D20] space-y-5">
                    <flux:heading size="lg">SEO Settings</flux:heading>

                    <flux:input
                        wire:model="meta_title"
                        label="Meta Title"
                        placeholder="SEO title (optional)"
                    />

                    <flux:textarea
                        wire:model="meta_description"
                        label="Meta Description"
                        placeholder="SEO description (optional)"
                        rows="3"
                    />
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-[#1B1D20] space-y-5">
                    <flux:heading size="lg">Publishing</flux:heading>

                    <flux:select wire:model="status" label="Status">
                        <option value="draft">Draft</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="published">Published</option>
                    </flux:select>

                    @if ($status === 'scheduled')
                        <flux:input
                            type="datetime-local"
                            wire:model="scheduled_at"
                            label="Schedule Date"
                        />
                        @error('scheduled_at') <flux:text color="red">{{ $message }}</flux:text> @enderror
                    @endif

                    <flux:select wire:model="category_id" label="Category" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </flux:select>
                    @error('category_id') <flux:text color="red">{{ $message }}</flux:text> @enderror

                    <flux:input
                        wire:model="author_name"
                        label="Author"
                        placeholder="Author name"
                    />
                </div>

                <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-[#1B1D20] space-y-5">
                    <flux:heading size="lg">Cover Image</flux:heading>

                    <input
                        type="file"
                        wire:model="cover_image"
                        accept="image/*"
                        class="block w-full text-sm text-neutral-600 file:mr-3 file:rounded-lg file:border-0 file:bg-neutral-100 file:px-3 file:py-2 file:text-sm dark:text-neutral-300 dark:file:bg-neutral-800"
                    />

                    @error('cover_image') <flux:text color="red">{{ $message }}</flux:text> @enderror

                    <div wire:loading wire:target="cover_image">
                        <flux:text>Uploading image...</flux:text>
                    </div>

                    @if ($cover_image)
                        <img
                            src="{{ $cover_image->temporaryUrl() }}"
                            alt="Cover preview"
                            class="w-full rounded-lg object-cover"
                        />
                    @endif

                    <flux:input
                        wire:model="cover_alt"
                        label="Image Alt Text"
                        placeholder="Describe the image"
                    />
                </div>

                <div class="flex flex-col gap-3">
                    <flux:button type="submit" variant="primary" class="w-full">
                        Save Article
                    </flux:button>

                    <flux:button href="{{ route('articles.index') }}" variant="ghost" class="w-full">
                        Cancel
                    </flux:button>
                </div>
            </div>
        </div>
    </form>
</div>
