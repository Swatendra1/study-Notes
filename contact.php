<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        set_flash('error', 'Please complete all contact form fields.');
        redirect('contact.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid email address.');
        redirect('contact.php');
    }

    try {
        $stmt = db()->prepare('INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->bind_param('ssss', $name, $email, $subject, $message);
        $stmt->execute();

        set_flash('success', 'Message submitted successfully. We will review it soon.');
        redirect('contact.php');
    } catch (Throwable $e) {
        set_flash('error', 'Unable to submit your message right now.');
        redirect('contact.php');
    }
}

$pageTitle = 'Contact';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact">
    <div class="container">
        <span class="eyebrow">Contact</span>
        <h1>Need help or want to share feedback?</h1>
        <p>Send your suggestions, upload issues, or admin queries using the form below.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-panel">
            <h2>StudyShare Support</h2>
            <p>Use this page for support, collaboration requests, or content-related questions.</p>
            <div class="contact-points">
                <div>
                    <span>Email</span>
                    <strong>support@studyshare.local</strong>
                </div>
                <div>
                    <span>Availability</span>
                    <strong>Mon to Sat, 10 AM to 6 PM</strong>
                </div>
                <div>
                    <span>Response Time</span>
                    <strong>Within 24 to 48 hours</strong>
                </div>
            </div>
        </div>

        <div class="form-card">
            <form action="contact.php" method="post" class="site-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    <span>Name</span>
                    <input type="text" name="name" placeholder="Your name" required>
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Your email address" required>
                </label>
                <label>
                    <span>Subject</span>
                    <input type="text" name="subject" placeholder="How can we help?" required>
                </label>
                <label>
                    <span>Message</span>
                    <textarea name="message" rows="6" placeholder="Write your message here..." required></textarea>
                </label>
                <button class="btn btn-primary" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
