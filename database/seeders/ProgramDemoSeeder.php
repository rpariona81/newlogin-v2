<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\OfferClient;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba: php artisan db:seed --class=ProgramDemoSeeder
 * Idempotente. Crea 22 programas para el cliente principal (2 páginas de 15) y 2 de otro cliente
 * (no deben verse ni poder editarse desde el panel del cliente principal).
 */
class ProgramDemoSeeder extends Seeder
{
    private const PROGRAMS = [
        'Administración de Empresas', 'Contabilidad', 'Enfermería Técnica', 'Computación e Informática',
        'Mecánica de Producción', 'Electricidad Industrial', 'Electrónica Industrial', 'Farmacia Técnica',
        'Laboratorio Clínico', 'Producción Agropecuaria', 'Industrias Alimentarias', 'Guía Oficial de Turismo',
        'Gastronomía', 'Construcción Civil', 'Topografía', 'Marketing y Ventas',
        'Secretariado Ejecutivo', 'Diseño Gráfico', 'Mecatrónica Automotriz', 'Minería y Metalurgia',
        'Educación Inicial', 'Seguridad y Salud en el Trabajo',
    ];

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('ProgramDemoSeeder es solo para entornos de prueba.');
        }

        $client = Client::where('client_subdomain', env('SEED_CLIENT_SUBDOMAIN', 'localhost'))->first()
            ?? Client::first();

        if (! $client) {
            throw new \RuntimeException('No hay ningún cliente. Ejecuta primero: php artisan db:seed');
        }

        $other = Client::firstOrCreate(
            ['client_subdomain' => 'otro-cliente.test'],
            [
                'client_name' => 'Cliente de prueba B',
                'client_display' => 'Cliente de prueba B',
                'client_email' => 'cliente-b@example.com',
            ]
        );

        foreach (self::PROGRAMS as $i => $name) {
            $this->upsert($client->id, (string) ($i + 1), $name);
        }

        $this->upsert($other->id, '1', 'Programa de otro cliente (no debe verse)');
        $this->upsert($other->id, '2', 'Otro programa de otro cliente');

        $this->command?->info('Programas de prueba listos: ' . count(self::PROGRAMS) . " para «{$client->client_display}» (2 páginas de 15).");
    }

    private function upsert(string $clientId, string $code, string $name): void
    {
        // client_id no es asignable en masa, por eso se usa forceFill
        $program = OfferClient::where('client_id', $clientId)->where('career_offered_code', $code)->first()
            ?? new OfferClient();

        $program->forceFill([
            'client_id' => $clientId,
            'career_offered_code' => $code,
            'career_offered' => $name,
        ])->save();
    }
}
