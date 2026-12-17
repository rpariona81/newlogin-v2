<?php

namespace App\Support;

use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use RuntimeException;

/**
 * Maneja el esquema PostgreSQL asignado a cada cliente.
 *
 * Las tablas por cliente (usuarios/roles/ofertas/repositorio/vistas) viven en el schema
 * indicado por t_clients.client_schemadb. Las tablas globales (clientes, ebooks, catálogos, etc.)
 * permanecen en "public". Se usa search_path = "<schema>,public" para resolver ambas.
 */
class ClientSchema
{
    /** Tablas que se almacenan por esquema de cliente. */
    public const TABLES = [
        't_users',
        't_roles',
        't_role_user',
        'password_reset_tokens',
        't_offer_clients',
        't_client_repository',
        't_ebooks_views',
    ];

    public static function isValidName(?string $schema): bool
    {
        // Permite guiones (ej.: c01-alfa01). Se usa como identificador citado en PostgreSQL.
        return is_string($schema) && preg_match('/^[a-z][a-z0-9_-]*$/', $schema) === 1;
    }

    public static function assertValid(?string $schema): string
    {
        if (! self::isValidName($schema)) {
            throw new RuntimeException('Schema de cliente inválido.');
        }

        return $schema;
    }

    /** Activa el schema del cliente para la conexión actual (search_path). */
    public static function set(?string $schema): void
    {
        $schema = self::assertValid($schema);
        // search_path no acepta bindings; el nombre ya fue validado estrictamente.
        DB::statement("SET search_path TO \"{$schema}\", public");
    }

    /** Vuelve al esquema público (útil en workers de larga vida / tests). */
    public static function reset(): void
    {
        DB::statement('SET search_path TO public');
    }

    /** Crea el schema si no existe y provisiona las tablas requeridas. */
    public static function provision(string $schema): void
    {
        $schema = self::assertValid($schema);
        DB::statement("CREATE SCHEMA IF NOT EXISTS \"{$schema}\"");
        self::set($schema);
        self::ensureTables($schema);
    }

    /** Crea las tablas por cliente dentro del schema activo si faltan. */
    public static function ensureTables(string $schema): void
    {
        $schema = self::assertValid($schema);

        if (! Schema::hasTable('t_roles')) {
            Schema::create('t_roles', function (Blueprint $table) {
                $table->id();
                $table->string('rolename', 125)->unique();
                $table->string('roledisplay');
                $table->string('guard_name', 125);
                $table->boolean('available')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('t_users')) {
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
                $table->boolean('enabled')->default(false);
                $table->string('approval_status', 20)->default('pending')->index();
                $table->timestamp('reviewed_at')->nullable();
                $table->foreignUuid('reviewed_by')->nullable();
                $table->rememberToken();
                $table->dateTime('last_login_at')->nullable();
                $table->string('last_login_ip', 45)->nullable();
                // client_id referencia a t_clients en public; se guarda como uuid sin FK cross-schema rígida.
                $table->uuid('client_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('t_role_user')) {
            Schema::create('t_role_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('role_id')->constrained('t_roles')->cascadeOnDelete();
                $table->foreignUuid('user_id')->constrained('t_users')->cascadeOnDelete();
                $table->boolean('verified')->default(true);
                $table->timestamps();
                $table->unique(['role_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('t_offer_clients')) {
            Schema::create('t_offer_clients', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('client_id')->index();
                $table->string('career_offered_code')->nullable();
                $table->string('career_offered');
                $table->string('level_offered')->nullable();
                $table->string('career_timeframe')->nullable();
                $table->string('knowledge_area')->nullable();
                $table->foreignUuid('career_id')->nullable()->constrained('t_careers')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('t_client_repository')) {
            Schema::create('t_client_repository', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('repo_code')->nullable();
                $table->string('repo_isbn')->nullable();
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
                $table->uuid('client_id')->nullable()->index();
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['client_id', 'repo_isbn']);
            });
        }

        if (! Schema::hasTable('t_ebooks_views')) {
            Schema::create('t_ebooks_views', function (Blueprint $table) {
                $table->id();
                $table->uuid('client_id')->index();
                $table->foreignUuid('ebook_id')->nullable()->constrained('t_ebooks')->cascadeOnDelete();
                $table->foreignUuid('repository_id')->nullable()->constrained('t_client_repository')->cascadeOnDelete();
                $table->foreignUuid('user_id')->constrained('t_users')->cascadeOnDelete();
                $table->boolean('viewed')->default(true);
                $table->timestamps();
            });
        }

        self::seedDefaultRoles();
    }

    /** Roles base por schema (igual que el sistema espera). */
    public static function seedDefaultRoles(): void
    {
        if (! Schema::hasTable('t_roles')) {
            return;
        }

        $now = now();
        $defaults = [
            ['rolename' => 'admin', 'roledisplay' => 'Administrador', 'guard_name' => 'admin', 'available' => true],
            ['rolename' => 'user', 'roledisplay' => 'Usuario', 'guard_name' => 'user', 'available' => true],
        ];

        foreach ($defaults as $role) {
            $exists = DB::table('t_roles')->where('rolename', $role['rolename'])->exists();
            if (! $exists) {
                DB::table('t_roles')->insert($role + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    /** Resuelve y activa el schema del cliente; retorna el cliente. */
    public static function setForClient(Client $client): Client
    {
        if (blank($client->client_schemadb)) {
            throw new RuntimeException('El cliente no tiene schema configurado.');
        }

        self::set($client->client_schemadb);
        self::ensureTables($client->client_schemadb);

        return $client;
    }

    /** Ejecuta un callback en el schema del cliente y restaura el schema previo. */
    public static function runFor(Client $client, callable $callback): mixed
    {
        $previous = DB::selectOne("SHOW search_path");
        $previousPath = $previous->search_path ?? 'public';
        self::setForClient($client);
        try {
            return $callback($client);
        } finally {
            DB::statement('SET search_path TO ' . self::quoteSearchPath($previousPath));
        }
    }

    private static function quoteSearchPath(string $path): string
    {
        // search_path viene como 'schema, public' o similar; rearmamos de forma segura.
        $parts = array_map('trim', explode(',', $path));
        $safe = [];
        foreach ($parts as $part) {
            $part = trim($part, "\"' ");
            if ($part === '') {
                continue;
            }
            if ($part === 'public' || self::isValidName($part)) {
                $safe[] = '"' . $part . '"';
            }
        }

        return $safe ? implode(', ', $safe) : '"public"';
    }

    /** Busca cliente por host (subdominio) y activa su schema. */
    public static function setForHost(string $host): ?Client
    {
        $client = Client::where('client_subdomain', $host)->where('status', true)->first();

        if (! $client || blank($client->client_schemadb)) {
            return null;
        }

        self::set($client->client_schemadb);
        // Provisiona de forma idempotente por si el schema existe pero faltan tablas.
        self::ensureTables($client->client_schemadb);

        return $client;
    }
}
