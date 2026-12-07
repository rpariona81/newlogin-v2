<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // El ISBN era único en TODA la tabla: dos clientes no podían registrar el mismo libro y el
        // aviso de "ya existe" revelaba lo que tiene otro cliente. Ahora es único por cliente.
        Schema::table('t_client_repository', function (Blueprint $table) {
            $table->dropUnique(['repo_isbn']);
            $table->unique(['client_id', 'repo_isbn']);
        });
    }

    public function down(): void
    {
        Schema::table('t_client_repository', function (Blueprint $table) {
            $table->dropUnique(['client_id', 'repo_isbn']);
            $table->unique('repo_isbn');
        });
    }
};
