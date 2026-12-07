<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_careers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('career_name');
            $table->string('career_description');
            $table->string('career_code');
            $table->string('career_alias');
            $table->string('career_display');
            $table->string('career_related');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_careers');
    }
};
