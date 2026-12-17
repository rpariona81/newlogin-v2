<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('t_clients', function (Blueprint $table) {
            $table->string('client_schemadb', 63)->nullable()->unique()->after('client_subdomain');
        });
    }

    public function down(): void
    {
        Schema::table('t_clients', function (Blueprint $table) {
            $table->dropUnique(['client_schemadb']);
            $table->dropColumn('client_schemadb');
        });
    }
};
