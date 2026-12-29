<?php
header('Content-Type: text/html; charset=utf-8');
define('BASE_PATH', __DIR__ . '/..');
require_once __DIR__ . '/helpers.php';

$slug = trim($_GET['slug'] ?? '');

// ── Vue article individuel ───────────────────────────────────────────────────
if ($slug !== '') {
    $article = preg_match('/^[a-z0-9-]+$/', $slug) ? load_article(BASE_PATH, $slug) : null;

    // URL tronquée (lien coupé sur un réseau social, par ex.) : si le début du slug correspond
    // à un seul article publié, on redirige en 301 plutôt que d'afficher une 404.
    if (!$article && preg_match('/^[a-z0-9-]+$/', $slug)) {
        $prefixe = rtrim($slug, '-');
        if (strlen($prefixe) >= 8) {
            $candidats = array_values(array_filter(
                load_articles_index(BASE_PATH),
                fn($a) => str_starts_with($a['slug'] ?? '', $prefixe)
            ));
            if (count($candidats) === 1) {
                header('Location: https://football-passion.fr/blog/' . rawurlencode($candidats[0]['slug']), true, 301);
                exit;
            }
        }
    }

    if (!$article) {
        http_response_code(404);
        $page_title = 'Article introuvable – Football Passion';
        $meta_desc  = 'Cet article n\'existe pas.';
        include BASE_PATH . '/templates/header.php';
        echo '<div class="min-h-64 flex flex-col items-center justify-center py-24 text-center">
            <div class="text-6xl mb-6">⚽</div>
            <h1 class="text-3xl font-bold text-white mb-4">Article introuvable</h1>
            <a href="/blog/" class="text-green-400 hover:text-green-300 border border-green-600 px-6 py-3 rounded transition-colors">← Retour au blog</a>
        </div>';
        include BASE_PATH . '/templates/footer.php';
        exit;
    }

    $page_title   = htmlspecialchars($article['meta_title'] ?? $article['titre']) . ' — Football Passion';
    $meta_desc    = $article['meta_desc'] ?? $article['extrait'];
    $og_image     = $article['image'] ?? $article['vignette'] ?? null;
    $og_type      = 'article';
    $articleUrlAbs = 'https://football-passion.fr/blog/' . rawurlencode($article['slug']);
    $canonical_url = $articleUrlAbs;
    include BASE_PATH . '/templates/header.php';
    $articleImageAbs = 'https://football-passion.fr' . ($article['image'] ?? $article['vignette'] ?? '/images/charte-graphique/logo-fp-dynamique-512.png');
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "NewsArticle",
      "headline": <?= json_encode($article['titre'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
      "description": <?= json_encode($article['extrait'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
      "image": [<?= json_encode($articleImageAbs) ?>],
      "datePublished": <?= json_encode($article['date'] . 'T08:00:00+02:00') ?>,
      "dateModified": <?= json_encode(($article['date_maj'] ?? $article['date']) . 'T08:00:00+02:00') ?>,
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": <?= json_encode($articleUrlAbs) ?>
      },
      "author": {
        "@type": "Person",
        "name": <?= json_encode($article['auteur']) ?>,
        "url": "https://football-passion.fr/a-propos.php"
      },
      "publisher": {
        "@type": "Organization",
        "name": "Football Passion",
        "logo": {
          "@type": "ImageObject",
          "url": "https://football-passion.fr/images/charte-graphique/logo-fp-dynamique-512.png"
        }
      }
    }
    </script>
<!-- Breadcrumb -->
<nav class="text-xs text-gray-400 mb-8 flex items-center gap-2">
    <a href="/" class="hover:text-green-400 transition-colors">Accueil</a>
    <span>›</span>
    <a href="/blog/" class="hover:text-green-400 transition-colors">Blog</a>
    <span>›</span>
    <span class="text-gray-400 truncate max-w-xs"><?= htmlspecialchars($article['titre']) ?></span>
</nav>

<article class="max-w-3xl mx-auto">
    <header class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <a href="/blog/?cat=<?= urlencode($article['categorie']) ?>" class="bg-green-900 border border-green-700 hover:bg-green-800 hover:border-green-500 text-green-400 hover:text-green-300 text-xs px-3 py-1 rounded font-semibold uppercase tracking-wider transition-colors" title="Tous les articles de la catégorie <?= htmlspecialchars($article['categorie']) ?>">
                <?= htmlspecialchars($article['categorie']) ?>
            </a>
            <?php if (!empty($article['date_maj']) && $article['date_maj'] !== $article['date']): ?>
            <time class="text-gray-500 text-sm" datetime="<?= htmlspecialchars($article['date_maj']) ?>">Mis à jour le <?= date_fr_long($article['date_maj']) ?></time>
            <?php else: ?>
            <time class="text-gray-500 text-sm" datetime="<?= htmlspecialchars($article['date']) ?>"><?= date_fr_long($article['date']) ?></time>
            <?php endif; ?>
            <span class="text-gray-600 text-sm">· <a href="/a-propos.php" class="hover:text-green-400 transition-colors"><?= htmlspecialchars($article['auteur']) ?></a></span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight mb-5">
            <?= htmlspecialchars($article['titre']) ?>
        </h1>

        <p class="text-gray-300 text-lg leading-relaxed border-l-4 border-green-500 pl-4">
            <?= htmlspecialchars($article['extrait']) ?>
        </p>
    </header>

    <?php if (!empty($article['image'])): ?>
    <figure class="mb-8 rounded-xl overflow-hidden border border-gray-700">
        <img src="<?= htmlspecialchars($article['image']) ?>"
             alt="<?= htmlspecialchars($article['image_alt'] ?? $article['titre']) ?>"
             class="w-full" loading="eager" />
    </figure>
    <?php endif; ?>

    <div class="prose-fp text-gray-200 leading-relaxed space-y-4">
        <?= $article['contenu'] ?>
    </div>

    <?php if (($article['categorie'] ?? '') === 'Euro' || in_array('Euro 2028', $article['etiquettes'] ?? [], true)): ?>
    <aside class="mt-10 bg-gray-800 border border-green-800/40 rounded-xl p-5" aria-label="Dossier Euro 2028">
        <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-2">Dossier Euro 2028</p>
        <p class="text-gray-300 text-sm leading-relaxed mb-3">L'<a href="/euro-2028.php" class="text-green-400 underline hover:text-green-300">Euro 2028</a> se joue du 9 juin au 9 juillet 2028 dans quatre pays hôtes : tout savoir sur la date, le lieu et les équipes.</p>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-sm">
            <li><a href="/euro-2028-pays-hotes.php" class="text-green-400 underline hover:text-green-300">Pays hôtes de l'Euro 2028</a></li>
            <li><a href="/euro-2028-les-equipes.php" class="text-green-400 underline hover:text-green-300">Les équipes de l'Euro 2028</a></li>
            <li><a href="/euro-2028-les-9-stades.php" class="text-green-400 underline hover:text-green-300">Les 9 stades</a></li>
            <li><a href="/euro-2028-les-8-villes-hotes.php" class="text-green-400 underline hover:text-green-300">Où se joue l'Euro 2028 ? Les 8 villes</a></li>
            <li><a href="/euro-2028-qualifications.php" class="text-green-400 underline hover:text-green-300">Calendrier des qualifications</a></li>
            <li><a href="/comment-regarder-euro-2028.php" class="text-green-400 underline hover:text-green-300">Où regarder l'Euro 2028</a></li>
        </ul>
    </aside>
    <?php endif; ?>

    <?php if (($article['categorie'] ?? '') === 'CAN' || in_array('CAN 2027', $article['etiquettes'] ?? [], true)): ?>
    <aside class="mt-10 bg-gray-800 border border-green-800/40 rounded-xl p-5" aria-label="Dossier CAN 2027">
        <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-2">Dossier CAN 2027</p>
        <p class="text-gray-300 text-sm leading-relaxed mb-3">Éliminatoires de la <a href="/can-2027.php" class="text-green-400 underline hover:text-green-300">CAN 2027</a> : classements des 12 groupes, programme des prochaines journées et tous nos articles.</p>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-sm">
            <li><a href="/can-2027.php#classements" class="text-green-400 underline hover:text-green-300">Classements des 12 groupes</a></li>
            <li><a href="/can-2027.php#programme" class="text-green-400 underline hover:text-green-300">Programme des journées 3 et 4</a></li>
            <li><a href="/blog/?cat=CAN" class="text-green-400 underline hover:text-green-300">Tous les articles CAN</a></li>
        </ul>
    </aside>
    <?php endif; ?>

    <?php
    // Maillage interne : articles liés (portraits de Ligue 3 entre eux, sinon même étiquette puis même catégorie)
    $slugCourant = $article['slug'] ?? '';
    $estPortraitL3 = str_contains($slugCourant, 'portrait') && ($article['categorie'] ?? '') === 'L3';
    $prioritaires = [];
    $secondaires = [];
    foreach (load_articles_index(BASE_PATH) as $autre) {
        if (($autre['slug'] ?? '') === $slugCourant || empty($autre['slug']) || empty($autre['titre'])) continue;
        $memeCat = ($autre['categorie'] ?? '') === ($article['categorie'] ?? '');
        if ($estPortraitL3) {
            if ($memeCat && str_contains($autre['slug'], 'portrait')) $prioritaires[] = $autre;
            continue;
        }
        $tagCommun = count(array_intersect($autre['etiquettes'] ?? [], $article['etiquettes'] ?? [])) > 0;
        if ($tagCommun) $prioritaires[] = $autre;
        elseif ($memeCat) $secondaires[] = $autre;
    }
    $articlesLies = array_slice(array_merge($prioritaires, $secondaires), 0, $estPortraitL3 ? 6 : 3);
    ?>
    <?php if ($articlesLies): ?>
    <aside class="mt-10 bg-gray-800 border border-green-800/40 rounded-xl p-5" aria-label="Articles liés">
        <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-3"><?= $estPortraitL3 ? 'Autres portraits de clubs de Ligue 3' : 'À lire aussi' ?></p>
        <ul class="space-y-2 text-sm">
            <?php foreach ($articlesLies as $lie): ?>
            <li><a href="/blog/<?= rawurlencode($lie['slug']) ?>" class="text-green-400 underline hover:text-green-300"><?= htmlspecialchars($lie['titre_court'] ?? $lie['titre']) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php if ($estPortraitL3): ?><p class="text-gray-400 text-xs mt-3">Retrouvez aussi le classement et les résultats sur la <a href="/ligue-3.php" class="text-green-400 underline hover:text-green-300">page Ligue 3</a>.</p><?php endif; ?>
    </aside>
    <?php endif; ?>

    <?php $partageUrl = $articleUrlAbs; $partageTitre = $article['titre']; include BASE_PATH . '/templates/partage-article.php'; include BASE_PATH . '/templates/newsletter-encart.php'; ?>

    <footer class="mt-12 pt-6 border-t border-gray-700">
        <?php if (!empty($article['etiquettes'])): ?>
        <div class="flex flex-wrap gap-2 mb-6">
            <?php foreach ($article['etiquettes'] as $tag): ?>
            <a href="/blog/?cat=<?= urlencode($tag) ?>"
               class="text-gray-500 hover:text-green-400 text-xs border border-gray-700 hover:border-green-700 px-2 py-1 rounded transition-colors">
                #<?= htmlspecialchars($tag) ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <a href="/blog/" class="text-green-400 hover:text-green-300 text-sm font-semibold transition-colors">← Retour au blog</a>
    </footer>
</article>

<style>
.prose-fp h2 { color: #4ade80; font-size: 1.4rem; font-weight: 700; margin: 2rem 0 0.75rem; }
.prose-fp h3 { color: #86efac; font-size: 1.15rem; font-weight: 600; margin: 1.5rem 0 0.5rem; }
.prose-fp p  { margin-bottom: 1rem; }
.prose-fp a  { color: #4ade80; text-decoration: underline; }
.prose-fp a:hover { color: #86efac; }
.prose-fp ul, .prose-fp ol { padding-left: 1.5rem; margin-bottom: 1rem; }
.prose-fp li { margin-bottom: 0.25rem; }
.prose-fp blockquote { border-left: 4px solid #16a34a; padding-left: 1rem; color: #9ca3af; font-style: italic; margin: 1.5rem 0; }
</style>

<?php
    include BASE_PATH . '/templates/footer.php';
    exit;
}

// ── Vue liste ────────────────────────────────────────────────────────────────
$articles = load_articles_index(BASE_PATH);

$cat_filtre = trim($_GET['cat'] ?? '');
$articles_affiches = $cat_filtre
    ? array_values(array_filter($articles, fn($a) =>
        $a['categorie'] === $cat_filtre ||
        in_array($cat_filtre, $a['etiquettes'] ?? [])))
    : $articles;

$par_page      = 12;
$page          = max(1, (int)($_GET['page'] ?? 1));
$total         = count($articles_affiches);
$total_pages   = max(1, (int)ceil($total / $par_page));
$page          = min($page, $total_pages);
$articles_page = array_slice($articles_affiches, ($page - 1) * $par_page, $par_page);

$categories    = array_unique(array_column($articles, 'categorie'));
sort($categories);

$page_title = 'Blog – Football Passion | L1, L2, CL, Europa, CDM, Euro, CAN';
$meta_desc  = 'Analyses, actualités et décryptages football : Ligue 1, Champions League, Équipe de France, Coupe du Monde, Euro et CAN.';
if ($cat_filtre === 'CAN' || $cat_filtre === 'CAN 2027') {
    $page_title = 'CAN 2027 : actualités et éliminatoires – Football Passion';
    $meta_desc  = 'Tous nos articles sur la CAN 2027 : résultats, classements, programme TV et analyses des éliminatoires, avec le dossier complet CAN 2027.';
}
include BASE_PATH . '/templates/header.php';
?>

<div class="mb-8">
    <h1 class="text-4xl font-bold text-white mb-2">Blog Football Passion</h1>
    <p class="text-gray-400">Analyses, actus et décryptages football.</p>
</div>

<?php if ($cat_filtre === 'CAN' || $cat_filtre === 'CAN 2027'): ?>
<?php
$tickerComps = ['CAN']; $tickerLabel = '🌍 CAN 2027 · actus & scores'; $tickerLink = '/can-2027.php#classements'; $tickerLimit = 12; $tickerArticles = 3; $tickerArtCats = ['CAN', 'CAN 2027'];
include BASE_PATH . '/templates/ticker-resultats.php';
?>
<aside class="mb-8 bg-gray-800 border border-green-800/40 rounded-xl p-5" aria-label="Dossier CAN 2027">
    <p class="text-green-400 text-xs font-semibold uppercase tracking-wider mb-2">Dossier CAN 2027</p>
    <p class="text-gray-300 text-sm leading-relaxed mb-3">Les éliminatoires de la CAN 2027 (phase finale du 19 juin au 17 juillet 2027 au Kenya, en Tanzanie et en Ouganda) : retrouvez les 12 groupes, les classements et les chaînes.</p>
    <ul class="grid grid-cols-1 sm:grid-cols-3 gap-x-6 gap-y-1 text-sm">
        <li><a href="/can-2027.php" class="text-green-400 underline hover:text-green-300">Page CAN 2027 : groupes et classements</a></li>
        <li><a href="/can-2027.php#qualification" class="text-green-400 underline hover:text-green-300">Qui est qualifié ?</a></li>
        <li><a href="/droits-tv-can-2027.php" class="text-green-400 underline hover:text-green-300">CAN 2027 à la TV</a></li>
    </ul>
</aside>
<?php endif; ?>

<!-- Filtres catégories -->
<div class="flex flex-wrap gap-2 mb-8">
    <a href="/blog/"
       class="text-xs font-semibold px-3 py-1.5 rounded-full border transition-colors
              <?= $cat_filtre === '' ? 'bg-green-700 text-white border-green-700' : 'border-gray-600 text-gray-400 hover:border-green-600 hover:text-green-400' ?>">
        Tous
    </a>
    <?php foreach ($categories as $cat): ?>
    <a href="/blog/?cat=<?= urlencode($cat) ?>"
       class="text-xs font-semibold px-3 py-1.5 rounded-full border transition-colors
              <?= $cat_filtre === $cat ? 'bg-green-700 text-white border-green-700' : 'border-gray-600 text-gray-400 hover:border-green-600 hover:text-green-400' ?>">
        <?= htmlspecialchars($cat) ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- Grille articles -->
<?php if (empty($articles_page)): ?>
<p class="text-gray-400 py-12 text-center">Aucun article pour le moment.</p>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <?php foreach ($articles_page as $a): ?>
    <article class="bg-gray-800 rounded-xl border border-gray-700 hover:border-green-600 transition-colors overflow-hidden flex flex-col">
        <?php if (!empty($a['vignette'])): ?>
        <a href="/blog/<?= urlencode($a['slug']) ?>" class="block h-40 overflow-hidden">
            <img src="<?= htmlspecialchars($a['vignette']) ?>"
                 alt="<?= htmlspecialchars($a['titre']) ?>"
                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-105" loading="lazy" />
        </a>
        <?php else: ?>
        <div class="h-20 bg-gradient-to-br from-green-900 to-gray-800 flex items-center justify-center">
            <span class="text-green-600 font-bold text-xs uppercase tracking-wider px-3"><?= htmlspecialchars($a['categorie']) ?></span>
        </div>
        <?php endif; ?>

        <div class="p-5 flex flex-col flex-1">
            <div class="flex items-center gap-2 mb-3">
                <span class="bg-green-900 text-green-400 text-xs px-2 py-0.5 rounded font-semibold">
                    <?= htmlspecialchars($a['categorie']) ?>
                </span>
                <time class="text-gray-500 text-xs"><?= !empty($a['date_maj']) ? 'Maj ' : '' ?><?= date_fr_short($a['date_maj'] ?? $a['date']) ?></time>
            </div>

            <h2 class="text-base font-bold text-white leading-snug mb-3 flex-1">
                <a href="/blog/<?= urlencode($a['slug']) ?>" class="hover:text-green-400 transition-colors">
                    <?= htmlspecialchars($a['titre']) ?>
                </a>
            </h2>

            <p class="text-gray-400 text-sm leading-relaxed mb-4 line-clamp-3">
                <?= htmlspecialchars(mb_substr($a['extrait'], 0, 130)) ?>…
            </p>

            <a href="/blog/<?= urlencode($a['slug']) ?>"
               class="text-green-400 hover:text-green-300 text-sm font-semibold transition-colors self-start">
                Lire →
            </a>
        </div>
    </article>
    <?php endforeach; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<div class="flex justify-center items-center gap-2 mt-8">
    <?php if ($page > 1): ?>
    <a href="/blog/?page=<?= $page - 1 ?><?= $cat_filtre ? '&cat=' . urlencode($cat_filtre) : '' ?>"
       class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-4 py-2 text-sm font-semibold rounded transition-colors">
        ← Précédent
    </a>
    <?php endif; ?>

    <span class="text-gray-500 text-sm">Page <?= $page ?> / <?= $total_pages ?></span>

    <?php if ($page < $total_pages): ?>
    <a href="/blog/?page=<?= $page + 1 ?><?= $cat_filtre ? '&cat=' . urlencode($cat_filtre) : '' ?>"
       class="border border-green-700 text-green-400 hover:bg-green-700 hover:text-white px-4 py-2 text-sm font-semibold rounded transition-colors">
        Suivant →
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php endif; ?>

<?php include BASE_PATH . '/templates/footer.php'; ?>
