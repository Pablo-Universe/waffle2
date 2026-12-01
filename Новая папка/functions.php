<?php
declare(strict_types=1);

function clean_input(string $value): string
{
    return trim(strip_tags($value));
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function save_survey_response(array $data, string $dir = __DIR__ . '/survey'): ?string
{
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        return null;
    }

    $timestamp = date('Y-m-d_H-i-s');
    $micro = substr((string)microtime(true), -6);
    $micro = preg_replace('/\D/', '', $micro) ?: (string)random_int(100000, 999999);
    $filename = sprintf('response_%s_%s.json', $timestamp, $micro);
    $filepath = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename;

    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($json === false || file_put_contents($filepath, $json) === false) {
        return null;
    }

    return $filename;
}
