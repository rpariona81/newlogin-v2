<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * En CI3 estos datos salían de variables de entorno (CLIENT_PHONE, CLIENT_COUNTRY,
     * CLIENT_COMMUNICATION, CLIENT_MAXUSERS, CLIENT_TIME_ATTENTION), es decir, una instalación por
     * institución. En esta aplicación hay varios clientes en la misma base, así que son columnas.
     */
    public function up(): void
    {
        Schema::table('t_clients', function (Blueprint $table) {
            $table->string('client_phone', 30)->nullable()->after('client_weburl');
            $table->string('client_country', 100)->nullable()->after('client_phone');
            $table->string('client_communication')->nullable()->after('client_country');
            $table->unsignedInteger('client_max_users')->nullable()->after('client_date_license'); // licencia
            $table->string('client_attention_time', 50)->nullable()->after('client_max_users');   // "48 horas"
        });
    }

    public function down(): void
    {
        Schema::table('t_clients', function (Blueprint $table) {
            $table->dropColumn([
                'client_phone', 'client_country', 'client_communication',
                'client_max_users', 'client_attention_time',
            ]);
        });
    }
};
