<?php
/**
 * supabase.php — Supabase HTTP client
 *
 * Every call to Supabase (REST and Storage) goes through supabaseRequest(),
 * so how the site authenticates lives in one place.
 *
 * The key is the project's publishable key (sb_publishable_...). It is not a
 * JWT, so it is sent on the `apikey` header only: Supabase does not accept it
 * as `Authorization: Bearer`. Requests run as the `anon` role and can do only
 * what the RLS policies in supabase/schema.sql allow.
 *
 * Usage:
 *   require_once __DIR__ . '/../config/supabase.php';
 *   $insert = supabaseInsert('inquiries', ['name' => $name, ...]);
 *   if (!supabaseSucceeded($insert)) { ... }
 */

require_once __DIR__ . '/env.php';

/**
 * True when SUPABASE_URL and SUPABASE_KEY are both set.
 */
function supabaseConfigured(): bool
{
    return envValue('SUPABASE_URL') !== '' && envValue('SUPABASE_KEY') !== '';
}

/**
 * Sends one request to the Supabase project.
 *
 * @param string      $method  HTTP method, e.g. GET or POST.
 * @param string      $path    Path under the project URL, e.g. /rest/v1/jobs?select=id.
 * @param string|null $body    Raw request body, or null for none.
 * @param string[]    $headers Extra headers, e.g. Content-Type or Prefer.
 * @param int         $timeout Seconds before giving up.
 * @return array{status: int, body: string, error: string}
 */
function supabaseRequest(string $method, string $path, ?string $body = null, array $headers = [], int $timeout = 30): array
{
    $url = rtrim(envValue('SUPABASE_URL'), '/') . $path;
    $isProduction = envValue('APP_ENV') === 'production';

    $ch = curl_init($url);
    $options = [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => array_merge(['apikey: ' . envValue('SUPABASE_KEY')], $headers),
        CURLOPT_TIMEOUT        => $timeout,
        // Local dev on Windows/WSL often lacks a CA bundle for PHP's cURL.
        CURLOPT_SSL_VERIFYPEER => $isProduction,
    ];
    if ($body !== null) {
        $options[CURLOPT_POSTFIELDS] = $body;
    }
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);
    $result = [
        'status' => (int) curl_getinfo($ch, CURLINFO_HTTP_CODE),
        'body'   => is_string($response) ? $response : '',
        'error'  => curl_error($ch),
    ];
    curl_close($ch);

    return $result;
}

/**
 * True when the request reached Supabase and got a 2xx answer.
 *
 * @param array{status: int, body: string, error: string} $result
 */
function supabaseSucceeded(array $result): bool
{
    return $result['error'] === '' && $result['status'] >= 200 && $result['status'] < 300;
}

/**
 * Inserts one row into a table without reading it back.
 *
 * `Prefer: return=minimal` is required, not an optimisation: anon may only
 * insert into the form tables, and asking for the row back would need a
 * SELECT grant it deliberately lacks.
 *
 * @return array{status: int, body: string, error: string}
 */
function supabaseInsert(string $table, array $row): array
{
    return supabaseRequest('POST', '/rest/v1/' . $table, json_encode($row), [
        'Content-Type: application/json',
        'Prefer: return=minimal',
    ]);
}
