<?php
include 'includes/config.php';
include 'includes/functions.php';
$form_message = '';
if($_SERVER['REQUEST_METHOD']==='POST') $form_message = sendOfferte($_POST);
include 'includes/header.php';
?>

<section id="menu_contact">
    <h2>Contact & Offerte</h2>
    <?php if($form_message): ?>
        <div class="form-message"><?= e($form_message) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Bedrijf<input type="text" name="bedrijf" required></label>
        <label>Contactpersoon<input type="text" name="contactpersoon" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Dienst<select name="dienst" required>
            <?php foreach($sections['menu_services']['items'] as $s): ?>
                <option value="<?= e($s['title']) ?>"><?= e($s['title']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Beschrijving<textarea name="beschrijving"></textarea></label>
        <label><input type="checkbox" name="privacy" required> Ik accepteer de privacyverklaring</label>
        <button type="submit">Verstuur</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
