<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/notes.php';

$userId = requireAuth();
$noteId = (int)($_POST['id'] ?? 0);
$deleted = deleteNote($pdo, $noteId, $userId);

jsonResponse(['ok' => true, 'deleted' => $deleted]);
