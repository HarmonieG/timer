<?php
// Données du Timer, pour la personne connectée sur l'accueil. GET : lire. POST : remplacer, si personne n'a écrit entre-temps.
declare(strict_types=1);
require __DIR__ . '/lib/nas.php';
$moi = visiteur_du_nas();
if ($_SERVER['REQUEST_METHOD'] === 'GET') { [$d, $rev] = lire_donnees($moi); repondre(['ok' => true, 'data' => $d, 'rev' => $rev, 'profil' => (int)$moi['id']]); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_TIMER'] ?? '') !== '1') repondre(['erreur' => 'Demande refusée.'], 403);

$c = json_decode((string)file_get_contents('php://input', false, null, 0, 7_000_000), true, 32);
$n = is_array($c) ? ($c['data'] ?? null) : null;
if (!is_array($n) || !is_array($n['projects'] ?? null) || !is_array($n['sessions'] ?? null) || !is_array($n['running'] ?? null) || !is_string($c['rev'] ?? null)) repondre(['erreur' => 'Données illisibles.'], 400);
// La page parle pour un autre profil que celui connecté : ne rien mélanger.
if (($c['profil'] ?? null) !== (int)$moi['id']) repondre(['erreur' => 'Le profil a changé sur cet appareil. Recharge la page.'], 409);

$dossier = dossier_timer();
$verrou = fopen("$dossier/verrou", 'c');
flock($verrou, LOCK_EX);
[, $rev] = lire_donnees($moi);
if ($rev !== $c['rev']) repondre(['ok' => false, 'conflit' => true]);
$f = fichier_de($moi);
$copie = "$dossier/copies/" . (int)$moi['id'] . '-' . date('Y-m-d') . '.json';
if ($rev !== '' && !is_file($copie)) {
    if (!@copy($f, $copie)) repondre(['erreur' => "La copie de sécurité a échoué. Vérifie l'espace libre du NAS."], 500);
    foreach (array_slice(array_reverse(glob("$dossier/copies/" . (int)$moi['id'] . '-????-??-??.json') ?: []), COPIES_GARDEES) as $vieux) @unlink($vieux);
}
$texte = json_encode($n, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
$temp = "$f." . bin2hex(random_bytes(4));
if (!is_string($texte) || @file_put_contents($temp, $texte) !== strlen($texte) || !@rename($temp, $f)) { @unlink($temp); repondre(['erreur' => "Le NAS n'a pas pu enregistrer. Vérifie l'espace libre."], 500); }
repondre(['ok' => true, 'rev' => hash('sha256', $texte)]);
