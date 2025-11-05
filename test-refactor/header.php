<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($site['title']) ?> — <?= e($site['tagline']) ?></title>
<link rel="stylesheet" href="style.css">
<script src="main.js"></script>
<script src="https://www.google.com/recaptcha/api.js?render=<?= e($recaptcha_site_key) ?>"></script>
</head>
<body>
<!-- Sidebar toggle button -->
<button id="sidebarToggle">☰ Menu</button>
<div id="sidebarMenu">
    <button id="sidebarClose" class="btn" style="align-self:flex-end;margin-bottom:12px;">✕</button>
    <ul>
        <?php foreach($sections as $sec): ?>
            <li><a href="#<?= e($sec['id']) ?>"><?= e($sec['title']) ?></a></li>
        <?php endforeach; ?>
        <li><hr></li>
        <li><a href="/">Home</a></li>
        <li><a href="/klantportaal.php" target="_blank">Klantportaal</a></li>
        <li><a href="/offerte.php" target="_blank">Offerte</a></li>
        <li><a href="/customer.php" target="_blank">Customer Experience</a></li>
        <li><a href="#menu_contact">Contact</a></li>
    </ul>
</div>
<div class="container">
<header class="header">
    <div class="logo">
        <img src="/assets/images/bits_3d_transparant.gif" alt="BITS Logo">
        <div>
            <div style="font-weight:700"><?= e($site['title']) ?></div>
            <div class="small"><?= e($site['tagline']) ?></div>
        </div>
    </div>
</header>
