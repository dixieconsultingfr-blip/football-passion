<?php
require_once __DIR__ . '/blog/helpers.php';
$date_maj_page = '2027-01-01'; // à mettre à jour après chaque tour : tirage, nouvelles affiches, diffusion

$matchsAll = json_decode(@file_get_contents(__DIR__ . '/data/matchs.json'), true) ?? [];
$matchsCdf = array_values(array_filter($matchsAll, fn($m) => ($m['competition'] ?? '') === 'CDF'));
usort($matchsCdf, fn($a, $b) => strcmp($a['date'] . ($a['heure'] ?? ''), $b['date'] . ($b['heure'] ?? '')));

$termines = array_values(array_filter($matchsCdf, fn($m) => ($m['status'] ?? '') === 'FINISHED'));
$enDirect = array_values(array_filter($matchsCdf, fn($m) => ($m['status'] ?? '') === 'LIVE'));
$aVenir   = array_values(array_filter($matchsCdf, fn($m) => !in_array($m['status'] ?? 'SCHEDULED', ['FINISHED', 'LIVE'], true)));

$groupeParJour = function (array $liste): array {
    $out = [];
    foreach ($liste as $m) { $out[$m['date']][] = $m; }
    return $out;
};
$parJourAVenir = $groupeParJour($aVenir);
$termines = array_reverse($termines);
$parJourTermines = $groupeParJour($termines);

$calendrier = [
    ['32es de finale', 'du vendredi 18 au dimanche 20 décembre 2026', '2026-12-18'],
    ['Tirage des 16es de finale', 'effectué le dimanche 20 décembre 2026', '2026-12-20'],
    ['16es de finale', 'du vendredi 8 au dimanche 10 janvier 2027 (programme officiel FFF confirmé)', '2027-01-08'],
    ['8es de finale', 'mercredi 3 février 2027', '2027-02-03'],
    ['Quarts de finale', 'mercredi 3 mars 2027', '2027-03-03'],
    ['Demi-finales', 'mercredi 21 avril 2027', '2027-04-21'],
    ['Finale', 'samedi 15 mai 2027', '2027-05-15'],
];

$faq = [
    ['Quel est le prochain tour de la Coupe de France ?', "Les 16es de finale, du vendredi 8 au dimanche 10 janvier 2027. Le tirage au sort a eu lieu le 20 décembre 2026 ; les 16 affiches, avec le programme officiel de la FFF, sont sur cette page."],
    ['Où voir les matchs de la Coupe de France de football 2026-2027 ?', "Sur cette page : les résultats des 32 matchs des 32es de finale, les affiches des 16es et le calendrier jusqu'à la finale du 15 mai 2027. D'après la programmation de la FFF, beIN SPORTS a diffusé les matchs des 32es de finale."],
    ['Quand se jouent les 32es de finale de la Coupe de France 2026-2027 ?', "Du vendredi 18 au dimanche 20 décembre 2026. C'est le tour d'entrée des 18 clubs de Ligue 1."],
    ['Quand a lieu le tirage des 16es de finale ?', "Le dimanche 20 décembre 2026 à 19h45, diffusé sur beIN SPORTS. Les 16es de finale se jouent du vendredi 8 au dimanche 10 janvier 2027."],
    ['Qui est le tenant du titre ?', "Le RC Lens, vainqueur de l'édition 2026 face à Nice (3-1) au Stade de France. C'était son premier titre dans la compétition."],
    ['Quel club a le plus de Coupes de France ?', "Le Paris Saint-Germain, avec 16 victoires. L'Olympique de Marseille suit avec 10 titres."],
    ['Quand a lieu la finale 2027 ?', "Le samedi 15 mai 2027. C'est la 110e édition de la Coupe de France."],
];

$niveauLibelle = ['L1' => 'Ligue 1', 'L2' => 'Ligue 2', 'L3' => 'Ligue 3', 'N1' => 'National 1', 'N2' => 'National 2', 'N3' => 'National 3', 'R1' => 'Régional 1', 'R2' => 'Régional 2', 'R3' => 'Régional 3'];

$articlesAll = load_articles_index(__DIR__);
$articlesCdf = array_values(array_filter($articlesAll, fn($a) =>
    ($a['categorie'] ?? '') === 'Coupe de France' || in_array('Coupe de France', $a['etiquettes'] ?? [])
));
usort($articlesCdf, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));

$page_title = 'Coupe de France 2026-2027 : matchs, prochain tour, résultats';
$meta_desc  = "Matchs de Coupe de France de football 2026-2027 : résultats des 32es de finale, tirage et affiches des 16es (prochain tour, 8 au 10 janvier 2027), calendrier jusqu'à la finale.";
$og_image   = '/images/coupe-de-france-32es-de-finale-programme.webp';

// Tirage des 16es de finale du 20/12/2026 (Flashscore, Eurosport, Foot Mercato). [domicile, niveau, extérieur, niveau, note, jour et heure]
$tirage16 = [
    ['ES Thaon', 'N2', 'Olympique de Marseille', 'L1', '', 'dimanche 10 janvier, 21h10 (France 3 en clair et beIN SPORTS)'],
    ['Strasbourg', 'L1', 'Le Havre', 'L1', '', 'samedi 9 janvier, 15h (beIN SPORTS)'],
    ['Brest', 'L1', 'Rennes', 'L1', '', 'samedi 9 janvier, 18h (beIN SPORTS)'],
    ['Chambly', 'N1', 'AS Monaco', 'L1', '', 'dimanche 10 janvier, 15h (beIN SPORTS)'],
    ['Nîmes', 'N1', 'Montpellier', 'L2', 'match avancé au vendredi sur demande de la préfecture du Gard', 'vendredi 8 janvier, 20h45 (beIN SPORTS)'],
    ['Saint-Pryvé Saint-Hilaire', 'N1', 'Sochaux', 'L2', '', 'dimanche 10 janvier, 15h (beIN SPORTS)'],
    ["Les Genêts d'Anglet", 'N2', 'Annecy', 'L2', '', 'samedi 9 janvier, 15h (beIN SPORTS)'],
    ['RC Lens', 'L1', 'Auxerre', 'L1', '', 'samedi 9 janvier, 18h (beIN SPORTS)'],
    ['Les Ulis', 'R1', 'Lorient', 'L1', '', 'dimanche 10 janvier, 15h (beIN SPORTS)'],
    ['Bayonne', 'N1', 'Nice', 'L1', '', 'dimanche 10 janvier, 15h (beIN SPORTS)'],
    ['Concarneau', 'L3', 'Paris Saint-Germain', 'L1', 'joué au stade du Roudourou, à Guingamp', 'samedi 9 janvier, 21h (beIN SPORTS 1)'],
    ['Endoume Catalans', 'R1', 'Olympique Lyonnais', 'L1', 'Endoume a éliminé Bourg-Péronnas (Ligue 3) 1-0 en 32es', 'vendredi 8 janvier, 21h (beIN SPORTS)'],
    ['Clermont', 'L2', 'Le Mans', 'L1', "recours de Red Star rejeté : le résultat Clermont - Red Star (6-1) est maintenu (source : FFF)", 'samedi 9 janvier, 15h (beIN SPORTS)'],
    ['Reims', 'L2', 'Versailles', 'L3', '', 'samedi 9 janvier, 18h (beIN SPORTS)'],
    ['Racing Besançon', 'N2', 'Saint-Étienne', 'L2', '', 'samedi 9 janvier, 18h (beIN SPORTS)'],
    ['Lille', 'L1', 'Troyes', 'L1', '', 'samedi 9 janvier, 18h (beIN SPORTS)'],
];

// Une ligne de match : équipes, niveau, score ou heure
function ligne_cdf(array $m, array $niveauLibelle): void {
    $fini = ($m['status'] ?? '') === 'FINISHED' && $m['score_dom'] !== null;
    $tab  = isset($m['tab_dom'], $m['tab_ext']);
    $gagnantDom = $fini && ($m['score_dom'] > $m['score_ext'] || ($tab && $m['score_dom'] === $m['score_ext'] && $m['tab_dom'] > $m['tab_ext']));
    $gagnantExt = $fini && ($m['score_ext'] > $m['score_dom'] || ($tab && $m['score_dom'] === $m['score_ext'] && $m['tab_ext'] > $m['tab_dom']));
    $niv = fn($c) => !empty($m[$c]) ? '<abbr title="' . htmlspecialchars($niveauLibelle[$m[$c]] ?? $m[$c]) . '" class="no-underline text-[10px] text-gray-500 ml-1 align-middle">' . htmlspecialchars($m[$c]) . '</abbr>' : '';
    ?>
    <li class="grid grid-cols-[3.2rem_1fr_auto_1fr] sm:grid-cols-[4rem_1fr_auto_1fr_7.5rem] items-center gap-x-3 gap-y-0.5 px-3 py-2.5">
        <span class="text-xs text-gray-400 tabular-nums"><?= $fini ? 'Terminé' : htmlspecialchars(str_replace(':', 'h', $m['heure'] ?? '')) ?></span>
        <span class="text-sm text-right leading-tight <?= $gagnantDom ? 'text-green-400 font-bold' : 'text-white' ?>"><?= htmlspecialchars($m['domicile']) ?><?= $niv('niv_dom') ?></span>
        <span class="text-xs font-bold tabular-nums px-2 py-0.5 rounded bg-gray-950 text-gray-200 text-center min-w-[3.2rem]"><?= $fini ? (int) $m['score_dom'] . ' - ' . (int) $m['score_ext'] : 'vs' ?></span>
        <span class="text-sm leading-tight <?= $gagnantExt ? 'text-green-400 font-bold' : 'text-white' ?>"><?= htmlspecialchars($m['exterieur']) ?><?= $niv('niv_ext') ?></span>
        <span class="col-span-4 sm:col-span-1 text-[11px] text-gray-500 sm:text-right leading-tight">
            <?php if ($fini && $tab): ?><span class="text-gray-300"><?= (int) $m['tab_dom'] ?>-<?= (int) $m['tab_ext'] ?> t.a.b.</span><?php elseif (!empty($m['chaine']) && !$fini): ?><?= htmlspecialchars($m['chaine']) ?><?php endif; ?>
        </span>
    </li>
    <?php
}

include __DIR__ . '/templates/header.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'FAQPage',
    'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'SportsEvent',
    'name'      => 'Coupe de France 2026-2027',
    'sport'     => 'Football',
    'startDate' => '2026-12-18',
    'endDate'   => '2027-05-15',
    'url'       => 'https://football-passion.fr/coupe-de-france.php',
    'location'  => ['@type' => 'Country', 'name' => 'France'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<nav class="text-xs text-gray-400 mb-6 flex items-center gap-2">
    <a href="/" class="hover:text-green-400 transition-colors">Accueil</a>
    <span>›</span>
    <span>Coupe de France</span>
</nav>

<header class="mb-8 border-b border-gray-800 pb-6">
    <p class="text-green-400 text-xs font-semibold uppercase tracking-widest mb-1">110e édition · entrée des clubs de Ligue 1</p>
    <h1 class="text-4xl font-bold text-white mb-2">Coupe de France 2026-2027</h1>
    <p class="text-gray-300 text-sm max-w-3xl mb-3"><strong class="text-white">Prochain tour de la Coupe de France :</strong> les 16es de finale, du vendredi 8 au dimanche 10 janvier 2027. Tous les matchs de la Coupe de France de football 2026-2027 sont ici : résultats des 32es de finale et affiches du tirage.</p>
    <p class="text-gray-400 text-sm mb-3">Calendriers · Résultats · Analyses — mis à jour le <time datetime="<?= $date_maj_page ?>"><?= date_fr_long($date_maj_page) ?></time></p>
    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm max-w-3xl">
        <div class="bg-gray-900/60 border border-gray-800 rounded-lg px-4 py-2"><dt class="text-gray-500 text-xs uppercase tracking-wider">Tour en cours</dt><dd class="text-white font-semibold">16es de finale, 8-10 janvier</dd></div>
        <div class="bg-gray-900/60 border border-gray-800 rounded-lg px-4 py-2"><dt class="text-gray-500 text-xs uppercase tracking-wider">Tenant du titre</dt><dd class="text-white font-semibold">RC Lens</dd></div>
        <div class="bg-gray-900/60 border border-gray-800 rounded-lg px-4 py-2"><dt class="text-gray-500 text-xs uppercase tracking-wider">Finale</dt><dd class="text-white font-semibold">samedi 15 mai 2027</dd></div>
    </dl>
</header>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2 space-y-10">

        <?php if ($enDirect): ?>
        <section aria-labelledby="direct">
            <h2 id="direct" class="text-xl font-bold text-white mb-3 flex items-center gap-2"><span class="inline-block h-2.5 w-2.5 rounded-full bg-red-500 animate-pulse"></span> En direct</h2>
            <ul class="bg-gray-900/40 border border-red-800/40 rounded-xl divide-y divide-gray-800">
                <?php foreach ($enDirect as $m): ligne_cdf($m, $niveauLibelle); endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <?php if ($termines): ?>
        <section id="resultats" style="scroll-margin-top:5rem" aria-labelledby="h-res">
            <h2 id="h-res" class="text-xl font-bold text-white mb-1">Résultats</h2>
            <p class="text-gray-500 text-xs mb-3">Coupe de France 2026-2027. Le qualifié est en vert ; les tirs au but sont indiqués quand il y en a.</p>
            <?php foreach ($parJourTermines as $jour => $liste): ?>
            <h3 class="text-green-400 text-xs font-semibold uppercase tracking-wider mt-5 mb-2"><?= date_fr_jour($jour) ?> · <?= htmlspecialchars($liste[0]['tour'] ?? '') ?></h3>
            <ul class="bg-gray-900/40 border border-gray-800 rounded-xl divide-y divide-gray-800">
                <?php foreach ($liste as $m): ligne_cdf($m, $niveauLibelle); endforeach; ?>
            </ul>
            <?php endforeach; ?>
        </section>
        <?php endif; ?>

        <section id="programme" style="scroll-margin-top:5rem" aria-labelledby="h-prog">
            <h2 id="h-prog" class="text-xl font-bold text-white mb-1">Prochains matchs</h2>
            <p class="text-gray-500 text-xs mb-3">Heures de Paris. Vérifiez avant le coup d'envoi : la programmation peut changer.</p>
            <?php if (!$parJourAVenir): ?>
            <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 text-center text-gray-500 text-sm">Aucun match programmé pour le moment. Les 32es de finale sont terminés ; les 16es de finale sont à suivre dans la section « Tirage des 16es de finale » ci-dessous.</div>
            <?php else: foreach ($parJourAVenir as $jour => $liste): ?>
            <h3 class="text-green-400 text-xs font-semibold uppercase tracking-wider mt-5 mb-2"><?= date_fr_jour($jour) ?> · <?= htmlspecialchars($liste[0]['tour'] ?? '') ?></h3>
            <ul class="bg-gray-900/40 border border-gray-800 rounded-xl divide-y divide-gray-800">
                <?php foreach ($liste as $m): ligne_cdf($m, $niveauLibelle); endforeach; ?>
            </ul>
            <?php endforeach; endif; ?>
            <p class="text-gray-600 text-xs mt-3">Niveaux : L1 à L3 = Ligues 1 à 3 ; N1 à N3 = National 1 à 3 ; R1 à R3 = Régional 1 à 3.</p>
        </section>

        <section id="tirage" style="scroll-margin-top:5rem" class="bg-gray-900/40 border border-green-800/40 rounded-xl p-5">
            <h2 class="text-xl font-bold text-white mb-2">Tirage des 16es de finale</h2>
            <p class="text-gray-300 text-sm leading-relaxed mb-3">Le tirage au sort a eu lieu le <strong class="text-white">dimanche 20 décembre 2026</strong>. Les 16es de finale se jouent du <strong class="text-white">vendredi 8 au dimanche 10 janvier 2027</strong>. Les jours et horaires ci-dessous sont ceux du programme officiel de la FFF. Le tirage des 8es de finale aura lieu le dimanche 10 janvier 2027, entre 20h et 20h30, dans « Jour de Coupe » sur beIN SPORTS 1. Notre analyse des affiches : <a href="/blog/coupe-de-france-16es-de-finale-programme-petits-exploit-2027" class="text-green-400 underline hover:text-green-300">les petits rêvent d'exploit</a>.</p>
            <ul class="bg-gray-900/40 border border-gray-800 rounded-xl divide-y divide-gray-800">
                <?php foreach ($tirage16 as [$d, $nd, $e, $ne, $note, $quand]): ?>
                <li class="px-3 py-2.5">
                    <p class="text-sm text-white leading-tight"><?= htmlspecialchars($d) ?><abbr title="<?= htmlspecialchars($niveauLibelle[$nd] ?? $nd) ?>" class="no-underline text-[10px] text-gray-500 ml-1 align-middle"><?= $nd ?></abbr> <span class="text-gray-500 mx-1">-</span> <?= htmlspecialchars($e) ?><abbr title="<?= htmlspecialchars($niveauLibelle[$ne] ?? $ne) ?>" class="no-underline text-[10px] text-gray-500 ml-1 align-middle"><?= $ne ?></abbr></p>
                    <?php if ($quand): ?><p class="text-[11px] text-green-400 mt-0.5"><?= htmlspecialchars($quand) ?></p><?php endif; ?>
                    <?php if ($note): ?><p class="text-[11px] text-gray-500 mt-0.5"><?= htmlspecialchars($note) ?></p><?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="text-gray-500 text-xs mt-3">Sources : tirage officiel relayé par Flashscore, Eurosport et Foot Mercato ; programme officiel et décisions publiés par la FFF (fff.fr, articles du 21 au 23 décembre 2026), dont le maintien du résultat Clermont - Red Star et l'avancée de Nîmes - Montpellier au vendredi 8 janvier.</p>
        </section>

        <section id="faq" style="scroll-margin-top:5rem">
            <h2 class="text-xl font-bold text-white mb-4">Questions fréquentes</h2>
            <div class="space-y-2">
                <?php foreach ($faq as [$q, $r]): ?>
                <details class="bg-gray-900/40 border border-gray-800 rounded-lg px-4 py-3 open:border-green-700">
                    <summary class="text-white text-sm font-semibold cursor-pointer"><?= htmlspecialchars($q) ?></summary>
                    <p class="text-gray-400 text-sm leading-relaxed mt-2"><?= htmlspecialchars($r) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <aside class="lg:col-span-1 space-y-8">

        <section class="bg-gray-900/40 border border-gray-800 rounded-xl p-5">
            <h2 class="text-lg font-bold text-white mb-3">Calendrier de l'édition</h2>
            <table class="w-full text-sm">
                <caption class="sr-only">Calendrier de la Coupe de France 2026-2027, des 32es de finale à la finale</caption>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($calendrier as [$tour, $quand, $iso]): ?>
                    <tr><th scope="row" class="text-left font-semibold text-gray-200 py-2 pr-3 align-top"><?= $tour ?></th><td class="text-gray-400 py-2"><time datetime="<?= $iso ?>"><?= $quand ?></time></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="bg-gray-900/40 border border-gray-800 rounded-xl p-5">
            <h2 class="text-lg font-bold text-white mb-2">Où regarder ?</h2>
            <p class="text-gray-400 text-sm leading-relaxed">D'après la programmation de la FFF, beIN SPORTS a diffusé les 32 matchs des 32es de finale. Pour les 16es, le programme officiel de la FFF indique beIN SPORTS pour les 16 matchs, avec ES Thaon - OM aussi diffusé en clair sur France 3. Voir aussi notre <a href="/droits-tv-football.php" class="text-green-400 underline hover:text-green-300">guide des droits TV du football</a>.</p>
        </section>

        <section class="bg-gray-900/40 border border-gray-800 rounded-xl p-5">
            <h2 class="text-lg font-bold text-white mb-3">Nos articles</h2>
            <?php if (!$articlesCdf): ?>
            <p class="text-gray-500 text-xs">Aucun article publié pour le moment.</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php foreach (array_slice($articlesCdf, 0, 6) as $a): ?>
                <a href="/blog/<?= urlencode($a['slug']) ?>" class="block bg-gray-800 border border-gray-700 hover:border-green-600 rounded-lg overflow-hidden transition-colors">
                    <?php if (!empty($a['vignette'])): ?><img src="<?= htmlspecialchars($a['vignette']) ?>" alt="<?= htmlspecialchars($a['image_alt'] ?? $a['titre']) ?>" class="w-full aspect-video object-cover" loading="lazy"><?php endif; ?>
                    <div class="p-3">
                        <p class="text-gray-500 text-[11px] mb-1"><?= !empty($a['date_maj']) ? 'Maj ' : '' ?><?= date('d/m/Y', strtotime($a['date_maj'] ?? $a['date'])) ?></p>
                        <h3 class="text-white font-semibold text-sm leading-snug"><?= htmlspecialchars($a['titre']) ?></h3>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <a href="/blog/?cat=<?= urlencode('Coupe de France') ?>" class="block text-center text-green-400 hover:text-green-300 text-xs font-semibold mt-3">Tous les articles Coupe de France →</a>
            <?php endif; ?>
        </section>
    </aside>
</div>

<section class="flex flex-wrap gap-4 justify-center pt-10 pb-4">
    <a href="/ligue-1.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Ligue 1</a>
    <a href="/ligue-2.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Ligue 2</a>
    <a href="/ligue-3.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Ligue 3</a>
    <a href="/archives.php?comp=CDF&amp;saison=2026-2027" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Tous les résultats</a>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
