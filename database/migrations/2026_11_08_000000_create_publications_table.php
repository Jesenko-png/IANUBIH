<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 30);
            $table->string('slug')->unique();
            $table->string('title_bs');
            $table->string('title_en')->nullable();
            $table->text('description_bs')->nullable();
            $table->text('description_en')->nullable();
            $table->string('author_bs')->nullable();
            $table->string('author_en')->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->string('volume', 50)->nullable();
            $table->string('issue', 50)->nullable();
            $table->string('cover_image_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['category', 'status', 'published_at'], 'idx_publications_listing');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
