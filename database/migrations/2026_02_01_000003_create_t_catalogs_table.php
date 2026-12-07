<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_catalogs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('catalog_name')->unique();
            $table->string('catalog_description')->nullable();
            $table->string('catalog_alias');
            $table->string('catalog_display')->nullable();
            $table->string('catalog_code')->nullable()->unique();
            $table->string('catalog_ico')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_catalogs');
    }
};
