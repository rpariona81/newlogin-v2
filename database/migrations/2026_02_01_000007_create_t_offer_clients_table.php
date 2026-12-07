<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_offer_clients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('client_id')->constrained('t_clients')->cascadeOnDelete();
            $table->string('career_offered_code')->nullable();
            $table->string('career_offered');
            $table->string('level_offered')->nullable();
            $table->string('career_timeframe')->nullable();
            $table->string('knowledge_area')->nullable();
            $table->foreignUuid('career_id')->nullable()->constrained('t_careers')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_offer_clients');
    }
};
