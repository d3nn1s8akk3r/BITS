<section id="menu_contact" class="section-contact">
  <h2>Contact & Offerte</h2>
  <form method="POST" action="/contact-form.php" id="contactForm">
    <input type="text" name="name" placeholder="Naam" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="subject" placeholder="Onderwerp" required>
    <textarea name="message" placeholder="Bericht" required></textarea>
    <button type="submit" class="btn primary">Verstuur</button>
    <div id="formMsg" class="small"></div>
  </form>
</section>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = $site['email'];
    $subject = substr(strip_tags($_POST['subject'] ?? ''),0,200);
    $body = "Naam: ".strip_tags($_POST['name'] ?? '')."\nEmail: ".strip_tags($_POST['email'] ?? '')."\n\n".strip_tags($_POST['message'] ?? '');
    $headers = 'From: '.$site['email'];
    if(mail($to,$subject,$body,$headers)){
        echo "<script>document.getElementById('formMsg').innerText='Bedankt, we nemen snel contact op!';</script>";
    } else {
        echo "<script>document.getElementById('formMsg').innerText='Er is iets misgegaan. Probeer later.';</script>";
    }
}
?>
