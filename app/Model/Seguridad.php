<?php

namespace Yahir\Compo;

use PDO;
use RuntimeException;
use Throwable;

/**
 * Núcleo de Seguridad Dura:
 * - Protección CSRF y sanitización XSS
 * - Cifrado Simétrico (AES-256-GCM)
 * - Cifrado Asimétrico y Firma Digital (RSA 2048-bit)
 * - Autenticación con Tokens JWT (HS256)
 * - Control de Concurrencia (Pesimista con FOR UPDATE y Optimista por versión)
 */
class Seguridad
{
    private const KEYS_DIR = __DIR__ . '/../../storage/keys';
    private const SYMMETRIC_KEY_FILE = self::KEYS_DIR . '/symmetric.key';
    private const JWT_SECRET_FILE = self::KEYS_DIR . '/jwt.secret';
    private const PRIVATE_KEY_FILE = self::KEYS_DIR . '/private.pem';
    private const PUBLIC_KEY_FILE = self::KEYS_DIR . '/public.pem';

    private static function asegurarDirectorioLlaves(): void
    {
        if (!is_dir(self::KEYS_DIR)) {
            mkdir(self::KEYS_DIR, 0750, true);
        }
    }

    private static function asegurarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    // =========================================================================
    // 1. PROTECCIÓN XSS Y CSRF
    // =========================================================================

    public static function limpiarXss($valor)
    {
        if (is_array($valor)) {
            return array_map([self::class, 'limpiarXss'], $valor);
        }
        if (!is_string($valor)) {
            return $valor;
        }
        return htmlspecialchars(trim($valor), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function generarCsrfToken(): string
    {
        self::asegurarSesion();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validarCsrfToken(?string $token): bool
    {
        self::asegurarSesion();
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // =========================================================================
    // 2. CIFRADO SIMÉTRICO (AES-256-GCM)
    // =========================================================================

    private static function obtenerLlaveSimetrica(): string
    {
        self::asegurarDirectorioLlaves();
        if (!is_file(self::SYMMETRIC_KEY_FILE)) {
            $rawKey = random_bytes(32); // 256 bits
            file_put_contents(self::SYMMETRIC_KEY_FILE, base64_encode($rawKey), LOCK_EX);
        }
        $decoded = base64_decode((string) file_get_contents(self::SYMMETRIC_KEY_FILE), true);
        if ($decoded === false || strlen($decoded) !== 32) {
            throw new RuntimeException('Llave simétrica AES-256 inválida.');
        }
        return $decoded;
    }

    public static function cifrarSimetrico(string $texto): string
    {
        $key = self::obtenerLlaveSimetrica();
        $iv = random_bytes(12); // Recomendado para GCM
        $tag = '';
        $ciphertext = openssl_encrypt($texto, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($ciphertext === false) {
            throw new RuntimeException('Error al cifrar datos con AES-256-GCM.');
        }
        return base64_encode($iv . $tag . $ciphertext);
    }

    public static function descifrarSimetrico(string $payload): ?string
    {
        $raw = base64_decode($payload, true);
        if ($raw === false || strlen($raw) < 28) {
            return null;
        }
        $key = self::obtenerLlaveSimetrica();
        $iv = substr($raw, 0, 12);
        $tag = substr($raw, 12, 16);
        $ciphertext = substr($raw, 28);
        $plaintext = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        return $plaintext === false ? null : $plaintext;
    }

    // =========================================================================
    // 3. CIFRADO ASIMÉTRICO Y FIRMA DIGITAL (RSA 2048-bit)
    // =========================================================================

    public static function asegurarLlavesRsa(): void
    {
        self::asegurarDirectorioLlaves();
        if (is_file(self::PRIVATE_KEY_FILE) && is_file(self::PUBLIC_KEY_FILE)) {
            return;
        }

        $config = [
            'digest_alg' => 'sha256',
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $res = @openssl_pkey_new($config);
        if ($res === false) {
            $candidatosCnf = [
                getenv('OPENSSL_CONF') ?: '',
                'C:/xampp/apache/conf/openssl.cnf',
                'C:/xampp/php/extras/openssl/openssl.cnf',
                'C:/xampp/apache/bin/openssl.cnf',
            ];
            foreach ($candidatosCnf as $cnf) {
                if ($cnf && is_file($cnf)) {
                    $config['config'] = $cnf;
                    $res = @openssl_pkey_new($config);
                    if ($res !== false) {
                        break;
                    }
                }
            }
        }

        if ($res === false) {
            throw new RuntimeException('No se pudo generar el par de llaves RSA 2048-bit.');
        }

        $privKeyPem = '';
        if (!openssl_pkey_export($res, $privKeyPem, null, $config)) {
            throw new RuntimeException('No se pudo exportar la llave privada RSA.');
        }
        $detalles = openssl_pkey_get_details($res);
        $pubKeyPem = $detalles['key'] ?? '';

        file_put_contents(self::PRIVATE_KEY_FILE, $privKeyPem, LOCK_EX);
        file_put_contents(self::PUBLIC_KEY_FILE, $pubKeyPem, LOCK_EX);
    }

    public static function cifrarAsimetrico(string $texto): string
    {
        self::asegurarLlavesRsa();
        $pubKey = openssl_pkey_get_public((string) file_get_contents(self::PUBLIC_KEY_FILE));
        if ($pubKey === false) {
            throw new RuntimeException('Llave pública RSA inválida.');
        }
        $encrypted = '';
        if (!openssl_public_encrypt($texto, $encrypted, $pubKey, OPENSSL_PKCS1_OAEP_PADDING)) {
            throw new RuntimeException('Error al cifrar con RSA.');
        }
        return base64_encode($encrypted);
    }

    public static function descifrarAsimetrico(string $payload): ?string
    {
        self::asegurarLlavesRsa();
        $privKey = openssl_pkey_get_private((string) file_get_contents(self::PRIVATE_KEY_FILE));
        if ($privKey === false) {
            return null;
        }
        $raw = base64_decode($payload, true);
        if ($raw === false) {
            return null;
        }
        $decrypted = '';
        if (!openssl_private_decrypt($raw, $decrypted, $privKey, OPENSSL_PKCS1_OAEP_PADDING)) {
            return null;
        }
        return $decrypted;
    }

    public static function firmarDatos(string $datos): string
    {
        self::asegurarLlavesRsa();
        $privKey = openssl_pkey_get_private((string) file_get_contents(self::PRIVATE_KEY_FILE));
        if ($privKey === false) {
            throw new RuntimeException('Llave privada RSA inválida para firma.');
        }
        $signature = '';
        if (!openssl_sign($datos, $signature, $privKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Error al firmar datos.');
        }
        return base64_encode($signature);
    }

    public static function verificarFirma(string $datos, string $firmaBase64): bool
    {
        self::asegurarLlavesRsa();
        $pubKey = openssl_pkey_get_public((string) file_get_contents(self::PUBLIC_KEY_FILE));
        $sig = base64_decode($firmaBase64, true);
        if ($pubKey === false || $sig === false) {
            return false;
        }
        return openssl_verify($datos, $sig, $pubKey, OPENSSL_ALGO_SHA256) === 1;
    }

    // =========================================================================
    // 4. AUTENTICACIÓN JWT (HS256)
    // =========================================================================

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): ?string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        $decoded = base64_decode(strtr($data, '-_', '+/'), true);
        return $decoded === false ? null : $decoded;
    }

    private static function obtenerJwtSecret(): string
    {
        self::asegurarDirectorioLlaves();
        if (!is_file(self::JWT_SECRET_FILE)) {
            file_put_contents(self::JWT_SECRET_FILE, bin2hex(random_bytes(32)), LOCK_EX);
        }
        return trim((string) file_get_contents(self::JWT_SECRET_FILE));
    }

    public static function generarJwt(array $claims, int $ttlSeconds = 28800): string
    {
        $now = time();
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $payload = array_merge($claims, [
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $ttlSeconds,
        ]);

        $segments = [
            self::base64UrlEncode(json_encode($header, JSON_UNESCAPED_UNICODE)),
            self::base64UrlEncode(json_encode($payload, JSON_UNESCAPED_UNICODE)),
        ];
        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, self::obtenerJwtSecret(), true);
        $segments[] = self::base64UrlEncode($signature);

        return implode('.', $segments);
    }

    public static function validarJwt(string $jwt): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }
        [$headerB64, $payloadB64, $sigB64] = $parts;

        $headerJson = self::base64UrlDecode($headerB64);
        $payloadJson = self::base64UrlDecode($payloadB64);
        $sig = self::base64UrlDecode($sigB64);
        if ($headerJson === null || $payloadJson === null || $sig === null) {
            return null;
        }

        $header = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);
        if (!is_array($header) || !is_array($payload) || ($header['alg'] ?? '') !== 'HS256') {
            return null;
        }

        $expectedSig = hash_hmac('sha256', "$headerB64.$payloadB64", self::obtenerJwtSecret(), true);
        if (!hash_equals($expectedSig, $sig)) {
            return null;
        }

        $now = time();
        if (isset($payload['nbf']) && $now < (int) $payload['nbf']) {
            return null;
        }
        if (isset($payload['exp']) && $now >= (int) $payload['exp']) {
            return null;
        }

        return $payload;
    }

    public static function emitirJwtSesion(array $datosUsuario): string
    {
        self::asegurarSesion();
        $token = self::generarJwt([
            'sub' => (string) ($datosUsuario['id'] ?? $datosUsuario['cedula'] ?? ''),
            'usu' => (string) ($datosUsuario['cedula'] ?? ''),
            'nivel' => strtolower((string) ($datosUsuario['rol'] ?? $datosUsuario['nivel'] ?? '')),
        ]);
        $_SESSION['jwt_token'] = $token;
        return $token;
    }

    public static function obtenerJwtDePeticion(): ?string
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/Bearer\s+(.+)/i', $authHeader, $matches)) {
            return trim($matches[1]);
        }
        self::asegurarSesion();
        return $_SESSION['jwt_token'] ?? null;
    }

    public static function autenticarPeticionAjax(): ?array
    {
        $jwt = self::obtenerJwtDePeticion();
        if ($jwt) {
            $claims = self::validarJwt($jwt);
            if ($claims !== null) {
                return $claims;
            }
        }
        self::asegurarSesion();
        if (!empty($_SESSION['usu']) && !empty($_SESSION['nivel'])) {
            return [
                'sub' => (string) ($_SESSION['id'] ?? $_SESSION['usu']),
                'usu' => (string) $_SESSION['usu'],
                'nivel' => strtolower((string) $_SESSION['nivel']),
            ];
        }
        return null;
    }

    // =========================================================================
    // 5. CONTROL DE CONCURRENCIA (TRANSACCIONES + OPTIMISTA)
    // =========================================================================

    public static function ejecutarConBloqueo(PDO $pdo, callable $callback)
    {
        $inTransaction = $pdo->inTransaction();
        if (!$inTransaction) {
            $pdo->beginTransaction();
        }
        try {
            $resultado = $callback($pdo);
            if (!$inTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
            return $resultado;
        } catch (Throwable $e) {
            if (!$inTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function verificarConcurrenciaOptimista(
        PDO $pdo,
        string $tabla,
        string $colId,
        $id,
        string $colVersion,
        $versionEsperada
    ): bool {
        if ($versionEsperada === null || $versionEsperada === '') {
            return true;
        }
        $tablaSafe = preg_replace('/[^a-zA-Z0-9_]/', '', $tabla);
        $colIdSafe = preg_replace('/[^a-zA-Z0-9_]/', '', $colId);
        $colVerSafe = preg_replace('/[^a-zA-Z0-9_]/', '', $colVersion);

        $stmt = $pdo->prepare("SELECT `{$colVerSafe}` FROM `{$tablaSafe}` WHERE `{$colIdSafe}` = :id FOR UPDATE");
        $stmt->execute([':id' => $id]);
        $actual = $stmt->fetchColumn();
        if ($actual === false) {
            return false;
        }
        return (string) $actual === (string) $versionEsperada;
    }
}
