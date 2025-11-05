<section id="<?= e($sections['menu_projects']['id']) ?>" class="section-projects">
  <h2><?= e($sections['menu_projects']['title']) ?></h2>
  <div class="grid">
    <?php foreach($sections['menu_projects']['items'] as $item): ?>
      <article class="card" role="button" onclick="openCase('<?= e($item['id']) ?>')" tabindex="0">
        <div class="icon"><?= e($item['icon']) ?></div>
        <h3><?= e($item['title']) ?></h3>
        <p><?= e($item['summary']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
