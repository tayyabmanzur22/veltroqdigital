<?php
$pageTitle = $pageTitle ?? 'Veltroq Digital';
$pageDescription = $pageDescription ?? 'Veltroq Digital builds websites, software, brands, and useful digital experiences for ambitious businesses.';
$activePage = $activePage ?? '';
$navigation = [
    'Home' => ['index.php', 'home'],
    'Services' => ['services.php', 'services'],
    'Work' => ['work.php', 'work'],
    'About' => ['about.php', 'about'],
    'Contact' => ['contact.php', 'contact'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101413">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Veltroq Digital home">
        <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
        <span>veltroq<span class="brand-light">digital</span></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
        <span class="menu-toggle-label">Menu</span><span class="menu-icon" aria-hidden="true"></span>
    </button>
    <nav class="site-nav" id="site-navigation" aria-label="Main navigation">
        <?php foreach ($navigation as $label => [$href, $key]): ?>
            <a href="<?= $href ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
        <a class="nav-cta" href="contact.php">Start a project <span aria-hidden="true">↗</span></a>
    </nav>
</header>
<main id="main">
