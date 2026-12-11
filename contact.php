<?php
$pageTitle = 'Contact — Veltroq Digital';
$pageDescription = 'Start a conversation with Veltroq Digital about your website, software, app, brand, or next digital project.';
$activePage = 'contact';
$sent = false;
$error = '';
$name = '';
$email = '';
$project = '';
$contactEmail = getenv('VELTROQ_CONTACT_EMAIL') ?: 'hello@veltroqdigital.com';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $project = trim((string)($_POST['project'] ?? ''));
    $website = trim((string)($_POST['website'] ?? ''));

    if ($website !== '') {
        $sent = true;
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $project === '') {
        $error = 'Please add your name, a valid email address, and a little about your project.';
    } else {
        $safeName = preg_replace('/[\r\n]+/', ' ', $name);
        $safeEmail = filter_var($email, FILTER_SANITIZE_EMAIL);
        $subject = 'New project enquiry — Veltroq Digital';
        $body = "Name: {$safeName}\nEmail: {$safeEmail}\n\nProject details:\n{$project}";
        $headers = "From: Veltroq Digital <no-reply@veltroqdigital.com>\r\nReply-To: {$safeEmail}\r\nContent-Type: text/plain; charset=UTF-8";
        $sent = mail($contactEmail, $subject, $body, $headers);
        if (!$sent) {
            $error = 'The message could not be sent right now. Please try again later or contact us directly.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="contact-layout page-wrap">
    <div class="contact-copy"><p class="eyebrow"><span class="eyebrow-dot"></span> YOUR FIRST STEP</p><h1>Let’s start with<br><span class="headline-accent">a conversation.</span></h1><p class="hero-description">Tell us what you’re working on, what’s not working, or where you want to go next. A rough idea is plenty to get started.</p><div class="contact-prompt"><span class="prompt-star">✳</span><p>No pressure. No jargon.<br>Just a thoughtful first chat.</p></div></div>
    <div class="contact-form-wrap">
        <?php if ($sent): ?>
            <div class="form-success" role="status"><span>✳</span><h2>Thanks for reaching out.</h2><p>Your note is on its way. We’ll be in touch soon.</p><a class="arrow-link" href="index.php">Back to the homepage <span>↗</span></a></div>
        <?php else: ?>
            <form class="contact-form" method="post" action="contact.php">
                <?php if ($error !== ''): ?><p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
                <div class="form-row"><label for="name">Your name</label><input id="name" name="name" type="text" autocomplete="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required></div>
                <div class="form-row"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required></div>
                <div class="form-row"><label for="project">What do you have in mind?</label><textarea id="project" name="project" rows="5" placeholder="A little about the idea, the challenge, or what you need help with…" required><?= htmlspecialchars($project, ENT_QUOTES, 'UTF-8') ?></textarea></div>
                <div class="honey-field" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <button class="button button-lime form-submit" type="submit">Send your note <span aria-hidden="true">↗</span></button>
                <p class="form-note">We’ll only use your details to reply to this enquiry.</p>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
