<?php
// Widget de l'accueil : la session en cours, sinon le temps de la semaine.
declare(strict_types=1);
require __DIR__ . '/lib/nas.php';
[$d] = lire_donnees(visiteur_du_nas());
[$projets, $sessions] = vivants($d);
$noms = array_column($projets, 'name', 'id');
$duree = function (float $s): string { $m = (int)round($s / 60); return $m < 60 ? "$m min" : intdiv($m, 60) . ' h' . ($m % 60 ? sprintf(' %02d', $m % 60) : ''); };
$lundi = strtotime('monday this week');
$jours = array_fill(0, 7, 0);
foreach ($sessions as $s) {
    $debut = (float)($s['start'] ?? 0) / 1000;
    $long = max(0, (float)($s['end'] ?? 0) / 1000 - $debut);
    if ($debut >= $lundi && $debut < strtotime('+7 days', $lundi) && isset($noms[$s['projectId'] ?? ''])) $jours[(int)date('N', (int)$debut) - 1] += (int)$long;
}
$total = array_sum($jours);
$w = ['code' => 'semaine', 'nom' => 'Ma semaine', 'tailles' => ['petite', 'large', 'grande'], 'titre' => $total ? $duree($total) : 'Rien cette semaine', 'detail' => $total ? 'cette semaine' : 'Lance une session', 'jours' => $jours, 'action' => ['nom' => 'Ouvrir', 'adresse' => '#timer']];
if ($total) $w += ['chiffre' => $total < 3600 ? (string)round($total / 60) : (string)intdiv($total, 3600), 'sous_chiffre' => $total < 3600 ? 'min cette semaine' : 'h cette semaine'];
$r = $d['running'] ?? [];
if (!empty($r['start']) && isset($noms[$r['projectId'] ?? ''])) {
    $debut = (int)($r['start'] / 1000);
    $w = ['titre' => $noms[$r['projectId']], 'detail' => 'En cours depuis ' . (date('Y-m-d', $debut) === date('Y-m-d') ? '' : 'le ' . date('d/m', $debut) . ' à ') . date('H:i', $debut)] + $w;
    unset($w['chiffre'], $w['sous_chiffre']);
}
repondre(['widgets' => [$w]]);
