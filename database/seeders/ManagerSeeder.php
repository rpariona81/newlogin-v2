<?php

namespace Database\Seeders;

use App\Models\Manager;
use Illuminate\Database\Seeder;

/**
 * Crea (o actualiza) el primer super administrador:
 *     php artisan db:seed --class=ManagerSeeder
 * Variables en .env: SEED_MANAGER_EMAIL y SEED_MANAGER_PASSWORD (la contraseña entre comillas dobles si
 * tiene #, espacios o $). No está en DatabaseSeeder a propósito.
 */
class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SEED_MANAGER_EMAIL');
        $password = env('SEED_MANAGER_PASSWORD');

        if (! $email || ! $password) {
            throw new \RuntimeException(
                'Faltan SEED_MANAGER_EMAIL y/o SEED_MANAGER_PASSWORD en el .env. '
                . 'Si ya los agregaste, ejecuta "php artisan config:clear" y revisa que la contraseña '
                . 'esté entre comillas dobles si tiene #, espacios o $.'
            );
        }

        $manager = Manager::where('email', $email)->first() ?? new Manager();

        $manager->fill([
            'firstname' => 'Super',
            'lastname' => 'Administrador',
            'email' => $email,
            'password' => $password, // el cast 'hashed' la encripta
        ]);
        $manager->forceFill(['enabled' => true])->save();

        $this->command?->info("Super administrador listo: {$manager->email}");
    }
}
