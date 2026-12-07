<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('email')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('email_subscribed')->default(false);
            $table->boolean('enabled')->default(false); // los registros nuevos quedan pendientes de aprobación
            $table->rememberToken();                    // SOLO para "Recordarme". Nunca guardar contraseñas aquí.
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->foreignUuid('client_id')->nullable()->constrained('t_clients')->nullOnDelete();
            $table->timestamps();
        });

        // Tabla de sesiones de Laravel (SESSION_DRIVER=database, SESSION_TABLE=t_sessions)
        Schema::create('t_sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Tabla que usa el "olvidé mi contraseña" de Laravel
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('t_sessions');
        Schema::dropIfExists('t_users');
    }
};
