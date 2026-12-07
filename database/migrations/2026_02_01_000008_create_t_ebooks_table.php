<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_ebooks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ebook_code')->nullable()->unique();
            $table->string('ebook_isbn')->nullable()->unique();
            $table->string('ebook_title')->nullable();
            $table->string('ebook_alias')->nullable();
            $table->string('ebook_display')->nullable();
            $table->string('ebook_type')->nullable();
            $table->string('ebook_format')->nullable();
            $table->string('ebook_author')->nullable();
            $table->string('ebook_editorial')->nullable();
            $table->year('ebook_year')->nullable();
            $table->integer('ebook_pages')->nullable();
            $table->string('ebook_front_page')->nullable();
            $table->text('ebook_details')->nullable();
            $table->string('ebook_url')->nullable();
            $table->string('ebook_file')->nullable();
            $table->string('ebook_categories')->nullable();
            $table->string('ebook_tags')->nullable();
            $table->string('ebook_size')->nullable();
            $table->boolean('ebook_available')->default(true);
            $table->foreignUuid('catalog_id')->nullable()->constrained('t_catalogs')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_ebooks');
    }
};
