<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nota: antes el id arrancaba en 10000001 (startingValue). Con UUID ya no aplica;
        // si necesitas una numeración legible, úsala en repo_code.
        Schema::create('t_client_repository', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('repo_code')->nullable()->unique();
            $table->string('repo_isbn')->nullable()->unique();
            $table->string('repo_title')->nullable();
            $table->string('repo_alias')->nullable();
            $table->string('repo_display')->nullable();
            $table->string('repo_type')->nullable();
            $table->string('repo_format')->nullable();
            $table->string('repo_author')->nullable();
            $table->string('repo_editorial')->nullable();
            $table->year('repo_year')->nullable();
            $table->integer('repo_pages')->nullable();
            $table->string('repo_front_page')->nullable();
            $table->text('repo_details')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('repo_file')->nullable();
            $table->string('repo_categories')->nullable();
            $table->string('repo_tags')->nullable();
            $table->string('repo_size')->nullable();
            $table->boolean('repo_available')->default(true);
            $table->foreignUuid('client_id')->nullable()->constrained('t_clients')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_client_repository');
    }
};
