<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Kyiv');
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Дозволено лише POST-запити.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$frequency = clean_input($_POST['frequency'] ?? '');
$purpose = clean_input($_POST['purpose'] ?? '');
$comment = clean_input($_POST['comment'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $frequency === '' || $purpose === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Будь ласка, коректно заповніть усі обов’язкові поля анкети.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$submittedAt = date('d.m.Y H:i:s');
$record = [
    'name' => $name,
    'email' => $email,
    'frequency' => $frequency,
    'purpose' => $purpose,
    'comment' => $comment,
    'submitted_at' => $submittedAt
];

$savedFile = save_survey_response($record);
if ($savedFile === null) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Не вдалося зберегти файл відповіді на сервері.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'success' => true,
    'name' => escape_html($name),
    'submitted_at' => $submittedAt,
    'file' => $savedFile
], JSON_UNESCAPED_UNICODE);
