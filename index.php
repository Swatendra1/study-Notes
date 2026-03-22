<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
$latestNotes = [];
$stats = [
    'users' => 0,
    'notes' => 0,
    'downloads' => 0,
];

try {
    $latestNotes = fetch_latest_notes(6);
    $stats['users'] = count_table('users');
    $stats['notes'] = count_table('notes');
    $stats['downloads'] = total_downloads();
} catch (Throwable $e) {
    $latestNotes = [];
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">StudyShare</span>
            <h1>Branch-wise PDF notes sharing platform for smarter exam prep.</h1>
            <p>Upload your college notes, search by title or subject, and access the latest study material for BCA, BBA, and B.Tech students.</p>
            <form class="hero-search" action="notes.php" method="get">
                <input type="text" name="search" placeholder="Search by subject or note title">
                <button type="submit">Search Notes</button>
            </form>
            <div class="hero-actions">
                <a class="btn btn-primary" href="notes.php">Browse Notes</a>
                <a class="btn btn-secondary" href="upload.php">Upload PDF</a>
            </div>
        </div>
        <div class="hero-panel">
            <div class="stat-card">
                <span>Total Users</span>
                <strong><?= e((string) $stats['users']) ?></strong>
            </div>
            <div class="stat-card">
                <span>Notes Shared</span>
                <strong><?= e((string) $stats['notes']) ?></strong>
            </div>
            <div class="stat-card">
                <span>Downloads</span>
                <strong><?= e((string) $stats['downloads']) ?></strong>
            </div>
            <div class="hero-branches">
                <span>BCA</span>
                <span>BBA</span>
                <span>B.Tech</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Categories</span>
                <h2>Organized exactly the way students search</h2>
            </div>
        </div>
        <div class="category-grid">
            <article class="category-card">
                <h3>BCA Notes</h3>
                <p>Programming, database, networking, and software concepts in one stream.</p>
            </article>
            <article class="category-card">
                <h3>BBA Notes</h3>
                <p>Management, accounting, economics, business law, and exam-ready summaries.</p>
            </article>
            <article class="category-card">
                <h3>B.Tech Notes</h3>
                <p>Core engineering subjects, lab material, theory PDFs, and unit-wise resources.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Latest Uploads</span>
                <h2>Newest notes added by students</h2>
            </div>
            <a class="link-more" href="notes.php">View all notes</a>
        </div>

        <?php if ($latestNotes): ?>
            <div class="notes-grid">
                <?php foreach ($latestNotes as $note): ?>
                    <article class="note-card">
                        <div class="note-card-top">
                            <span class="note-tag"><?= e($note['branch']) ?></span>
                            <span class="note-date"><?= e(format_date($note['date'])) ?></span>
                        </div>
                        <h3><?= e($note['title']) ?></h3>
                        <p><?= e($note['subject']) ?></p>
                        <div class="note-meta">
                            <span>By <?= e($note['uploader_name'] ?: 'Unknown') ?></span>
                            <span><?= e((string) ($note['download_count'] ?? 0)) ?> downloads</span>
                        </div>
                        <div class="note-actions">
                            <a class="btn btn-secondary" href="download.php?id=<?= e((string) $note['id']) ?>">Download PDF</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No notes found yet. Upload the first PDF and start building the library.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?= ad_placeholder('Homepage AdSense Space') ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
