<?php
include 'includes/config.php';
include 'includes/functions.php';
include 'includes/header.php';
?>

<section id="menu_services">
    <h2><?= e($sections['menu_services']['title']) ?></h2>
    <div class="grid">
        <?php foreach($sections['menu_services']['items'] as $service): ?>
        <article class="card" role="button" onclick="openCase('<?= e($service['id']) ?>')" tabindex="0">
            <div class="icon"><?= e($service['icon'] ?? '🖥️') ?></div>
            <h3><?= e($service['title']) ?></h3>
            <p><?= e($service['summary']) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
