    </main>
    <footer class="bg-gray-900 border-t border-green-500 mt-16">
        <div class="max-w-6xl mx-auto px-4 py-10">

            <!-- Newsletter : inscription sur la page dédiée -->
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 mb-10 flex flex-col sm:flex-row items-center gap-4 sm:gap-6">
                <div class="flex-1 text-center sm:text-left">
                    <h3 class="text-white font-bold text-lg mb-1">📬 Ne ratez aucune actu</h3>
                    <p class="text-gray-400 text-sm">L1, L2, Champions League, Europa League, Équipe de France — directement par email.</p>
                </div>
                <a href="/newsletter.php" class="bg-green-700 hover:bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded transition-colors whitespace-nowrap">Recevoir la newsletter</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-green-400 font-bold mb-4 text-sm uppercase tracking-wider">Navigation</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/" class="hover:text-green-400 transition-colors">Accueil</a></li>
                        <li><a href="/calendrier.php" class="hover:text-green-400 transition-colors">Calendrier</a></li>
                        <li><a href="/resultats-du-week-end.php" class="hover:text-green-400 transition-colors">Résultats du week-end</a></li>
                        <li><a href="/blog/mercato-hiver-2027-ligue-1-dossiers-psg-om-ol-monaco-le-havre" class="hover:text-green-400 transition-colors">Mercato hiver 2027</a></li>
                        <li><a href="/archives.php" class="hover:text-green-400 transition-colors">Archives</a></li>
                        <li><a href="/blog/" class="hover:text-green-400 transition-colors">Blog</a></li>
                        <li><a href="/newsletter.php" class="hover:text-green-400 transition-colors">Newsletter</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-green-400 font-bold mb-4 text-sm uppercase tracking-wider">Compétitions</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/ligue-1.php" class="hover:text-green-400 transition-colors">Ligue 1</a></li>
                        <li><a href="/ligue-2.php" class="hover:text-green-400 transition-colors">Ligue 2</a></li>
                        <li><a href="/ligue-3.php" class="hover:text-green-400 transition-colors">Ligue 3</a></li>
                        <li><a href="/champions-league.php" class="hover:text-green-400 transition-colors">Champions League</a></li>
                        <li><a href="/europa-league.php" class="hover:text-green-400 transition-colors">Europa League</a></li>
                        <li><a href="/conference-league.php" class="hover:text-green-400 transition-colors">Ligue Conférence</a></li>
                        <li><a href="/coupe-de-france.php" class="hover:text-green-400 transition-colors">Coupe de France</a></li>
                        <li><a href="/equipe-france.php" class="hover:text-green-400 transition-colors">Équipe de France</a></li>
                        <li><a href="/ligue-des-nations.php" class="hover:text-green-400 transition-colors">Ligue des Nations</a></li>
                        <li><a href="/euro-2028.php" class="hover:text-green-400 transition-colors">Euro 2028</a></li>
                        <li><a href="/can-2027.php" class="hover:text-green-400 transition-colors">CAN 2027</a></li>
                        <li><a href="/coupe-du-monde.php" class="hover:text-green-400 transition-colors">Coupe du Monde</a></li>
                        <li><a href="/droits-tv-football.php" class="hover:text-green-400 transition-colors">Guide droits TV</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-green-400 font-bold mb-4 text-sm uppercase tracking-wider">Réseaux</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="https://www.facebook.com/footballpassionfr/" target="_blank" rel="nofollow noopener noreferrer" class="hover:text-green-400 transition-colors">📘 Facebook</a></li>
                        <li><a href="https://www.instagram.com/football.passion.fr/" target="_blank" rel="nofollow noopener noreferrer" class="hover:text-green-400 transition-colors">📸 Instagram</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-green-400 font-bold mb-4 text-sm uppercase tracking-wider">À propos</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/a-propos.php" class="hover:text-green-400 transition-colors">À propos</a></li>
                        <li><a href="/mentions-legales.php" class="hover:text-green-400 transition-colors">Mentions légales</a></li>
                        <li><a href="/politique-confidentialite.php" class="hover:text-green-400 transition-colors">Politique de confidentialité</a></li>
                        <li><a href="/contact.php" class="hover:text-green-400 transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-gray-500">&copy; 2026 Football Passion — <a href="https://www.dixie.consulting" target="_blank" rel="noopener noreferrer" class="hover:text-green-400 transition-colors">Dixie Consulting</a> · Jérôme Henry · Aubagne</p>
                <div class="flex gap-4 text-xs text-gray-600">
                    <a href="/mentions-legales.php" class="hover:text-gray-400 transition-colors">Mentions légales</a>
                    <span>·</span>
                    <a href="/politique-confidentialite.php" class="hover:text-gray-400 transition-colors">Confidentialité</a>
                </div>
            </div>
        </div>
    </footer>
    <script>
    (function () {
        var form = document.getElementById('newsletter-form');
        var msg  = document.getElementById('newsletter-msg');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button[type="submit"]');
            var originalLabel = btn.textContent;
            btn.disabled = true;
            btn.textContent = '...';

            fetch('/newsletter-subscribe.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(new FormData(form))
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                msg.classList.remove('hidden');
                if (data.ok) {
                    msg.textContent = 'Inscription réussie, merci !';
                    msg.className = 'text-sm text-center mt-3 text-green-400';
                    form.reset();
                } else {
                    msg.textContent = data.error || 'Une erreur est survenue.';
                    msg.className = 'text-sm text-center mt-3 text-red-400';
                }
            })
            .catch(function () {
                msg.classList.remove('hidden');
                msg.textContent = 'Une erreur est survenue, réessayez plus tard.';
                msg.className = 'text-sm text-center mt-3 text-red-400';
            })
            .finally(function () {
                btn.disabled = false;
                btn.textContent = originalLabel;
            });
        });
    })();
    </script>
</body>
</html>
