<?php

namespace Yahir\Compo;

/**
 * Rate Limiter basado en el algoritmo Token Bucket.
 * Persiste cubetas por IP/usuario + acción en storage/ratelimit/ con bloqueo flock.
 */
class TokenBucketLimiter
{
    private const RATE_DIR = __DIR__ . '/../../storage/ratelimit';

    private static function asegurarDirectorio(): void
    {
        if (!is_dir(self::RATE_DIR)) {
            mkdir(self::RATE_DIR, 0750, true);
        }
    }

    private static function obtenerIpCliente(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Intenta consumir 1 token de la cubeta.
     *
     * @param string      $accion           Identificador de acción (ej. 'login', 'uniqueness', 'pdf')
     * @param int         $capacidad        Máximo de tokens en ráfaga
     * @param float       $refillPorSegundo Tasa de recarga por segundo (ej. 5/60 = 0.0833 para 5/min)
     * @param string|null $identificador    Identificador personalizado (por defecto IP)
     * @return array{permitido: bool, restantes: int, reintentar_en: int}
     */
    public static function consumir(
        string $accion,
        int $capacidad = 5,
        float $refillPorSegundo = 0.083333,
        ?string $identificador = null
    ): array {
        self::asegurarDirectorio();

        $id = $identificador ?? self::obtenerIpCliente();
        $hash = hash('sha256', $accion . '|' . $id);
        $archivo = self::RATE_DIR . '/' . $hash . '.json';

        $fp = fopen($archivo, 'c+');
        if ($fp === false) {
            return ['permitido' => true, 'restantes' => $capacidad, 'reintentar_en' => 0];
        }

        flock($fp, LOCK_EX);
        $contenido = stream_get_contents($fp);
        $ahora = microtime(true);

        $data = $contenido ? json_decode($contenido, true) : null;
        if (!is_array($data) || !isset($data['tokens'], $data['ultimo_refill'])) {
            $tokens = (float) $capacidad;
            $ultimoRefill = $ahora;
        } else {
            $transcurrido = max(0.0, $ahora - (float) $data['ultimo_refill']);
            $tokens = min((float) $capacidad, (float) $data['tokens'] + ($transcurrido * $refillPorSegundo));
            $ultimoRefill = $ahora;
        }

        $permitido = false;
        $reintentarEn = 0;

        if ($tokens >= 1.0) {
            $tokens -= 1.0;
            $permitido = true;
        } else {
            $faltante = 1.0 - $tokens;
            $reintentarEn = (int) ceil($faltante / max(0.0001, $refillPorSegundo));
        }

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode([
            'tokens' => $tokens,
            'ultimo_refill' => $ultimoRefill,
        ]));
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);

        return [
            'permitido' => $permitido,
            'restantes' => (int) floor($tokens),
            'reintentar_en' => $reintentarEn,
        ];
    }
}
