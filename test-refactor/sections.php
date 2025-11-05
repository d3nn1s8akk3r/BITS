<main>
<section class="hero" id="hero">
  <div class="hero-left">
    <h1>We build infrastructure that doesn't break at 3AM.</h1>
    <p class="small">Cloud, hybrid, on-prem—doesn't matter. We make it fast, secure, and boringly reliable.</p>
    <div class="cta">
      <a href="#menu_projects" class="btn primary">View Our Work</a>
      <a href="#menu_contact" class="btn">Let's Talk Tech</a>
    </div>
    <div style="margin-top:18px;display:flex;gap:12px;align-items:center">
      <div class="uptime" id="fake-uptime">Uptime: 99.99%</div>
      <?php foreach($sections as $sec): ?>
      <div class="small"><?= e($sec['title']) ?>: <?= count($sec['items'] ?? []) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <!-- Add hero visuals as needed -->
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

<!-- Contact / Offerte Section -->
<section id="menu_contact" class="contact" style="margin-top:40px">
    <h2>Contact / Vraag een Offerte Aan</h2>
    <?php if (!empty($offerte_message)): ?>
        <div class="small" style="margin-bottom:12px;color:var(--accent2);"><?= e($offerte_message) ?></div>
    <?php endif; ?>
    <div class="card-grid" style="justify-content:center;">
        <form id="offerteForm" method="POST" action="" class="card" style="flex:1; max-width:600px; padding:24px; gap:12px; display:flex; flex-direction:column;">
            <input type="text" name="bedrijf" placeholder="Bedrijfsnaam *" required>
            <input type="text" name="contactpersoon" placeholder="Contactpersoon *" required>
            <input type="email" name="email" placeholder="E-mail *" required>
            <select name="dienst" required>
                <option value="">Gewenste dienst *</option>
                <option value="Cloud migratie (Azure/VMware)">Cloud migratie (Azure/VMware)</option>
                <option value="Netwerk & beveiliging">Netwerk & beveiliging</option>
                <option value="Volledig systeembeheer">Volledig systeembeheer</option>
                <option value="IT-ondersteuning abonnement">IT-ondersteuning abonnement</option>
                <option value="Anders">Anders</option>
            </select>
            <textarea name="beschrijving" rows="4" placeholder="Korte beschrijving van uw situatie"></textarea>

            <div style="margin:12px 0; font-size:14px;">
                <label style="display:flex; align-items:center; color:#fff;">
                    <input type="checkbox" name="privacy" required style="margin-right:8px;">
                    Ik ga akkoord met de <a href="#privacy" style="color:var(--accent2); text-decoration:underline;">privacyverklaring</a>
                </label>
            </div>

            <input type="hidden" name="offerte_nonce" value="<?= time() ?>">
            <button class="btn primary" type="submit" style="align-self:flex-start;">Verstuur</button>
        </form>
    </div>
</section>
</main>
