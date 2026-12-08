<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mismos campos que t_users, salvo:
        //  - sin client_id: un gestor administra toda la plataforma, no una institución;
        //  - sin approval_status / reviewed_*: nadie se registra solo, los crea otro gestor o el seeder;
        //  - enabled arranca en true (en t_users arranca en false porque espera aprobación).
        Schema::create('t_managers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('email')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('email_subscribed')->default(false);
            $table->boolean('enabled')->default(true);
            $table->rememberToken();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->timestamps();
        });

        // Tokens de "olvidé mi contraseña" propios: si un correo existiera en t_users y en t_managers
        // no deben pisarse entre sí.
        Schema::create('t_manager_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_manager_password_reset_tokens');
        Schema::dropIfExists('t_managers');
    }
};
