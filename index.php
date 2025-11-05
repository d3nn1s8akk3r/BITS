<?php
include 'includes/config.php';
include 'includes/functions.php';
$form_message = '';
if($_SERVER['REQUEST_METHOD']==='POST') $form_message = sendOfferte($_POST);
include 'includes/header.php';
?>

<section class="hero" id="hero">
  <!-- Hero content goes here -->
</section>

<?php foreach($sections as $section): ?>
<section id="<?= e($section['id']) ?>" style="margin-top:40px">
    <h2><?= e($section['title']) ?></h2>
    <div class="grid">
        <?php foreach($section['items'] as $item): ?>
        <article class="card" role="button" onclick="openCase('<?= e($item['id']) ?>')" tabindex="0">
            <div class="icon"><?= e($item['icon'] ?? '🗂️') ?></div>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['summary']) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>
