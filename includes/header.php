<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($site['title']) ?> — <?= e($site['tagline']) ?></title>
<link rel="stylesheet" href="/assets/css/style.css">
<script src="/assets/js/main.js" defer></script>
</head>
<body>
<?php include 'sidebar.php'; ?>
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
<main>
