<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Ungültige Anfragemethode.']);
    exit;
}

function clean($key) {
    return trim(strip_tags($_POST[$key] ?? ''));
}

$name         = clean('vollmachtgeber_name');
$mitgliedsnr  = clean('mitgliedsnummer');
$email        = filter_var(trim($_POST['vollmachtgeber_email'] ?? ''), FILTER_VALIDATE_EMAIL);
$status       = clean('mitgliedsart');
$bevollm      = clean('bevollmaechtigter_name');
$datum        = clean('versammlung_datum');
$top3         = clean('top_3');
$top5         = clean('top_5');
$top6         = clean('top_6');
$top7         = clean('top_7');
$top8         = clean('top_8');
$bemerkungen  = clean('bemerkungen');

if (!$name || !$email || !$bevollm || !$datum || !isset($_POST['bestaetigung'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Bitte füllen Sie alle Pflichtfelder aus.']);
    exit;
}

$absender   = 'info@fscgodewind-wustrow.de';
$empfaenger = 'info@fscgodewind-wustrow.de';
$betreff    = '=?UTF-8?B?' . base64_encode("Stimmrechtsvollmacht MV ($datum) – $name") . '?=';

$text  = "Neue weisungsgebundene Stimmrechtsvollmacht\n";
$text .= "===========================================\n\n";
$text .= "Vollmachtgeber/in:   $name\n";
$text .= "Mitgliedsnummer:     " . ($mitgliedsnr ?: 'nicht angegeben') . "\n";
$text .= "Mitgliedsstatus:     $status\n";
$text .= "E-Mail:              $email\n\n";
$text .= "Bevollmächtigte/r:   $bevollm\n";
$text .= "Versammlungsdatum:   $datum\n\n";
$text .= "Weisungen zu den Tagesordnungspunkten:\n";
$text .= "- TOP 3 (Protokoll):         $top3\n";
$text .= "- TOP 5 (Jahresabschluss):   $top5\n";
$text .= "- TOP 6 (Entlastung):        $top6\n";
$text .= "- TOP 7 (Haushalt/Beiträge): $top7\n";
$text .= "- TOP 8 (Wahlen/Anträge):    $top8\n\n";
if ($bemerkungen !== '') {
    $text .= "Zusätzliche Weisungen:\n$bemerkungen\n\n";
}
$text .= "Eingegangen am: " . date('d.m.Y H:i:s') . " Uhr\n";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "From: FSC Godewind Website <$absender>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Cc: $email\r\n";

$gesendet = @mail($empfaenger, $betreff, $text, $headers, "-f $absender");
if (!$gesendet) {
    $gesendet = @mail($empfaenger, $betreff, $text, $headers);
}

if ($gesendet) {
    echo json_encode([
        'success' => true,
        'message' => 'Vielen Dank! Ihre Stimmrechtsvollmacht wurde an den Vorstand übermittelt und eine Kopie an Ihre E-Mail-Adresse gesendet.'
    ]);
} else {
    $err = error_get_last();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Mailversand serverseitig abgelehnt: ' . ($err['message'] ?? 'PHP mail() hat false zurückgegeben.')
    ]);
}
