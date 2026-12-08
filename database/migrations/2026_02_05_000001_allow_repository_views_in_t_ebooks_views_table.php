<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * En CI3 el catálogo del usuario mezcla libros del catálogo global con documentos del repositorio
     * del cliente, y la lectura de ambos se guardaba en la misma tabla con "ebook_id" (que en el caso de
     * un documento era en realidad el id de un repositorio). Con claves foráneas eso no se puede: ahora
     * cada lectura apunta a un libro (ebook_id) O a un documento (repository_id).
     */
    public function up(): void
    {
        Schema::table('t_ebooks_views', function (Blueprint $table) {
            $table->dropForeign(['ebook_id']);
        });

        Schema::table('t_ebooks_views', function (Blueprint $table) {
            $table->uuid('ebook_id')->nullable()->change();
            $table->foreign('ebook_id')->references('id')->on('t_ebooks')->cascadeOnDelete();

            $table->foreignUuid('repository_id')->nullable()->after('ebook_id')
                ->constrained('t_client_repository')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        DB::table('t_ebooks_views')->whereNull('ebook_id')->delete();

        Schema::table('t_ebooks_views', function (Blueprint $table) {
            $table->dropConstrainedForeignId('repository_id');
            $table->dropForeign(['ebook_id']);
        });

        Schema::table('t_ebooks_views', function (Blueprint $table) {
            $table->uuid('ebook_id')->nullable(false)->change();
            $table->foreign('ebook_id')->references('id')->on('t_ebooks')->cascadeOnDelete();
        });
    }
};
