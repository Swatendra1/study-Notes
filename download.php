<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$noteId = (int) ($_GET['id'] ?? 0);

if ($noteId <= 0) {
    set_flash('error', 'Invalid note selected.');
    redirect('notes.php');
}

try {
    $stmt = db()->prepare('SELECT * FROM notes WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $noteId);
    $stmt->execute();
    $note = $stmt->get_result()->fetch_assoc();

    if (!$note) {
        set_flash('error', 'Note not found.');
        redirect('notes.php');
    }

    $filePath = note_file_path($note['file']);
    if (!is_file($filePath)) {
        set_flash('error', 'PDF file is missing from the server.');
        redirect('notes.php');
    }

    $updateStmt = db()->prepare('UPDATE notes SET download_count = download_count + 1 WHERE id = ?');
    $updateStmt->bind_param('i', $noteId);
    $updateStmt->execute();

    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    $downloadName = preg_replace('/[^a-zA-Z0-9_-]/', '-', $note['title']) . '.pdf';
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . (string) filesize($filePath));
    header('Cache-Control: private, must-revalidate');
    readfile($filePath);
    exit;
} catch (Throwable $e) {
    set_flash('error', 'Unable to download this file right now.');
    redirect('notes.php');
}
