<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('t_roles')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('t_users')->cascadeOnDelete();
            $table->boolean('verified')->default(true);
            $table->timestamps();

            $table->unique(['role_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_role_user');
    }
};
