<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/notes.php';

$userId = requireAuth();
$noteId = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
$title = trim($_POST['title'] ?? '');
$body = trim($_POST['body'] ?? '');
$tags = trim($_POST['tags'] ?? '');
$isPinned = isset($_POST['is_pinned']) && (int)$_POST['is_pinned'] === 1;

if ($title === '') {
    jsonResponse(['ok' => false, 'error' => 'title is required'], 400);
}

$id = saveNote($pdo, $userId, $noteId, $title, $body, $isPinned, $tags);
jsonResponse(['ok' => true, 'id' => $id]);
