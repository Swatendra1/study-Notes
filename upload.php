<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

require_login();

if ((int) current_user()['id'] <= 0) {
    set_flash('error', 'Use a student account to upload notes.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $branch = sanitize_branch($_POST['branch'] ?? '');

    if ($title === '' || $subject === '') {
        set_flash('error', 'Title and subject are required.');
        redirect('upload.php');
    }

    [$isValid, $message] = validate_pdf_upload($_FILES['note_file'] ?? []);
    if (!$isValid) {
        set_flash('error', $message);
        redirect('upload.php');
    }

    try {
        $fileName = store_pdf_upload($_FILES['note_file']);
        $userId = (int) current_user()['id'];
        $stmt = db()->prepare(
            'INSERT INTO notes (title, subject, branch, file, upload_by, date, download_count, rating_total, rating_count)
             VALUES (?, ?, ?, ?, ?, NOW(), 0, 0, 0)'
        );
        $stmt->bind_param('ssssi', $title, $subject, $branch, $fileName, $userId);
        $stmt->execute();

        set_flash('success', 'PDF notes uploaded successfully.');
        redirect('notes.php');
    } catch (Throwable $e) {
        if (!empty($fileName ?? '')) {
            delete_note_file($fileName);
        }
        set_flash('error', 'Upload failed. Please confirm the database is ready.');
        redirect('upload.php');
    }
}

$pageTitle = 'Upload Notes';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact">
    <div class="container">
        <span class="eyebrow">Upload Notes</span>
        <h1>Share PDF study material with your classmates</h1>
        <p>Only PDF files are allowed. Maximum upload size is 15 MB per file.</p>
    </div>
</section>

<section class="section">
    <div class="container form-wrap">
        <div class="form-card wide-card">
            <form action="upload.php" method="post" enctype="multipart/form-data" class="site-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-grid">
                    <label>
                        <span>Note Title</span>
                        <input type="text" name="title" placeholder="e.g. DBMS Unit 1 Notes" required>
                    </label>
                    <label>
                        <span>Subject</span>
                        <input type="text" name="subject" placeholder="e.g. Database Management System" required>
                    </label>
                    <label>
                        <span>Branch</span>
                        <select name="branch" required>
                            <?php foreach (BRANCHES as $branch): ?>
                                <option value="<?= e($branch) ?>" <?= selected($branch, current_user()['branch'] ?? '') ?>><?= e($branch) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>
                        <span>PDF File</span>
                        <input type="file" name="note_file" accept="application/pdf,.pdf" required>
                    </label>
                </div>
                <button class="btn btn-primary" type="submit">Upload PDF Notes</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
