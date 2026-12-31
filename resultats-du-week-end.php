<?php
require_once __DIR__ . '/blog/helpers.php';

$matchsAll = json_decode(@file_get_contents(__DIR__ . '/data/matchs.json'), true) ?? [];

$competitions = [
    'L1' => 'Ligue 1', 'L2' => 'Ligue 2', 'L3' => 'Ligue 3', 'CDF' => 'Coupe de France',
    'CL' => 'Champions League', 'Europa' => 'Europa League', 'Conference' => 'Ligue Conférence', 'France' => 'Équipe de France',
];

// Fenêtre du dernier week-end : du vendredi au lundi qui suit le dernier dimanche écoulé
// (le samedi, on affiche le week-end en cours : vendredi et samedi).
$tz = new DateTimeZone('Europe/Paris');
$auj = new DateTime('today', $tz);
$dow = (int) $auj->format('N'); // 1 = lundi ... 7 = dimanche
if ($dow === 6) {
    $debut = (clone $auj)->modify('-1 day');
    $fin   = clone $auj;
} else {
    $dimanche = clone $auj;
    if ($dow !== 7) { $dimanche->modify('last sunday'); }
    $debut = (clone $dimanche)->modify('-2 days');
    $fin   = (clone $dimanche)->modify('+1 day');
}
$d1 = $debut->format('Y-m-d');
$d2 = $fin->format('Y-m-d');

$matchs = array_values(array_filter($matchsAll, fn($m) => ($m['status'] ?? '') === 'FINISHED' && $m['date'] >= $d1 && $m['date'] <= $d2 && isset($m['score_dom'], $m['score_ext'])));
usort($matchs, fn($a, $b) => strcmp($a['date'] . ($a['heure'] ?? ''), $b['date'] . ($b['heure'] ?? '')));
$groupes = [];
foreach ($matchs as $m) { $groupes[$m['competition'] ?? '?'][] = $m; }

$libelleFenetre = 'du ' . date_fr_long($d1) . ' au ' . date_fr_long($d2);
$page_title = 'Résultats du week-end de football : Ligue 1, Ligue 2, Coupe — Football Passion';
$meta_desc  = "Les résultats du dernier week-end de football : Ligue 1, Ligue 2, Ligue 3, Coupe de France et Europe, mis à jour chaque lundi avec les scores vérifiés.";
include __DIR__ . '/templates/header.php';
?>

<nav class="text-xs text-gray-400 mb-8 flex items-center gap-2">
    <a href="/" class="hover:text-green-400 transition-colors">Accueil</a><span>›</span>
    <span class="text-gray-400">Résultats du week-end</span>
</nav>

<header class="mb-8">
    <h1 class="text-4xl font-bold text-white mb-2">Résultats du week-end</h1>
    <p class="text-gray-400 text-sm">Matchs <?= htmlspecialchars($libelleFenetre) ?>. Page mise à jour à chaque nouveau week-end, avec les scores vérifiés.</p>
</header>

<?php if (!$groupes): ?>
<div class="bg-gray-800 border border-gray-700 rounded-xl p-6 text-center text-gray-400 text-sm mb-8">
    Aucun résultat enregistré pour cette période. Retrouvez le <a href="/calendrier.php" class="text-green-400 underline">calendrier des prochains matchs</a>.
</div>
<?php else: foreach ($competitions as $code => $label): if (empty($groupes[$code])) continue; ?>
<section class="mb-8">
    <h2 class="text-green-400 text-xs font-bold uppercase tracking-wider mb-3"><?= htmlspecialchars($label) ?></h2>
    <div class="space-y-2">
        <?php foreach ($groupes[$code] as $m): ?>
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6">
            <div class="text-gray-500 text-xs sm:w-32 shrink-0"><?= date_fr_jour($m['date']) ?></div>
            <div class="flex-1 flex flex-col items-center gap-1">
                <?php if (!empty($m['tour'])): ?><span class="text-gray-400 text-[11px] uppercase tracking-wide"><?= htmlspecialchars($m['tour']) ?></span>
                <?php elseif (!empty($m['journee'])): ?><span class="text-gray-400 text-[11px] uppercase tracking-wide">Journée <?= (int) $m['journee'] ?></span><?php endif; ?>
                <div class="flex items-center justify-center gap-3 w-full">
                    <span class="text-white font-semibold text-sm text-right flex-1"><?= htmlspecialchars($m['domicile']) ?></span>
                    <span class="text-green-400 font-bold text-sm px-2 whitespace-nowrap"><?= (int) $m['score_dom'] ?> – <?= (int) $m['score_ext'] ?></span>
                    <span class="text-white font-semibold text-sm flex-1"><?= htmlspecialchars($m['exterieur']) ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach; endif; ?>

<section class="flex flex-wrap gap-4 justify-center my-10">
    <a href="/calendrier.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">📅 Prochains matchs</a>
    <a href="/ligue-1.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Classement Ligue 1</a>
    <a href="/blog/" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">📰 Tous les articles</a>
</section>

<?php include __DIR__ . '/templates/newsletter-encart.php'; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
