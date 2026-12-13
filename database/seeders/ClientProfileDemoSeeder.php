<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

/**
 * Completa los datos del cliente principal para probar la pantalla de información:
 *     php artisan db:seed --class=ClientProfileDemoSeeder
 * Cambia client_date_license para ver los distintos estados (vigente, por vencer, vencida)
 * y client_max_users para ver la barra de uso (verde/azul, amarilla a partir del 80 %, roja al 100 %).
 */
class ClientProfileDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('ClientProfileDemoSeeder es solo para entornos de prueba.');
        }

        $client = Client::where('client_subdomain', env('SEED_CLIENT_SUBDOMAIN', 'localhost'))->first()
            ?? Client::first();

        if (! $client) {
            throw new \RuntimeException('No hay ningún cliente. Ejecuta primero: php artisan db:seed');
        }

        $client->fill([
            'client_ruc_uid' => $client->client_ruc_uid ?? '20993456789',
            'client_phone' => '+51 1 555 4400',
            'client_country' => 'Perú',
            'client_communication' => 'Correo electrónico',
            'client_weburl' => 'nuevocliente.edu.pe',
            'client_date_license' => now()->addDays(90)->toDateString(),
            'client_max_users' => 100,
            'client_attention_time' => '48 horas',
        ])->save();

        $this->command?->info("Datos de prueba cargados para «{$client->client_display}».");
    }
}
