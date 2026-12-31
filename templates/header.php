<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc ?? 'Hub evergreen football — L1, L2, CL, Europa, Euro, CDM, CAN'); ?>" />
    <title><?php echo htmlspecialchars($page_title ?? 'Football Passion'); ?></title>

    <?php
    $og_url_final   = $canonical_url ?? ('https://football-passion.fr' . strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    $og_title_final = $page_title ?? 'Football Passion';
    $og_desc_final  = $meta_desc  ?? 'Hub evergreen football — L1, L2, CL, Europa, Euro, CDM, CAN';
    $og_image_final = $og_image   ?? 'https://football-passion.fr/images/charte-graphique/og-football-passion-dynamique.jpg';
    if ($og_image_final !== '' && $og_image_final[0] === '/') {
        $og_image_final = 'https://football-passion.fr' . $og_image_final;
    }
    $og_type_final = $og_type ?? 'website';
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($og_url_final); ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="<?php echo htmlspecialchars($og_type_final); ?>" />
    <meta property="og:site_name" content="Football Passion" />
    <meta property="og:locale" content="fr_FR" />
    <meta property="og:url" content="<?php echo htmlspecialchars($og_url_final); ?>" />
    <meta property="og:title" content="<?php echo htmlspecialchars($og_title_final); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($og_desc_final); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image_final); ?>" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($og_title_final); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($og_desc_final); ?>" />
    <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image_final); ?>" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/images/charte-graphique/favicon-dynamique-32.png" />
    <link rel="icon" type="image/png" sizes="192x192" href="/images/charte-graphique/favicon-dynamique-192.png" />
    <link rel="icon" type="image/x-icon" href="/images/charte-graphique/favicon.ico?v=3" />
    <link rel="apple-touch-icon" href="/images/charte-graphique/apple-touch-icon-dynamique.png" />

    <!-- Google AdSense -->
    <meta name="google-adsense-account" content="ca-pub-1397315006076063">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1397315006076063"
     crossorigin="anonymous"></script>
</head>
<body class="bg-gray-950 text-gray-100">
    <header class="bg-gray-900 border-b border-green-500">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-y-3">
            <a href="/" class="flex items-center gap-2 shrink-0">
                <img src="/images/charte-graphique/logo-fp-dynamique.png" alt="Football Passion" width="286" height="220" class="h-10 w-auto" />
                <span class="text-lg font-extrabold tracking-tight text-gray-100">football-<span class="text-green-400">passion.fr</span></span>
            </a>
            <ul class="flex flex-wrap gap-x-5 gap-y-2 sm:gap-6 text-sm sm:text-base">
                <li><a href="/" class="hover:text-green-400">Accueil</a></li>
                <li><a href="/calendrier.php" class="hover:text-green-400">Calendrier</a></li>
                <li><a href="/resultats-du-week-end.php" class="hover:text-green-400">Résultats</a></li>
                <li><a href="/blog/mercato-hiver-2027-ligue-1-dossiers-psg-om-ol-monaco-le-havre" class="hover:text-green-400">Mercato</a></li>
                <li><a href="/archives.php" class="hover:text-green-400">Archives</a></li>
                <li><a href="/blog/" class="hover:text-green-400">Blog</a></li>
                <li><a href="/newsletter.php" class="hover:text-green-400">Newsletter</a></li>
                <li><a href="/droits-tv-football.php" class="hover:text-green-400">Droits TV</a></li>
                <li><a href="/euro-2028.php" class="hover:text-green-400">Euro 2028</a></li>
                <li><a href="/can-2027.php" class="hover:text-green-400">CAN 2027</a></li>
            </ul>
        </nav>
    </header>
    <main class="max-w-6xl mx-auto px-4 py-8">
