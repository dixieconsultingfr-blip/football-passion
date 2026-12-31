<?php
// Bloc « Vu sur Facebook / Instagram » : alimenté par data/reels.json (rien n'est affiché si la liste est vide).
// Format : [{"titre": "...", "url": "https://...", "date": "2027-01-05", "reseau": "facebook" | "instagram"}]
$reels = json_decode(@file_get_contents(__DIR__ . '/../data/reels.json'), true) ?? [];
$reels = array_values(array_filter($reels, fn($r) => !empty($r['titre']) && !empty($r['url']) && preg_match('#^https://(www\.)?(facebook|instagram|fb)\.#', $r['url'])));
$reels = array_slice($reels, 0, 3);
if ($reels):
?>
<section class="mb-12" aria-label="Vu sur Facebook et Instagram">
    <h2 class="text-3xl font-bold mb-2">Vu sur Facebook et Instagram</h2>
    <p class="text-gray-400 text-sm mb-5">Nos derniers Reels : résultats, débats et avis éclairés.</p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <?php foreach ($reels as $r): ?>
        <a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" rel="nofollow noopener noreferrer" class="bg-gray-800 border border-gray-700 hover:border-green-600 rounded-xl p-4 transition-colors block">
            <span class="text-green-400 text-xs font-semibold uppercase tracking-wider"><?= ($r['reseau'] ?? '') === 'instagram' ? '📸 Instagram' : '📘 Facebook' ?></span>
            <span class="block text-white font-semibold text-sm leading-snug mt-2"><?= htmlspecialchars($r['titre']) ?></span>
            <?php if (!empty($r['date'])): ?><span class="block text-gray-500 text-xs mt-2"><?= htmlspecialchars(date_fr_long($r['date'])) ?></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
