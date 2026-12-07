<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pocos registros fijos (admin, user): se mantiene bigint.
        Schema::create('t_roles', function (Blueprint $table) {
            $table->id();
            $table->string('rolename', 125)->unique();
            $table->string('roledisplay');
            $table->string('guard_name', 125); // se usa como prefijo de ruta: admin, user
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_roles');
    }
};
