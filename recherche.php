<?php
// Recherche depuis l'accueil du NAS : projets, sujets et idées gardées.
declare(strict_types=1);
require __DIR__ . '/lib/nas.php';
$moi = visiteur_du_nas();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_ACCUEIL'] ?? '') !== '1') repondre(['erreur' => 'Demande refusée.'], 403);
$simple = function (string $t): string {
    if (class_exists('Normalizer')) $t = preg_replace('/\p{Mn}+/u', '', Normalizer::normalize($t, Normalizer::FORM_D) ?: $t) ?? $t;
    return strtr(function_exists('mb_strtolower') ? mb_strtolower($t, 'UTF-8') : strtolower($t), ['à' => 'a', 'â' => 'a', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', '’' => "'"]);
};
$q = json_decode((string)file_get_contents('php://input', false, null, 0, 2000), true)['q'] ?? '';
$mots = preg_split('/\s+/', $simple(is_string($q) ? $q : ''), -1, PREG_SPLIT_NO_EMPTY);
$r = [];
[$projets] = vivants(lire_donnees($moi)[0]);
foreach ($mots ? $projets : [] as $p) {
    $idees = array_filter(array_column(is_array($p['ideas'] ?? null) ? $p['ideas'] : [], 'text'), 'is_string');
    $t = $simple(implode(' ', [(string)($p['name'] ?? ''), (string)($p['discipline'] ?? ''), (string)($p['subject'] ?? ''), ...$idees]));
    foreach ($mots as $m) if (!str_contains($t, $m)) continue 2;
    $r[] = ['titre' => (string)($p['name'] ?? ''), 'detail' => (string)($p['subject'] ?? '') ?: (string)($p['discipline'] ?? ''), 'adresse' => '#p=' . rawurlencode($p['id'])];
}
repondre(['resultats' => array_slice($r, 0, 20)]);
