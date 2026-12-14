<?php

declare(strict_types=1);

namespace App\Support\DominicanFit;

use RuntimeException;

final class GuiaDescanso
{
    private const FUENTES = [
        'www.cdc.gov', 'www.nhlbi.nih.gov', 'www.nhs.uk', 'medlineplus.gov',
        'www.nccih.nih.gov', 'www.cochrane.org', 'www.nhtsa.gov', 'www.fda.gov',
    ];

    private const ICONOS = [
        'paso0' => 'M7 2h10q2 0 2 2v16q0 2-2 2H7q-2 0-2-2V4q0-2 2-2M11 18h2',
        'paso1' => 'M15 5l4 4M5 15L17 3a2 2 0 0 1 3 3L8 18l-5 1 2-4ZM3 22h18',
        'paso2' => 'M3 18V7m0 8h18v3m-18-3V9h6v5m1-4h8q3 0 3 3v2',
        'tema-horas' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 6v6l4 2',
        'tema-ejercicio' => 'M2 10v4m3-8v12m3-8v4m8-4v4m3-8v12m3-8v4M8 12h8',
        'tema-alimentacion' => 'M3 3v6q3 4 6 0V3M6 3v18M19 21V3q-6 3-5 11h5',
        'tema-estres' => 'M2 8h13a3 3 0 1 0-3-3M4 12h15a3 3 0 1 1-3 3M3 16h6a3 3 0 1 1-3 3',
        'tema-celular' => 'M7 2h10q2 0 2 2v16q0 2-2 2H7q-2 0-2-2V4q0-2 2-2M11 18h2',
        'tema-infusiones' => 'M3 9h14v5a7 7 0 0 1-14 0zM17 10h2a3 3 0 0 1 0 6h-2M7 3v2M12 3v2',
        'tema-musica' => 'M9 17V6l12-3v12M9 17a3 3 0 1 1-6 0 3 3 0 0 1 6 0M21 15a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
        'tema-habitos' => 'M17 12a5 5 0 1 1-10 0 5 5 0 0 1 10 0M12 1v2m0 18v2M1 12h2m18 0h2M4 4l1.5 1.5m13 13L20 20M4 20l1.5-1.5m13-13L20 4',
    ];

    /** El llamador determina qué destinos puede visitar el cliente autenticado. */
    public function cargar(mixed $tema = null, bool $tieneDieta = false): array
    {
        $archivo = resource_path('content/dominicanfit/sueno/sueno.es-DO.json');
        if (! is_readable($archivo) || ($texto = file_get_contents($archivo)) === false) {
            throw new RuntimeException('No se pudo leer la guía de descanso.');
        }
        $g = json_decode($texto, true, 512, JSON_THROW_ON_ERROR);
        if (count($g['pasos'] ?? []) !== 3 || count($g['temas'] ?? []) !== 8
            || count($g['fuentes'] ?? []) !== 11 || empty($g['consulta']['parrafos']) || empty($g['aviso'])) {
            throw new RuntimeException('La guía de descanso está incompleta.');
        }
        $g['indice'] = [];
        foreach ($g['fuentes'] as $f) {
            $url = parse_url($f['url']);
            if (! is_int($f['id']) || isset($g['indice'][$f['id']])
                || ($url['scheme'] ?? '') !== 'https' || ! in_array($url['host'] ?? '', self::FUENTES, true)
                || isset($url['user']) || isset($url['port']) || ! filter_var($f['url'], FILTER_VALIDATE_URL)) {
                throw new RuntimeException('Fuente de descanso inválida.');
            }
            $g['indice'][$f['id']] = $f;
        }
        $inicio = array_merge($g['fuentes_intro'], $g['audio']['fuentes']);
        foreach ($g['pasos'] as $i => $paso) {
            $g['pasos'][$i]['icono'] = self::ICONOS['paso'.$i];
            $inicio = array_merge($inicio, $paso['fuentes']);
        }
        $g['refsInicio'] = array_values(array_unique($inicio));
        sort($g['refsInicio']);
        $usadas = array_merge($inicio, $g['consulta']['fuentes']);
        $ids = [];
        foreach ($g['temas'] as $i => $t) {
            $id = $t['id'];
            if (! is_string($id) || ! isset(self::ICONOS['tema-'.$id]) || isset($ids[$id])) {
                throw new RuntimeException('Identificador de tema desconocido o repetido.');
            }
            $ids[$id] = true;
            $g['temas'][$i]['icono'] = self::ICONOS['tema-'.$id];
            if (! $tieneDieta && $id === 'alimentacion') {
                $g['temas'][$i]['accion'] = str_replace('«Mi dieta»', 'tu menú', $t['accion']);
            }
            $usadas = array_merge($usadas, $t['fuentes']);
        }
        foreach ($usadas as $id) {
            if (! is_int($id) || ! isset($g['indice'][$id])) {
                throw new RuntimeException('Referencia sin fuente en la guía de descanso.');
            }
        }

        return ['guia' => $g, 'tema' => is_string($tema) && isset($ids[$tema]) ? $tema : null];
    }
}
