<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Client;
use App\Models\Ebook;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Datos de prueba para el catálogo. Ejecutar con:
 *     php artisan db:seed --class=EbookDemoSeeder
 *
 * Es idempotente (se puede repetir sin duplicar libros) y NO se agrega a DatabaseSeeder
 * a propósito: son datos de ejemplo, no para producción.
 *
 * Qué crea (con el cliente de SEED_CLIENT_SUBDOMAIN, o el primer cliente):
 *   - 55 libros DEMO-0001..0055 vinculados al cliente:
 *       * 5 no disponibles (ebook_available = false)     -> no salen en el listado
 *       * 4 con autorización retirada (authorized = false) -> no salen en el listado
 *       * 46 visibles                                      -> 4 páginas de 15
 *       * algunos sin etiquetas, otros con 1 a 3
 *   - 8 libros DEMO-B-01..08 que pertenecen SOLO a otro cliente (prueba de aislamiento).
 *   - 3 libros DEMO-X-1..3 sin ningún cliente.
 */
class EbookDemoSeeder extends Seeder
{
    private const SAMPLE_PDF = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';

    private const PREFIXES = ['Introducción a', 'Fundamentos de', 'Historia de', 'Manual de', 'Teoría de', 'Práctica de', 'Guía de', 'Principios de'];

    private const TOPICS = [
        'la Programación', 'las Matemáticas', 'la Literatura Peruana', 'la Física', 'la Economía',
        'la Pedagogía', 'el Derecho Civil', 'la Química', 'la Astronomía', 'la Filosofía',
        'el Arte Moderno', 'las Bases de Datos', 'la Estadística', 'la Geografía', 'la Biología',
    ];

    private const AUTHORS = [
        'Ana Quispe Rojas', 'Luis Mendoza Paredes', 'Carmen Huamán Díaz', 'Jorge Salazar Vega',
        'Rosa Flores Chávez', 'Miguel Torres Castillo', 'Lucía Ramírez Soto', 'Pedro Cárdenas Luna',
        'Elena Vargas Ríos', 'Raúl Gutiérrez Mora', 'Marta Delgado Ponce', 'Andrés Núñez Campos',
    ];

    private const PUBLISHERS = ['Editorial Andina', 'Ediciones del Pacífico', 'Fondo Académico', 'Editorial Horizonte', 'Ediciones Universitarias'];

    private const TAG_POOL = ['literatura', 'ciencia', 'historia', 'tecnología', 'educación', 'arte', 'matemática', 'derecho'];

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('EbookDemoSeeder es solo para entornos de prueba.');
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

        $catalogs = $this->catalogs();

        // 1) Libros del cliente principal
        for ($i = 1; $i <= 55; $i++) {
            $ebook = $this->ebook('DEMO-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT), $i, $catalogs, available: $i % 11 !== 0);

            $client->ebooks()->syncWithoutDetaching([
                $ebook->id => [
                    'authorized' => $i % 13 !== 0,
                    'client_ebook_tags' => $this->tags($i),
                ],
            ]);
        }

        // 2) Libros de OTRO cliente: no deben verse desde el panel del cliente principal
        for ($i = 1; $i <= 8; $i++) {
            $ebook = $this->ebook('DEMO-B-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT), 100 + $i, $catalogs);

            $other->ebooks()->syncWithoutDetaching([
                $ebook->id => ['authorized' => true, 'client_ebook_tags' => 'cliente-b'],
            ]);
        }

        // 3) Libros sin ningún cliente
        for ($i = 1; $i <= 3; $i++) {
            $this->ebook('DEMO-X-' . $i, 200 + $i, $catalogs);
        }

        $visible = Ebook::authorizedFor($client->id)->where('ebook_available', true)->count();

        $this->command?->info("Libros de prueba listos. Visibles para «{$client->client_display}»: {$visible} (4 páginas de 15).");
        $this->command?->info('Para probar el aislamiento, abre por URL un libro DEMO-B-xx: debe dar 404.');
    }

    /** @return Collection<int, Catalog> */
    private function catalogs(): Collection
    {
        return collect(['Literatura', 'Ciencias', 'Historia', 'Tecnología', 'Educación'])
            ->map(fn (string $name, int $i) => Catalog::firstOrCreate(
                ['catalog_name' => $name],
                [
                    'catalog_alias' => Str::slug($name),
                    'catalog_display' => $name,
                    'catalog_code' => 'CAT-' . ($i + 1),
                    'catalog_description' => "Libros de {$name} (datos de prueba).",
                ]
            ))
            ->values();
    }

    private function ebook(string $code, int $n, Collection $catalogs, bool $available = true): Ebook
    {
        $title = self::PREFIXES[($n - 1) % count(self::PREFIXES)] . ' ' . self::TOPICS[($n - 1) % count(self::TOPICS)];

        return Ebook::updateOrCreate(
            ['ebook_code' => $code],
            [
                'ebook_title' => $title,
                'ebook_alias' => Str::slug($title) . '-' . $n,
                'ebook_display' => $title,
                'ebook_type' => 'Libro',
                'ebook_format' => 'PDF',
                'ebook_author' => self::AUTHORS[$n % count(self::AUTHORS)],
                'ebook_editorial' => self::PUBLISHERS[$n % count(self::PUBLISHERS)],
                'ebook_year' => 1990 + ($n * 7) % 35,
                'ebook_pages' => 80 + ($n * 37) % 520,
                'ebook_details' => "<p>Libro de ejemplo número {$n} para probar el catálogo.</p>"
                    . '<p>Incluye una descripción en dos párrafos para verificar cómo se muestra el texto.</p>',
                'ebook_url' => $n % 5 === 0 ? self::SAMPLE_PDF : null,
                'ebook_tags' => self::TAG_POOL[$n % count(self::TAG_POOL)],
                'ebook_available' => $available,
                'catalog_id' => $catalogs[$n % $catalogs->count()]->id,
            ]
        );
    }

    /** Etiquetas del cliente: algunos libros sin etiquetas y otros con 1 a 3. */
    private function tags(int $n): ?string
    {
        if ($n % 7 === 0) {
            return null;
        }

        $tags = [];

        for ($k = 0; $k < 1 + $n % 3; $k++) {
            $tags[] = self::TAG_POOL[($n + $k * 3) % count(self::TAG_POOL)];
        }

        return implode(',', array_unique($tags));
    }
}