<?php
function parseTags(string $rawTags): array
{
    $parts = array_map('trim', explode(',', $rawTags));
    $parts = array_filter($parts, fn($t) => $t !== '');
    $parts = array_map(fn($t) => mb_substr($t, 0, 50), $parts);
    return array_values(array_unique($parts));
}

function createOrGetTagId(PDO $pdo, int $userId, string $tagName): int
{
    $stmt = $pdo->prepare('SELECT id FROM tags WHERE user_id = :uid AND name = :name');
    $stmt->execute([':uid' => $userId, ':name' => $tagName]);
    $tag = $stmt->fetch();
    if ($tag) {
        return (int)$tag['id'];
    }

    $stmt = $pdo->prepare('INSERT INTO tags (name, user_id) VALUES (:name, :uid)');
    $stmt->execute([':name' => $tagName, ':uid' => $userId]);
    return (int)$pdo->lastInsertId();
}

function getNotesByUser(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare(
        'SELECT n.*, GROUP_CONCAT(t.name ORDER BY t.name SEPARATOR ", ") AS tags
         FROM notes n
         LEFT JOIN note_tags nt ON nt.note_id = n.id
         LEFT JOIN tags t ON t.id = nt.tag_id
         WHERE n.user_id = :uid
         GROUP BY n.id
         ORDER BY n.is_pinned DESC, n.updated_at DESC'
    );
    $stmt->execute([':uid' => $userId]);
    return $stmt->fetchAll();
}

function getNoteById(PDO $pdo, int $noteId, int $userId): array|false
{
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE id = :id AND user_id = :uid');
    $stmt->execute([':id' => $noteId, ':uid' => $userId]);
    $note = $stmt->fetch();
    if (!$note) {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT t.name
         FROM note_tags nt
         JOIN tags t ON t.id = nt.tag_id
         WHERE nt.note_id = :note_id
         ORDER BY t.name'
    );
    $stmt->execute([':note_id' => $noteId]);
    $note['tags'] = implode(', ', array_column($stmt->fetchAll(), 'name'));

    return $note;
}

function saveNote(PDO $pdo, int $userId, ?int $noteId, string $title, string $body, bool $isPinned, string $rawTags): int
{
    $pdo->beginTransaction();
    try {
        if ($noteId) {
            $stmt = $pdo->prepare(
                'UPDATE notes
                 SET title = :title, body = :body, is_pinned = :is_pinned
                 WHERE id = :id AND user_id = :uid'
            );
            $stmt->execute([
                ':title' => $title,
                ':body' => $body,
                ':is_pinned' => $isPinned ? 1 : 0,
                ':id' => $noteId,
                ':uid' => $userId,
            ]);
            $savedNoteId = $noteId;

            $stmt = $pdo->prepare('DELETE FROM note_tags WHERE note_id = :note_id');
            $stmt->execute([':note_id' => $savedNoteId]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO notes (user_id, title, body, is_pinned)
                 VALUES (:uid, :title, :body, :is_pinned)'
            );
            $stmt->execute([
                ':uid' => $userId,
                ':title' => $title,
                ':body' => $body,
                ':is_pinned' => $isPinned ? 1 : 0,
            ]);
            $savedNoteId = (int)$pdo->lastInsertId();
        }

        $tags = parseTags($rawTags);
        foreach ($tags as $tagName) {
            $tagId = createOrGetTagId($pdo, $userId, $tagName);
            $stmt = $pdo->prepare('INSERT INTO note_tags (note_id, tag_id) VALUES (:note_id, :tag_id)');
            $stmt->execute([':note_id' => $savedNoteId, ':tag_id' => $tagId]);
        }

        $pdo->commit();
        return $savedNoteId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function deleteNote(PDO $pdo, int $noteId, int $userId): int
{
    $stmt = $pdo->prepare('DELETE FROM notes WHERE id = :id AND user_id = :uid');
    $stmt->execute([':id' => $noteId, ':uid' => $userId]);
    return $stmt->rowCount();
}

function togglePin(PDO $pdo, int $noteId, int $userId): int
{
    $stmt = $pdo->prepare(
        'UPDATE notes
         SET is_pinned = CASE WHEN is_pinned = 1 THEN 0 ELSE 1 END
         WHERE id = :id AND user_id = :uid'
    );
    $stmt->execute([':id' => $noteId, ':uid' => $userId]);
    return $stmt->rowCount();
}
