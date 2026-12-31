<?php
header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/blog/helpers.php';

$articles = load_articles_index(__DIR__);
$joueurs = load_joueurs(__DIR__);

$staticPages = [
    ['loc' => '/',                              'changefreq' => 'daily',   'priority' => '1.0'],
    ['loc' => '/blog/',                         'changefreq' => 'daily',   'priority' => '0.9'],
    ['loc' => '/calendrier.php',                'changefreq' => 'hourly',  'priority' => '0.9'],
    ['loc' => '/resultats-du-week-end.php',     'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/archives.php',                  'changefreq' => 'monthly', 'priority' => '0.4'],
    ['loc' => '/ligue-1.php',                   'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/ligue-2.php',                   'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/ligue-3.php',                   'changefreq' => 'daily',   'priority' => '0.7'],
    ['loc' => '/champions-league.php',          'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/europa-league.php',             'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/conference-league.php',         'changefreq' => 'daily',   'priority' => '0.7'],
    ['loc' => '/coupe-de-france.php',           'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/equipe-france.php',             'changefreq' => 'weekly',  'priority' => '0.8'],
    ['loc' => '/droits-tv-can-2027.php',         'changefreq' => 'weekly',  'priority' => '0.6'],
    ['loc' => '/can-2027.php',                   'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/euro.php',                       'changefreq' => 'monthly', 'priority' => '0.5'],
    ['loc' => '/euro-2028.php',                  'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/euro-2028-les-9-stades.php',     'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/euro-2028-les-8-villes-hotes.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/euro-2028-paris-sportifs.php',    'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/comment-regarder-euro-2028.php',  'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/euro-2028-qualifications.php',    'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/euro-2028-les-equipes.php',       'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/euro-2028-portugal.php',          'changefreq' => 'weekly',  'priority' => '0.6'],
    ['loc' => '/euro-2028-pays-hotes.php',        'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/ligue-des-nations.php', 'changefreq' => 'weekly',  'priority' => '0.8'],
    ['loc' => '/ligue-des-nations-2026-2027.php', 'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/ligue-des-nations-groupe-a1.php', 'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/ligue-des-nations-groupe-b.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-c.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-d.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-e.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-f.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-g.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-h.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-i.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-j.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-k.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-l.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-m.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/ligue-des-nations-groupe-n.php', 'changefreq' => 'weekly',  'priority' => '0.5'],
    ['loc' => '/coupe-du-monde-2030-paris-sportifs.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/coupe-du-monde.php',             'changefreq' => 'monthly', 'priority' => '0.5'],
    ['loc' => '/coupe-du-monde-feminine-2027.php', 'changefreq' => 'weekly', 'priority' => '0.7'],
    ['loc' => '/coupe-du-monde-2030.php',        'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/coupe-du-monde-2030-les-stades.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/coupe-du-monde-2030-les-villes-hotes.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/coupe-du-monde-2030-qualifications.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/droits-tv-football.php',         'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/droits-tv-ligue-1.php',          'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/droits-tv-ligue-2.php',          'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/droits-tv-champions-league.php', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/droits-tv-europa-league.php',    'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/a-propos.php',                  'changefreq' => 'monthly', 'priority' => '0.3'],
    ['loc' => '/newsletter.php',                'changefreq' => 'monthly', 'priority' => '0.5'],
    ['loc' => '/contact.php',                   'changefreq' => 'monthly', 'priority' => '0.3'],
    ['loc' => '/mentions-legales.php',          'changefreq' => 'yearly',  'priority' => '0.1'],
    ['loc' => '/politique-confidentialite.php', 'changefreq' => 'yearly',  'priority' => '0.1'],
];

// Saisons déjà purgées de matchs.json (figées, ne changent plus) → changefreq faible
$archivePages = [];
$archiveDir = __DIR__ . '/data/archives';
if (is_dir($archiveDir)) {
    foreach (glob($archiveDir . '/*.json') as $file) {
        $base = basename($file, '.json');
        if (preg_match('/^([A-Za-z0-9]+)-(\d{4}-\d{4})$/', $base, $mtc)) {
            $archivePages["$mtc[1]-$mtc[2]"] = "/archives.php?comp=" . urlencode($mtc[1]) . "&saison=" . urlencode($mtc[2]);
        }
    }
}
// Saisons en cours (résultats encore dans matchs.json) → changent à chaque journée
$saisonsEnCours = [];
$matchsAll = json_decode(@file_get_contents(__DIR__ . '/data/matchs.json'), true) ?? [];
foreach ($matchsAll as $m) {
    if (($m['status'] ?? '') !== 'FINISHED' || empty($m['competition'])) { continue; }
    $s = $m['saison'] ?? saison_fr($m['date']);
    $cle = "$m[competition]-$s";
    if (isset($archivePages[$cle])) { continue; } // déjà couverte par l'archive figée
    $saisonsEnCours[$cle] = "/archives.php?comp=" . urlencode($m['competition']) . "&saison=" . urlencode($s);
}
$archivePages = array_values($archivePages);
$saisonsEnCours = array_values($saisonsEnCours);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $p): ?>
  <url>
    <loc>https://football-passion.fr<?= htmlspecialchars($p['loc']) ?></loc>
    <changefreq><?= $p['changefreq'] ?></changefreq>
    <priority><?= $p['priority'] ?></priority>
  </url>
<?php endforeach; ?>
<?php foreach ($articles as $a): ?>
  <url>
    <loc>https://football-passion.fr/blog/<?= urlencode($a['slug']) ?></loc>
    <lastmod><?= htmlspecialchars($a['date']) ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
<?php endforeach; ?>
<?php foreach ($joueurs as $j): ?>
  <url>
    <loc>https://football-passion.fr/joueur.php?slug=<?= urlencode($j['slug']) ?></loc>
    <changefreq>weekly</changefreq>
    <priority>0.5</priority>
  </url>
<?php endforeach; ?>
<?php foreach ($archivePages as $loc): ?>
  <url>
    <loc>https://football-passion.fr<?= htmlspecialchars($loc) ?></loc>
    <changefreq>yearly</changefreq>
    <priority>0.3</priority>
  </url>
<?php endforeach; ?>
<?php foreach ($saisonsEnCours as $loc): ?>
  <url>
    <loc>https://football-passion.fr<?= htmlspecialchars($loc) ?></loc>
    <changefreq>weekly</changefreq>
    <priority>0.5</priority>
  </url>
<?php endforeach; ?>
</urlset>
