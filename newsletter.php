<?php
$page_title = 'Newsletter Football Passion : l\'actu foot par email';
$meta_desc  = "Abonnez-vous à la newsletter Football Passion : Ligue 1, Ligue 2, Ligue des champions, Europa League et Équipe de France, directement par email. Désinscription possible à tout moment.";
$date_maj_page = '2026-12-21';

include __DIR__ . '/templates/header.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'WebPage',
    'name'     => 'Newsletter Football Passion',
    'url'      => 'https://football-passion.fr/newsletter.php',
    'description' => $meta_desc,
    'isPartOf' => ['@type' => 'WebSite', 'name' => 'Football Passion', 'url' => 'https://football-passion.fr/'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<nav class="text-xs text-gray-400 mb-8 flex items-center gap-2">
    <a href="/" class="hover:text-green-400 transition-colors">Accueil</a>
    <span>›</span>
    <span>Newsletter</span>
</nav>

<div class="max-w-2xl mx-auto">

    <header class="text-center mb-8">
        <p class="text-green-400 text-xs font-semibold uppercase tracking-widest mb-1">Football Passion</p>
        <h1 class="text-4xl font-bold text-white mb-3">La newsletter Football Passion</h1>
        <p class="text-gray-300 text-base leading-relaxed">L'actu foot avec fair-play et des avis éclairés, directement dans votre boîte mail.</p>
    </header>

    <section class="bg-gray-800 border border-green-700/60 rounded-xl p-6 mb-8" aria-labelledby="inscription">
        <h2 id="inscription" class="text-white font-bold text-lg mb-3">Recevoir la newsletter</h2>
        <form id="newsletter-form" class="flex flex-col sm:flex-row gap-2">
            <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />
            <label for="nl-email" class="sr-only">Votre adresse email</label>
            <input type="email" id="nl-email" name="email" required placeholder="votre@email.fr" autocomplete="email"
                   class="bg-gray-900 border border-gray-600 rounded px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-green-500 w-full" />
            <button type="submit" class="bg-green-700 hover:bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded transition-colors whitespace-nowrap">
                S'abonner
            </button>
        </form>
        <p id="newsletter-msg" class="text-sm text-center mt-3 hidden" role="status"></p>
        <p class="text-gray-500 text-xs mt-3">Pas de spam. Désinscription possible à tout moment. En vous inscrivant, vous acceptez notre <a href="/politique-confidentialite.php" class="underline hover:text-green-400">politique de confidentialité</a>.</p>
    </section>

    <section class="mb-8" aria-labelledby="contenu">
        <h2 id="contenu" class="text-xl font-bold text-white mb-3">Ce que vous recevez</h2>
        <ul class="space-y-2 text-gray-300 text-sm leading-relaxed list-disc pl-5">
            <li>L'actualité de la <a href="/ligue-1.php" class="text-green-400 underline hover:text-green-300">Ligue 1</a> et de la <a href="/ligue-2.php" class="text-green-400 underline hover:text-green-300">Ligue 2</a>.</li>
            <li>Les compétitions européennes : <a href="/champions-league.php" class="text-green-400 underline hover:text-green-300">Ligue des champions</a> et <a href="/europa-league.php" class="text-green-400 underline hover:text-green-300">Europa League</a>.</li>
            <li>L'<a href="/equipe-france.php" class="text-green-400 underline hover:text-green-300">équipe de France</a>.</li>
        </ul>
    </section>

    <section class="mb-8" aria-labelledby="engagement">
        <h2 id="engagement" class="text-xl font-bold text-white mb-3">Notre engagement</h2>
        <p class="text-gray-300 text-sm leading-relaxed">Football Passion soutient tous les clubs français, des plus grands aux plus petits, avec un ton fair-play. Votre adresse email sert uniquement à vous envoyer la newsletter. Vous pouvez vous désinscrire à tout moment. Pour en savoir plus, consultez notre <a href="/politique-confidentialite.php" class="text-green-400 underline hover:text-green-300">politique de confidentialité</a>.</p>
    </section>

    <p class="text-gray-500 text-xs text-center">Une question ? <a href="/contact.php" class="underline hover:text-green-400">Contactez-nous</a>.</p>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>
