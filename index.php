<?php
// Hub evergreen football - Accueil
// Charger les données
require_once __DIR__ . '/blog/helpers.php';
$articles = load_articles_index(__DIR__);
$categories = json_decode(file_get_contents(__DIR__ . '/data/categories.json'), true) ?? [];

$logosCompetitions = [
    'L1'     => '/images/logo/logo-ligue-1.webp',
    'L2'     => '/images/logo/logo-ligue-2.png',
    'L3'     => '/images/logo/Logo_de_la_Ligue_3.svg.webp',
    'CL'     => '/images/logo/logo-champions-league.webp',
    'Europa' => '/images/logo/logo-europa-league.webp',
    'Conference' => '/images/logo/logo-conference-uefa.png',
    'France' => '/images/logo/logo-equipe-france.svg',
];

$hubs = [
    'france'           => '/equipe-france.php',
    'euro'             => '/euro.php',
    'coupe-du-monde'   => '/coupe-du-monde.php',
    'ligue-1'          => '/ligue-1.php',
    'ligue-2'          => '/ligue-2.php',
    'ligue-3'          => '/ligue-3.php',
    'champions-league' => '/champions-league.php',
    'europa-league'    => '/europa-league.php',
    'conference-league' => '/conference-league.php',
    'coupe-de-france'  => '/coupe-de-france.php',
];

$page_title = 'Football Passion — L1, L2, Champions League, Europa, Euro, CDM';
$meta_desc = 'Hub evergreen football. Calendriers, matchs, analyses, actualités de la Ligue 1, Champions League, Europa League, Euro, Coupe du Monde, CAN et Équipe de France.';

include __DIR__ . '/templates/header.php';
?>

<?php
$tickerComps = ['L1', 'L2', 'L3', 'CL', 'Europa', 'Conference', 'CDF']; $tickerLabel = '⚽ Actus & scores'; $tickerLink = '/calendrier.php'; $tickerGlobal = 4; $tickerArticles = 3;
include __DIR__ . '/templates/ticker-resultats.php';
?>

<section class="relative overflow-hidden rounded-2xl mb-12 border border-gray-800">
    <!-- Fond -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900"></div>

    <!-- Texture terrain (cercle central + ligne médiane, tres discret) -->
    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 320" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <line x1="400" y1="0" x2="400" y2="320" stroke="#4ade80" stroke-width="1" opacity="0.08"/>
        <circle cx="400" cy="160" r="70" fill="none" stroke="#4ade80" stroke-width="1" opacity="0.08"/>
        <circle cx="400" cy="160" r="3" fill="#4ade80" opacity="0.15"/>
        <path d="M0,0 L0,90 A90,90 0 0,0 90,0 Z" fill="none" stroke="#4ade80" stroke-width="1" opacity="0.06"/>
        <path d="M800,320 L800,230 A90,90 0 0,0 710,320 Z" fill="none" stroke="#4ade80" stroke-width="1" opacity="0.06"/>
    </svg>

    <!-- Halo -->
    <div class="absolute -top-24 -right-16 w-72 h-72 bg-green-500/10 blur-3xl rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-16 w-72 h-72 bg-green-500/10 blur-3xl rounded-full pointer-events-none"></div>

    <div class="relative py-16 px-6 text-center">
        <div class="inline-flex items-center gap-4 mb-4">
            <img src="/images/charte-graphique/logo-fp-dynamique.png" alt="" width="286" height="220" class="w-20 sm:w-28 h-auto drop-shadow-lg" />
            <h1 class="text-4xl sm:text-5xl font-bold text-white">Football <span class="text-green-400">Passion</span></h1>
        </div>
        <p class="text-base sm:text-lg italic text-green-400 mb-4">L'actu foot avec fair-play et des avis éclairés</p>
        <p class="text-xl text-gray-300 mb-1">Calendriers • Matchs • Analyses • Actualités</p>
        <p class="text-sm text-green-500/80 font-medium mb-6">football-passion.fr</p>
        <div class="flex flex-wrap justify-center gap-2">
            <?php foreach ($categories as $cat): ?>
            <?php $catHref = $hubs[$cat['slug']] ?? '/blog/?cat=' . urlencode($cat['code']); ?>
            <a href="<?= htmlspecialchars($catHref) ?>" class="px-3 py-1 text-xs font-semibold text-gray-400 border border-gray-700 rounded-full hover:border-green-600 hover:text-green-400 transition-colors"><?= htmlspecialchars($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Coupe de France -->
<section class="mb-6">
    <a href="/coupe-de-france.php" class="flex flex-col sm:flex-row sm:items-center gap-3 bg-gray-900/60 border border-green-700/70 hover:border-green-500 rounded-xl p-5 transition-colors">
        <div class="flex-1">
            <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-1">Tirage des 16es effectué · matchs du 8 au 10 janvier</p>
            <p class="text-white font-bold">Coupe de France : les 16es de finale sont connus, Concarneau (L3) reçoit le PSG</p>
            <p class="text-gray-400 text-sm mt-1">Thaon - OM, Concarneau - PSG, Endoume - Lyon, Brest - Rennes : les 16 affiches, et tous les résultats des 32es de finale.</p>
        </div>
        <span class="text-green-400 text-xs font-semibold shrink-0">Voir les affiches →</span>
    </a>
</section>

<!-- Euro 2028 -->
<section class="mb-6">
    <a href="/euro-2028.php" class="flex flex-col sm:flex-row sm:items-center gap-3 bg-green-900/10 border border-green-800 hover:border-green-600 rounded-xl p-5 transition-colors">
        <div class="flex-1">
            <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-1">Prochain Euro</p>
            <p class="text-white font-bold">Euro 2028 : date, lieu, équipes, stades et qualifications</p>
            <p class="text-gray-400 text-sm mt-1">Du 9 juin au 9 juillet 2028 dans quatre pays hôtes (Angleterre, Écosse, pays de Galles, Irlande) : 24 équipes, 9 stades, finale à Wembley.</p>
        </div>
        <span class="text-green-400 text-xs font-semibold shrink-0">Tout savoir sur l'Euro 2028 →</span>
    </a>
</section>

<!-- Ligue des Nations -->
<section class="mb-12">
    <a href="/ligue-des-nations.php" class="flex flex-col sm:flex-row sm:items-center gap-3 bg-green-900/10 border border-green-800 hover:border-green-600 rounded-xl p-5 transition-colors">
        <div class="flex-1">
            <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-1">Avant l'Euro 2028</p>
            <p class="text-white font-bold">Ligue des Nations 2026-2027 : calendrier, classements et diffusion</p>
            <p class="text-gray-400 text-sm mt-1">Premier match de Zidane sur le banc des Bleus, calendrier du groupe A1 et classements des 14 groupes.</p>
        </div>
        <span class="text-green-400 text-xs font-semibold shrink-0">Voir la compétition →</span>
    </a>
</section>

<!-- Catégories -->
<section class="mb-12">
    <h2 class="text-3xl font-bold mb-6">Catégories</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ($categories as $cat): ?>
        <?php $catHref = $hubs[$cat['slug']] ?? '/blog/?cat=' . urlencode($cat['code']); ?>
        <a href="<?php echo $catHref; ?>" class="bg-gray-800 p-4 rounded-lg hover:bg-green-900 transition">
            <div class="flex items-center gap-2 mb-1">
                <?php if (!empty($logosCompetitions[$cat['code']])): ?>
                <span class="inline-flex items-center justify-center w-6 h-6 bg-white rounded-full p-1 shrink-0">
                    <img src="<?php echo htmlspecialchars($logosCompetitions[$cat['code']]); ?>" alt="" class="w-full h-full object-contain" loading="lazy" />
                </span>
                <?php endif; ?>
                <h3 class="font-bold text-green-400"><?php echo htmlspecialchars($cat['name']); ?></h3>
            </div>
            <p class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($cat['description']); ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/templates/reels-recents.php'; ?>
<?php include __DIR__ . '/templates/newsletter-encart.php'; ?>

<!-- Derniers articles -->
<?php
// Du plus récent au plus ancien : date de mise à jour si elle existe, sinon date de création ; à égalité, l'article le plus récent (id le plus élevé) d'abord.
$articlesRecents = $articles;
usort($articlesRecents, function ($a, $b) {
    $c = strcmp($b['date_maj'] ?? $b['date'], $a['date_maj'] ?? $a['date']);
    return $c !== 0 ? $c : ($b['id'] <=> $a['id']);
});
?>
<section class="mb-12">
    <h2 class="text-3xl font-bold mb-6">Derniers articles</h2>
    <?php if (empty($articles)): ?>
        <p class="text-gray-400">Aucun article pour le moment.</p>
    <?php else: ?>
        <div class="grid gap-6">
            <?php foreach (array_slice($articlesRecents, 0, 6) as $article): ?>
            <article class="bg-gray-800 p-6 rounded-lg hover:bg-gray-700 transition">
                <h3 class="text-xl font-bold text-green-400 mb-2"><?php echo htmlspecialchars($article['titre']); ?></h3>
                <p class="text-sm text-gray-400 mb-3">
                    <span class="bg-gray-700 px-2 py-1 rounded text-xs"><?php echo htmlspecialchars($article['categorie']); ?></span>
                    • <?php echo !empty($article['date_maj']) ? 'Maj ' : ''; ?><?php echo htmlspecialchars(date('d/m/Y', strtotime($article['date_maj'] ?? $article['date']))); ?>
                </p>
                <p class="text-gray-300 mb-4"><?php echo htmlspecialchars($article['extrait']); ?></p>
                <a href="/blog/<?php echo urlencode($article['slug']); ?>" class="text-green-400 hover:text-green-300">Lire la suite →</a>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
