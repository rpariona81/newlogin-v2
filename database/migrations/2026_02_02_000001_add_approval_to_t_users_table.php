<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Estado de la solicitud, separado de "enabled" (acceso):
        //   pending  = nueva solicitud    -> enabled = false
        //   approved = aprobado           -> enabled = true (false si el admin lo suspende)
        //   rejected = solicitud rechazada -> enabled = false
        Schema::table('t_users', function (Blueprint $table) {
            $table->string('approval_status', 20)->default('pending')->after('enabled')->index();
            $table->timestamp('reviewed_at')->nullable()->after('approval_status');
            $table->foreignUuid('reviewed_by')->nullable()->after('reviewed_at')
                ->constrained('t_users')->nullOnDelete();
        });

        // Los usuarios que ya estaban habilitados (ej. el admin sembrado) pasan a "approved"
        DB::table('t_users')->where('enabled', true)->update(['approval_status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('t_users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['reviewed_at', 'approval_status']);
        });
    }
};
