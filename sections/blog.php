<section id="<?= e($sections['menu_blog']['id']) ?>" class="section-blog">
  <h2><?= e($sections['menu_blog']['title']) ?></h2>
  <div class="grid">
    <?php foreach($sections['menu_blog']['items'] as $item): ?>
      <article class="card">
        <h3><?= e($item['title']) ?></h3>
        <p><?= e($item['summary']) ?></p>
        <a href="/blog.php?slug=<?= e($item['slug']) ?>" class="btn small">Lees meer</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
