<?php
// Commun à donnees.php, widget.php et recherche.php : qui est connecté sur l'accueil du NAS, et ses données.
// Un fichier JSON par personne, hors du dossier web, avec une copie par jour d'utilisation.
declare(strict_types=1);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/Paris');
const COPIES_GARDEES = 30;

function repondre(array $d, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function visiteur_du_nas(): array
{
    $lien = getenv('TIMER_LIEN') ?: __DIR__ . '/../../accueil/lib/lien.php';
    if (!@is_file($lien)) repondre(['erreur' => "La page d'accueil du NAS est introuvable."], 503);
    require_once $lien;
    return visiteur_accueil() ?? repondre(['erreur' => "Ouvre l'accueil du NAS et choisis ton profil."], 401);
}

function dossier_timer(): string
{
    $d = getenv('TIMER_DONNEES') ?: '/volume1/apps-donnees/timer'; // la variable ne sert qu'aux tests
    if (!@is_dir("$d/copies") && !@mkdir("$d/copies", 0700, true) && !@is_dir("$d/copies")) repondre(['erreur' => "Le NAS ne peut pas écrire dans « apps-donnees ». Vérifie les droits de l'utilisateur « http »."], 500);
    return $d;
}
function fichier_de(array $moi): string { return dossier_timer() . '/' . (int)$moi['id'] . '.json'; }

/** [données ou null, empreinte]. Un fichier illisible n'est jamais pris pour un fichier vide : il serait écrasé. */
function lire_donnees(array $moi): array
{
    $f = fichier_de($moi);
    if (!@is_file($f)) return [null, ''];
    $t = @file_get_contents($f);
    $d = is_string($t) ? json_decode($t, true) : null;
    if (!is_array($d)) repondre(['erreur' => 'Le fichier de données est illisible. Rien n\'a été changé.'], 500);
    return [$d, hash('sha256', $t)];
}
/** Projets et sessions non supprimés. */
function vivants(?array $d): array
{
    $garder = fn($l) => array_values(array_filter(is_array($l) ? $l : [], fn($x) => is_array($x) && empty($x['deleted']) && is_string($x['id'] ?? null)));
    return [$garder($d['projects'] ?? []), $garder($d['sessions'] ?? [])];
}
