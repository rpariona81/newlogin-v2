<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_ebooks_views', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('client_id')->constrained('t_clients')->cascadeOnDelete();
            $table->foreignUuid('ebook_id')->constrained('t_ebooks')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('t_users')->cascadeOnDelete();
            $table->boolean('viewed')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_ebooks_views');
    }
};
