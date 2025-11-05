<!-- Sidebar toggle -->
<button id="sidebarToggle">☰ Menu</button>
<div id="sidebarMenu">
  <button id="sidebarClose" class="btn">✕</button>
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
