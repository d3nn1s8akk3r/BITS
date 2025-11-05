<?php
function e($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

function sendOfferte($data){
    global $site;
    $bedrijf = trim($data['bedrijf'] ?? '');
    $contactpersoon = trim($data['contactpersoon'] ?? '');
    $email = trim($data['email'] ?? '');
    $dienst = trim($data['dienst'] ?? '');
    $beschrijving = trim($data['beschrijving'] ?? '');
    $privacy = isset($data['privacy']);
    
    if(!$bedrijf || !$contactpersoon || !$email || !$dienst || !$privacy){
        return 'Please fill in all required fields and accept the privacy statement.';
    }
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        return 'Invalid email address.';
    }
    $to = $site['email'];
    $subject = 'Nieuwe Offerte Aanvraag';
    $body = "Bedrijf: $bedrijf\nContactpersoon: $contactpersoon\nEmail: $email\nDienst: $dienst\nBeschrijving: $beschrijving";
    $headers = "From: $email\r\nReply-To: $email\r\n";
    return mail($to,$subject,$body,$headers) ? 'Bedankt! Uw aanvraag is verzonden.' : 'Failed to send aanvraag.';
}
