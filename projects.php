<?php
include 'includes/config.php';
include 'includes/functions.php';
include 'includes/header.php';
?>

<section id="menu_projects">
    <h2><?= e($sections['menu_projects']['title']) ?></h2>
    <div class="grid">
        <?php foreach($sections['menu_projects']['items'] as $project): ?>
        <article class="card" role="button" onclick="openCase('<?= e($project['id']) ?>')" tabindex="0">
            <div class="icon"><?= e($project['icon'] ?? '🏢') ?></div>
            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['summary']) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
