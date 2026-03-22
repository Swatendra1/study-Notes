<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('notes.php');
}

verify_csrf();

$noteId = (int) ($_POST['note_id'] ?? 0);
$userId = (int) current_user()['id'];
$rating = (int) ($_POST['rating'] ?? 0);

if ($noteId <= 0 || $userId <= 0 || $rating < 1 || $rating > 5) {
    set_flash('error', 'Please choose a valid rating.');
    redirect('notes.php');
}

try {
    $connection = db();
    $connection->begin_transaction();

    $existingRating = fetch_user_rating($noteId, $userId);

    if ($existingRating === null) {
        $insertStmt = db()->prepare('INSERT INTO note_ratings (note_id, user_id, rating) VALUES (?, ?, ?)');
        $insertStmt->bind_param('iii', $noteId, $userId, $rating);
        $insertStmt->execute();

        $updateStmt = db()->prepare('UPDATE notes SET rating_total = rating_total + ?, rating_count = rating_count + 1 WHERE id = ?');
        $updateStmt->bind_param('ii', $rating, $noteId);
        $updateStmt->execute();
    } else {
        $difference = $rating - $existingRating;

        $updateRatingStmt = db()->prepare('UPDATE note_ratings SET rating = ? WHERE note_id = ? AND user_id = ?');
        $updateRatingStmt->bind_param('iii', $rating, $noteId, $userId);
        $updateRatingStmt->execute();

        $updateNoteStmt = db()->prepare('UPDATE notes SET rating_total = rating_total + ? WHERE id = ?');
        $updateNoteStmt->bind_param('ii', $difference, $noteId);
        $updateNoteStmt->execute();
    }

    $connection->commit();
    set_flash('success', 'Your rating has been saved.');
} catch (Throwable $e) {
    if (isset($connection) && $connection instanceof mysqli) {
        $connection->rollback();
    }
    set_flash('error', 'Unable to save your rating right now.');
}

redirect('notes.php');
