<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Datos de prueba: php artisan db:seed --class=RepositoryDemoSeeder
 * Idempotente (usa repo_alias = "demo-N" como clave). Para el cliente principal crea 30 cupos
 * (2 páginas de 15):
 *   1-6   con datos y un PDF de ejemplo      (prueba de visor y descarga)
 *   7-18  con datos pero sin archivo
 *   19-30 vacíos: "Disponible para editar"
 * y 2 cupos con PDF de OTRO cliente (sus URLs deben dar 404 desde el panel del cliente principal).
 */
class RepositoryDemoSeeder extends Seeder
{
    private const TITLES = [
        'Reglamento Institucional', 'Plan de Estudios', 'Manual del Estudiante', 'Guía de Laboratorio',
        'Silabo de Matemática', 'Memoria Anual', 'Protocolo de Seguridad', 'Catálogo de Servicios',
        'Guía de Prácticas Preprofesionales', 'Manual de Calidad', 'Calendario Académico', 'Código de Ética',
        'Plan Estratégico', 'Guía de Titulación', 'Manual de Convivencia', 'Informe de Autoevaluación',
        'Guía de Biblioteca', 'Manual de Tutoría',
    ];

    private const TAGS = ['normativa', 'académico', 'gestión', 'seguridad', 'calidad'];

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('RepositoryDemoSeeder es solo para entornos de prueba.');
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

        for ($i = 1; $i <= 30; $i++) {
            $this->slot($client->id, $i, withData: $i <= 18, withFile: $i <= 6);
        }

        $this->slot($other->id, 101, withData: true, withFile: true);
        $this->slot($other->id, 102, withData: true, withFile: true);

        $this->command?->info("Repositorios de prueba listos para «{$client->client_display}»: 30 cupos (2 páginas de 15).");
        $this->command?->info('Para probar el aislamiento, abre por URL el detalle de un cupo del cliente B: debe dar 404.');
    }

    private function slot(string $clientId, int $n, bool $withData, bool $withFile): void
    {
        $alias = 'demo-' . $n;

        $repo = ClientRepository::where('client_id', $clientId)->where('repo_alias', $alias)->first()
            ?? new ClientRepository();

        // client_id se asigna de forma explícita (no es asignable en masa)
        $repo->client_id = $clientId;
        $repo->repo_alias = $alias;
        $repo->repo_available = true;

        if ($withData) {
            $title = self::TITLES[($n - 1) % count(self::TITLES)];
            $repo->fill([
                'repo_title' => $title,
                'repo_display' => $title,
                'repo_author' => 'Equipo institucional',
                'repo_editorial' => 'Publicación interna',
                'repo_year' => 2015 + $n % 10,
                'repo_pages' => 20 + ($n * 13) % 180,
                'repo_tags' => $n % 5 === 0 ? null : implode(',', array_unique([
                    self::TAGS[$n % count(self::TAGS)],
                    self::TAGS[($n + 2) % count(self::TAGS)],
                ])),
            ]);
        }

        if ($withFile && ! $repo->repo_file) {
            $disk = config('newlogin.repository.disk', 'local');
            $path = 'repositories/' . $clientId . '/' . Str::uuid() . '.pdf';
            $pdf = $this->samplePdf($repo->repo_title ?? 'Documento de prueba');

            Storage::disk($disk)->put($path, $pdf);

            $repo->fill(['repo_file' => $path, 'repo_size' => (string) strlen($pdf), 'repo_format' => 'PDF']);
            $repo->repo_code = 'REP-DEMO' . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
        }

        $repo->save();
    }

    /** PDF mínimo de una página, válido, con el título como texto. */
    private function samplePdf(string $title): string
    {
        $text = preg_replace('/[^\x20-\x7E]/', '?', $title);
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 18 Tf 72 720 Td ({$text}) Tj ET";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $i => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n{$body}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf . 'trailer' . "\n" . '<< /Size ' . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
