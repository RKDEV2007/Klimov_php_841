<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/notes.php';

$action = $_GET['action'] ?? 'list';
$userId = requireAuth();

if ($action === 'list') {
    jsonResponse(['ok' => true, 'notes' => getNotesByUser($pdo, $userId)]);
}

if ($action === 'get') {
    $id = (int)($_GET['id'] ?? 0);
    $note = getNoteById($pdo, $id, $userId);
    jsonResponse(['ok' => true, 'note' => $note]);
}

jsonResponse(['ok' => false, 'error' => 'unknown action'], 400);
