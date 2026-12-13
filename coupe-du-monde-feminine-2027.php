<?php
require_once __DIR__ . '/blog/helpers.php';
$date_maj_page = '2026-12-13'; // à mettre à jour après chaque changement (résultats, programme TV, barrages)

$articles = array_values(array_filter(
    load_articles_index(__DIR__),
    fn($a) => (bool) array_intersect(['Bleues', 'Coupe du monde féminine'], $a['etiquettes'] ?? [])
));
usort($articles, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));

$page_title = 'Coupe du monde féminine 2027 : calendrier et groupes';
$meta_desc  = "Mondial féminin 2027 au Brésil (24 juin - 25 juillet) : matchs des Bleues, horaires en France, les 8 groupes, phase finale, stades et diffusion TV.";
$og_image   = '/images/mondial-feminin-2027-tirage-bleues-groupe-f.webp';

// Matchs de la France, heures de Paris (sources : Flashscore, Sport Business Club)
$matchsBleues = [
    ['Dimanche 27 juin 2027', '2027-06-27', 'France - Islande', '20h30', 'Salvador, Arena Fonte Nova'],
    ['Samedi 3 juillet 2027', '2027-07-03', 'France - Cameroun', '21h00', 'Porto Alegre, Beira-Rio'],
    ['Mercredi 7 juillet 2027', '2027-07-07', 'Jamaïque - France', '22h00', 'Rio de Janeiro, Maracanã'],
];

$groupes = [
    'A' => ['Brésil', 'Corée du Nord', 'Nouvelle-Zélande', 'Autriche ou Salvador'],
    'B' => ['Angleterre', 'Danemark', 'Colombie', 'Maroc'],
    'C' => ['Espagne', 'Australie', 'Argentine', 'Malawi'],
    'D' => ['Canada', 'Italie', 'Chine', 'Venezuela ou Afrique du Sud'],
    'E' => ['Allemagne', 'Norvège', 'Corée du Sud', 'Haïti ou Ghana'],
    'F' => ['France', 'Islande', 'Jamaïque', 'Cameroun'],
    'G' => ['Japon', 'Pays-Bas', 'Mexique', 'Algérie'],
    'H' => ['États-Unis', 'Suède', "République d'Irlande", 'Philippines'],
];

// Phase à élimination directe, heures de Paris (heure du Brésil + 5)
$phaseFinale = [
    ['Huitièmes', 'Samedi 10 juillet', '1er C - 2e D', '21h00', 'Recife'],
    ['Huitièmes', 'Dimanche 11 juillet', '1er A - 2e B', '01h00', 'Fortaleza'],
    ['Huitièmes', 'Dimanche 11 juillet', '1er B - 2e A', '18h00', 'Belo Horizonte'],
    ['Huitièmes', 'Dimanche 11 juillet', '1er D - 2e C', '22h00', 'São Paulo'],
    ['Huitièmes', 'Lundi 12 juillet', '1er E - 2e F', '21h00', 'Porto Alegre'],
    ['Huitièmes', 'Mardi 13 juillet', '1er G - 2e H', '01h00', 'Salvador'],
    ['Huitièmes', 'Mardi 13 juillet', '1er F - 2e E', '19h00', 'Fortaleza'],
    ['Huitièmes', 'Mardi 13 juillet', '1er H - 2e G', '23h00', 'Brasília'],
    ['Quarts', 'Vendredi 16 juillet', 'Quart de finale', '21h00', 'Rio de Janeiro'],
    ['Quarts', 'Samedi 17 juillet', 'Quart de finale', '01h00', 'Belo Horizonte'],
    ['Quarts', 'Samedi 17 juillet', 'Quart de finale', '18h00', 'São Paulo'],
    ['Quarts', 'Samedi 17 juillet', 'Quart de finale', '22h00', 'Fortaleza'],
    ['Demies', 'Mardi 20 juillet', 'Demi-finale', '21h00', 'São Paulo'],
    ['Demies', 'Mercredi 21 juillet', 'Demi-finale', '21h00', 'Rio de Janeiro'],
    ['3e place', 'Samedi 24 juillet', 'Match pour la 3e place', '21h00', 'São Paulo'],
    ['Finale', 'Dimanche 25 juillet', 'Finale', '21h00', 'Rio de Janeiro, Maracanã'],
];

$stades = [
    ['Rio de Janeiro', 'Maracanã', '73 139'],
    ['Brasília', 'Arena Mané Garrincha', '69 910'],
    ['Belo Horizonte', 'Mineirão', '66 658'],
    ['Fortaleza', 'Arena Castelão', '57 867'],
    ['Porto Alegre', 'Beira-Rio', '50 848'],
    ['São Paulo', 'Neo Química Arena', '48 905'],
    ['Salvador', 'Arena Fonte Nova', '47 902'],
    ['Recife', 'Arena Pernambuco', '45 440'],
];

$palmares = [
    ['2023', 'Australie et Nouvelle-Zélande', 'Espagne', 'Angleterre', '1-0'],
    ['2019', 'France', 'États-Unis', 'Pays-Bas', '2-0'],
    ['2015', 'Canada', 'États-Unis', 'Japon', '5-2'],
    ['2011', 'Allemagne', 'Japon', 'États-Unis', '2-2, 3-1 aux tirs au but'],
    ['2007', 'Chine', 'Allemagne', 'Brésil', '2-0'],
    ['2003', 'États-Unis', 'Allemagne', 'Suède', '2-1 après prolongation'],
    ['1999', 'États-Unis', 'États-Unis', 'Chine', '0-0, 5-4 aux tirs au but'],
    ['1995', 'Suède', 'Norvège', 'Allemagne', '2-0'],
    ['1991', 'Chine', 'États-Unis', 'Norvège', '2-1'],
];

$faq = [
    ['Quand a lieu la Coupe du monde féminine 2027 ?', "Du 24 juin au 25 juillet 2027, au Brésil. C'est la première Coupe du monde féminine organisée en Amérique du Sud."],
    ['Dans quel groupe sont les Bleues ?', "Dans le groupe F, avec l'Islande, la Jamaïque et le Cameroun."],
    ['À quelle heure jouent les Bleues ?', "En heure de Paris : le 27 juin à 20h30 contre l'Islande, le 3 juillet à 21h contre le Cameroun et le 7 juillet à 22h contre la Jamaïque."],
    ['Sur quelle chaîne voir le Mondial féminin 2027 ?', "Le groupe M6 détient les droits de diffusion en clair en France. La répartition des matchs entre ses chaînes n'est pas encore connue."],
    ['Où se joue la finale ?', 'Au Maracanã, à Rio de Janeiro, le dimanche 25 juillet 2027 à 21h, heure de Paris.'],
    ['Qui est la tenante du titre ?', "L'Espagne, victorieuse de l'Angleterre 1-0 en finale en 2023."],
];

include __DIR__ . '/templates/header.php';

$lk = 'class="text-green-400 underline hover:text-green-300"';
$th = 'class="text-left px-4 py-2"';
$td = 'class="px-4 py-2"';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'SportsEvent',
    'name'     => 'Coupe du monde féminine de la FIFA 2027',
    'sport'    => 'Football',
    'startDate' => '2027-06-24',
    'endDate'   => '2027-07-25',
    'location'  => ['@type' => 'Country', 'name' => 'Brésil'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<nav class="text-xs text-gray-400 mb-8 flex items-center gap-2">
    <a href="/" class="hover:text-green-400 transition-colors">Accueil</a>
    <span>›</span>
    <a href="/coupe-du-monde.php" class="hover:text-green-400 transition-colors">Coupe du Monde</a>
    <span>›</span>
    <span>Féminine 2027</span>
</nav>

<header class="mb-8">
    <p class="text-green-400 text-xs font-semibold uppercase tracking-widest mb-1">Brésil · 24 juin - 25 juillet 2027</p>
    <h1 class="text-4xl font-bold text-white mb-2">Coupe du monde féminine 2027 : calendrier, groupes et Bleues</h1>
    <p class="text-gray-500 text-xs mb-4">Mis à jour le <time datetime="<?= $date_maj_page ?>"><?= date_fr_long($date_maj_page) ?></time></p>
    <p class="text-gray-300 leading-relaxed max-w-2xl">
        32 sélections, huit villes brésiliennes et une finale au Maracanã. Le tirage au sort du 11 décembre 2026 a placé la France dans le groupe F : voici quand jouent les Bleues, qui elles peuvent croiser ensuite et comment suivre le tournoi depuis la France.
    </p>
</header>

<nav class="flex flex-wrap gap-2 mb-10" aria-label="Sections de la page">
    <?php foreach (['bleues' => 'Les Bleues', 'groupes' => 'Les 8 groupes', 'phase-finale' => 'Phase finale', 'stades' => 'Stades', 'diffusion' => 'TV', 'palmares' => 'Palmarès', 'faq' => 'FAQ'] as $ancre => $nom): ?>
    <a href="#<?= $ancre ?>" class="bg-gray-800 border border-gray-700 hover:border-green-600 text-gray-300 hover:text-white px-4 py-2 text-xs font-semibold rounded-full transition-colors"><?= $nom ?></a>
    <?php endforeach; ?>
</nav>

<section id="bleues" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-4">Les matchs des Bleues au Mondial 2027</h2>
    <div class="overflow-x-auto mb-4">
        <table class="w-full text-sm bg-gray-800 border border-green-800/60 rounded-xl overflow-hidden">
            <caption class="text-left text-gray-400 text-xs px-4 py-2">Coupe du monde féminine 2027, groupe F : les trois matchs de la France (heures de Paris)</caption>
            <thead class="bg-gray-900/60 text-gray-400 text-xs uppercase"><tr><th <?= $th ?>>Date</th><th <?= $th ?>>Match</th><th <?= $th ?>>Heure</th><th <?= $th ?>>Ville et stade</th></tr></thead>
            <tbody class="text-gray-300">
            <?php foreach ($matchsBleues as [$jour, $iso, $match, $heure, $lieu]): ?>
                <tr class="border-t border-gray-700"><td <?= $td ?>><time datetime="<?= $iso ?>"><?= $jour ?></time></td><td class="px-4 py-2 font-semibold text-white"><?= $match ?></td><td <?= $td ?>><?= $heure ?></td><td <?= $td ?>><?= $lieu ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-gray-300 leading-relaxed mb-3">Les deux premières de chaque groupe vont en huitièmes, face aux équipes du groupe E (Allemagne, Norvège, Corée du Sud, et Haïti ou Ghana). La suite dépend donc de la place des Bleues :</p>
    <div class="overflow-x-auto">
        <table class="w-full text-sm bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
            <caption class="text-left text-gray-400 text-xs px-4 py-2">Parcours possible de la France après les poules (heures de Paris)</caption>
            <thead class="bg-gray-900/60 text-gray-400 text-xs uppercase"><tr><th <?= $th ?>>Tour</th><th <?= $th ?>>Si la France finit 1re</th><th <?= $th ?>>Si elle finit 2e</th></tr></thead>
            <tbody class="text-gray-300">
                <tr class="border-t border-gray-700"><td <?= $td ?>>Huitième</td><td <?= $td ?>>13 juillet, 19h, Fortaleza</td><td <?= $td ?>>12 juillet, 21h, Porto Alegre</td></tr>
                <tr class="border-t border-gray-700"><td <?= $td ?>>Quart</td><td <?= $td ?>>17 juillet, 18h, São Paulo</td><td <?= $td ?>>16 juillet, 21h, Rio de Janeiro</td></tr>
                <tr class="border-t border-gray-700"><td <?= $td ?>>Demie</td><td <?= $td ?>>21 juillet, 21h, Rio de Janeiro</td><td <?= $td ?>>20 juillet, 21h, São Paulo</td></tr>
            </tbody>
        </table>
    </div>
</section>

<section id="groupes" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-4">Les 8 groupes du Mondial féminin 2027</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach ($groupes as $lettre => $equipes): ?>
        <div class="bg-gray-800 border <?= $lettre === 'F' ? 'border-green-500' : 'border-gray-700' ?> rounded-xl p-4">
            <h3 class="text-green-400 font-bold text-sm uppercase mb-2">Groupe <?= $lettre ?></h3>
            <ul class="text-gray-300 text-sm space-y-1">
                <?php foreach ($equipes as $e): ?><li<?= $e === 'France' ? ' class="text-white font-bold"' : '' ?>><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    </div>
    <p class="text-gray-500 text-xs mt-3">Les trois dernières places se jouent en barrages intercontinentaux en février-mars 2027.</p>
</section>

<section id="phase-finale" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-4">Calendrier de la phase finale</h2>
    <p class="text-gray-300 leading-relaxed mb-3">Le tournoi s'ouvre le jeudi 24 juin avec Brésil - Nouvelle-Zélande au Maracanã. Les matchs à élimination directe commencent le 10 juillet (heure du Brésil).</p>
    <div class="overflow-x-auto">
        <table class="w-full text-sm bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
            <caption class="text-left text-gray-400 text-xs px-4 py-2">Coupe du monde féminine 2027 : des huitièmes à la finale (date et heure de Paris)</caption>
            <thead class="bg-gray-900/60 text-gray-400 text-xs uppercase"><tr><th <?= $th ?>>Tour</th><th <?= $th ?>>Date</th><th <?= $th ?>>Affiche</th><th <?= $th ?>>Heure</th><th <?= $th ?>>Ville</th></tr></thead>
            <tbody class="text-gray-300">
            <?php foreach ($phaseFinale as [$tour, $jour, $affiche, $heure, $ville]): ?>
                <tr class="border-t border-gray-700"><td <?= $td ?>><?= $tour ?></td><td <?= $td ?>><?= $jour ?></td><td <?= $td ?>><?= $affiche ?></td><td <?= $td ?>><?= $heure ?></td><td <?= $td ?>><?= $ville ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="stades" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-4">Les 8 villes hôtes et leurs stades</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
            <caption class="text-left text-gray-400 text-xs px-4 py-2">Stades du Mondial féminin 2027 au Brésil, du plus grand au plus petit</caption>
            <thead class="bg-gray-900/60 text-gray-400 text-xs uppercase"><tr><th <?= $th ?>>Ville</th><th <?= $th ?>>Stade</th><th <?= $th ?>>Capacité</th></tr></thead>
            <tbody class="text-gray-300">
            <?php foreach ($stades as [$ville, $stade, $places]): ?>
                <tr class="border-t border-gray-700"><td <?= $td ?>><?= $ville ?></td><td <?= $td ?>><?= $stade ?></td><td <?= $td ?>><?= $places ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="diffusion" style="scroll-margin-top:5rem" class="mb-12 bg-gray-800 border border-green-800/40 rounded-xl p-6">
    <h2 class="text-xl font-bold text-white mb-3">Sur quelle chaîne voir le Mondial féminin 2027 ?</h2>
    <p class="text-gray-300 text-sm leading-relaxed">Le groupe <strong class="text-white">M6</strong> détient les droits de diffusion en clair en France (source : Sport Business Club). Avec le décalage horaire, les Bleues joueront en soirée. La répartition match par match n'est pas encore connue : nous compléterons cette page dès son annonce. Voir aussi nos <a href="/droits-tv-football.php" <?= $lk ?>>droits TV du football</a>.</p>
</section>

<section id="palmares" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-4">Palmarès de la Coupe du monde féminine</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
            <caption class="text-left text-gray-400 text-xs px-4 py-2">Les neuf finales de 1991 à 2023</caption>
            <thead class="bg-gray-900/60 text-gray-400 text-xs uppercase"><tr><th <?= $th ?>>Année</th><th <?= $th ?>>Pays hôte</th><th <?= $th ?>>Vainqueur</th><th <?= $th ?>>Finaliste</th><th <?= $th ?>>Score</th></tr></thead>
            <tbody class="text-gray-300">
            <?php foreach ($palmares as [$annee, $hote, $vainqueur, $finaliste, $score]): ?>
                <tr class="border-t border-gray-700"><td <?= $td ?>><?= $annee ?></td><td <?= $td ?>><?= $hote ?></td><td class="px-4 py-2 font-semibold text-white"><?= $vainqueur ?></td><td <?= $td ?>><?= $finaliste ?></td><td <?= $td ?>><?= $score ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-gray-300 text-sm leading-relaxed mt-3">La France n'a jamais atteint la finale. Son meilleur résultat est une 4e place en 2011, suivie de trois sorties en quarts en 2015, 2019 et 2023.</p>
</section>

<section class="mb-12">
    <h2 class="text-xl font-bold text-white mb-3">Notre avis</h2>
    <p class="text-gray-300 leading-relaxed max-w-2xl">Franchement, ce Mondial a tout pour être suivi : un pays qui vit le football, des stades mythiques et des horaires faciles pour la France. Côté Bleues, le groupe est abordable, mais le plafond des quarts reste à briser. On espère du beau jeu, et que la meilleure équipe l'emporte.</p>
</section>

<?php if ($articles): ?>
<section class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-5">Nos articles sur les Bleues</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach (array_slice($articles, 0, 6) as $a): ?>
        <a href="/blog/<?= urlencode($a['slug']) ?>" class="bg-gray-800 border border-gray-700 hover:border-green-600 rounded-xl p-4 transition-colors block">
            <p class="text-gray-500 text-xs mb-2"><?= !empty($a['date_maj']) ? 'Maj ' : '' ?><?= date('d/m/Y', strtotime($a['date_maj'] ?? $a['date'])) ?></p>
            <h3 class="text-white font-semibold text-sm leading-snug mb-2"><?= htmlspecialchars($a['titre']) ?></h3>
            <p class="text-gray-400 text-xs leading-relaxed"><?= htmlspecialchars($a['extrait']) ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section id="faq" style="scroll-margin-top:5rem" class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-5">Questions fréquentes sur le Mondial féminin 2027</h2>
    <div class="space-y-3">
        <?php foreach ($faq as [$question, $reponse]): ?>
        <details class="group bg-gray-800 border border-gray-700 rounded-xl p-5 open:border-green-700">
            <summary class="text-white font-semibold cursor-pointer list-none flex justify-between items-center gap-4"><?= htmlspecialchars($question) ?><span class="text-green-400 shrink-0 group-open:rotate-45 transition-transform">＋</span></summary>
            <p class="text-gray-400 text-sm leading-relaxed mt-3"><?= htmlspecialchars($reponse) ?></p>
        </details>
        <?php endforeach; ?>
    </div>
</section>

<section class="flex flex-wrap gap-4 justify-center pb-4">
    <a href="/equipe-france.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Équipe de France</a>
    <a href="/coupe-du-monde.php" class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-5 py-2 text-sm font-semibold rounded transition-colors">Toutes les Coupes du Monde</a>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
