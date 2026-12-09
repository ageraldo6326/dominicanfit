<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use UnexpectedValueException;

class RepdbCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('data/repdb-catalogo.json');
        if (! is_readable($file)) {
            throw new UnexpectedValueException("Falta el catálogo en {$file}.");
        }

        $catalog = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        $exercises = $catalog['exercises'] ?? null;
        if (($catalog['source'] ?? null) !== 'repdb-free'
            || ($catalog['schema_version'] ?? null) !== 3
            || ! is_array($exercises)
            || ! array_is_list($exercises)
            || $exercises === []
            || ! is_array($catalog['muscles'] ?? null)
            || ! is_array($catalog['equipment'] ?? null)
            || ! in_array('es', $catalog['locales'] ?? [], true)) {
            throw new UnexpectedValueException('Catálogo RepDB inválido o sin español.');
        }

        $rows = [];
        $encode = static fn (mixed $value): string => json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        foreach ($exercises as $index => $item) {
            $id = $item['id'] ?? null;
            if (! is_string($id) || ! preg_match('/^[a-z0-9_-]{1,128}$/D', $id) || isset($rows[$id])) {
                throw new UnexpectedValueException("Identificador inválido o duplicado en la posición {$index}.");
            }

            $row = [
                'repdb_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            foreach (['name_es', 'description_es', 'category', 'body_part', 'difficulty', 'force_type', 'mechanic'] as $field) {
                if (! is_string($item[$field] ?? null) || trim($item[$field]) === '') {
                    throw new UnexpectedValueException("Falta {$field} en {$id}.");
                }
                $row[$field] = $item[$field];
            }

            foreach (['is_bodyweight', 'is_unilateral'] as $field) {
                if (! is_bool($item[$field] ?? null)) {
                    throw new UnexpectedValueException("Indicador inválido en {$id}.");
                }
                $row[$field] = $item[$field];
            }

            $row['equipment'] = $item['equipment'] ?? null;
            if ($row['equipment'] !== null && ! is_string($row['equipment'])) {
                throw new UnexpectedValueException("Equipo inválido en {$id}.");
            }

            foreach (['goals', 'instructions_es', 'tips_es', 'primary_muscles', 'secondary_muscles',
                'additional_required_equipment', 'equipment_alternatives'] as $field) {
                $values = $item[$field] ?? [];
                if (! is_array($values) || ! array_is_list($values) || count(array_filter($values, 'is_string')) !== count($values)) {
                    throw new UnexpectedValueException("Lista inválida en {$id} ({$field}).");
                }
                $row[$field] = $encode($values);
            }

            if (! is_array($item['images'] ?? null)
                || ! in_array($item['images']['flat'] ?? null, [['start', 'peak'], ['main']], true)) {
                throw new UnexpectedValueException("Imágenes inválidas en {$id}.");
            }
            $row['images'] = $encode($item['images']);
            $row['source_data'] = $encode($item);
            $rows[$id] = $row;
        }

        $metadata = $catalog;
        unset($metadata['exercises']);
        $catalogTimestamp = now();

        DB::transaction(function () use ($rows, $metadata, $catalogTimestamp, $encode): void {
            DB::table('repdb_catalogs')->upsert([[
                'source' => 'repdb-free',
                'metadata' => $encode($metadata),
                'created_at' => $catalogTimestamp,
                'updated_at' => $catalogTimestamp,
            ]], ['source'], ['metadata', 'updated_at']);

            foreach (array_chunk($rows, 30) as $batch) {
                DB::table('repdb_exercises')->upsert(
                    $batch,
                    ['repdb_id'],
                    array_values(array_diff(array_keys($batch[0]), ['repdb_id', 'created_at']))
                );
            }
        });
    }
}
