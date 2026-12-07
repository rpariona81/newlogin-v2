<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_client_ebook', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('client_id')->constrained('t_clients')->cascadeOnDelete();
            $table->foreignUuid('ebook_id')->constrained('t_ebooks')->cascadeOnDelete();
            $table->string('client_ebook_categories')->nullable();
            $table->string('client_ebook_tags')->nullable();
            $table->boolean('authorized')->default(true);
            $table->timestamps();

            $table->unique(['client_id', 'ebook_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_client_ebook');
    }
};
