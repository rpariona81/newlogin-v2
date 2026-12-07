<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $client = Client::firstOrCreate(
            ['client_subdomain' => env('SEED_CLIENT_SUBDOMAIN', 'localhost')],
            [
                'client_name' => env('SEED_CLIENT_NAME', 'Cliente principal'),
                'client_display' => env('SEED_CLIENT_NAME', 'Cliente principal'),
                'client_email' => env('SEED_CLIENT_EMAIL', 'cliente@example.com'),
            ]
        );

        $email = env('SEED_ADMIN_EMAIL');
        $password = env('SEED_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new \RuntimeException(
                'Faltan SEED_ADMIN_EMAIL y/o SEED_ADMIN_PASSWORD en el .env. '
                . 'Si ya los agregaste, ejecuta "php artisan config:clear" y revisa que la contraseña '
                . 'esté entre comillas si tiene #, espacios o $.'
            );
        }

        $admin = User::where('email', $email)->first() ?? new User();

        $admin->fill([
            'firstname' => 'Administrador',
            'lastname' => 'Sistema',
            'email' => $email,
            'password' => $password, // el cast 'hashed' la encripta
        ]);
        $admin->forceFill([
            'enabled' => true,
            'approval_status' => User::STATUS_APPROVED,
            'email_subscribed' => true,
            'client_id' => $client->id,
        ])->save();

        $admin->roles()->syncWithoutDetaching([Role::where('rolename', 'admin')->firstOrFail()->id]);

        $this->command?->info("Administrador listo: {$admin->email}");
    }
}
