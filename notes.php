<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['search'] ?? '');
$branch = trim($_GET['branch'] ?? '');
$subject = trim($_GET['subject'] ?? '');

$notes = [];
$subjects = [];

try {
    $subjects = fetch_subjects();
    $notes = fetch_notes([
        'search' => $search,
        'branch' => $branch,
        'subject' => $subject,
    ]);
} catch (Throwable $e) {
    $notes = [];
}

$pageTitle = 'Download Notes';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact">
    <div class="container">
        <span class="eyebrow">Notes Library</span>
        <h1>Search and download subject-wise PDF notes</h1>
        <p>Use filters to find notes by branch, subject, or title in seconds.</p>
    </div>
</section>

<section class="section">
    <div class="container notes-layout">
        <aside class="filters-card">
            <h2>Search Notes</h2>
            <form action="notes.php" method="get" class="site-form">
                <label>
                    <span>Title or Subject</span>
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search here">
                </label>
                <label>
                    <span>Branch</span>
                    <select name="branch">
                        <option value="">All Branches</option>
                        <?php foreach (BRANCHES as $branchOption): ?>
                            <option value="<?= e($branchOption) ?>" <?= selected($branchOption, $branch) ?>><?= e($branchOption) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <span>Subject</span>
                    <select name="subject">
                        <option value="">All Subjects</option>
                        <?php foreach ($subjects as $subjectOption): ?>
                            <option value="<?= e($subjectOption) ?>" <?= selected($subjectOption, $subject) ?>><?= e($subjectOption) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Apply Filters</button>
                <a class="btn btn-secondary btn-block" href="notes.php">Reset</a>
            </form>
        </aside>

        <div class="notes-content">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Available Notes</span>
                    <h2><?= e((string) count($notes)) ?> PDF notes found</h2>
                </div>
            </div>

            <?= ad_placeholder('Notes Page AdSense Space') ?>

            <?php if ($notes): ?>
                <div class="notes-grid">
                    <?php foreach ($notes as $note): ?>
                        <?php $averageRating = note_rating($note); ?>
                        <article class="note-card">
                            <div class="note-card-top">
                                <span class="note-tag"><?= e($note['branch']) ?></span>
                                <span class="note-date"><?= e(format_date($note['date'])) ?></span>
                            </div>
                            <h3><?= e($note['title']) ?></h3>
                            <p><?= e($note['subject']) ?></p>
                            <div class="note-meta stacked">
                                <span>Uploaded by <?= e($note['uploader_name'] ?: 'Unknown') ?></span>
                                <span><?= e((string) ($note['download_count'] ?? 0)) ?> downloads</span>
                                <span><?= e((string) $averageRating) ?>/5 rating (<?= e((string) ($note['rating_count'] ?? 0)) ?> votes)</span>
                            </div>
                            <div class="note-actions">
                                <a class="btn btn-primary" href="download.php?id=<?= e((string) $note['id']) ?>">Download PDF</a>
                            </div>

                            <?php if (is_logged_in() && (int) current_user()['id'] > 0): ?>
                                <?php $currentRating = fetch_user_rating((int) $note['id'], (int) current_user()['id']); ?>
                                <form action="rate_note.php" method="post" class="rating-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="note_id" value="<?= e((string) $note['id']) ?>">
                                    <span>Rate this note:</span>
                                    <div class="rating-stars">
                                        <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                                            <label class="<?= $currentRating === $rating ? 'active' : '' ?>">
                                                <input type="radio" name="rating" value="<?= e((string) $rating) ?>" <?= $currentRating === $rating ? 'checked' : '' ?>>
                                                <span><?= e((string) $rating) ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <button class="btn btn-secondary btn-small" type="submit">Submit Rating</button>
                                </form>
                            <?php elseif (is_logged_in()): ?>
                                <p class="helper-text">Use a student account to rate this note.</p>
                            <?php else: ?>
                                <p class="helper-text">Login to rate this note.</p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No matching notes found. Try a different subject, title, or branch filter.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
