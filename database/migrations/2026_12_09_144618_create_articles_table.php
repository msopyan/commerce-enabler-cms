<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            // Article identity
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary');

            // Article content
            $table->longText('content');

            // Category
            $table->foreignId('category_id')
                ->constrained('article_categories')
                ->restrictOnDelete();

            // Cover image
            $table->string('cover_image');
            $table->string('cover_alt')->nullable();

            // Author
            $table->string('author_name')->nullable();

            // Publishing
            $table->enum('status', ['draft', 'scheduled', 'published'])
                ->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();

            // Audit
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
