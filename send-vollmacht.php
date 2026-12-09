<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Nur POST-Anfragen erlaubt.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Ungültige Formulardaten.']);
    exit;
}

// Honeypot gegen Spam-Bots
if (!empty($data['website_trap'])) {
    echo json_encode(['ok' => true]);
    exit;
}

$mvDatum    = trim($data['mvDatum'] ?? '');
$geberNr    = trim($data['geberNr'] ?? '');
$geberName  = trim($data['geberName'] ?? '');
$geberMail  = trim($data['geberMail'] ?? '');
$nehmerNr   = trim($data['nehmerNr'] ?? '');
$nehmerName = trim($data['nehmerName'] ?? '');
$weisungen  = $data['weisungen'] ?? [];

if ($geberNr === '' || $geberName === '' || $nehmerNr === '' || $nehmerName === '' || !filter_var($geberMail, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'msg' => 'Bitte füllen Sie alle Pflichtfelder inklusive gültiger E-Mail-Adresse aus.']);
    exit;
}

if ($geberNr === $nehmerNr) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'msg' => 'Vollmachtgeber und Bevollmächtigter dürfen nicht identisch sein.']);
    exit;
}

$empfaenger = 'info@fscgodewind-wustrow.de';
$betreff    = "Stimmrechtsvollmacht MV {$mvDatum} – Mitglied {$geberNr} ({$geberName})";
$zeitstempel = date('d.m.Y H:i:s');
$vorgangsId  = strtoupper(substr(hash('sha256', $geberNr . $nehmerNr . $zeitstempel), 0, 10));

$topText = "";
foreach ($weisungen as $w) {
    $top   = strip_tags($w['top'] ?? '');
    $titel = strip_tags($w['titel'] ?? '');
    $wahl  = strip_tags($w['wahl'] ?? 'KEINE STIMME');
    $topText .= "- {$top} ({$titel}): {$wahl}\n";
}

$nachricht = "WEISUNGSGEBUNDENE STIMMRECHTSVOLLMACHT\n"
           . "Fischländischer Segelclub Godewind im TSV Wustrow e.V.\n"
           . "Mitgliederversammlung am: {$mvDatum}\n"
           . "Vorgangs-ID: {$vorgangsId} | Eingegangen am: {$zeitstempel}\n"
           . "====================================================================\n\n"
           . "1. VOLLMACHTGEBER (vertretenes Mitglied)\n"
           . "Mitgliedsnummer: {$geberNr}\n"
           . "Name:            {$geberName}\n"
           . "E-Mail:          {$geberMail}\n\n"
           . "2. BEVOLLMÄCHTIGTER VERTRETER\n"
           . "Mitgliedsnummer: {$nehmerNr}\n"
           . "Name:            {$nehmerName}\n\n"
           . "3. VERBINDLICHE EINZELWEISUNGEN ZU DEN TAGESORDNUNGSPUNKTEN\n"
           . $topText . "\n"
           . "4. RECHTLICHE BESTÄTIGUNG\n"
           . "Der Vollmachtgeber hat versichert, als Vollmitglied oder stimmberechtigtes\n"
           . "Familienmitglied stimmberechtigt zu sein. Eine Generalvollmacht sowie\n"
           . "Untervollmachten sind ausgeschlossen.\n";

$headers = [
    'From: FSC Godewind Website <info@fscgodewind-wustrow.de>',
    "Reply-To: {$geberName} <{$geberMail}>",
    "Cc: {$geberMail}",
    'Content-Type: text/plain; charset=UTF-8'
];

$gesendet = mail($empfaenger, '=?UTF-8?B?' . base64_encode($betreff) . '?=', $nachricht, implode("\r\n", $headers));

if ($gesendet) {
    echo json_encode([
        'ok' => true,
        'vorgangsId' => $vorgangsId,
        'msg' => "Vollmacht (Vorgangs-ID {$vorgangsId}) erfolgreich an den Vorstand gesendet. Eine Kopie wurde an {$geberMail} geschickt."
    ]);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Serverfehler beim E-Mail-Versand. Bitte wenden Sie sich an info@fscgodewind-wustrow.de.']);
}
