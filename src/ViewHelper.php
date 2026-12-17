<?php
declare(strict_types=1);

namespace App;

final class ViewHelper
{
    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function jsonLdPerson(array $profile, string $baseUrl): string
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $profile['nombre'],
            'jobTitle' => $profile['titular'],
            'description' => $profile['resumen_corto'],
            'email' => 'mailto:' . $profile['contacto']['email'],
            'telephone' => $profile['contacto']['telefono_e164'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Benito Juárez, Ciudad de México',
                'addressCountry' => 'MX',
            ],
            'url' => $baseUrl,
            'image' => rtrim($baseUrl, '/') . '/assets/img/perfil.jpg',
            'alumniOf' => [
                [
                    '@type' => 'CollegeOrUniversity',
                    'name' => 'Universidad Nacional Autónoma de México (UNAM)',
                ],
            ],
            'knowsLanguage' => ['es', 'fr', 'en'],
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?: '{}';
    }

    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }

        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }

        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
