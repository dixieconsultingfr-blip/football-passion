# Procédure — Football Passion (football-passion.fr)

Historique complet des étapes de création et de configuration du site, dans l'ordre chronologique.

---

## 1. Nom de domaine (NDD)

| Élément | Valeur |
|---|---|
| **Domaine** | football-passion.fr |
| **Registrar** | *(à compléter — Hostinger ou autre)* |
| **Date d'achat** | *(à compléter)* |

---

## 2. Hébergement Hostinger

- Site hébergé sur **Hostinger**, même compte que coupe-du-monde-2026.info.
- Dossier racine du site sur le serveur : `public_html/`
- **Déploiement manuel** via le gestionnaire de fichiers Hostinger (pas de GitHub Actions configuré pour ce domaine, contrairement à CDM 2026).
- **Organisation locale** : tous les fichiers du site vivent dans `C:\Users\DIXIE\Projets-Claude\football-passion\public_html\` — cette arborescence est une copie miroir du `public_html` du serveur, pour simplifier l'upload (on sélectionne tout le contenu du dossier local et on l'envoie tel quel).
- À la racine du projet local (hors `public_html/`) : seulement `CLAUDE.md`, `.gitignore`, et ce fichier de procédure.

---

## 3. Création du site avec Claude Code — étapes

### 3.1 Socle du site
- Stack : **PHP 8 vanilla** (pas de framework) + **Tailwind CSS via CDN** (pas de build, toutes les classes disponibles directement).
- Structure de base : `index.php`, `templates/header.php`, `templates/footer.php`, `data/articles.json`, `data/matchs.json`, `data/categories.json`, `data/equipes.json`.
- Thème visuel : fond sombre (`bg-gray-950`), accent vert (`green-400`/`green-500`), cohérent avec l'identité "football".

### 3.2 Articles — premier contenu
- Création de `data/articles.json` avec structure standard (id, titre, auteur, meta_title, meta_desc, image, categorie, étiquettes, slug, extrait, contenu HTML, date).
- Article n°1 : *"FIFA Forward Enterprise : comment Infantino s'est retrouvé seul contre le monde du football"* — analyse détaillée liée à la crise de gouvernance FIFA, avec section stratégique dédiée à la **CDM 2030** (Maroc/Espagne/Portugal + centenaire Argentine/Uruguay/Paraguay).
- Article miroir plus court publié sur coupe-du-monde-2026.info (article 74), renvoyant vers l'article détaillé de Football Passion via un lien externe.

### 3.3 Page blog (liste + article)
- Constat : `/blog` n'existait pas alors que des liens y pointaient déjà (`/blog?slug=...`, `/blog?cat=...`).
- Création de `public_html/blog/index.php` en **double mode** :
  - Mode liste (pas de `?slug`) : filtre par catégorie, grille 12 articles/page, pagination.
  - Mode article (`?slug=...`) : fil d'ariane, image, contenu stylé (classe `.prose-fp`), étiquettes, lien retour.
- Création de `public_html/blog/helpers.php` : fonctions utilitaires (`slugify`, `date_fr_short`, `date_fr_long`, `load_articles` avec nettoyage BOM).

### 3.4 Pages E-E-A-T (crédibilité SEO / Google)
Objectif : donner à Google des signaux clairs d'auteur identifié et de site fiable.

- **`a-propos.php`** — page auteur avec markup `schema.org Person` (Jérôme Henry, Dixie Consulting, Aubagne, LinkedIn) + `schema.org WebSite`, ligne éditoriale (Passion / Fair-play / Fiabilité), liste des compétitions couvertes.
- **`mentions-legales.php`** — éditeur (Jérôme Henry / Dixie Consulting), hébergeur (Hostinger International Ltd, Larnaca Chypre), propriété intellectuelle, responsabilité, droit applicable.
- **`politique-confidentialite.php`** — conforme RGPD : données collectées, tableau des cookies (PHPSESSID, _ga/_gid), bases légales, durée de conservation, 6 droits RGPD, services tiers (Hostinger, football-data.org, Meta).
- **`templates/footer.php`** mis à jour : passage de 3 à 4 colonnes, ajout colonne "À propos" avec liens vers les 3 nouvelles pages + contact.

### 3.5 Règle nofollow sur liens externes
- Constat : les liens vers des sites tiers (CNIL, Hostinger, football-data.org, Meta, licences CC) doivent être en `rel="nofollow noopener noreferrer"` pour ne pas transmettre de "jus SEO" vers l'extérieur.
- Règle appliquée rétroactivement sur toutes les pages légales, et documentée dans `CLAUDE.md` comme règle absolue pour toute future page.
- Seule exception : les liens internes (entre pages football-passion.fr) restent sans `nofollow` ni `target="_blank"`.

### 3.6 Réorganisation `public_html/`
- Tous les fichiers du site déplacés/créés sous `public_html/` pour correspondre exactement à la structure attendue par Hostinger.
- `CLAUDE.md` mis à jour avec un schéma d'arborescence et la règle : **ne jamais créer de fichier de site à la racine du repo local**.
- L'utilisateur a supprimé les anciens fichiers dupliqués à la racine après vérification que `public_html/` était à jour.

### 3.7 Amélioration éditoriale — section CDM 2030
- Renforcement de la section "CDM 2030" dans l'article FIFA Forward Enterprise : ajout des enjeux concrets (budget développement FIFA amputé, gouvernance fragilisée avant négociations droits TV, démarrage des qualifications 2027, débat calendrier international), avec prise de position éditoriale claire.

### 3.8 Formulaire de contact (remplacement de l'email public)
- Constat : l'adresse `jerome@dixie.consulting` était exposée en clair sur plusieurs pages (footer, à-propos, mentions légales, politique de confidentialité) → risque de spam, et l'adresse n'était de toute façon pas valide.
- Solution : formulaire de contact sur le modèle de celui de coupe-du-monde-2026.info.
- **`public_html/contact.php`** créé :
  - Champs : nom, email, sujet (Question / Correction / Partenariat / Données personnelles / Autre), message.
  - Honeypot anti-bot (champ caché `website`).
  - Widget **Cloudflare Turnstile** (anti-robot sans friction).
  - Messages de statut (succès, captcha échoué, erreur, flood, échec serveur) affichés via `?status=...`.
- **`public_html/contact-send.php`** créé :
  - Vérifie la méthode POST, le honeypot, puis le token Turnstile auprès de l'API Cloudflare.
  - Valide les champs (longueur nom/message, format email, sujet non vide).
  - Anti-flood : 1 envoi max par minute (session PHP).
  - Envoi de l'email via la fonction native PHP `mail()` (même méthode que CDM 2026, **pas** de service tiers) — `Reply-To` = email du visiteur.
  - **Destinataire final : `info@coupe-du-monde-2026.info`** (adresse officielle Dixie Consulting/CDM déjà en usage, `jerome@dixie.consulting` abandonnée).
- Toutes les pages mises à jour pour pointer vers `/contact.php` au lieu de `mailto:jerome@dixie.consulting` : `templates/footer.php`, `a-propos.php`, `mentions-legales.php`, `politique-confidentialite.php` (2 occurrences, dont le lien RGPD qui pré-sélectionne le sujet "Données personnelles").

### 3.9 Debug formulaire de contact
- Premier test : erreur "Formulaire invalide" systématique.
- Diagnostic par ajout temporaire d'un paramètre `dbg` dans l'URL de redirection pour voir quel champ échouait.
- Cause identifiée : message de test trop court (3 caractères, minimum requis = 10) — le formulaire fonctionnait correctement, c'était une erreur de saisie de test.
- Code de debug retiré après validation.

### 3.10 Page 404 personnalisée
- Constat : les URLs inexistantes affichaient la page 404 générique d'Hostinger.
- Création de **`public_html/404.php`** dans le style du site (thème sombre, accent vert, thème "hors-jeu" ⚽), avec liens vers l'accueil, le blog, et les pages populaires (calendrier, équipe de France, CDM, Champions League, à-propos, contact).
- Création de **`public_html/.htaccess`** avec la directive :
  ```apache
  ErrorDocument 404 /404.php
  ```
  → toute URL non trouvée par le serveur est désormais redirigée vers cette page personnalisée.

### 3.11 Page Équipe de France
- Création de **`public_html/equipe-france.php`** : page évergreen dédiée aux Bleus (pas liée à un seul tournoi, contrairement à la page équivalente de coupe-du-monde-2026.info qui est spécifique CDM 2026).
- Contenu : hero avec drapeau, chiffres clés (titres CDM/Euro/Ligue des Nations), tableau palmarès Coupe du Monde, section "L'ère Zidane" (nouveau sélectionneur depuis l'été 2026, avec lien `nofollow` vers la couverture complète sur coupe-du-monde-2026.info), section actualités liées (filtre automatique des articles de `data/articles.json` par `categorie: "France"`), liens internes (calendrier, articles France, CDM).
- Markup `schema.org SportsTeam`.
- Lien "Équipe de France" du footer (colonne "Compétitions") mis à jour pour pointer vers `/equipe-france.php` au lieu de `/blog?cat=France`.

### 3.12 Correction durée mandat Deschamps + article bilan chiffré
- Correction sur `equipe-france.php` : "8 ans" → "14 ans" (Deschamps sélectionneur de juillet 2012 à juillet 2026).
- Ajout de l'**article n°2** dans `data/articles.json` : *"Équipe de France : le bilan chiffré des 14 ans de Didier Deschamps sur le banc des Bleus"* — catégorie `France`, contenu reformulé (non plagié) à partir de statistiques fournies par l'utilisateur (source RMC Sport) : 185 matchs, bilan 122V/35N/30D, 2 trophées (CDM 2018, Ligue des Nations 2021), tableau détaillé par compétition, rivalité avec l'Espagne (éliminée en demi-finale Euro 2024, LDN 2025, CDM 2026).
- Cet article apparaît désormais automatiquement dans la section "Actualités" de `/equipe-france.php` (filtre par `categorie: "France"`).

### 3.13 Correction liens catégories page d'accueil
- Constat : le bouton "France" de la section Catégories sur `index.php` ne menait nulle part d'utile (`/?cat=france`, jamais traité par la page d'accueil).
- Bug plus large identifié : **tous** les boutons de catégorie de l'accueil pointaient vers `/?cat=<slug>`, alors que le filtre par catégorie n'est géré que par `blog/index.php` via `/blog?cat=<nom>`.
- Correction dans `index.php` : le bouton "France" pointe désormais vers `/equipe-france.php` (page dédiée) ; tous les autres boutons de catégorie pointent vers `/blog?cat=<nom>` (nom exact de la catégorie, cohérent avec le filtre de `blog/index.php`).

### 3.14 Page Euro
- Création de **`public_html/euro.php`** : page évergreen consacrée à l'Euro 2028 (Royaume-Uni & Irlande), inspirée structurellement de `euro-2028.php` sur coupe-du-monde-2026.info mais restylée dans l'identité visuelle Football Passion (Tailwind classes, cartes `bg-gray-800`/`border-gray-700`, accents verts) plutôt que copiée telle quelle.
- Contenu : hero, chiffres clés (4 hôtes, 24 équipes, 9 stades, 51 matchs), présentation des 4 nations hôtes, format et dates de qualifications, section "La France de Zidane" avec lien vers `/equipe-france.php`, calendrier prévisionnel, actualités liées (filtre automatique `categorie: "Euro"`).
- Markup `schema.org SportsEvent`.
- Mécanisme généralisé dans `index.php` : les catégories "France" et "Euro" pointent désormais vers leurs pages hub dédiées (`/equipe-france.php`, `/euro.php`) via un tableau `$hubs`, les autres catégories restent redirigées vers `/blog?cat=...`.

### 3.15 Activation du déploiement automatique GitHub Actions
- Constat : un pipeline `.github/workflows/deploy.yml` existait déjà (upload SFTP vers Hostinger au push sur la branche `deploy`), mais il était mal aligné avec la réorganisation locale en `public_html/` — `localDir: '.'` uploadait la racine du repo (qui contenait encore les anciens fichiers pré-réorganisation), pas le contenu de `public_html/`.
- Correction : `localDir` changé en `./public_html`, pour que le pipeline reflète exactement la convention locale déjà en place.
- **Faille de sécurité identifiée et corrigée avant tout commit** : le dépôt GitHub `football-passion` est **public** (contrairement à `coupe-du-monde-2026` qui est privé). Le fichier `contact-send.php` contenait la clé secrète Cloudflare Turnstile en clair — la committer l'aurait rendue visible publiquement. Correction : clé déplacée dans `public_html/config/secrets.php`, ajouté à `.gitignore` (`public_html/config/secrets.php`), chargé via `require` dans `contact-send.php`.
- **Action manuelle requise une seule fois** : uploader `public_html/config/secrets.php` sur Hostinger via le gestionnaire de fichiers (ce fichier n'est pas et ne sera jamais versionné, donc jamais déployé automatiquement).
- Repository nettoyé : anciens fichiers racine (pré-réorganisation) supprimés du suivi git, contenu de `public_html/` ajouté.
- **Reste à faire côté utilisateur** : vérifier/configurer les secrets GitHub Actions `FTP_SERVER`, `FTP_USER`, `FTP_PASSWORD` (Settings → Secrets and variables → Actions du repo `football-passion`) avec les identifiants SFTP Hostinger, pour que le déploiement automatique fonctionne réellement.

### 3.16 Abandon de la structure public_html/ — retour à plat (comme CDM 2026)
- Constat après le premier échec de déploiement (voir 3.15) : Hostinger propose une intégration Git native (hPanel → Avancé → Git), identique au mécanisme utilisé par coupe-du-monde-2026.info, bien plus fiable que SFTP.
- Contrainte de cette intégration : elle clone l'intégralité du dépôt tel quel dans le dossier `public_html` du serveur. Avec un dossier `public_html/` imbriqué dans le dépôt local, ça aurait créé `public_html/public_html/index.php` sur le serveur — cassé.
- Deux options proposées à l'utilisateur : (a) revenir à une structure à plat comme CDM 2026, ou (b) garder `public_html/` localement avec une branche Git technique séparée (`git subtree`) ne contenant que ce sous-dossier.
- **Décision : option (a)**, structure à plat. Tous les fichiers (`index.php`, `templates/`, `data/`, `images/`, `blog/`, `config/`, pages) déplacés de `public_html/` vers la racine du dépôt via `git mv` (historique préservé), `config/secrets.php` déplacé manuellement (non suivi par git).
- Fichiers mis à jour en conséquence : `.gitignore` (`public_html/config/secrets.php` → `config/secrets.php`), `CLAUDE.md` (règle d'emplacement des fichiers entièrement réécrite, arborescence à jour).
- `contact-send.php` n'a nécessité aucune modification de code : son `require __DIR__ . '/config/secrets.php'` reste valide puisque `config/` s'est déplacé avec lui.

### 3.17 Remplacement SFTP → intégration Git native Hostinger
- `.github/workflows/deploy.yml` réécrit pour abandonner `wangyucode/sftp-upload-action` (7 tentatives échouées : `Timed out while waiting for handshake` — port 22 probablement incorrect pour Hostinger mutualisé) au profit d'un simple `curl -X POST` vers un **webhook Hostinger** (secret GitHub `HOSTINGER_WEBHOOK_URL`), stratégie identique à `coupe-du-monde-2026.info`.
- Étapes côté Hostinger (hPanel → Avancé → Git) : dépôt `https://github.com/dixieconsultingfr-blip/football-passion.git`, branche `deploy`, répertoire d'installation laissé vide (déploiement direct dans `public_html`).
- **Reste à faire côté utilisateur** : finaliser la connexion du dépôt dans hPanel, récupérer l'URL de webhook générée par Hostinger, l'ajouter comme secret GitHub `HOSTINGER_WEBHOOK_URL` sur le repo `football-passion`.

### 3.18 Finalisation du déploiement Git automatique
- Dépôt Git connecté avec succès dans hPanel (public_html vidé au préalable côté serveur — condition requise par Hostinger : "Project directory is not empty" sinon).
- Secret GitHub `HOSTINGER_WEBHOOK_URL` ajouté par l'utilisateur (URL nettoyée des paramètres de tracking marketing parasites — `?_gl=...&_gcl_aw=...` etc. — copiés par erreur depuis la barre d'adresse ; seule la partie `https://webhooks.hostinger.com/deploy/<id>` est le vrai endpoint).
- Premier essai après ajout du secret : échec HTTP 400. Diagnostic par tests `curl` manuels directement sur le webhook : la requête échoue sans header `Content-Type`, réussit (`200`) avec `-H "Content-Type: application/json" -d '{}'`.
- `deploy.yml` corrigé en conséquence (ajout du header et d'un corps JSON vide à l'appel `curl`).
- ⚠️ Rappel : `config/secrets.php` (clé Turnstile) doit être re-uploadé manuellement sur Hostinger après le premier déploiement Git, puisqu'il n'est pas suivi par git et que `public_html` a été vidé.

### 3.19 Page calendrier + préparation automatisation n8n
- Création de **`calendrier.php`** : page listant "Prochains matchs" et "Derniers résultats", filtrable par compétition (L1, L2, CL, Europa, France), à partir de `data/matchs.json`. Gère l'état vide proprement (fichier actuellement `[]`).
- Schéma de `data/matchs.json` documenté dans `CLAUDE.md` (`competition`, `domicile`, `exterieur`, `date`, `heure`, `stade`, `status`, `score_dom`, `score_ext`).
- Guide de construction du workflow n8n documenté dans `CLAUDE.md` (section "n8n — Automation"), sur le modèle de CDM 2026 : Schedule Trigger 5 min, appels football-data.org (FL1/FL2/CL/EL), transformation vers le schéma du projet, comparaison `hasUpdate` avant commit (garde-fou anti-quota), commit GitHub direct sur `deploy` → déploiement auto via le webhook Hostinger désormais fonctionnel.
- **Limite identifiée** : football-data.org gratuit ne couvre pas bien les matchs amicaux de l'équipe de France hors grands tournois — cette branche restera manuelle pour l'instant.
- **Non fait par Claude** : la construction du workflow n8n lui-même (pas d'accès API/credentials à l'instance n8n dans cette session) — à faire par l'utilisateur dans l'interface n8n en suivant le guide, ou lors d'une session future avec accès approprié.

### 3.20 Guide n8n détaillé
- Création de **`guide-n8n-workflow.md`** (racine, documentation uniquement) : guide node par node pour construire le workflow n8n dans l'interface — Schedule Trigger, 4 nœuds HTTP Request (L1/L2/CL/EL), Merge (Append), nœud Code de transformation (code JS fourni intégralement), nœud GitHub "Get file", nœud Code de comparaison `hasUpdate` (code JS fourni), nœud IF, nœud GitHub "Edit file" (commit conditionnel).
- Prérequis credentials documentés : Header Auth football-data.org (réutilisation du même token que CDM 2026, attention à la limite globale 10 req/min tous projets confondus), GitHub PAT (probablement déjà réutilisable depuis le credential CDM 2026 si scope `repo` classique).
- Référencé depuis `CLAUDE.md`.

### 3.21 Construction réelle du workflow n8n — via contrôle navigateur Claude in Chrome
- Le workflow a été **effectivement construit et activé** dans n8n (pas seulement documenté) : Claude a piloté l'interface n8n directement via l'extension Claude in Chrome (session déjà connectée dans le navigateur de l'utilisateur — aucun mot de passe saisi).
- Inspection préalable du workflow CDM 2026 existant pour valider les types de nœuds, credentials à réutiliser (`Header Auth account`, `GitHub account`) et le pattern de chaînage (référencement de nœuds par nom `$('Nom du node')` sans passer par des nœuds Merge explicites).
- Workflow construit : Schedule Trigger (5 min) → Fetch L1 + Fetch CL (HTTP, football-data.org) → Transformer les matchs (Code) → GitHub - Get matchs.json → Comparer hasUpdate (Code) → Si mise à jour (IF) → GitHub - Edit matchs.json.
- **Écart majeur découvert en testant** : `FL2` (Ligue 2) et `EL` (Europa League) renvoient tous deux une erreur 403 *"restricted and apparently not within your permissions — check your subscription"* sur football-data.org. Confirmé que ce n'est pas un bug de credentials (FL1 et CL fonctionnent avec le même credential) mais une limitation du plan gratuit. **Nœuds Fetch L2 et Fetch EL supprimés du workflow**, code du nœud Transformer adapté en conséquence (uniquement L1 + CL).
- **Bug découvert et corrigé** : le champ "File Content" du nœud GitHub Edit, laissé en mode "Fixed" avec le texte `{{ $json.content }}` tapé littéralement, ne s'évalue PAS comme une expression en n8n — le premier commit réel a écrasé `data/matchs.json` avec le texte littéral (19 octets) au lieu du JSON des matchs. Corrigé en basculant explicitement le champ en mode **"Expression"** (toggle dédié à côté de "Fixed") et en retapant `$json.content` sans les accolades.
- Après correction : workflow exécuté avec succès de bout en bout, commit réel vérifié sur GitHub (`git log` API), fichier `data/matchs.json` déployé contient les vrais matchs Ligue 1 / Champions League, `https://football-passion.fr/calendrier.php` affiche les données en direct.
- **Workflow publié/activé** dans n8n — tourne désormais en autonomie toutes les 5 minutes.
- `guide-n8n-workflow.md` entièrement réécrit pour refléter l'architecture réelle (et non plus le plan théorique initial), avec la section "écarts et pourquoi" documentant les deux découvertes ci-dessus.

### 3.22 Matchs de qualification Champions League — ajout manuel + garde-fou n8n
- Constat : les matchs de qualification/barrages de la Ligue des Champions (tours 2/3 + playoffs, juillet-août 2026) n'apparaissaient pas dans `calendrier.php` — investigation confirmant que **football-data.org**, **api-football.com/api-sports.io** (plan gratuit verrouillé aux saisons 2022-2024) et l'API RapidAPI "Free API Live Football Data" (endpoints fixtures peu fiables) ne couvrent aucun ces tours qualificatifs. Aucune solution API viable trouvée — décision : saisie manuelle.
- **Convention adoptée** : les matchs ajoutés manuellement utilisent des `id >= 9000000` (séquentiels), pour les distinguer des IDs réels football-data.org (plage 300000-600000) et permettre à n8n de les identifier et les préserver.
- 33 matchs ajoutés à `data/matchs.json` (tours 2 et 3 de qualification + barrages), sourcés depuis des captures d'écran fournies par l'utilisateur.
- **Bug d'encodage découvert** : les noms d'équipes accentués tapés en dur dans un script `.ps1` (`AGF Århus`, `Bodø/Glimt`, `Kauno Žalgiris`...) ressortaient corrompus (mojibake, ex. `AGF Ã…rhus`) une fois déployés — cause probable : PowerShell lit le code source `.ps1` avec l'encodage ANSI système en l'absence de BOM. **Correction adoptée définitivement pour ce projet** : ne jamais taper de caractères accentués en dur dans un script `.ps1` — soit utiliser des noms d'équipes translittérés en ASCII pur pour toute donnée manuelle (`AGF Aarhus`, `Bodo/Glimt`, `Etoile Rouge`, `Fenerbahce`, `Zalgiris Kaunas`...), soit écrire le contenu accentué dans un fichier JSON séparé (via l'outil Write) et le faire lire par le script PowerShell en UTF-8 plutôt que de l'écrire en dur dans le `.ps1`.
- **Bug PowerShell découvert et documenté** : `@(ConvertFrom-Json $texte)` peut silencieusement tronquer un grand tableau JSON racine à un seul élément (reproduit deux fois sur un fichier de 495 entrées → `.Count` = 1 au lieu de 495). **Ne jamais wrapper `ConvertFrom-Json` dans `@()`** pour un tableau — utiliser `$var = ConvertFrom-Json $texte` directement.
- **Correctif n8n appliqué** : le nœud Code "Comparer hasUpdate" du workflow comparait l'intégralité du tableau API vs fichier existant, et écrasait tout `data/matchs.json` (y compris les entrées manuelles) à chaque différence détectée. Corrigé en filtrant `current` sur `id >= 9000000` et en les réinjectant (`merged = [...transformed, ...manual]`) avant comparaison et écriture. Workflow republié dans n8n (version "Preserve les matchs ajoutes manuellement...").
- Un conflit de fusion Git est survenu entre-temps (le workflow n8n non corrigé avait déjà écrasé les 33 matchs manuels via un commit automatique) — résolu en reconstruisant `data/matchs.json` à partir de la version fraîche d'`origin/deploy` (495 entrées) + réinjection des 33 matchs manuels ASCII-safe (528 entrées au total), commité et poussé.

### 3.23 Article n°3 — Mercato OM (Nayef Aguerd)
- Ajout de l'**article n°3** dans `data/articles.json` : *"OM : Nayef Aguerd vers un retour en Espagne ? La Real Sociedad accélère"* — catégorie `L1`, étiquettes `OM`, `Mercato`, `Real Sociedad`, `Aguerd`.
- Pas d'image/vignette fournie pour cet article — champs `image`/`vignette` laissés vides (le template `blog/index.php` gère cet état proprement avec un bloc dégradé de repli).
- Contenu accentué écrit via un fichier JSON de données intermédiaire (plutôt qu'en dur dans un script `.ps1`), conformément à la règle établie en 3.22 pour éviter la corruption d'encodage.

### 3.24 Articles n°4 et n°5 + règle de limitation des étiquettes
- Ajout de l'**article n°4** : *"Zinédine Zidane sélectionneur des Bleus : le rêve est devenu réalité"* — catégorie `France`, étiquettes `France`, `Zidane`, `CDM`, `Euro`, avec intégration d'une vidéo Facebook (iframe officielle) de la conférence de présentation. Vignette ajoutée ensuite (`zidane-nouveau-selectionneur-equipe-de-france-2030.webp`).
- Ajout de l'**article n°5** : *"Ligue des champions : Lyon battu à Prague, l'OL devra renverser la situation au retour"* — catégorie `L1`.
- **Constat utilisateur** : trop d'étiquettes par article (initialement `OL`, `Champions League`, `Sparta Prague`, `Fonseca` sur l'article n°5) diluent le filtrage par tag et n'apportent pas de valeur — retiré à `OL` + `Champions League` uniquement.
- **Règle ajoutée à `CLAUDE.md`** (section structure d'un article) : se limiter à **2 étiquettes pertinentes** (typiquement club + compétition), ne plus ajouter d'étiquettes secondaires (adversaire, entraîneur, joueur cité...) pour les prochains articles.

### 3.25 Migration articles.json → un fichier JSON par article
- **Motivation** : anticipation de plusieurs centaines d'articles à terme. Un unique `data/articles.json` posait deux problèmes réels : la page liste (`/blog`) chargeait et parsait le `contenu` HTML complet de tous les articles juste pour afficher les extraits, et chaque ajout d'article produisait un diff Git portant sur l'intégralité du fichier (risque de corruption accru — cf. bugs `@()` de la section 3.22).
- **Nouvelle architecture** : `data/articles/{slug}.json` (un fichier par article, contenu complet) + `data/articles-index.json` (tableau léger : id, slug, titre, categorie, etiquettes, date, extrait, vignette, image_alt — utilisé pour la liste, l'accueil, et les pages hub `equipe-france.php`/`euro.php`).
- **Fichiers modifiés** :
  - `blog/helpers.php` : `load_articles()` remplacée par `load_articles_index($basePath)` (lit `articles-index.json`) et `load_article($basePath, $slug)` (lit directement `data/articles/{slug}.json`, avec validation regex du slug contre le path traversal).
  - `blog/index.php` : vue article utilise `load_article()` (lecture ciblée, plus de scan du tableau complet) ; vue liste utilise `load_articles_index()`.
  - `index.php` (accueil) et `equipe-france.php`/`euro.php` : basculés sur `load_articles_index()` au lieu de lire `data/articles.json` directement.
- Script de migration one-shot (`split-articles.ps1`, hors repo) : a splitté les 5 articles existants en 5 fichiers `data/articles/{slug}.json` + généré `data/articles-index.json` trié par date décroissante.
- `data/articles.json` retiré du suivi Git (supplanté par la nouvelle structure) et documenté dans `CLAUDE.md` (nouvelle section "Structure d'un article" avec procédure obligatoire en 2 étapes pour tout futur article).
- Aucun changement d'URL ni de rendu HTML — migration invisible pour le SEO/Google (confirmé à l'utilisateur qui s'en inquiétait).

### 3.26 Sitemap XML dynamique + robots.txt
- **Constat** : le site n'avait ni `sitemap.xml` ni `robots.txt`. Google découvrait les articles uniquement par exploration de liens (accueil → blog → article), suffisant pour quelques articles mais insuffisant à l'échelle de plusieurs centaines évoquée pour la migration de la section 3.25 — risque que d'anciens articles (au-delà de la première page du blog) deviennent difficiles à (re)découvrir par le crawl seul.
- **Création de `sitemap.php`** (racine) : génère le XML à la volée à chaque requête, en lisant `data/articles-index.json` (via `load_articles_index()`) pour la liste des articles (`<lastmod>` = champ `date`) + un tableau statique des pages fixes du site (accueil, blog, calendrier, équipe de France, euro, à-propos, contact, mentions légales, confidentialité) avec `changefreq`/`priority` adaptés.
- **Accessible en `/sitemap.xml`** via une règle de réécriture ajoutée dans `.htaccess` (`RewriteRule ^sitemap\.xml$ sitemap.php [L]`).
- **Création de `robots.txt`** (racine) : autorise tout le crawl (`Allow: /`) et référence `Sitemap: https://football-passion.fr/sitemap.xml`.
- **Mise à jour automatique, par construction** : `sitemap.php` interroge `articles-index.json` en direct à chaque appel — aucun script de régénération, cron ou action manuelle n'est nécessaire. La seule condition est de continuer à suivre la procédure en 2 étapes de la section 3.25 (fichier article + entrée index) pour chaque nouvel article ; le sitemap reflète alors automatiquement l'état courant.
- **Reste à faire côté utilisateur** : soumettre `https://football-passion.fr/sitemap.xml` dans Google Search Console pour accélérer la découverte initiale (le fichier fonctionnera aussi passivement, référencé par `robots.txt`, mais la soumission manuelle accélère l'indexation).

### 3.27 Bug critique n8n — accolades orphelines bloquant toute mise à jour des matchs
- **Symptôme signalé par l'utilisateur** : plus de "derniers résultats" affichés sur `calendrier.php`, alors que des matchs récents avaient bien été joués.
- **Diagnostic** (capture d'écran n8n fournie par l'utilisateur) : le nœud Code "Comparer hasUpdate" affichait une erreur `SyntaxError: Unexpected token '}'`. Cause : des accolades de fermeture orphelines (`}`, `}]`, `}`, `}`, `}`) laissées après le `return` légitime lors d'une édition précédente du node (section 3.22) — reliquat non nettoyé. Résultat : le node échouait à **chaque exécution** depuis cette édition, empêchant toute mise à jour de `data/matchs.json` par l'automatisation.
- **Correction** : pilotage direct de l'éditeur n8n via Claude in Chrome (session déjà connectée), ouverture du node en plein écran ("Edit JavaScript"), suppression des lignes orphelines (30-34), workflow republié sous le nom "Corrige une erreur de syntaxe (accolades orphelines)...".
- **Point d'attention pour l'avenir** : après toute édition de code dans un nœud n8n via automatisation navigateur, toujours relire l'intégralité du code affiché (scroll jusqu'en bas) avant de fermer le panneau, pour repérer d'éventuels restes de l'ancien contenu non supprimés par un `Ctrl+Shift+End` + `Delete` mal positionné.

### 3.28 Archivage des matchs — matchs.json en fenêtre glissante
- **Motivation** : question de l'utilisateur sur la gestion des résultats "au fil de la saison, sur plusieurs années", en référence à flashscore.fr (calendrier courant séparé des archives par saison). Anticipation du même problème que celui résolu pour les articles (section 3.25) : `data/matchs.json` grossirait indéfiniment sans purge, saison après saison.
- **Architecture retenue** : `data/matchs.json` devient une **fenêtre glissante** — résultats `FINISHED` récents (moins de 45 jours) + tous les matchs à venir. Les résultats plus anciens sont déplacés vers `data/archives/{competition}-{saison}.json` (un fichier par compétition+saison, ex. `CL-2025-2026.json`).
- **Script créé** : `scripts/archive-old-matches.ps1` (versionné dans le repo, contrairement aux scripts habituels en scratchpad car destiné à être réexécuté régulièrement). Calcule la saison à la volée depuis le champ `date` (indépendant d'un éventuel champ `saison` manquant — donc pas besoin de modifier le node n8n "Transformer les matchs", limite les risques après le bug de la section 3.27), fusionne avec l'archive existante en dédoublonnant par `id`, retire les entrées archivées de `matchs.json`.
- **Premier run** : a archivé 189 matchs Champions League phase de ligue 2025-2026 (données réelles football-data.org, datées de septembre 2025, largement hors fenêtre de 45 jours) vers `data/archives/CL-2025-2026.json`. `matchs.json` passé de 554 à 365 entrées ; tous les 59 matchs ajoutés manuellement (qualifs CL + Europa League) préservés car soit récents soit à venir.
- **Champ `saison`** ajouté à toutes les entrées existantes de `matchs.json` (calculé depuis `date`, format `"YYYY-YYYY+1"`, année sportive de juillet à juin).
- **Nouvelle page `archives.php`** : scanne `data/archives/` pour lister les couples compétition+saison disponibles, affiche les résultats de la sélection (`?comp=CL&saison=2025-2026`). Lien ajouté depuis `calendrier.php`.
- **`sitemap.php`** mis à jour pour référencer automatiquement chaque page d'archive existante (une entrée par fichier trouvé dans `data/archives/`).
- **Pas encore automatisé** : le script d'archivage s'exécute manuellement pour l'instant (pas de cron ni de déclenchement n8n) — à réévaluer si le volume de matchs justifie une automatisation, mais pas prioritaire tant que `matchs.json` reste sous ~1000 entrées.

### 3.29 Décision définitive — pas d'upgrade payant football-data.org, L2/Europa/qualifs CL/Équipe de France restent manuels
- **Décision de l'utilisateur** : ne pas payer pour un plan football-data.org supérieur afin de débloquer Ligue 2 et Europa League via n8n. Ces compétitions (+ les tours de qualification/barrages de Champions League, + l'Équipe de France) resteront **manuelles en permanence** — pas un état transitoire.
- Ajout des résultats/matchs L2 journée 1 et 2 (18 entrées, `id` 9000060-9000077) selon le même procédé que les qualifs CL et Europa League.
- **Documentation formalisée dans `CLAUDE.md`** (section n8n — Automation) : procédure standard en 7 étapes pour toute compétition manuelle (extraction sans hallucination, ID `>= 9000000`, noms ASCII purs, `git pull` avant modification, script PowerShell sans `@()` autour de `ConvertFrom-Json`, vérification anti-mojibake, commit+push) — à appliquer directement sans redemander confirmation à chaque nouvelle capture d'écran fournie par l'utilisateur.

### 3.30 Numéro de journée + historique de saison consultable en direct
- **Demande utilisateur** : afficher le numéro de journée dans "Derniers résultats"/"Prochains matchs" de `ligue-2.php`, et garder un historique consultable sur le long terme (saison 2026-2027) plutôt que de dépendre uniquement de l'archivage à 45 jours (section 3.28).
- **Champ `journee`** ajouté aux 27 matchs L2 déjà en base (backfill par plage d'`id` : 9000060-9000068 → J1, 9000069-9000077 → J2, 9000078-9000086 → J3) et à la procédure de saisie manuelle (`CLAUDE.md`, étape 4bis) pour toutes les prochaines journées.
- **`ligue-2.php`** : "Derniers résultats" et "Prochains matchs" groupés par `journee` (plus par date) — une journée peut s'étaler sur plusieurs jours (ex. Ven/Sam/Lun pour J3), le regroupement par date seule aurait cassé l'affichage.
- **`archives.php` retravaillé** : ne se limite plus aux fichiers déjà archivés dans `data/archives/`. Fusionne désormais à la volée les résultats `FINISHED` encore présents dans `data/matchs.json` (saison en cours, pas encore purgée) avec l'archive existante le cas échéant, dédoublonnage par `id`. Le sélecteur de saisons liste donc aussi la saison en cours dès le premier résultat. Affichage groupé par journée si le champ est renseigné.
- **Nouvelle fonction partagée `saison_fr()`** dans `blog/helpers.php` (calcul de la saison sportive depuis une date, même logique que `Get-Saison` dans `scripts/archive-old-matches.ps1`), utilisée par `archives.php` et `sitemap.php`.
- Lien direct ajouté sur `ligue-2.php` : "Historique de la saison →" pointe vers `archives.php?comp=L2&saison=2026-2027`, visible dès qu'il y a au moins un résultat.

### 3.31 Vidéos LFP bloquées en embed — utiliser un lien externe, pas un iframe
- **Constat** : l'iframe YouTube intégrée dans l'article Trophée des champions (section précédente) affichait "Vidéo non disponible — contenu LFP bloqué sur ce site" au lieu de la vidéo. La Ligue de Football Professionnel désactive l'embed externe sur ses contenus vidéo officiels (contrairement aux vidéos Facebook utilisées pour l'article Zidane, qui s'intègrent normalement).
- **Correction** : remplacé l'`<iframe>` par un lien externe classique (`<a target="_blank" rel="nofollow noopener noreferrer">`) vers la page YouTube, stylé comme une carte cliquable.
- **Règle pour l'avenir** : ne pas utiliser d'iframe `youtube.com/embed/...` pour du contenu vidéo officiel LFP/Ligue 1 — toujours un lien externe direct. Les vidéos Facebook et les vidéos YouTube non-LFP peuvent en revanche être embarquées normalement (déjà validé avec l'article Zidane).

### 3.32 Renommage de la page Facebook CDM 2026 → Football Passion (étape 1)
- **Contexte** : la page Facebook "Coupe du Monde 2026 INFO" (227 followers, marquée Inactive dans le portefeuille business Meta) devait être réutilisée pour "Football Passion" plutôt que d'en créer une nouvelle, pour ne pas perdre l'audience déjà acquise (cf. `project_cdm_strategie.md`, mémoire long terme).
- **Blocage rencontré** : le nom principal de la Page ("Nom") ne pouvait pas être changé directement — Facebook affichait *"Impossible de changer votre nom sur Facebook pour le moment car vous l'avez déjà fait au cours des 60 derniers jours"*, résidu d'une tentative de renommage antérieure. Ce verrou dure typiquement 60 jours après un changement/rejet.
- **Ce qui a pu être fait malgré le verrou** (ces champs sont indépendants du "Nom" principal) :
  - **Nom de profil / identifiant** changé en `footballpassionfr` → nouvelle URL publique : `https://www.facebook.com/footballpassionfr`.
  - **Nom principal** finalement passé à `footballpassion.fr` (le 19 août 2026) — accepté par Facebook mais avec un mauvais formatage (style URL, sans espace ni majuscules, à cause d'une confusion entre le champ "Nom" et "Nom de profil" pendant la manipulation). Ce nom est maintenant lui aussi verrouillé pour 60 jours (jusqu'à environ **le 18 octobre 2026**).
  - **Autre nom (AKA)** ajouté via `À propos → Noms → Autres noms` : `Football Passion` (type "Pseudo", option "Affiché en haut de la Page" cochée) — s'affiche maintenant correctement à côté du nom principal : *"footballpassion.fr (Football Passion)"*.
- **État actuel (19 août 2026)** : Page publique affichant "footballpassion.fr (Football Passion)", URL `facebook.com/footballpassionfr`, 227 followers conservés. Photo de couverture et de profil encore à l'ancienne identité visuelle CDM 2026 — pas encore mises à jour.
- **Reste à faire** :
  - Changer photo de profil et photo de couverture pour l'identité visuelle Football Passion.
  - Mettre à jour la bio/description (actuellement encore "Actu, analyses et pronostics CDM 2026") et le lien site web (actuellement `coupe-du-monde-2026.info`, à remplacer par `football-passion.fr`).
  - **Vers le 18 octobre 2026** (60 jours après le 19 août) : retenter le changement du "Nom" principal, cette fois en tapant correctement `Football Passion` (avec espace et majuscule), pas une variante façon URL.

### 3.33 Logo Football Passion (concept C) + bandeau héro de l'accueil
- **Logo retenu** : concept C, monogramme "FP" (voir présentation en artifact, trois pistes comparées). Fichiers produits via un script PowerShell (`System.Drawing`, pas d'outil de conversion d'image disponible sur la machine — ni ImageMagick, ni Python) : `favicon.svg`, `favicon.ico` (16/32/48 multi-résolution), `apple-touch-icon.png` (180×180), `logo-fp-icon-512.png` (512×512, pour avatar réseaux sociaux), `logo-football-passion.svg` (wordmark complet pour le header). Regroupés depuis dans `images/charte-graphique/` (voir section 3.34).
- **Bug corrigé en cours de route** : le premier rendu du monogramme affichait le "P" décalé trop à droite (mesure manuelle de la largeur du "F" faussée par le bearing par défaut de `MeasureString`). Corrigé en passant à `StringFormat.GenericTypographic` pour une mesure de texte fidèle.
- **`templates/header.php`** : remplace le texte `⚽ Football Passion` par `logo-football-passion.svg`, favicon enfin présent (référencé mais absent auparavant — voir `charte-graphique.md`).
- **Bandeau héro de l'accueil (`index.php`) validé par l'utilisateur** : remplace l'ancien bloc `bg-gradient-to-r` plat par une bannière avec le logo FP (badge arrondi), une texture terrain discrète en SVG inline (ligne médiane, cercle central, arcs de corner, opacité ~6-15%), deux halos verts diffus (`blur-3xl`), et les compétitions affichées en pastilles (`border-gray-700 rounded-full`) plutôt qu'en texte séparé par des puces.
- **Correctifs suite aux retours de l'utilisateur** : (1) pastilles de compétitions du bandeau initialement non cliquables (`<span>`) — corrigé en `<a>` réutilisant le mapping `$hubs` (hoisté en tête de fichier, partagé avec la grille "Catégories") ; (2) ajout de `football-passion.fr` sous la tagline du bandeau (pas dans le header, jugé trop contraint en espace) pour renforcer le nom de domaine exact face à la concurrence sur le nom "football passion" ; (3) espacement incorrect entre "Football" et "Passion" dans le wordmark du header (deux `<text>` positionnés en dur au lieu d'un seul avec `tspan`) — corrigé, puis le texte du wordmark lui-même changé en `football-passion.fr` (couleurs blanc/vert conservées) à la demande de l'utilisateur, `viewBox` élargi de 300 à 340 pour éviter que le texte plus long déborde.

### 3.34 Réorganisation des assets de marque dans images/charte-graphique/
- **Demande utilisateur** : le dossier `images/` mélangeait vignettes d'articles, logos de compétitions tierces (`images/logo/`) et assets de marque Football Passion — régroupement demandé dans un nouveau sous-dossier `images/charte-graphique/` créé par l'utilisateur.
- **Fichiers déplacés** (`git mv`, historique préservé) : `favicon.svg`, `favicon.ico`, `apple-touch-icon.png`, `logo-fp-icon-512.png`, `logo-football-passion.svg`, `facebook-cover.png`. Les vignettes d'articles (racine de `images/`) et les logos de compétitions (`images/logo/`) ne sont **pas** déplacés — ce ne sont pas des assets de marque Football Passion.
- **Références mises à jour** : `templates/header.php` (favicon, apple-touch-icon, logo header) et `index.php` (logo du bandeau héro) pointent désormais vers `/images/charte-graphique/...`.
- `charte-graphique.md` et cette procédure mis à jour avec les nouveaux chemins.

### 3.35 Post d'annonce Facebook — transition CDM 2026 → Football Passion
- **Vignette** générée : `images/charte-graphique/facebook-post-annonce-nouveau-nom.png` (1200×630) — "Coupe du Monde 2026" barré, flèche vers le badge FP + wordmark "Football Passion", tagline `football-passion.fr`. Texte dessiné en ASCII pur dans le script PowerShell (flèche dessinée en formes vectorielles, pas en caractère Unicode) pour éviter le bug de mojibake habituel.
- **Texte du post rédigé** (ton passion + fair-play, cohérent avec la ligne éditoriale de `CLAUDE.md`), en texte brut sans Markdown — rappel fait à l'utilisateur que Facebook ne supporte pas `**gras**` dans le composeur, seulement retours à la ligne/emojis/URL brutes auto-cliquables.
- **Formats vidéo Facebook** communiqués à l'utilisateur (post feed, vidéo de couverture, Reels) suite à sa question.
- **L'utilisateur a transformé l'image 1200×630 en vidéo via Canva** pour publier le post — ratio proche du 16:9 recommandé, compatible sans ajustement nécessaire.

### 3.36 Bilan Football Passion vs CDM 2026 + début de stratégie de monétisation
- **Point complet demandé par l'utilisateur** (21 août 2026) : bilan de ce qui a été construit sur Football Passion (16 pages, architecture données scalable, automatisation n8n L1/CL + procédure manuelle L2/Europa/qualifs CL/France, SEO — sitemap/robots/redirection www, identité de marque, réseaux sociaux, 9 articles publiés), comparé aux fonctionnalités de `coupe-du-monde-2026` (newsletter Brevo, panel admin, chatbot, sondages, ~20 pages équipe/confédération — que FP n'a pas encore).
- **Décision stratégique actée** : préparer dès maintenant le terrain SEO pour une **monétisation future** (liens sponsorisés, publicité) autour des mots-clés **"pronostic"** et **"abonnement"**, ciblés sur les 3 compétitions à plus fort trafic potentiel : Ligue 1, Ligue 2, Champions League.
- **Mots-clés intégrés** dans `ligue-1.php`, `ligue-2.php`, `champions-league.php` : `meta_desc` reformulée (mention "pronostics" + "infos abonnement") et sous-titre du bandeau héro modifié pour inclure "pronostics" en texte visible (le poids SEO du texte visible étant supérieur à celui de la seule meta description).
- **"Abonnement" volontairement laissé uniquement en meta_desc pour l'instant**, pas encore dans le texte visible des pages — aucune fonctionnalité d'abonnement/diffusion TV n'existe encore sur le site, éviter une promesse vide en visible tant que la section correspondante (ex. comparateur d'offres, lien affilié diffuseur) n'est pas construite.
- **Piste de plan d'action proposée** (court terme = nettoyage bio/liens Facebook [voir 3.32/3.35] + Google Search Console + récupération de la newsletter Brevo existante ; moyen terme = finalisation renommage FB (~18 oct.) + automatisation n8n rédaction (base : `instructions-gpt-redaction.md`) + éventuelles pages club prioritaires (OM en tête, cohérent avec la stratégie éditoriale) ; plus tard = panel admin léger, engagement communautaire) — **le volet court terme est désormais entièrement réalisé** : nettoyage Facebook fait (3.32/3.35), newsletter Brevo branchée (3.37), Google Search Console validé + sitemap actif (3.38).

### 3.37 Newsletter Brevo — inscription depuis le footer (21 août 2026)
- **Réutilisation du capital Brevo existant** (compte utilisé pour `coupe-du-monde-2026`) mais avec une **nouvelle liste dédiée `Football Passion` (id `#3`)**, créée par l'utilisateur — plutôt que de réutiliser la liste CDM 2026 (`#2`), pour respecter le périmètre de consentement RGPD : les abonnés CDM 2026 ont consenti à du contenu CDM 2026, pas à du contenu evergreen L1/L2/CL.
- **Nouvelle clé API Brevo dédiée** créée par l'utilisateur (nom `FOOT-PASSION`, visible dans SMTP et API → Clés API et MCP), distincte de la clé `cdm 2026 info newsl...` existante. **Aucune "liaison" clé↔liste à faire côté Brevo** : une clé API a accès à tout le compte, c'est le paramètre `listIds` envoyé dans chaque appel API qui détermine la liste cible.
- **Architecture** : contrairement à CDM 2026 (MySQL + Brevo + notification email admin), Football Passion n'a pas de base de données — **Brevo est la seule source de vérité des abonnés**. Endpoint `newsletter-subscribe.php` à la racine : reçoit un POST (email + honeypot anti-bot), valide, appelle `POST https://api.brevo.com/v3/contacts` avec `listIds: [3]`.
- **Secrets** : `BREVO_API_KEY` et `BREVO_LIST_ID` ajoutées à la suite du `config/secrets.php` déjà existant sur le serveur Hostinger (jamais commité, upload/édition manuelle uniquement — clé fournie en direct dans le chat par l'utilisateur, même pattern que le secret Turnstile).
- **Formulaire** ajouté dans `templates/footer.php` (juste avant la grille de navigation à 4 colonnes) : champ email + honeypot caché (`name="website"`) + bouton "S'abonner", géré en JS (`fetch` vers `newsletter-subscribe.php`, sans rechargement de page, message de succès/erreur inline). Lien vers `/politique-confidentialite.php` affiché sous le formulaire (mention RGPD).
- **Pas de Turnstile sur ce formulaire** (contrairement à `contact.php`) — choix délibéré pour une inscription sans friction, protection anti-bot limitée au honeypot.
- **Testé et validé en production** : deux contacts de test (`test-verif-fp@dixie.consulting`, `test-verif-fp-2@dixie.consulting`) envoyés via `curl` vers l'endpoint live, confirmés apparus dans la liste `Football Passion` (#3) côté interface Brevo par l'utilisateur, puis supprimés.

### 3.38 Google Search Console — validation de la propriété + soumission du sitemap (21 août 2026)
- **Propriété validée** par l'utilisateur (méthode DNS TXT, TTL 14400s = 4h — valeur standard, sans incidence sur la validité, seulement sur la vitesse de propagation).
- **Soumission du sitemap** (`sitemap.xml`, chemin relatif) initialement rejetée par le formulaire GSC ("Adresse de sitemap incorrecte") ; l'URL absolue `https://football-passion.fr/sitemap.xml` a été acceptée par le formulaire mais est ensuite passée en erreur **"Impossible de récupérer le sitemap"**.
- **Diagnostic** : vérification serveur (`curl`, y compris avec `User-Agent: Googlebot`) confirmait un `sitemap.xml` accessible en HTTP 200, XML valide, `robots.txt` correct (`Allow: /` + ligne `Sitemap:`) et `.htaccess` sans règle bloquant les bots — aucune anomalie détectée côté code/serveur.
- **Résolution** : l'échec était **transitoire** — un nouveau test via l'outil "Inspection d'URL" de GSC (qui simule un vrai fetch Googlebot, contrairement à la page Sitemaps) a montré **"Traitement du sitemap réussi"**, 26 pages découvertes, 0 vidéo. Google réessaie apparemment automatiquement après un premier échec juste après validation d'une propriété toute neuve.
- **Statut** : sitemap actif, indexation en cours (délai normal de quelques jours à quelques semaines pour une propriété neuve).

### 3.39 Page pilier SEO "Guide des droits TV football 2026-2027" + intégration Google AdSense (21 août 2026)
- **Contexte** : première mise en œuvre concrète de la stratégie de monétisation actée en 3.36 (mots-clés "abonnement"/"pronostic"). L'utilisateur a fourni un brief détaillé (structure, textes, CTA, FAQ) pour une page comparative des droits TV Ligue 1/Ligue 2/Coupes d'Europe, destinée à terme à des liens d'affiliation.
- **Corrections factuelles appliquées avant publication** (règle anti-hallucination — l'utilisateur a rappelé explicitement "on ne prend jamais de risque, pas d'hallucination c'est la règle d'or") après vérification croisée (recherche web + capture d'écran officielle plus.ligue1.com + Conditions Générales d'Abonnement Ligue 1+ version du 28 juillet 2026 collées par l'utilisateur) :
  - Prix réels confirmés : Pass Ligue 1 - Offre Limitée (14,99 €/mois les 3 premiers mois puis 19,99 €/mois, **engagement 12 mois**, 2 utilisateurs), Pass Direct 1 An (199 €/année, **engagement 12 mois**, 2 utilisateurs), Pass Mensuel (24,99 €/mois, sans engagement, 2 utilisateurs), Pass Mobile (19,99 €/mois, sans engagement, 1 utilisateur).
  - **Pass -26 ans exclu** de la page à la demande explicite de l'utilisateur.
  - **Astuce "se désabonner fin mai pour ne payer que 10 mois" supprimée** : le brief initial la présentait comme valable, mais l'article 3.5.2 des CGA Ligue 1+ interdit la résiliation anticipée sur les offres avec engagement 12 mois (sauf déménagement/changement de foyer fiscal justifié) — publier cette astuce aurait induit les lecteurs en erreur sur leurs droits contractuels.
  - Astuce partage d'écran recalculée avec le bon montant : 199 € / 2 utilisateurs = **99,50 €/personne** (le brief initial annonçait "moins de 95 €", non vérifié).
- **Fichier créé** : `droits-tv-football.php` (racine), suit le pattern des pages statiques (`$page_title`/`$meta_desc` + `templates/header.php`/`footer.php`, pas de page autonome en CSS custom). Contient : hero, cartes tarifaires Ligue 1+, bloc "Astuce Football-Passion", CTA vers Ligue 1+ et Canal+ Sport (`href="#"`, en attente de liens d'affiliation — commentaire TODO pour ajouter `rel="sponsored noopener noreferrer"` le jour venu), FAQ en `<details>/<summary>` + balisage JSON-LD `FAQPage` correspondant, deux emplacements publicitaires réservés (728×90 et 300×250, actuellement des blocs placeholder en pointillés).
- **FAQPage schema** : ajouté pour la donnée structurée, avec la réserve que Google a fortement restreint depuis 2023 l'éligibilité au rich snippet "People Also Ask" pour ce balisage (quasi réservé sites gouvernementaux/santé) — pas de garantie de gain SERP direct, mais utile pour la compréhension du contenu par les moteurs/IA.
- **Référencement interne** : page ajoutée à `sitemap.php` (priorité 0.7, changefreq monthly), au footer (colonne Compétitions, libellé "Guide droits TV") et à la nav du header (libellé "Droits TV") — visibilité maximale car c'est une page à vocation de monétisation.
- **Image d'en-tête** : pas encore générée — emplacement en commentaire dans le code (`images/droits-tv-football-2026-2027.webp` à créer puis décommenter).
- **Google AdSense** : script de vérification (`ca-pub-1397315006076063`) ajouté dans `templates/header.php` (`<head>`, sur toutes les pages du site) pour valider la propriété football-passion.fr côté Google AdSense. Vérifié en production via `curl` sur la homepage — script bien présent. Les deux emplacements placeholder de `droits-tv-football.php` sont prêts à recevoir les balises `<ins class="adsbygoogle">` une fois les unités publicitaires créées côté AdSense.
- **Site validé par AdSense** (21 août 2026, 13:02) — statut "Examen demandé" : Google effectue désormais une revue du site avant activation effective des annonces, délai annoncé de quelques jours à 4 semaines. Rien à faire côté site en attendant ; à suivre pour activer les unités publicitaires dans les emplacements réservés une fois l'examen validé.

### 3.40 Incident déploiement Hostinger — fichier uploadé manuellement bloquant le pull Git (21 août 2026)
- **Symptôme** : après remplacement de la vignette de l'article PSG-Rennes (nouveau fichier `.webp` + JSON modifiés), l'image s'est déployée mais les deux fichiers JSON (`data/articles-index.json` et `data/articles/psg-rennes-inverse-roazhon-park-2026.json`) sont restés bloqués sur l'ancienne version pendant plusieurs minutes, malgré un `git push` réussi côté GitHub et même un commit vide de retrigger.
- **Cause identifiée** : l'utilisateur avait auparavant uploadé manuellement un fichier `images/psg-rennes-inverse-roazhon-park-2026.webp` directement sur le serveur (hors Git). Ce fichier, présent sur le disque mais non suivi par le dépôt Git côté serveur, faisait échouer silencieusement le `git pull` automatique déclenché par le webhook (erreur "untracked working tree files would be overwritten by merge"), bloquant du même coup la mise à jour de tous les autres fichiers du même déploiement — pas seulement le fichier en conflit.
- **Diagnostic** : le déploiement webhook-automatique de Hostinger échoue **sans notification visible** en cas de conflit — seul un déploiement manuel déclenché depuis hPanel (Sites → Avancé → Git → menu ⋮ → Déployer) affiche le message d'erreur réel.
- **Résolution** : suppression du fichier en conflit via le gestionnaire de fichiers hPanel, puis nouveau déploiement manuel réussi — a rattrapé d'un coup l'image et les deux JSON en retard.
- **Règle à retenir** : **ne jamais uploader manuellement un fichier sur le serveur Hostinger portant le même nom qu'un fichier prévu pour être commité/poussé via Git** — ça bloque silencieusement tout le pipeline de déploiement automatique jusqu'à intervention manuelle. En cas de doute sur un déploiement qui semble bloqué (fichier neuf déployé mais JSON/PHP modifiés qui ne suivent pas), vérifier d'abord côté hPanel → Git → Déployer manuellement pour voir le message d'erreur exact plutôt que de multiplier les retry silencieux.

### 3.41 Règle éditoriale — tableau HTML dans les articles à données comparables (21 août 2026)
- **Décision** : ajouter un tableau HTML structuré dès qu'un article contient des données comparables (prix, formules d'abonnement, statistiques, calendrier...) — Google valorise ce type de contenu structuré pour la compréhension et les rich snippets. Règle ajoutée dans `CLAUDE.md` (section "Contenu — Anti-footprint").
- **Appliqué immédiatement** : ajout d'un tableau comparatif des 4 formules Ligue 1+ (prix, utilisateurs, engagement) dans l'article `ligue-1-plus-comment-regarder-tous-les-matchs-2026-2027.json`, repris du style déjà utilisé dans l'article PSG-Rennes (fond sombre, bordure verte `#16a34a`, `overflow-x:auto` responsive) — sert désormais de référence de style pour les futurs tableaux.
- **Vignette de l'article** : `images/ligue-1-plus-comment-regarder-2026-2027.webp` fournie par l'utilisateur (visuel Ligue 1+ avec logos de clubs, cohérent avec la charte FP).

### 3.42 Champ "tour" + badge "saison" sur `calendrier.php`, résultats CL et Europa League qualifs/barrages (21 août 2026)
- **Demande** : marquer la saison en cours et le tour de la compétition (ex. "3e tour de qualification · Manche 1 sur 2") sur `calendrier.php?comp=CL`, plus mise à jour des résultats depuis des captures d'écran fournies par l'utilisateur.
- **Nouveau champ `tour`** ajouté aux entrées manuelles de qualification/barrages (`data/matchs.json`) — chaîne descriptive complète (ex. `"Europa League - Barrages - Manche 2 sur 2"`), affichée sur chaque carte de match dans `calendrier.php` quand elle est renseignée.
- **Badge saison** : `Saison 2026-2027` affiché à côté du H1 quand un filtre compétition est actif, calculé dynamiquement via `saison_fr(date('Y-m-d'))` (fonction déjà existante dans `blog/helpers.php`, utilisée par `archives.php`) — **aucune valeur codée en dur**, fonctionne automatiquement pour les saisons futures.
- **Champions League** : résultats de la Manche 2 du 3e tour de qualification (10 matchs) et de la Manche 1 des barrages (4 matchs manquants) complétés depuis les captures ; correction de date sur LASK - Celtic Glasgow (26/08 et non 25/08).
- **Europa League** : ajout de 50 rencontres de qualification manuelles (3e tour manche 1+2, barrages manche 1+2) — équipes issues des tours préliminaires de Champions League. Cohérence vérifiée entre les 3 captures (score de la manche + cumul agrégé) avant écriture, conformément à la règle anti-hallucination.
- **⚠️ Incident détecté et corrigé** : la Manche 2 du 3e tour Europa League avait déjà été pré-créée le 7 août (`ids 9000047-9000059`, statut `SCHEDULED` sans score, commit `9a92f00`) — non repérée avant l'ajout des nouvelles données, ce qui a créé 13 doublons (`ids 9000100-9000112`). Corrigé : suppression des doublons, mise à jour des entrées d'origine avec les vrais résultats + libellé `tour`. **Leçon retenue : avant d'ajouter manuellement des matchs d'un tour de qualification, toujours vérifier par équipes/dates si des entrées SCHEDULED placeholder n'existent pas déjà dans `matchs.json`** (`grep`/filtre PowerShell sur les noms d'équipes concernées) plutôt que de supposer l'absence de données.
- **Nouvelle compétition — Ligue Conférence UEFA** : absente jusqu'ici du site. Ajoutée dans `calendrier.php` (`$competitions`/`$logosCompetitions`, code `Conference`, logo `images/logo/logo-conference-uefa.png` fourni par l'utilisateur). L'utilisateur a collé l'intégralité du bracket de qualification (4 tours depuis juillet, ~230 matchs) — **portée volontairement limitée aux Barrages** (48 matchs, Manche 1 terminée + Manche 2 à venir le 27/08) après clarification avec l'utilisateur : `calendrier.php` n'affichant que les 15 derniers résultats/15 prochains matchs par compétition, les tours antérieurs (1er/2e/3e tour, joués en juillet) ne s'afficheraient de toute façon jamais sur le site en l'état. Les 24 confrontations des barrages vérifiées par cohérence score-de-la-manche/cumul-agrégé avant écriture. Champ `tour` = `"Ligue Conference - Barrages - Manche X sur 2"` (sans accent, évite tout risque de mojibake).

### 3.43 Renommage `euro.php` → `euro-2028.php` (SEO exact-match) + section stades (21 août 2026)
- **Constat de l'utilisateur** : la page équivalente sur coupe-du-monde-2026.info (`/euro-2028.php`) rank bien sur Google (2162 impressions, position moyenne 10,7 sur la requête "euro 2028" d'après un export Search Console collé par l'utilisateur), alors que la page Football Passion existait sous `/euro.php` — sans "2028" dans l'URL, contrairement à un signal exact-match qui a fait ses preuves sur le site jumeau.
- **Comparatif de contenu** : le contenu de FP était déjà substantiellement équivalent (dates, pays hôtes, format, qualifications, angle France/Zidane) — l'écart identifié était **l'URL** et l'**absence d'une section "Stades" dédiée** (présente sur CDM2026).
- **Action** : renommage `euro.php` → `euro-2028.php` via `git mv` (conserve l'historique), redirection **301** ajoutée dans `.htaccess` (`euro.php` → `/euro-2028.php`) pour ne pas perdre le référencement déjà accumulé sur l'ancienne URL, liens internes mis à jour (`calendrier.php`, `index.php` \$hubs, `sitemap.php`), JSON-LD `SportsEvent.url` mis à jour.
- **Nouvelle section "Les 9 stades retenus"** ajoutée (noms officiels + villes + capacités), données vérifiées via recherche web (Wembley Stadium 90 652 places pour la finale, Principality Stadium Cardiff pour l'ouverture, etc.) — comble l'écart de contenu identifié face à la page de référence.
- **Vérifié en production** : nouvelle URL 200, ancienne URL redirige bien en 301, section stades visible.
- **FAQ ajoutée** (JSON-LD `FAQPage` + accordéon `<details>/<summary>`, même pattern que `droits-tv-football.php`) ciblant explicitement les requêtes remontées par l'utilisateur via Search Console : "dates euro 2028", "euro 2028 lieu", "coupe d'europe 2028"/"coupe d europe 2028" (clarifie que c'est le même événement que l'Euro), et surtout "coupe du monde 2028"/"coupe du monde foot 2028"/"coupe du monde football 2028" — une question dédiée explique qu'il n'y a pas de Coupe du Monde en 2028 (2026 puis 2030) pour capter et bien informer ces internautes confus plutôt que les laisser sur une fausse piste.
- **Revirement architecture** : après réflexion de l'utilisateur, `euro.php` n'est **plus une redirection 301** vers `euro-2028.php` mais redevient une vraie **page hub évergreen** listant les éditions de l'Euro (tableau `$editions`, une seule entrée pour l'instant : Euro 2028) — pensée pour rester pertinente quand l'Euro 2032 sera connu, sans devoir renommer une nouvelle fois une URL. `euro-2028.php` reste la page détaillée/SEO exact-match, reliée depuis le hub et via son propre breadcrumb (`Accueil › Euro › 2028`). Liens internes (`calendrier.php`, `index.php` \$hubs) repointés vers `/euro.php` ; `sitemap.php` référence les deux URLs. Redirection 301 retirée de `.htaccess`.

### 3.44 Deux sous-pages piliers Euro 2028 : les 9 stades et les 8 villes hôtes (22 août 2026)
- **Contenu fourni par l'utilisateur** (comme pour la page hub), réparti en deux nouvelles pages sans redondance entre elles ni avec `euro-2028.php` (qui garde ses sections courtes existantes + un lien "en savoir plus" vers chaque page fille) : `euro-2028-les-9-stades.php` (détail par stade, tableau capacités, tableau répartition des matchs par tour) et `euro-2028-les-8-villes-hotes.php` (les 4 nations, le centenaire n'est pas concerné ici — c'est l'Euro, pas la CDM — plutôt la répartition géographique par ville).
- FAQ + JSON-LD `FAQPage` sur chaque page, breadcrumb `Accueil › Euro › 2028 › [page]`, liens croisés entre les deux pages filles.

### 3.45 Photos des 9 stades Euro 2028 + vignettes/liens sur la page hub (22 août 2026)
- L'utilisateur a fourni au fil de l'eau les 9 photos (Wikimedia Commons) dans `images/Stades/` (dossier créé avec majuscule — **piège Windows/Linux** : insensible à la casse en local mais pas sur le serveur Linux, corrigé en standardisant tout en minuscules `images/stades/`).
- Chaque photo redimensionnée/compressée en JPEG qualité ~78 (100-300 Ko, convention du site) et créditée sous l'image selon sa licence exacte : Arne Müseler (CC BY-SA 3.0 DE) pour Wembley/Tottenham/Etihad/Everton/St James' Park/Villa Park, Dan Kearney recadrée par Blackcat (CC BY-SA 3.0) pour Hampden Park, Dominic Nelson (CC BY-SA 4.0) pour Principality Stadium, tarafuku10 (domaine public) pour Aviva Stadium.
- Ancres `id` ajoutées sur chaque `<h3>` de stade (`scroll-mt-24` pour ne pas passer sous le header sticky) pour permettre un lien direct depuis d'autres pages.
- Sur `euro-2028.php`, la grille "Les 9 stades retenus" affiche désormais une vignette photo par stade et chaque carte devient un lien direct vers l'ancre du stade correspondant sur `euro-2028-les-9-stades.php`.
- **Carte illustrée des 9 stades** (fournie par l'utilisateur, PNG 2 Mo compressé en JPEG 259 Ko) ajoutée en tête de `euro-2028-les-9-stades.php`.
- **Découverte technique** : `System.Drawing` (GDI+) ne sait pas décoder le WebP (erreur "Mémoire insuffisante" systématique), mais `PresentationCore`/WPF (`BitmapDecoder`, moteur WIC de Windows) le sait sur cette machine — utile pour convertir un WebP en PNG avant de l'incruster dans une image composée via System.Drawing, sans dépendance externe (ImageMagick/Python toujours absents).

### 3.46 Coupe du Monde 2030 : hub multi-éditions + page détaillée + 2 pages piliers (22 août 2026)
- Même structure que l'Euro, mais construite entièrement par recherche web (l'utilisateur n'a fourni aucun contenu rédigé cette fois, contrairement à l'Euro 2028) : `coupe-du-monde.php` (hub évergreen multi-éditions, une seule entrée pour l'instant), `coupe-du-monde-2030.php` (page détaillée), `coupe-du-monde-2030-les-stades.php`, `coupe-du-monde-2030-les-villes-hotes.php`.
- **Vérification renforcée** car l'édition 2030 est beaucoup plus mouvante que l'Euro 2028 à 4 ans de l'échéance : format 48 équipes maintenu à ce jour malgré une proposition d'extension à 64 rejetée par les hôtes (les deux versions mentionnées avec la bonne nuance) ; 23 stades annoncés (11 Espagne, 6 Maroc, 3 Portugal, 3 Amérique du Sud) mais Malaga s'est retirée du projet en juillet 2025 sans remplaçant confirmé — mentionné explicitement plutôt que tu silencieusement ; demi-finale Estádio da Luz (Lisbonne) confirmée, lieu de la finale explicitement signalé comme non confirmé à ce jour (pas inventé).
- Tous les liens sitewide qui pointaient vers `/blog?cat=CDM` (footer, `euro.php`/`euro-2028.php`, `equipe-france.php`, `404.php`, `index.php` \$hubs) repointés vers le nouveau hub `/coupe-du-monde.php`.

### 3.47 Correctif affichage des matchs LIVE + regroupement par compétition sur calendrier.php (22 août 2026)
- **Bug signalé par l'utilisateur** : un match Lens-Auxerre en direct n'affichait pas son score sur `ligue-1.php`. Cause : le filtre "prochains matchs" ne testait que `!== 'FINISHED'`, donc un match `LIVE` y tombait sans jamais afficher de score (le gabarit "à venir" n'a pas de colonne score). Corrigé sur les 5 pages concernées (`calendrier.php`, `ligue-1.php`, `ligue-2.php`, `champions-league.php`, `europa-league.php`) : nouvelle section "🔴 En direct" dédiée (badge rouge animé + score), et le bucket "à venir" exclut désormais explicitement `LIVE` en plus de `FINISHED`.
- **Deuxième retour utilisateur** : sur `calendrier.php`, le badge de compétition (texte gris à droite) n'était pas assez visible pour distinguer L1/L2/CL au premier coup d'œil. D'abord remplacé par un badge/pill plus contrasté (fond sombre, bordure, texte blanc gras), puis — sur suggestion de l'utilisateur — **entièrement restructuré en sous-groupes par compétition** : chaque section (En direct, Prochains matchs, Derniers résultats) affiche désormais un sous-titre par compétition (logo + nom, ordre fixe L1 → L2 → CL → Europa → Conférence → France) via une fonction `grouper_par_competition()` réutilisée sur les 3 sections, plutôt qu'un badge par ligne sur une liste mélangée.

### 3.48 Google AdSense — ads.txt et meta tag (22 août 2026)
- L'utilisateur a signalé un statut "Non autorisé"/"Introuvable" pour `ads.txt` dans la console AdSense. Fichier `ads.txt` créé à la racine avec la ligne standard (`google.com, pub-1397315006076063, DIRECT, f08c47fec0942fa0`).
- Meta tag `<meta name="google-adsense-account" content="ca-pub-1397315006076063">` ajouté dans `templates/header.php` (complément au script de vérification déjà en place depuis la section 3.39).

### 3.49 Article L2 — Nantes 2-5 Rodez, correction factuelle importante (22 août 2026)
- Le brief fourni par l'utilisateur attribuait un doublé de Killian Corredor à Rodez, alors qu'il joue à **Nantes** — c'est justement ce doublé (4e, 24e) qui a donné aux Canaris une avance 2-1 à la pause, avant l'effondrement en seconde période (triplé de Baldé, buts de Ponti et Joly côté Rodez). Corrigé après vérification du compte-rendu minute par minute sur fcnantes.com, recoupé avec eurosport.fr et ici.fr — la citation du coach Michel Der Zakarian ("j'ai honte, surtout de la deuxième mi-temps") est authentique et sourcée.
- Logo FC Nantes fourni par l'utilisateur sous l'extension `.svg` alors qu'il s'agissait en réalité d'un fichier WebP mal renommé (détecté via l'en-tête binaire `RIFF...WEBP`) — corrigé, converti en PNG via WPF/WIC (voir découverte technique en 3.45) puis retouché par l'utilisateur pour retirer un fond noir parasite et obtenir un vrai fond transparent ; vignette de l'article régénérée en conséquence.
- Score du match mis à jour dans `matchs.json` (id 9000084, `SCHEDULED` → `FINISHED` 2-5) — l'entrée existait déjà comme placeholder programmé, seule la mise à jour de statut était nécessaire, pas de création d'entrée.
- Reel Facebook fourni par l'utilisateur intégré en iframe dans l'article.

---

## 4. Cloudflare Turnstile (anti-robot du formulaire de contact)

- Réutilisation du widget déjà créé pour coupe-du-monde-2026.info (compte Cloudflare "CDM2026").
- Un **nouveau widget dédié** a été créé pour football-passion.fr (et non une simple extension du widget CDM 2026), via **Turnstile → Add Widget** :
  - **Widget name** : `football-passion.fr`
  - **Hostname** : `football-passion.fr`
  - **Widget Mode** : Managed (recommandé)
  - **Pre-clearance** : décoché
- Clés générées et intégrées dans le code :

| Fichier | Constante | Clé |
|---|---|---|
| `contact.php` | `TURNSTILE_SITE_KEY` (publique) | `0x4AAAAAAEDqZ19uLzGwdbhT` |
| `contact-send.php` | `TURNSTILE_SECRET` (privée, jamais exposée en HTML) | `0x4AAAAAAEDqZ5SnnCJod3ByrMEmwvEONlc` |

---

## 5. Brevo (tentative, puis abandon au profit de `mail()`)

- Une première version de `contact-send.php` a été écrite pour envoyer les emails via l'**API transactionnelle Brevo** (`https://api.brevo.com/v3/smtp/email`), plutôt que la fonction `mail()` native de PHP.
- Étapes réalisées côté Brevo (compte "CDM 2026") :
  - Vérification que **`info@coupe-du-monde-2026.info`** est bien un expéditeur validé.
  - Génération d'une nouvelle clé API dédiée (**sans cocher** l'option "Créer une clé API de serveur MCP", qui sert à un usage différent — intégration Claude Code, pas envoi d'emails).
  - Clé intégrée temporairement dans `contact-send.php` (`BREVO_API_KEY`).
- **Décision finale** : abandon de Brevo pour ce formulaire — retour à la fonction `mail()` native, **à l'identique de la méthode utilisée sur coupe-du-monde-2026.info**, pour rester cohérent entre les deux sites et éviter une dépendance API supplémentaire.
- La clé API Brevo générée reste disponible dans le compte Brevo si un usage futur (newsletter, autre formulaire) est envisagé pour football-passion.fr.

---

## 6. État actuel — récapitulatif des fichiers clés

Structure à plat depuis le 1er août 2026 (voir 3.16) — plus de dossier `public_html/` local, le dépôt racine EST la racine du site.

```
football-passion/                  ← racine du dépôt = racine du site
├── CLAUDE.md
├── procedure-football-passion.md   ← ce fichier
├── .gitignore
├── .github/workflows/deploy.yml    ← webhook Hostinger
├── index.php
├── equipe-france.php
├── euro.php
├── a-propos.php
├── mentions-legales.php
├── politique-confidentialite.php
├── contact.php                 ← formulaire (Turnstile + honeypot)
├── contact-send.php            ← traitement (mail() natif, destinataire caché)
├── 404.php                     ← page erreur personnalisée
├── .htaccess                   ← ErrorDocument 404
├── config/
│   └── secrets.php             ← gitignore, jamais commité (clé Turnstile)
├── templates/
│   ├── header.php
│   └── footer.php
├── data/
│   ├── articles.json
│   ├── categories.json
│   ├── equipes.json
│   └── matchs.json
├── images/
└── blog/
    ├── index.php
    └── helpers.php
```

⚠️ **`calendrier.php` n'existe toujours pas** — lié depuis le header/footer (donc sur toutes les pages) et depuis `equipe-france.php`/`euro.php`/`404.php`, mais jamais créé. Toujours en attente (cf. échange du 1er août sur les liens cassés).

**Adresse de contact officielle** : `info@coupe-du-monde-2026.info` (destinataire caché côté serveur, jamais affiché en HTML).

---

### 3.50 Audit SEO des sous-pages Euro 2028 (stades + villes hôtes) — 23 août 2026

Suite à la demande de vérification du référencement des pages `euro-2028-les-9-stades.php` et `euro-2028-les-8-villes-hotes.php` :

**Ce qui est correct sur les deux pages** :
- `page_title`/`meta_desc` uniques et distincts de `euro-2028.php` (pas de duplicate title/desc).
- Un seul `<h1>` par page, distinct.
- Schema `FAQPage` présent sur les deux.
- Les deux pages sont référencées dans `sitemap.php`.
- Maillage interne bidirectionnel complet : `euro-2028.php` ↔ chaque sous-page ↔ l'autre sous-page (breadcrumb + boutons "Retour" + liens contextuels).

**Lacune découverte — site-wide, pas spécifique à ces deux pages** : `templates/header.php` ne génère **aucune balise `<link rel="canonical">`, aucune balise Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:type`), aucune Twitter Card, et aucun schema `BreadcrumbList`** — sur aucune page du site (vérifié par grep sur l'ensemble du repo, 0 occurrence).

**Pourquoi c'est important** :
- **Canonical absent** : risque de contenu dupliqué non arbitré par Google, notamment si `euro-2028-les-9-stades.php`/`euro-2028-les-8-villes-hotes.php` chevauchent en partie le contenu de `euro-2028.php` (stades, villes) — pas critique à ce stade (peu de pages, contenu suffisamment différencié), mais deviendra un vrai risque quand le site grossira.
- **Open Graph absent** : tout partage d'un lien football-passion.fr sur Facebook/Twitter (ex. les posts FB de match) affiche un aperçu générique sans image/titre/description personnalisés — impact direct sur le CTR social, alors que le site produit justement des posts FB régulièrement.
- **BreadcrumbList absent** : prive Google d'un signal structuré supplémentaire pour l'affichage du fil d'Ariane dans les résultats de recherche (le breadcrumb visuel existe déjà sur les pages, juste pas en JSON-LD).

### 3.51 Correctif SEO site-wide : canonical, Open Graph, Twitter Card — 23 août 2026

Suite au constat de la section 3.50, correction appliquée dans `templates/header.php` (donc sur toutes les pages du site) :
- `<link rel="canonical">` calculé automatiquement depuis `$_SERVER['REQUEST_URI']` (sans query string), overridable via une variable optionnelle `$canonical_url` si une page en a besoin.
- Balises Open Graph complètes (`og:type`, `og:site_name`, `og:locale`, `og:url`, `og:title`, `og:description`, `og:image`) avec fallback sur `logo-fp-icon-512.png` si la page ne fournit pas `$og_image`.
- Twitter Card (`summary_large_image`) alignée sur les mêmes valeurs.
- `blog/index.php` (vue article individuel) câble automatiquement `$og_image` sur la vignette de l'article (déjà au format 1200x630/16:9) et `$og_type = 'article'`.
- `euro-2028.php`, `euro-2028-les-9-stades.php`, `euro-2028-les-8-villes-hotes.php` reçoivent chacune une `$og_image` dédiée (photo Wembley / carte des stades).

**BreadcrumbList non traité** : contrairement au canonical/OG (génériques via header.php), un schema `BreadcrumbList` correct nécessite de connaître la hiérarchie de chaque page individuellement — pas automatisable depuis le header commun. Reste un chantier séparé, page par page, si jugé prioritaire.

D'autres pages du site (ligue-1.php, calendrier.php, etc.) utilisent encore l'image de fallback générique — leur donner une `$og_image` dédiée est une amélioration incrémentale possible plus tard, pas un blocage.

### 3.52 Sitemap confirmé opérationnel dans Google Search Console — 23 août 2026

Vérification dans GSC (Sitemaps envoyés) : `https://football-passion.fr/sitemap.xml` (soumis le 21 août 2026) affiche le statut **« Opération effectuée »**, dernière lecture le 23 août 2026, **42 pages découvertes**, 0 vidéo. Confirme que le sitemap est bien lu et exploité par Google — aucune action requise, simple point de suivi.

### 3.53 Correctif convertisseur gras Unicode pour posts Facebook (accents) — 23 août 2026

Les posts FB générés pour ce site (texte prêt à coller, jamais publié directement) utilisent un script PowerShell qui convertit `**texte**`/`# titre` en gras Unicode réel (police "Mathematical Bold", ex. 𝐀𝐁𝐂), car Facebook n'interprète pas le Markdown.

**Bug découvert** : la plage Unicode "Mathematical Bold" ne couvre que A-Z/a-z/0-9 ASCII — un caractère accentué (`É`, `à`, `ê`...) présent dans un segment en gras (ex. "BOUDÉ") n'était pas converti et restait affiché en police normale, cassant visuellement l'uniformité du gras au milieu du mot.

**Correction** : le script mappe désormais chaque lettre accentuée courante du français vers sa lettre de base en gras Unicode + un caractère combinant Unicode pour l'accent (ex. `É` → lettre `E` en gras U+1D404 + accent aigu combinant U+0301), ce qui restitue visuellement l'accent par-dessus la lettre en gras. Couvre à/â/ä, ç, è/é/ê/ë, î/ï, ô/ö, ù/û/ü (majuscules et minuscules).

**Autre ajustement de style** : sur demande explicite, le titre d'accroche d'un post FB ne doit **pas** être entièrement en majuscules/gras — seul le nom des clubs/équipes (ex. "PSG - RENNES") reste en gras capitales, le reste de la phrase d'accroche est en gras minuscules normal (casse de phrase). Convention à réutiliser pour les prochains posts.

### 3.54 Playlists Facebook (Meta Business Suite) — 23 août 2026

Création des premières playlists sur la page Facebook Football Passion, pour regrouper les reels par thème (recommandation faite par Meta lui-même, structure proposée : Ligue 1, Ligue 2, Champions/Europa League, Équipe de France, Route vers l'Euro 2028, Prochains matchs de la semaine).

**Astuce d'usage découverte** : dans Meta Business Suite (Contenu → Publications et reels), pour associer un reel déjà publié à une playlist existante après coup, l'option n'est pas dans le menu "..." de la ligne du reel — il faut cliquer sur le **lien hypertexte affiché sous la vignette/image** du reel dans la liste. C'est ce lien qui ouvre l'option de rattachement à une playlist.

Couvertures des playlists : logos de compétition déjà disponibles dans `images/logo/` (`logo-ligue-1.webp`, `logo-ligue-2.png`, `logo-champions-league.webp`, `logo-europa-league.webp`) — pas de logo FFF ni Euro 2028 en local à ce jour, à créer si besoin.

### 3.55 Exception éditoriale assumée : soutien à Bordeaux dans son dossier DNCG — 24 août 2026

Article publié sur la relégation administrative des Girondins de Bordeaux (`bordeaux-tribunal-administratif-relegation-2026`), suite à la décision du tribunal administratif de Paris confirmant leur exclusion de tous les championnats nationaux.

**Position éditoriale explicite, demandée par l'utilisateur** : contrairement à la ligne éditoriale générale du site (neutralité entre clubs, "que le meilleur gagne" — voir mémoire `project_cdm_strategie`), Football Passion prend position en faveur de Bordeaux sur ce dossier précis. Justification assumée dans l'article : le palmarès historique du club (6 titres de champion de France, 4 Coupes de France, 3 Coupes de la Ligue, une finale de Coupe UEFA 1996 — faits vérifiés) et l'injustice perçue d'une exclusion actée sur un point de calendrier procédural plutôt que sur le fond du dossier financier.

**Catégorie** : classé en `France` (et non `L2`), le club étant désormais exclu de tous les championnats nationaux, donc plus rattachable à une compétition suivie par le site.

**Portée de l'exception** : ceci ne change pas la ligne éditoriale générale du site (toujours neutre entre clubs pour le contenu sportif courant) — c'est une prise de position spécifique au dossier existentiel de Bordeaux, à reconduire uniquement pour les prochains articles sur ce sujet précis, pas à généraliser à d'autres clubs sans nouvelle demande explicite.

### 3.56 Recherche E-E-A-T et corrections — 26 août 2026

Recherche approfondie sur les critères Google E-E-A-T (Experience, Expertise, Authoritativeness, Trustworthiness), en particulier la mise à jour de mars 2026 qui renforce le poids du signal "Experience" (contenu avec point de vue vérifiable > compilation impersonnelle).

**Corrections techniques appliquées** :
- Byline auteur sur les articles de blog : le nom "Jérôme Henry" était affiché en texte brut, sans lien — désormais un lien vers `/a-propos.php` (page déjà bien pourvue en schema.org `Person`).
- Ajout du schema `NewsArticle` (headline, description, image, auteur, éditeur, dates) sur `blog/index.php`, absent jusque-là — lacune technique importante pour l'association contenu ↔ auteur identifiable aux yeux de Google. Sécurisé avec `JSON_HEX_TAG` pour éviter tout risque d'injection si un titre contenait `</script>`.
- Support du champ optionnel `date_maj` (voir `CLAUDE.md`) : affiché sur la page article (« mis à jour le... ») quand présent, et utilisé comme `dateModified` du schema (sinon la date de publication sert de repli). À ajouter uniquement lors d'une vraie correction a posteriori (ex. score corrigé), jamais systématiquement à la création.

**Convention éditoriale durable ajoutée dans `CLAUDE.md`** : chaque article de fond doit inclure un avis personnel assumé (formules variées : "à notre sens", "mon avis"...), dans le respect de la ligne éditoriale du site (fair play, beau jeu, jugement assumé sur les choix tactiques des entraîneurs, soutien aux clubs français en coupes d'Europe, neutralité stricte entre clubs français). Documenté en détail dans `CLAUDE.md` section "Avis éditorial assumé".

**Mentions légales et politique de confidentialité déjà mises à jour la veille** (SIRET/RCS/TVA Dixie Consulting SASU, divulgation Google AdSense) — voir sections précédentes de ce journal, non répétées ici.

### 3.57 Prototype de génération d'images titre + phrase choc (n8n/Pillow) — 30 août 2026

Démarrage de l'automatisation de la création d'images (branche "Pillow" du futur workflow n8n). Principe validé avec l'utilisateur : Claude Code recherche des faits vérifiés à partir d'un prompt court (ex. "Saint-Étienne en route vers la 4e victoire ?"), produit un **Titre** + une **Phrase choc**, ensuite superposés sur un template graphique.

Deux templates Canva fournis par l'utilisateur dans `images/charte-graphique/` : `model_l2_FB.png` (941×1672, portrait, pour Facebook/Reel) et `model_l2_vignette_site.webp` (1731×909, paysage, pour la vignette d'article).

Exemple travaillé : Saint-Étienne, 3 victoires sur 3 sous Ian Cathro (nouveau coach depuis le 8 juin 2026), prochain match à Dijon le 31 août 2026 — faits vérifiés par recherche web avant rédaction (règle anti-hallucination).

Prototype de positionnement du texte réalisé en PowerShell/System.Drawing (`preview-l2-templates.ps1`, script de session, non versionné) pour valider tailles de police et zones de texte avant d'écrire le vrai code de production. Un bug de troncature du titre (police trop grande / zone trop étroite) corrigé par réduction de la taille de police (40pt → 34pt sur le template portrait).

### 3.58 Endpoint `generate-image.php` (GD) — décision d'architecture n8n — 30 août 2026

**Constat** : l'instance n8n de l'utilisateur (`n8n.srv814711.hstgr.cloud`) est une offre managée Hostinger, pas un VPS avec accès SSH — le node "Execute Command" n'y est pas disponible (comme sur n8n Cloud), et le node "Code" en Python tourne en Pyodide (bac à sable WebAssembly, sans accès disque ni `pip install`), donc inutilisable pour du traitement d'image avec Pillow.

**Décision** : plutôt que Python+Pillow, le traitement d'image se fait en **PHP + GD**, directement sur l'hébergement Hostinger de football-passion.fr (cohérent avec le stack existant, pas de nouveau service à héberger). Création de `generate-image.php` à la racine : endpoint HTTP POST (JSON `{secret, template, titre1, titre2, phrase, output}`), protégé par une clé secrète (`GENERATE_IMAGE_SECRET` dans `config/secrets.php`), qui charge un template (`images/charte-graphique/`), dessine le texte avec retour à la ligne automatique (`imagettftext` + calcul de largeur via `imagettfbbox`), et enregistre le résultat en JPEG dans `images/`. Logique de positionnement (portrait vs paysage) reprise du prototype PowerShell de la section 3.57.

**Police retenue : Montserrat** (Bold + SemiBold, licence SIL Open Font License, gratuite) — cohérente avec l'esprit géométrique/condensé du logo FP. Fichiers `.ttf` récupérés depuis le dépôt officiel du projet Montserrat (`github.com/JulietaUla/Montserrat`, versions à poids fixes — la version distribuée par Google Fonts est désormais une police variable, non exploitable telle quelle par `imagettftext`) et ajoutés dans `fonts/` à la racine du dépôt.

**Diagnostic GD réalisé en production** (script temporaire `gd-check.php`, supprimé après usage) : PHP 8.3.30, GD 2.3.3 avec support complet FreeType, WebP (lecture/écriture), PNG, JPEG — aucune limitation côté serveur.

**Blocage restant** : `config/secrets.php` n'est jamais déployé automatiquement (fichier gitignoré, dépôt public — voir règle critique en tête de `CLAUDE.md`). La constante `GENERATE_IMAGE_SECRET` doit être ajoutée manuellement au fichier existant sur Hostinger. Upload bloqué le 30 août 2026 par un problème d'accès au gestionnaire de fichiers côté utilisateur — noté dans `todolist.md`, à reprendre dès que l'accès est rétabli.

### 3.59 Article : Ligue 1 journée 2, tous les résultats (Monaco-OM en attente) — 30 août 2026

Article de récapitulatif complet de la 2e journée de Ligue 1 2026-2027 (id 28, `ligue-1-journee-2-resultats-2026-2027`), les 8 rencontres jouées vérifiées contre `data/matchs.json` avant rédaction (Lille 2-2 PSG, Strasbourg 2-1 Lens, Auxerre 1-3 Angers, Brest 2-2 Toulouse, Lyon 1-1 Le Havre, Lorient 1-2 Troyes, Paris FC 3-0 Nice, Rennes 3-2 Le Mans), tableau HTML récapitulatif inclus, lien interne vers l'article dédié Lille-PSG (id 26) pour éviter la duplication de contenu détaillé. Monaco-OM signalé comme non encore joué, réservé pour un article séparé.

Vignette fournie par l'utilisateur (`l1 j2 sans om.webp`, 1731×909) redimensionnée à 1200×630 (largeur max de la charte) et réencodée en JPEG qualité 82 (158,6 Ko) — pas d'encodeur WebP local disponible (limitation connue, voir sections précédentes).

**Incident et correction** : la première tentative d'ajout de l'entrée dans `articles-index.json` via un script PowerShell contenant le texte accentué en dur a produit un mojibake réel (`journÃ©e` au lieu de `journée`) — repéré par la vérification systématique `grep -c "Ã"`, fichier restauré via `git checkout` avant tout commit. Corrigé en écrivant l'entrée dans un fichier JSON séparé via l'outil Write (règle déjà documentée dans `CLAUDE.md`, réappliquée ici après un oubli ponctuel).

### 3.60 Enrichissement SEO du tableau de résultats (contexte compétition/journée/saison) — 30 août 2026

Retour utilisateur sur l'article J2 (section 3.59) : le tableau de résultats manquait de repères de contexte (numéro de journée, saison, compétition) — problématique pour le référencement, un tableau isolé de scores étant ambigu pour Google sans ces informations.

**Corrections appliquées sur l'article** : ajout d'une balise `<caption>` dans le tableau (« Résultats de la Ligue 1, journée 2, saison 2026-2027 »), ajout d'une colonne `Date` par rencontre, et ajout d'une phrase d'intro juste avant le tableau répétant le contexte en texte brut (« Championnat de France de Ligue 1 (L1), saison 2026-2027, journée 2 sur 34 »).

**Convention durable ajoutée dans `CLAUDE.md`** (section anti-footprint) : tout tableau de résultats/calendrier doit désormais systématiquement inclure ces trois repères (caption + colonne date + phrase de contexte), pas seulement pour cet article.

### 3.61 Monaco 2-0 OM confirmé, article dédié et correction factuelle des prénoms — 30 août 2026

Le match Monaco-OM (dernière affiche de la journée 2, en direct au moment de la section 3.60) s'est terminé sur un score de 2-0. Mise à jour de `matchs.json` (statut `FINISHED`) et de l'article J2 (section 3.59) : tableau, titre, extrait et meta corrigés, `date_maj` ajouté (correction a posteriori d'un contenu déjà publié — voir convention `date_maj` dans `CLAUDE.md`).

**Nouvel article dédié** (id 29, `monaco-om-2-0-brunner-journee-2-2026-2027`) rédigé à partir d'un live-blog complet fourni par l'utilisateur (source : 20 Minutes, journaliste Nicolas Camus) — reformulé intégralement dans le style éditorial du site, jamais copié tel quel (règle anti-plagiat). Doublé de Paris Brunner (13e, 54e), Monaco prend seul la tête du classement (6 pts) devant Paris FC et Lille, l'OM retombe 8e (3 pts).

**Incident anti-hallucination évité** : le live-blog source ne donne que des noms de famille pour la plupart des joueurs (« Brunner », « De Lange », « Egan-Riley »...). Une première version de l'article inventait des prénoms plausibles mais non vérifiés (« Paul Brunner », coach monégasque « Adi Hütter », « Amir Abdallah », « Georges Kondogbia »...) — repéré avant publication, corrigé par recherche web ciblée (confirmation : le joueur est bien **Paris Brunner**, attaquant allemand né en 2006, ex-Dortmund ; l'entraîneur de l'AS Monaco est **Filipe Luis**, celui de l'OM **Bruno Genesio**, déjà correct). Pour tous les autres joueurs dont le prénom n'a pas été vérifié, le nom de famille seul a été conservé plutôt que d'inventer un prénom — convention à réappliquer systématiquement pour tout article basé sur un live-blog ou une transcription qui ne donne que des noms de famille.

Lien interne ajouté depuis l'article J2 (section 3.59) vers ce nouvel article, sur le modèle déjà utilisé pour Lille-PSG (section 3.59) — éviter la duplication de contenu détaillé entre l'article de synthèse et l'article de match dédié.

### 3.62 Statistiques Facebook — bilan à 28 jours (3-30 août 2026) — 31 août 2026

Premier point de suivi chiffré de la page Facebook depuis la reprise de la Ligue 1.

**Vue d'ensemble de la page (28 derniers jours, 3-30 août 2026)** :
- Vues totales : 109 557 (+2377 % vs période précédente)
- Vues de 3 secondes : 49 338 (+3525 %)
- Vues de 1 minute : 0 (normal, pas encore de format vidéo long — reels/voix off pas encore lancés)
- Followers : 368 au total (+57,1 %), dont 129 followers nets sur la période, 2 anciens followers perdus
- Croissance des vues nettement accélérée à partir du 18 août 2026, coïncidant avec la reprise de la Ligue 1 (journée 1) et la montée en cadence de publication (tirages CL/Europa, comptes rendus de match, articles dédiés)

**Meilleur post de la période : « Ligue 1 – Journée 2 : une deuxième journée riche en buts ! »** (le post-carrousel de résultats, voir article id 28 en section 3.59) :
- 51 142 vues, dont 99,8 % auprès de non-followers (54 followers actifs seulement) → forte portée organique/algorithmique, largement au-delà de l'audience actuelle de la page
- 46 632 spectateur(ice)s, 236 interactions (202 likes, 4 ❤️, 1 😆)
- Durée de visionnage moyenne : 9 secondes, avec un décrochage marqué dès la 4e seconde

**Enseignement retenu** : les posts factuels de résultats (récaps de journée, comptes rendus de match comme Lille-PSG ou Monaco-OM) semblent être le principal moteur de croissance actuel de la page, davantage que la portée naturelle liée aux abonnés existants. Point d'amélioration identifié : soigner l'accroche des 3 premières secondes des reels/vidéos pour limiter le décrochage précoce.

### 3.63 Article Ligue 2 journée 4 et première vignette produite via le template titre + phrase choc — 31 août 2026

Article de classement complet (id 30, `ligue-2-journee-4-classement-2026-2027`) : Saint-Étienne 4 victoires sur 4 (12 points, aucune défaite), Nantes qui arrache un dramatique premier point à Guingamp (mené 0-2, passé devant 3-2 grâce à un doublé de Younoussa et un but de Joujou, puis égalisé sur penalty à la 96e par Guingamp), Reims et Montpellier sur le podium à 8 points. Classement des 18 clubs vérifié ligne par ligne contre une capture d'écran fournie par l'utilisateur — concordance totale avec le calcul déjà fait à la main lors des posts Facebook précédents (voir section 3.62 pour le contexte des posts FB de cette journée).

**Première vignette produite en conditions réelles avec le template `model_l2_vignette_site.webp`** (prototype validé en section 3.57) : titre et phrase choc écrits dans un fichier JSON séparé (`vignette-l2-j4-texte.json`, via l'outil Write, jamais en dur dans le `.ps1` — règle mojibake) puis superposés via un script PowerShell/System.Drawing repris du prototype.

**Bug découvert et corrigé** : le prototype de la section 3.57 dessinait le texte directement sur l'image source à sa résolution native (1731×909) et l'enregistrait telle quelle, dépassant la largeur max de 1200px fixée par la charte (`CLAUDE.md`). Ajout d'une étape de redimensionnement final vers 1200px de large (même technique `HighQualityBicubic` que pour les vignettes photo) avant l'encodage JPEG — à reporter dans `generate-image.php` (section 3.58) une fois l'upload de `config/secrets.php` débloqué, ce script PHP ayant le même défaut potentiel.

### 3.64 Page "Paris sportifs Euro 2028" — positionnement SEO anticipé — 1er septembre 2026

Création de `euro-2028-paris-sportifs.php`, sous-page de `euro-2028.php`, dans une logique de référencement anticipé (« primeur Google ») : capter le trafic de recherche sur les paris sportifs Euro 2028 dès maintenant, deux ans avant le tournoi, plutôt que d'attendre que la concurrence SEO se soit installée sur ces requêtes.

**Contenu** : page volontairement évolutive vu l'horizon à deux ans (pas de cotes inventées, aucun opérateur nommé comme partenaire) — calendrier réaliste de l'ouverture progressive des marchés de paris (mars 2027 qualifications → printemps 2028 tirage au sort → cotes complètes juin-juillet 2028), rappel du cadre légal français (agrément ANJ obligatoire), les types de paris courants pour un tournoi à élimination directe, et 3 questions FAQ avec schema `FAQPage`.

**Mentions légales obligatoires (réglementation ANJ)** : recherche effectuée pour vérifier le texte exact requis. Bandeau de mise en garde ajouté en haut ET en bas de page — « Jouer comporte des risques : endettement, isolement, dépendance. Pour être aidé, appelez le 09 74 75 13 13 (appel non surtaxé) », mention « jeu interdit aux mineurs », rappel que seuls les opérateurs agréés ANJ sont autorisés, section dédiée « Jouer de manière responsable » avec lien vers joueurs-info-service.fr. Précision explicite que le site ne perçoit aujourd'hui aucune commission d'affiliation — à mettre à jour le jour où un partenariat serait mis en place (ajouter alors `rel=\"sponsored noopener noreferrer\"` sur les liens, comme déjà prévu pour `droits-tv-football.php`).

Page ajoutée au sitemap (`sitemap.php`) et liée depuis `euro-2028.php` (bouton « Paris sportifs Euro 2028 » dans la section liens internes). Déployée et vérifiée en direct (200 OK, contenu affiché correctement).

### 3.65 Deux nouvelles pages SEO : droits TV Euro 2028 + paris sportifs Coupe du Monde 2030 — 1er septembre 2026

Suite à la page paris sportifs Euro 2028 (section 3.64), extension de la stratégie de positionnement SEO anticipé avec deux nouvelles pages.

**`comment-regarder-euro-2028.php`** — guide de diffusion TV, sur le modèle de `droits-tv-football.php`. Faits vérifiés par recherche web ciblée (deux requêtes croisées) avant rédaction, l'utilisateur ayant transmis une analyse externe à vérifier : TF1 détient l'exclusivité de tous les matchs de l'équipe de France (qualifications, amicaux, Ligue des Nations) jusqu'en 2028 ; beIN SPORTS détient l'intégralité des 51 matchs de la phase finale ; **TF1 et M6 se partagent 25 de ces matchs en clair** (correction importante : une première hypothèse de travail excluait M6 du dispositif, infirmée par la recherche — confirmé par plusieurs sources concordantes : universfreebox.com, info.fr, megazap.fr). Tableau récapitulatif ajouté, avec précision explicite que la répartition détaillée match par match des 25 rencontres en clair n'est pas encore publiée.

**`coupe-du-monde-2030-paris-sportifs.php`** — réplique de la page Euro 2028 (section 3.64) pour la Coupe du Monde 2030 (Espagne/Portugal/Maroc + matchs du centenaire en Amérique du Sud), même logique de primeur Google sur un horizon encore plus long (plus de 3 ans), mêmes mentions ANJ obligatoires en haut et bas de page.

Les trois pages sont désormais interconnectées (liens internes croisés) et référencées dans `sitemap.php`. Déployées et vérifiées en direct (200 OK sur les deux nouvelles pages).

### 3.66 Bandeau de navigation + page qualifications Euro 2028 / liste Zidane — 1er septembre 2026

**Bandeau de navigation** ajouté en haut de `euro-2028.php` (juste sous le hero) : liens rapides vers toutes les sous-pages (villes hôtes, stades, où regarder, paris sportifs, qualifications, équipe de France) — améliore le maillage interne pour le SEO et la navigation utilisateur, en plus des liens déjà présents en bas de page.

**Nouvelle page `euro-2028-qualifications.php`** : format et calendrier des qualifications (tirage au sort le 6 décembre 2026 à Belfast, matchs du 25 mars 2027 au 28 mars 2028, 54 nations UEFA en 12 groupes, 12 vainqueurs + 8 meilleurs deuxièmes qualifiés directement, mécanisme des 2 places réservées aux pays hôtes) — faits vérifiés par recherche web (Wikipédia FR + UEFA.com). Section dédiée à la première liste de Zinédine Zidane comme sélectionneur : annonce le 18 septembre 2026 à 18h au siège de la FFF, rassemblement dès le 21 septembre, matchs de Ligue des Nations en Turquie (25/09) puis en Belgique (28/09) — dates confirmées par recherche, mais **aucun nom de joueur inventé** puisque la liste n'est pas encore annoncée à la date de rédaction (règle anti-hallucination stricte sur les compositions d'équipe) : la page indique explicitement qu'elle sera mise à jour dès l'annonce officielle.

Page ajoutée au bandeau de navigation, au sitemap, déployée et vérifiée en direct (200 OK).

### 3.67 Page Ligue des Nations 2026-2027 (compétition avant l'Euro 2028) — 1er septembre 2026

Nouvelle page `ligue-des-nations-2026-2027.php` : l'utilisateur a fourni une note de recherche externe à vérifier avant publication (dates approximatives, format). Vérification par 3 recherches web croisées, avec corrections notables par rapport à la note fournie :
- Phase de ligue : confirmée du **24 septembre au 17 novembre 2026** (la note utilisateur indiquait à tort une fin au 6 octobre — seules les 3 premières journées de la France se situent début octobre).
- Groupe de la France en Ligue A : Italie, Belgique, Turquie (Turquie-France 25/09, Belgique-France 28/09, France-Italie 2/10).
- Quarts de finale : mars 2027 (aller-retour, 8 meilleures équipes de Ligue A).
- Finale à quatre : confirmée du 9 au 13 juin 2027 (demi-finales 9-10 juin, petite finale et finale le 13 juin).
- Qualifications Euro 2028 : phase de groupes mars-novembre 2027, barrages en mars 2028 — précision apportée par rapport à la page qualifications déjà publiée (section 3.66), qui donnait la fenêtre globale (25 mars 2027 - 28 mars 2028) sans détailler la coupure groupes/barrages.

Page structurée autour d'une frise "route vers l'Euro 2028" (Ligue des Nations → Qualifications → Barrages → Euro 2028), avec le calendrier complet et le groupe France en détail. Liée depuis le bandeau de navigation Euro 2028, la page qualifications, et `equipe-france.php`. Ajoutée au sitemap, déployée et vérifiée en direct (200 OK).

### 3.68 Article Malick Fofana (OL → Sunderland) — 2 septembre 2026

Article id 31 (`malick-fofana-depart-ol-sunderland-2026`) sur le départ de Malick Fofana vers Sunderland, faits vérifiés par recherche web avant rédaction : transfert officialisé dans la nuit du 2 septembre, feuilleton avec un passage éclair par un accord avec Crystal Palace avant le retour de Sunderland, opération à 30 M€ + 5 M€ de bonus + 12,5 % à la revente (35 M€ au total, en retrait des 40 M€ espérés), 21 ans, 2 buts en 6 matchs cette saison, 84 matchs et 19 buts au total sous le maillot lyonnais. Post FB et texte voix off produits à partir des mêmes faits vérifiés (post amélioré à partir d'une première proposition de l'utilisateur, fusionnant le feuilleton Crystal Palace de ma version avec le ton et les hashtags de la sienne).

**Nouveau bug d'encodage identifié** : un script PowerShell référençant en dur le chemin `"...\fofana départ vignette.webp"` (avec l'accent tapé directement dans le `.ps1`) a provoqué une `FileNotFoundException` — le nom de fichier était corrompu en mémoire (`dǸpart` au lieu de `départ`), confirmant une fois de plus le piège documenté en `CLAUDE.md` (PowerShell lit le `.ps1` en ANSI système sans BOM). **Corrigé en évitant complètement l'accent** via un filtre `Get-ChildItem` avec un caractère générique (`"fofana d*part vignette.webp"`) plutôt qu'en écrivant le nom exact — solution plus rapide que de passer par un fichier JSON séparé quand il s'agit seulement de localiser un fichier (pas d'en écrire le contenu accentué).

### 3.69 Fiches joueurs équipe de France, statut Euro 2028 dynamique — 5 septembre 2026

Nouvelle fonctionnalité demandée par l'utilisateur : une fiche par joueur de l'équipe de France, liée dynamiquement à son statut de sélection pour les qualifications Euro 2028 puis pour le tournoi final. Décision explicite de l'utilisateur : démarrer avec un seul joueur (Kylian Mbappé) et rendre le statut réellement dynamique (mis à jour à chaque annonce officielle), plutôt qu'une mention statique.

**Architecture** : nouveau fichier `data/joueurs.json` (tableau simple, pas de découpage en fichiers séparés vu le faible volume attendu ~23-26 joueurs), avec un champ `statut_euro2028` structuré (`convoque_qualifs`, `convoque_finale`, tous deux nullable — `null` = pas encore annoncé, `true`/`false` une fois la liste connue — plus `date_maj`). Fonctions `load_joueurs()` / `load_joueur()` ajoutées à `blog/helpers.php`, sur le modèle exact de `load_articles_index()` / `load_article()`. Nouveau template `joueur.php?slug=...` avec des badges visuels distincts pour chaque état (✅ convoqué / ➖ non retenu / ⏳ en attente d'annonce). Section "Les joueurs des Bleus" ajoutée sur `equipe-france.php`, listant les fiches disponibles. Page ajoutée au sitemap (boucle sur `data/joueurs.json`, même logique que les articles).

**Point de vigilance sourcing** : l'utilisateur a fourni un très gros pavé de résultats Google bruts sur Mbappé (extraits d'articles de presse, réactions Facebook/X, rumeurs) pour amorcer la fiche. Ce contenu n'a pas été repris tel quel — ni le texte du panneau de connaissances Google (paraphrase de Wikipédia), ni les posts réseaux sociaux, ni les rumeurs (vie privée, projet d'enlèvement, etc.), pour rester dans la ligne éditoriale du site (faits sportifs vérifiés uniquement, jamais de vie privée) et éviter toute reproduction de contenu protégé. Seuls des faits factuels courts et recoupés ont été retenus (date/lieu de naissance, taille, club, numéro), reformulés dans nos propres mots. Le nombre exact de sélections/buts en Bleu n'a pas été indiqué : les sources trouvées se contredisaient (58, 64 et 66 buts selon les articles) et la fiche FFF officielle a renvoyé une erreur 403 — seule la mention qualitative « meilleur buteur de l'histoire de l'équipe de France » a été retenue, confirmée de façon cohérente par toutes les sources.

### 3.70 Premier bilan Google Search Console + optimisation CTR — 6 septembre 2026

Premier point chiffré GSC (3 derniers mois) partagé par l'utilisateur via captures d'écran (pas d'accès MCP direct à ce jour, voir todolist) : 49 clics, 1 830 impressions, CTR moyen 2,7 %, position moyenne 12,5 — nette accélération à partir du 28 août, cohérente avec la montée en cadence de publication déjà constatée côté Facebook (section 3.62).

**Requête à fort potentiel identifiée** : « partage abonnement ligue 1 plus » — 69 impressions mais seulement 1 clic, position 8,0. L'article concerné (id 23, `partager-abonnement-ligue-1-plus.json`) avait un meta title/desc correct mais peu accrocheur. Réécrits pour un CTR meilleur à position égale : title passé de « Peut-on partager son abonnement Ligue 1+ ? » à « Partager son abonnement Ligue 1+ : oui, voici comment » (réponse immédiate dans le titre, meilleur alignement avec l'intention de recherche), meta description resserrée autour du chiffre concret (99,50 € par personne).

**Signal positif relevé** : la requête « zidane euro 2028 » est déjà en position 2,0 malgré un volume encore faible — validation précoce de la stratégie de contenu anticipé sur l'Euro 2028 (sections 3.64-3.66).

**Indexation** : 70 pages indexées contre 102 non indexées, réparties en 6 motifs. Analyse à froid des 2 motifs bénins (« page avec redirection », 58 pages — redirections http/www attendues ; « autre page avec balise canonique correcte », 24 pages — déduplication qui fonctionne comme prévu depuis le correctif du 23 août, section 3.51) et repérage de 3 motifs à surveiller de plus près : « page en double sans URL canonique sélectionnée » (6), « introuvable 404 » (5), « explorée actuellement non indexée » (1). Détail des URLs concernées demandé à l'utilisateur (accès GSC direct nécessaire, non disponible depuis cette session) — analyse à poursuivre dès réception.

---

### 3.71 Sous-page Ligue des Nations groupe A1, page L3 et convention date de mise à jour — 18 septembre 2026

- **`ligue-des-nations-groupe-a1.php`** (sous-page de `euro.php`) : calendrier des 6 matchs des Bleus (tableau + diffusion TF1/TF1+), classement calculé à partir du tableau `$matchs` (renseigner `score_dom`/`score_ext` après chaque match), FAQ + JSON-LD, lien vers l'article de la première liste de Zidane. Variable `$date_maj_page` à mettre à jour à chaque modification (voir `CLAUDE.md`). Liée depuis `euro.php` (section « En attendant l'Euro 2028 »), `ligue-des-nations-2026-2027.php` et le sitemap.
- `droits-tv-football.php` : ajout de la section Équipe de France (TF1/TF1+) et de la question FAQ associée ; `$date_maj_page` mise à jour.
- Nouvelle page `ligue-3.php` (Ligue 3 Betclic), catégorie `L3`, matchs saisis manuellement comme la L2.

### 3.72 Pages de classement pour les 14 groupes de la Ligue des Nations — 27 septembre 2026

- `templates/ligue-des-nations-groupe-template.php` : template partagé pour les groupes B à N (pas de Bleus), qui n'ont qu'un classement (pas de calendrier match par match, faute de données individuelles fournies). Chaque fichier `ligue-des-nations-groupe-{b..n}.php` ne contient que ses données (`$groupeLettre`, `$groupeEquipesLabel`, `$classement`, `$date_maj_page`) et inclut le template.
- Le groupe A1 des Bleus garde sa page dédiée existante (`ligue-des-nations-groupe-a1.php`, calendrier + diffusion TF1).
- `ligue-des-nations-2026-2027.php` : ajout d'une grille de 14 boutons vers chaque groupe. `sitemap.php` : les 13 nouvelles pages ajoutées.

**⚠️ À faire quand l'édition 2026-2027 de la Ligue des Nations sera terminée** (après la finale à quatre, prévue du 9 au 13 juin 2027) : archiver ces 14 pages de groupe (A1 + B à N), sur le modèle de l'archivage déjà en place pour les matchs (`data/archives/`, voir section sur `archive-old-matches.ps1` dans `CLAUDE.md`). Ne pas les laisser dans le menu ou le classement affichés comme si l'édition était en cours une fois la compétition close — prévoir soit une bascule vers une page d'archive dédiée, soit un renommage vers une page « Ligue des Nations 2026-2027 (terminée) », avant de démarrer les pages de l'édition suivante.

- **26 novembre 2026, article Ligue des champions J5 (id 116)** : `ligue-des-champions-journee-5-psg-roma-lille-bayern-lens-leipzig-2026-2027`, catégorie CL ; scores et classement calculés depuis `data/matchs.json` (18 matchs des 24 et 25/11, n8n à jour) : Real 15 pts, PSG 13 (invaincu), Lille 29e (4 pts), Lens 34e (3 pts) ; buteur Udol (Lens) repris du texte fourni ; prochains matchs J6 (8-9/12) tirés de matchs.json. Vignette `ldc blog.png` convertie en WebP 1200x675. Pas de reel Facebook fourni.

- **28 novembre 2026, Europa League journée 5** : 18 scores du 26/11 saisis dans `data/matchs.json` (le calendrier J5-J8 existait déjà ; ids 9000221 à 9000238 passés en FINISHED), dont OM 1-0 Levski Sofia, NEC Nimègue 3-1 Rennes, Lyon 0-0 Lillestrøm. Programme de la J6 (10/12) vérifié identique au texte fourni, rien à modifier. Pas d'article rédigé (non demandé).

- **28 novembre 2026, Ligue Conférence journée 4** : 18 scores du 26/11 saisis dans `data/matchs.json` (ids 9000401 à 9000418 passés en FINISHED), dont Hearts 2-3 Monaco et Brighton 4-0 Craiova. Programme de la J5 (10/12) vérifié identique au texte fourni, rien à modifier. Pas d'article rédigé (non demandé).

- **28 novembre 2026, articles Ligue Europa J5 (id 117) et Ligue Conférence J4 (id 118)** : `ligue-europa-journee-5-om-levski-rennes-nec-lyon-2026-2027` (catégorie Europa ; OM 24e avec 6 pts, Rennes 22e, Lyon 14e, Bournemouth leader parfait 15 pts) et `ligue-conference-journee-4-hearts-monaco-brighton-ajax-2026-2027` (catégorie Conference ; Monaco leader 12/12, Brighton 10 pts, Ajax meilleure attaque 13 buts, six équipes à 9 pts). Scores et classements calculés depuis `data/matchs.json` (points, différence de buts, buts marqués ; unicité des clubs français vérifiée par script). Vignettes générées par script (`vign-spec.ps1` + `vign-spec.json`), pas de reel Facebook fourni.

- **29 novembre 2026, Ligue 2** : texte J13/J14 recollé par l'utilisateur comparé à `data/matchs.json` : scores J13 et programme J14 identiques, sauf l'heure de Rodez - Reims (lundi 7 décembre) corrigée de 19h45 à 20h45.

- **29 novembre 2026, CAN 2027 (classements des 12 groupes après la J4)** : tableau recollé par l'utilisateur comparé à `$classements` de `can-2027.php` : points et ordre identiques dans les 10 groupes ; deux ordres corrigés pour les égalités de points, selon les confrontations directes (Flashscore) : groupe K, Liberia devant Cap-Vert (4-2 puis 2-0 pour Liberia au retour ; aller-retour à égalité de points et de buts, avantage buts à l'extérieur) ; groupe L, Tanzanie devant Madagascar (nul 1-1, but à l'extérieur). Commentaire de départage et `$date_maj_page` mis à jour.

- **29 novembre 2026, article CAN 2027 : classements après la J4 (id 119)** : `eliminatoires-can-2027-classements-journee-4`, catégorie CAN, tableau des 12 groupes (points et différence de buts) d'après le tableau détaillé fourni par l'utilisateur (cohérence vérifiée par script : V+N+D, points, buts marqués = buts encaissés par groupe, ordre des points). Chiffres marquants : Maroc et Mali 12 pts, Égypte 10-0, Afrique du Sud meilleure attaque (11), Soudan 12 buts encaissés. Ordre K et L selon confrontations directes. Vignette générée par script (`vign-spec.ps1`). Complète les articles 48 (J1) et 107 (qualifiés).

- **30 novembre 2026, article Ligue 1 journée 12 (id 120)** : `ligue-1-journee-12-lens-angers-sima-psg-lorient-monaco-ol-2026-2027`, catégorie L1 ; 9 scores (27-29/11) et classement depuis `data/matchs.json` (PSG 29 pts, Paris FC 23, OM 3e à 21 pts, Le Havre dernier 2 pts) ; quintuplé de Sima, triplé de Wahi, buteurs OM (Gouiri, Paixão) et scénario Toulouse-Rennes repris du texte fourni (non vérifiés, « historique » non repris) ; reel Facebook 1865461331145525 intégré ; vignette remplacée le jour même par « Bilan explosif de la 12e journée de Ligue 1.png » (Téléchargements) convertie en WebP 1200x675 (`bilan-explosif-12e-journee-ligue-1-sima-quintuple-2026-2027.webp`, alt renseigné), l'ancienne `l1.png` (fond flouté) supprimée.

- **30 novembre 2026, deux nouveaux portraits Ligue 3 (ids 121 et 122)** : `orleans-ligue-3-portrait-club-guepe-jeanne-d-arc-2026-2027` (US Orléans : 14e, 14 pts) et `la-roche-vf-ligue-3-portrait-club-vendee-ville-napoleonienne-2026-2027` (La Roche VF : leader, 30 pts), choisis car ils s'affrontent à J14 avec Aubagne (Orléans) et Rouen (La Roche VF). Sources Wikipédia FR (club, ville, stade) reformulées ; bilans, tableaux de résultats et classement calculés depuis `data/matchs.json`. Vignettes au modèle fixe (« CLUB | LIGUE 3 », 4 cartes sans score ni classement), sans logo (aucun logo libre trouvé sur Wikimedia Commons). Piège PowerShell noté : `$e` et `$E` désignent la même variable (insensible à la casse), ce qui avait mis « OrlÉans » en majuscule accentuée dans la vignette. `todolist.md` mis à jour (8 clubs restants).

- **1er décembre 2026, article Rennes dans la tourmente (id 123)** : `rennes-dans-la-tourmente-haise-limoge-toulouse-3-2-ligue-1-2026-2027`, catégorie L1 ; texte fourni (post Facebook rédigé par l'utilisateur) vérifié : limogeage de Franck Haise confirmé (annoncé le 27/11 après NEC 3-1 ; adjoints Nalis et Ramaré écartés ; intérim Tambouret ; piste Sage non officielle ; sources Médiasportif, Homme du Match, Foot01) ; « une seule victoire sur les huit derniers matchs » et « 11e place » vérifiés avec `data/matchs.json` (dernière victoire : 3-0 contre Strasbourg le 25/10, puis 4 défaites et 2 nuls, 7 buts pour 14 contre) ; doublé de Lepaul et scénario 3-0 non vérifiés (introuvables dans les recherches), formulés « d'après notre récit » ; mention du possible départ du président non reprise. Vignette `rennes.png` convertie en WebP 1200x675, alt renseigné.

- **2 décembre 2026, article Mbappé ou Lamine Yamal (id 124)** : `mbappe-ou-lamine-yamal-qui-preferez-vous-stats-liga-2026-2027`, catégorie Actu, reel Facebook 2357489278406022 intégré, vignette `mbappe yamal blog.png` en WebP 1200x675. Vérifications : Clasico 25/10 2-1 doublé de Mbappé (Sky Sports), Liga Mbappé 14 buts / Yamal 11 buts et 11 passes (LaLiga). Écarts avec le texte fourni : Real 4-0 Real Sociedad le 2/12 (La Nouvelle Tribune), le Real revient à 3 points avant Barça-Atlético, « 3e avec 33 points » non repris ; total toutes compétitions de Mbappé = 20 selon Foot Mercato (22 non confirmé, mais présent sur la vignette) ; « plus de 40 % des buts » et « Yamal 90 minutes » non repris.

- **4 décembre 2026, article droits TV Ligue 1 (id 125)** : `droits-tv-ligue-1-negociation-2027-2032-bein-disney-calendrier-faq`, catégorie L1 ; texte fourni reformulé, calendrier, tableau des candidats, FAQ visible + JSON-LD FAQPage. Recoupé avec Selectra (beIN et Disney+ seuls candidats, CA à 19h, environ 350 M€/an espérés, Canal+ absent) ; publié avant le vote (résultat inconnu). Écartés ou corrigés : droits de la Liga attribués à Disney+ (non vérifiable), « Ligue 1+ pour pallier l'absence de diffuseur 2024-2025 » (lancée à l'été 2025), phrase tronquée sur l'application. Attention : `droits-tv-ligue-1.php` et l'article 83 indiquent encore un dépôt jusqu'au 7 décembre. Vignette générée par script (l1.png de Téléchargements = programme J13, non utilisée).

- **4 décembre 2026, optimisations SEO d'après Google Search Console (requêtes fournies)** : (1) article Doué (114) : opération annoncée le 30/11 à Doha (Urban Hit, Sortiraparis), titre/meta « combien de temps », FAQ + JSON-LD, nouvelle vignette `desire-doue-opere-doha-ligament-croise-psg.jpg` (ancienne supprimée) ; (2) partage Ligue 1+ (23) : encadré réponse rapide, titre/meta « partager à 2, connexion simultanée », section TV LG (La Revue du Digital, août 2025) ; (3) guide Ligue 1+ (10) : section TV LG/Samsung et lien vers le partage ; (4) Angleterre-Espagne (105) : H2 et titre « classement », quarts de finale UEFA ; (5) hub `ligue-des-nations.php` : section Finale 2027 (quarts 25-30/03, Final 4 9-13/06, pays hôte non confirmé), FAQ + JSON-LD, titre/meta, date de maj. À suivre : position de ces requêtes dans 2 à 4 semaines.

- **4 décembre 2026, actualisation droits TV Ligue 1** : `droits-tv-football.php`, `droits-tv-ligue-1.php` (FAQ visible et JSON-LD) et article 83 : dépôt des offres clos le 3/12 (et non le 7), offres de beIN Sports et Disney+, décision attendue le 4/12 ; quarts de finale LDN France-Espagne (25 et 28/03) ; lien CAN sans mention « journées 3 et 4 » ; nouvelle vignette article 83 (`...-cloture-3-decembre.jpg`, ancienne supprimée) ; `$date_maj_page` à jour. À faire après la décision LFP : indiquer le résultat sur ces pages et l'article 125. Badge « Offre limitée » Pass Ligue 1 14,99 € à vérifier sur plus.ligue1.com.

- **6 décembre 2026, droits TV Ligue 1 : décision reportée** : article 125 réécrit (titre, calendrier, candidats avec montants rapportés Disney+ environ 280 M€ et beIN 220-250 M€, FAQ et JSON-LD, nouvelle vignette `droits-tv-ligue-1-decision-reportee-beinsports-disney-2027-2032.jpg`, ancienne supprimée) ; pages `droits-tv-football.php`, `droits-tv-ligue-1.php` et article 83 mis à jour. Sources : franceinfo, Eurosport, Ouest-France (titres confirmant le report et des offres sous 300 M€, prix plancher d'environ 350 M€), RMC Sport (échéance de lundi 7 décembre, via recherche). Non repris du texte fourni : « plus de douze heures de discussions », montants présentés comme certains. Prochaine étape : décision de la LFP après le 7 décembre.

- **6 décembre 2026, offre Black Friday Ligue 1+** (capture fournie par l'utilisateur, plus.ligue1.com) : Pass Ligue 1 à 9,99 €/mois pendant 2 mois, puis 19,99 €/mois pour deux connexions, engagement 12 mois, valable en France jusqu'au 13 décembre 2026. Remplace l'ancien badge « Offre limitée 14,99 € pendant 3 mois » sur `droits-tv-football.php` et `droits-tv-ligue-1.php` (cartes, FAQ visibles et JSON-LD), dans le guide Ligue 1+ (article 10, texte et tableau) et l'article de partage (23) ; `$date_maj_page` et `date_maj` à jour. À retirer ou modifier après le 13 décembre 2026.

- **6 décembre 2026, Ligue 3 journée 14** : 9 scores (3 et 5/12) saisis dans `data/matchs.json` et journée 15 ajoutée (ids 9000710 à 9000718 : Orléans - Caen jeudi 10/12 à 20h45, 8 matchs samedi 12/12 à 14h45) ; classement : La Roche VF 33 pts, Amiens, Rouen et Versailles 26 pts. Les 10 portraits de clubs mis à jour (bilan, rang, tableau des résultats, prochain match, avis, meta/extraits pour Rouen, Versailles, Cannes et La Roche VF ; `date_maj` article et index) ; vérification par script : rang, points, victoires, buts, nombre de lignes du tableau et prochain match OK. Article récapitulatif J14 non rédigé (non demandé).

- **6 décembre 2026, Ligue 2 journée 14** : 8 scores (4 et 5/12) saisis dans `data/matchs.json` (Rodez - Reims reste au lundi 7/12 à 20h45) ; Montpellier - Nantes (1-1) déplacé au vendredi 4/12 à 20h00 (il était saisi le 5/12 à 14h00) ; journée 15 ajoutée (ids suivants : 5 matchs le 11/12 à 20h, Red Star - Grenoble et Pau - Saint-Étienne le 12/12 à 14h, Metz - Reims le 12/12 à 20h, Sochaux - Montpellier le lundi 14/12 à 20h45). Classement : ASSE 32 pts (0-0 contre Nancy), Nancy 29, Montpellier 25. Pas d'article rédigé (non demandé).

- **6 décembre 2026, article Ligue 2 journée 14 (id 126)** : `ligue-2-journee-14-asse-nancy-0-0-classement-2026-2027`, catégorie L2, focus ASSE - Nancy (0-0) et classement (ASSE 32 pts, +15, Nancy 29, Montpellier 25, Metz 23 ; Reims et Rodez à 13 matchs, Rodez - Reims lundi 7/12) ; scores et séries calculés depuis `data/matchs.json` (ASSE 10V 2N 2D, invaincue à domicile ; Nancy série de 7 victoires stoppée, 8 matchs sans défaite). « Mené 2-0 » de Dunkerque tiré du titre de la vidéo beIN Sports. Aucun buteur ni minute (non fournis). Vignette générée par script. À mettre à jour avec le score de Rodez - Reims si souhaité.

- **7 décembre 2026, article Ligue 1 journée 13 (id 127)** : `ligue-1-journee-13-psg-leader-om-nice-rennes-brest-2026-2027`, catégorie L1 ; 9 scores (4-6/12) et classement depuis `data/matchs.json` (PSG 32 pts, OM et Paris FC 24, Lyon et Monaco 23, Le Havre 1re victoire) ; vignette `l1 j13.png` (1,86 Mo) optimisée en WebP 1200x675 de 118 Ko, alt renseigné. Pas de buteurs ni de reel Facebook fournis.

*Dernière mise à jour : 1er janvier 2027*

### 3.73 Bug n8n : régression intermittente des statuts de matchs — 15 octobre 2026

- **Constat** : les 18 matchs de la journée 2 de la Ligue des champions (13-14 octobre) apparaissaient `SCHEDULED` sans score le 15 octobre, alors que n8n tourne bien (commits toutes les 5-10 min). Historique git : sur 30 commits, 23 sains (`FINISHED` 18/18) et 7 isolés qui remettent tout à `SCHEDULED`. Même cause probable que les matchs « bloqués en LIVE/SCHEDULED » corrigés à la main sur la L1 depuis septembre.
- **Cause** : le nœud *Comparer hasUpdate* remplace les données par celles de l'API sans jamais empêcher un retour en arrière de statut. Une réponse API « ancienne » est donc écrite telle quelle.
- **Correctif** (à coller dans n8n, code complet dans `guide-n8n-workflow.md` section « Correctif anti-régression ») : garde-fou `SCHEDULED < LIVE < FINISHED` à créneau (date + heure) identique.
- **Statut** : code fourni ; à appliquer dans l'instance n8n (accès hors de la session Claude). Pas de saisie manuelle utile en attendant : le cycle sain suivant restaure les résultats tout seul.
- **Rappel** : ne jamais committer l'export JSON du workflow (`Football Passion — Récupération matchs.json`) dans ce dépôt public : il contient les identifiants des credentials n8n.

### 3.74 Section « Les autres équipes de France » + articles du 18 au 26 octobre 2026

- **Page `equipe-france.php`** : nouvelle section « Les autres équipes de France » (Bleues qualifiées pour la Coupe du monde féminine 2027 au Brésil ; foot-fauteuil champion du monde 2026), avec liens vers les articles. Retour utilisateur : l'équipe de France ne se limite pas aux hommes.
- **Articles ajoutés (ids 66 à 74)** : L1 J7, OL-Nice 2-1, PSG-Barça (avant-match et 4-2), Mbappé à gauche (Zidane), C1 J3 Lille/Lens/Real, Europa J3, Euro 2028 (route des Bleus, avec section Bleues) et foot-fauteuil champion du monde. Vignettes générées en 1200×675 sous nouveau nom de fichier (cache navigateur 7 jours).
- **Piège Windows** : le gestionnaire d'identifiants (`git:https://github.com`) avait gardé un autre compte GitHub → push refusé en 403 ; solution : supprimer l'entrée et se reconnecter avec le compte du dépôt.
- **Piège Hostinger** : le déploiement a parfois pris plus de 10 minutes alors que GitHub Actions était déjà en succès ; un « Déployer » manuel dans hPanel → Avancé → Git débloque.
- **Règle** : un fait non sourcé (minute d'expulsion, buteurs adverses, club de la ville) n'est pas écrit ; tout lien externe en nofollow.


### 3.75 Mise à jour de la page `euro-2028.php` + article « Qualifications Euro 2028 » — 31 octobre 2026

- **Page `euro-2028.php`** : ajout de `$date_maj_page` (« Mis à jour le ») ; bloc qualifications complété (barrages de mars 2028 à 2, 3 ou 4 billets, places hôtes limitées à 2, accès aux barrages via la Ligue des nations, tirage du 6 décembre 2026 à Belfast) ; calendrier corrigé (qualifications mars-novembre 2027, barrages mars 2028, 54 nations au lieu de 53) ; bilan de Zidane en Ligue des nations (3V 1N, 10 points, groupe A1) ; nouvelle question FAQ (HTML + JSON-LD).
- **Article id 78** `qualifications-euro-2028-mode-emploi-barrages-pays-hotes` (catégorie Euro) ; liens vers `euro-2028.php`, `euro-2028-qualifications.php` et l'article de la route des Bleus.
- **Rappel** : le format des barrages et les places hôtes viennent de sources secondaires ; à confirmer sur uefa.com après le tirage du 6 décembre.

### 3.76 Indexation GSC : liens internes, redirections, robots.txt — 1er novembre 2026

- **Relevé** : 195 pages non indexées (94 redirection, 62 canonique, 25 détectée non indexée, 9 « 404 », 4 explorée non indexée, 1 bloquée 4xx), consigné dans `gsc-indexation.md` (catégorie GSC Indexation) avec checklist de suivi tous les 15 jours (cf. `todolist.md`).
- **Corrections** : liens internes `/blog` → `/blog/` (23 fichiers PHP), sitemap `/blog/`, 301 direct des anciennes URLs `?slug=`, 301 de préfixe pour les URLs d'articles tronquées (`blog/index.php`), `robots.txt` (Disallow `newsletter-subscribe.php` et `contact-send.php`), maillage entre les 14 groupes LDN, liens vers `comment-regarder-euro-2028.php` et `euro-2028-les-9-stades.php` depuis les articles Euro.
- **Incident** : le brouillon non publié `qui-sera-meilleur-congolais-ligue-1-2026-2027.json` a été poussé par erreur (`git add -A` sur `data/articles`) puis retiré aussitôt du dépôt. Règle : ne jamais utiliser `git add -A` sur ce dossier, toujours nommer les fichiers.

### 3.77 Portraits Ligue 3 : vignettes avec logos, tableaux en ordre décroissant — 1er novembre 2026

- **Série portraits Ligue 3** (Aubagne, Bastia, Caen) : vignettes standard (sans score ni classement), avec le logo du club (dossier `images/logo/`, logo Bastia converti de l'AVIF et fond noir détouré) et nouveau nom de fichier à chaque changement (cache navigateur 7 jours). Sources officielles liées en nofollow (sites, chaînes YouTube).
- **Règle de présentation** : tableaux de résultats d'un club (J1 à Jn) en **ordre décroissant, dernier match en premier** ; caption « …, du plus récent au plus ancien » ; nouvelle ligne insérée en haut à chaque mise à jour. Règle consignée dans `CLAUDE.md`.
- **Piège regex** : une ligne `<tr>` sans attribut (dernière ligne du tableau) échappait au motif `<tr ` — utiliser `<tr[ >]` et `<tr[^>]*>`.

- **Modèle de vignette Ligue 3** : titre « CLUB | LIGUE 3 » (et non « EN LIGUE 3 », ambigu), sous-titre « Portrait du club · Saison 2026-2027 », logo du club, quatre cartes d'identité, sans score. Appliqué à Aubagne, Bastia et Caen le 1er novembre 2026 (fichiers `*-ligue-3-portrait-modele-logo.jpg`). Règle consignée dans `CLAUDE.md`.

### 3.78 Appel d'offres LFP 2027-2032 : article et mise à jour des pages droits TV — 2 novembre 2026

- **Info** : la LFP lance un appel d'offres en lot unique pour la Ligue 1 (saisons 2027-2028 à 2031-2032), dépôt des offres du 3 novembre au 7 décembre 2026 ; deux options (diffusion directe ou distribution exclusive de Ligue 1+) ; loi du 3 août 2026. Recoupé avec Eurosport et Télésatellite ; le montant d'autofinancement (~60 M€/an) et l'intérêt de Canal+ restent des informations non confirmées officiellement (formulées avec prudence).
- **Article id 83** `droits-tv-ligue-1-appel-offres-lfp-2027-2032-lot-unique` (catégorie L1, étiquettes Droits TV / Ligue 1), vignette standard.
- **Pages** : `droits-tv-ligue-1.php` (nouvelle section « Et après 2027 ? », FAQ HTML + JSON-LD, `$date_maj_page`) et `droits-tv-football.php` (encart + `$date_maj_page`), tous deux au 2 novembre 2026.
- **À suivre** : après le 7 décembre 2026, mettre à jour avec les candidats et le résultat de l'appel d'offres (voir `todolist.md`).

- **Complément (2 novembre 2026)** : question FAQ « Qui diffusera la Ligue 1 après 2027 ? » ajoutée aussi dans la FAQ de `droits-tv-football.php` (HTML + JSON-LD), en plus de `droits-tv-ligue-1.php`.

### 3.79 Audit des liens externes : nofollow — 2 novembre 2026

- **Audit** : 83 articles et toutes les pages PHP contrôlés. Seuls 4 liens externes n'avaient pas `nofollow` : 3 vers dixie.consulting (footer, à-propos, mentions légales) et 1 vers hostinger.fr (mentions légales).
- **Décision** : hostinger.fr passé en `nofollow noopener noreferrer` ; les liens vers **dixie.consulting** (site de l'éditeur) restent en lien suivi, **exception documentée dans `CLAUDE.md`** (section « Liens externes »).

### 3.80 Suivi Facebook : 615 followers et étoiles validées — 2 novembre 2026

- **Relevé** : 615 followers au 2 novembre 2026 (368 au 30 août, 227 au 19 août) ; **activation des étoiles Facebook validée par Facebook** (information de l'utilisateur).
- **Fichier de suivi** : `facebook-suivi.md` (progression, monétisation, enseignements, historique des relevés) ; tâche récurrente ajoutée à `todolist.md` (relevé tous les 15 jours, avec le suivi GSC).

- **Complément (2 novembre 2026)** : statistiques Facebook des 90 derniers jours (4 août - 1er nov.) : 295 074 vues (+651 %), 133 398 vues de 3 s (+878 %), 739 vues de 1 min (+872 %). Relevé mensuel instauré (début de mois), consigné dans `facebook-suivi.md` et `todolist.md`.

### 3.81 Ligue 3 : résultats J12, mise à jour des portraits, portraits Amiens et Rouen — 8 novembre 2026

- **Données** : `data/matchs.json` mis à jour (9 résultats de la J12 du 7 novembre, 9 matchs de la J13 : Amiens - Caen le 19 novembre à 20h45, les autres le 21 novembre à 14h45, ids 9000674 à 9000682). Classement recalculé (points, différence, buts marqués) : La Roche VF 27, Rouen 26, Caen 22 (+7), Versailles 22 (+5), Amiens 20 (meilleure défense, 5 buts encaissés), Bastia 13e (15), Aubagne 17e (7), Bourg-Péronnas 18e (6).
- **Mise à jour des portraits** : Aubagne (65), Bastia (79), Caen (81), Versailles (82) : nouvelle ligne en haut du tableau, rang, bilan, prochain match, `date_maj` au 8 novembre. Vignettes inchangées (modèle sans score).
- **Nouveaux portraits** : Amiens (id 88, `amiens-ligue-3-portrait-club-histoire-cathedrale-2026-2027`) et Rouen (id 89, `rouen-ligue-3-portrait-diables-rouges-jeanne-d-arc-2026-2027`), faits en avance sur le planning. Sources : Wikipédia (clubs et villes), uniquement les faits écrits dans les pages (rien d'inventé). Vignettes au modèle « CLUB | LIGUE 3 » **sans logo** (aucun fichier fourni) : à régénérer avec le logo quand il sera disponible.
- **Outil** : script de vignette L3 paramétrable (club, 4 cartes, logo optionnel).
- **Piège PowerShell** : `R` est un alias d'`Invoke-History` (ne pas nommer une fonction `R`) ; dans `@( ... )`, une concaténation `"a"+[char]0xFB+"t"` sans parenthèses casse le tableau (mois décalés).

### 3.82 Règle : logos et images depuis Wikimedia Commons — 8 novembre 2026

- **Décision de l'utilisateur** : Claude peut chercher les logos et images sur Wikimedia Commons, en **indiquant le nom de l'auteur et la licence**. Règle ajoutée dans `CLAUDE.md` (méthode API, vérifications, crédit).
- **Test sur Amiens et Rouen (L3)** : aucun logo utilisable. « Logo AC Amiens - 2019.svg » est celui de l'Athlétic Club Amiens (autre club, domaine public, auteur inconnu) ; « Logo FC Rouen 2000.svg » est l'ancien logo 2000-2009 du FC Rouen (domaine public, auteur : Football club de Rouen 1899). Non utilisés. Logos actuels à demander à l'utilisateur.

- **Complément (8 novembre 2026)** : recherche Commons avec une requête simple du type « logo football <ville> » (meilleure que « <club> logo »). **Rouen** : logo trouvé, `Logo Football Club de Rouen.png`, auteur **Yann76**, licence **CC BY-SA 4.0**, enregistré en `images/logo/logo-fc-rouen-1899.png`, vignette régénérée (`rouen-ligue-3-portrait-modele-logo.jpg`) et ligne « Crédit image » ajoutée à l'article 89. **Amiens SC** : aucun logo du bon club sur Commons (seulement celui de l'AC Amiens, autre club) ; seule une photo de fanion existe (`Fanion Amiens SC.jpg`, Geo28000, CC BY-SA 4.0) ; en attente du logo fourni par l'utilisateur.

- **Amiens (8 novembre 2026, suite)** : logo fourni par l'utilisateur (`logo-amiens-sc-white.webp`, fond noir opaque, sans transparence) : le fond noir relié au bord a été rendu transparent (remplissage par diffusion depuis les bords) -> `images/logo/logo-amiens-sc-transparent.png` ; vignette `amiens-ligue-3-portrait-modele-logo.jpg`. Ajout du lien **nofollow** vers le site officiel (amiensfootball.com) et d'une section « Le stade Crédit Agricole la Licorne » d'après la page officielle `/fans#stade` (renommé le 19 juillet 2018, **12 097 places** selon le club, inauguré le 24 juillet 1999, quartier de Renancourt). La capacité de 13 000 de Wikipédia est remplacée par le chiffre officiel. Piège : un `.webp` peut avoir un fond noir opaque, vérifier l'alpha avant de placer un logo.

### 3.83 Affichage de la date de mise à jour et mode d'emploi Commons — 8 novembre 2026

- **Constat** : les articles mis à jour (ex. Aubagne, publié le 18 octobre) affichaient toujours leur date de création dans les listes, car l'index ne contenait pas `date_maj`. La date de création (`date`) n'a jamais été modifiée lors des mises à jour : seul `date_maj` était renseigné dans l'article.
- **Demande de l'utilisateur** : afficher la date de mise à jour, pas la date de création (sauf à la création de l'article).
- **Correction** : `date_maj` recopié dans `data/articles-index.json` pour les 42 articles concernés ; cartes de listes (blog + pages de compétition/hub : 16 fichiers) : « Maj JJ/MM/AAAA » quand `date_maj` existe ; page article (`blog/index.php`) : « Mis à jour le … » à la place de la date de création. `date` reste utilisée pour le tri et `datePublished`.
- **Règles** dans `CLAUDE.md` : règle d'affichage des dates, `date_maj` à mettre dans l'article **et** l'index, et procédure pas à pas pour récupérer logos et images sur Wikimedia Commons (recherche, métadonnées, contrôle, téléchargement, transparence, crédit auteur et licence).

### 3.84 Article France - Turquie (heure, chaîne, composition) — 8 novembre 2026

- **Origine** : relevé GSC du 8 novembre (requêtes « chaîne/quelle chaîne france turquie », « composition france turquie » en positions 1 à 23, 0 clic) ; point 4 du plan SEO.
- **Article id 90** `france-turquie-heure-chaine-composition-ligue-des-nations-15-novembre-2026` (catégorie France, étiquettes `["Équipe de France", "Ligue des nations"]`) : heure (dimanche 15 novembre, 20h45, Bordeaux), chaîne (TF1 et TF1+, en clair, d'après `droits-tv-football.php`), tableau d'infos pratiques avec `<caption>`, enjeux du groupe A1 (France 10 points, Italie 7, Belgique 6, Turquie 0, calculés depuis `ligue-des-nations-groupe-a1.php` ; France 1-0 à Kocaeli, but de Mbappé 54e), avis éditorial, liens internes. **Composition volontairement non inventée** : section à compléter le jour du match (règle anti-hallucination). Nom du stade non indiqué (non présent dans les données du site).
- Vignette au modèle standard (4 cartes), nouveau fichier. À mettre à jour après le 12 novembre et le 15 novembre (voir `todolist.md`).

### 3.85 Optimisation de l'article « Partager abonnement Ligue 1+ » (id 23) — 8 novembre 2026

- **Origine** : relevé GSC du 8 novembre, premier filon du site (~28 clics, ~1 100 impressions, positions 7 à 11 sur « partage abonnement ligue 1 plus », « ligue 1 plus connexion simultanée », « 2 utilisateurs », « partage de compte », « nombre d'écrans »...).
- **Vérification des faits** avant réécriture : page officielle des offres (`ligue1.com/offres-ligue1plus`, 8 novembre 2026) = **5 formules** (et non 4) : Pass Ligue 1 19,99 €/mois (12 mois, 2 écrans), Pass Mensuel 24,99 € (2 écrans), Pass Direct 1 An 199 € (2 écrans), Pass -26 ans 11,99 € (1 écran), Pass Mobile 19,99 € (1 écran). La page officielle n'évoque pas le partage ; Phonandroid (13/08/2025) rapporte que LFP Média parle d'**usage personnel et familial**, veut éviter les « partages de compte abusifs » et que son dirigeant a évoqué la possibilité de couper des abonnements.
- **Réécriture** : titre/H1 « Partager son abonnement Ligue 1+ : 2 écrans, connexion simultanée et partage de compte », meta title/description, tableau à 5 formules avec `<caption>`, sections « Combien d'écrans », « Comment regarder sur 2 écrans » (étapes), « Combien ça coûte à deux », « Partage de compte : les limites à connaître » (nuance remplaçant l'affirmation « aucun risque »), FAQ passée de 5 à 8 questions (+ JSON-LD) reprenant les requêtes GSC, liens internes vers droits TV, `droits-tv-ligue-1.php` et l'article « comment regarder ». `date_maj` au 8 novembre (article et index).
- **Incohérence relevée, non corrigée** : `droits-tv-ligue-1.php` et `droits-tv-football.php` parlent de « quatre formules » (Pass -26 ans absent) et du Pass Ligue 1 à 14,99 € ; à aligner sur la page officielle.

- **Complément (8 novembre 2026)** : pages `droits-tv-ligue-1.php` et `droits-tv-football.php` alignées sur la page officielle `ligue1.com/offres-ligue1plus` : **cinq formules** (carte « Pass -26 ans, 11,99 €/mois, 1 écran » ajoutée sur la page Ligue 1), « trois formules sur cinq » pour le partage, Pass Ligue 1 affiché à 19,99 €/mois (14,99 € présenté comme offre de lancement), mention de l'usage personnel et familial, FAQ HTML et JSON-LD mis à jour, `$date_maj_page` au 8 novembre 2026.

- **Vignette France - Turquie améliorée (8 novembre 2026)** : affiche fournie par l'utilisateur (`france turquie.png`, 1254 x 1254, logos FFF, UEFA Nations League et Turquie, heure, lieu, chaîne, enjeu) placée au centre d'une vignette 1200 x 675 sur fond flou de l'affiche (image carrée recadrée sur fond flou) : `france-turquie-ligue-des-nations-15-novembre-2026-affiche.jpg` (196 Ko, nouveau nom de fichier). Ancienne vignette générée supprimée.

- **Ancres sur `droits-tv-football.php` (8 novembre 2026)** : ids ajoutés aux sections (`#ligue-1-plus`, `#appel-offres-ligue-1`, `#ligue-3`, `#ligue-2-coupes-europe`, `#equipe-de-france`, `#faq`, `#guides-par-competition`) avec `scroll-margin-top` pour ne pas passer sous l'en-tête. L'article France - Turquie renvoie vers `/droits-tv-football.php#equipe-de-france` (section « Équipe de France : Ligue des nations et qualifications à l'Euro 2028 »).

- **Ancres des autres pages droits TV (8 novembre 2026)** : `droits-tv-ligue-1.php` (`#diffuseur-ligue-1-plus`, `#appel-offres-lfp`, `#formules-prix`, `#ou-sabonner`, `#faq`), `droits-tv-ligue-2.php` (`#bein-sports`, `#acceder-bein-sports`, `#faq`), `droits-tv-champions-league.php` (`#canal-plus`, `#acceder-canal-plus`, `#faq`), `droits-tv-europa-league.php` (`#canal-plus`, `#sabonner-canal-plus`, `#faq`), avec `scroll-margin-top`.


### 3.86 Incident : index des articles vide (8 novembre 2026) — corrigé

- **Symptôme** (signalé par l'utilisateur) : sur `ligue-1.php`, le bloc « Actualités » affichait « Aucun article publié » ; toutes les listes d'articles (blog, pages compétitions, hubs) étaient vides.
- **Cause** : en réécrivant `data/articles-index.json` (mise à jour de l'article « partager abonnement Ligue 1+ », commit b4cfc55), le script PowerShell a appelé `ConvertTo-Json` directement sur le résultat de `ConvertFrom-Json`, ce qui a produit le wrapper `{"value": [...], "Count": N}` (piège déjà documenté dans `CLAUDE.md` pour `matchs.json`). PHP ne trouvait plus de tableau d'articles.
- **Correction** : index reconstruit via une `List[object]` (tableau JSON simple, 89 entrées) ; vérification `head -c 30` = `[`.
- **Règle** : après toute écriture d'un JSON de données (`articles-index.json` compris), vérifier que le fichier commence par `[` et ne contient pas `"value"` ; toujours reconstruire une `List` avant `ConvertTo-Json`.


### 3.87 Contrôle automatique des données avant déploiement — 8 novembre 2026

- **Pourquoi** : l'incident 3.86 (index des articles enveloppé dans `{"value": ...}`) a vidé toutes les listes du site sans que rien ne le signale.
- **Script** `scripts/validate-data.py` (Python 3, testable en local : `python scripts/validate-data.py`) : JSON valide en UTF-8 **sans BOM** ; `articles-index.json` = **tableau** (pas de wrapper), champs `id, slug, titre, categorie, date` présents, ids et slugs **uniques**, chaque entrée a son fichier `data/articles/{slug}.json` ; chaque fichier article est un objet avec `slug` = nom du fichier ; `matchs.json` = tableau d'au moins 50 entrées ; autres JSON de `data/` valides. Les articles absents de l'index (brouillons) donnent un simple avertissement.
- **Workflow** `.github/workflows/deploy.yml` : étapes `checkout` puis validation **avant** l'appel du webhook Hostinger : si une erreur est détectée, le job échoue et **le déploiement n'est pas déclenché**. Test local : un index avec wrapper `{"value": ...}` est bien refusé (code 1).
- **À savoir** : n8n commit `matchs.json` toutes les 5 à 10 minutes ; si l'un de ses commits produit un JSON invalide, le déploiement sera bloqué jusqu'à correction (volontaire). Voir l'onglet Actions de GitHub en cas d'échec.


### 3.88 Ancres utiles aux requêtes GSC — 8 novembre 2026

- **Ancres ajoutées** (avec `scroll-margin-top`) : `euro-2028.php` (`#pays-hotes`, `#format-qualifications`, `#stades`, `#france-zidane`, `#calendrier`, `#faq`), `ligue-des-nations-2026-2027.php` (`#route-euro-2028`, `#classements-groupes`, `#groupe-france`, `#calendrier`, `#faq`), `ligue-des-nations-groupe-a1.php` (`#calendrier-diffusion`, `#classement`, `#apres-le-groupe`, `#faq`). Auparavant : pages droits TV (3.84 et suivants).
- **Liens ciblés** : article partage Ligue 1+ vers `/droits-tv-ligue-1.php#formules-prix` ; article France - Turquie vers `/droits-tv-football.php#equipe-de-france`, `/ligue-des-nations-groupe-a1.php#classement` et `#calendrier-diffusion` ; hero de `euro-2028.php` vers `#pays-hotes` et `#stades` (requêtes « euro 2028 lieu », « où se joue l'euro 2028 »).
- Dates `date_maj_page` non modifiées (aucun changement de contenu factuel).

- **Correctif (8 novembre 2026)** : sur `ligue-3.php`, le bouton « Où regarder la Ligue 3 ? » et le lien « guide des droits TV » du bloc SEO pointaient vers le haut de `droits-tv-football.php`. Ils pointent maintenant vers `/droits-tv-football.php#ligue-3` ; sur `ligue-1.php`, le lien du bloc SEO va vers `/droits-tv-ligue-1.php`. La fonction `bloc_diffusion_prochains_matchs()` (`blog/helpers.php`) accepte un 5e paramètre `$lienDroits` (par défaut `/droits-tv-football.php`).

- **Stade ajouté à l'article France - Turquie (8 novembre 2026)** : « Stade Atlantique Bordeaux Métropole » (cours Jules Ladoumègue), avec la section « Les Bleus de retour au Stade Atlantique » (première venue depuis juin 2024, 7e apparition au total), source : page agenda de la ville de Bordeaux (lien nofollow). Nuances de la source : l'agenda de la mairie indique « de 21h à 23h » (créneau d'événement) alors que le coup d'envoi reste 20h45 ; « 7e apparition au total » n'est pas précisée pour ce seul stade.

- **Section « France - Turquie et la route vers l'Euro 2028 » (8 novembre 2026)** : 2 paragraphes SEO ajoutés à l'article, avec liens internes (groupe A1, qualifications, `#route-euro-2028`, `#apres-le-groupe`, `#format-qualifications`, article Zidane). Faits **vérifiés sur les pages du site** : tirage des qualifications le 6 décembre 2026 à Belfast, quarts de finale du 25 au 30 mars 2027 (8 meilleures équipes de Ligue A), Zidane nommé le 28 juillet 2026, contrat jusqu'en 2030. **Non repris du texte fourni** : (1) « Il ne manque qu'un point pour valider le Top 8 » (calcul non vérifié) ; (2) « sécuriser la première place avant le déplacement en Italie du 12 novembre » (l'ordre est inversé : l'Italie est le 12 novembre, avant la Turquie le 15) ; (3) « Mbappé, Tchouaméni, Konaté et Thuram de retour dans le groupe » (liste non vérifiée) ; (4) « qualifications de mars à novembre 2027 » remplacé par « débuteront en mars 2027 » (le site indique le 25 mars 2027 au 28 mars 2028).

- **Mise à jour de `ligue-des-nations-groupe-a1.php` (8 novembre 2026)** : encart « À lire avant le coup d'envoi » pointant désormais vers l'article France - Turquie (heure, chaîne, composition) au lieu de la liste de septembre ; lieu du 15 novembre : « Stade Atlantique, Bordeaux » ; `$date_maj_page` au 8 novembre 2026. Les résultats (Italie - France du 12 novembre) restent à saisir après le match.

- **Tableau « Équipe de France : Ligue des nations » de `droits-tv-football.php` (8 novembre 2026)** : pour les 4 matchs terminés, ajout du score et de liens vers le compte rendu (articles 47, 52, 56, 57) et, quand il existe, l'avant-match « heure, chaîne » (articles 46 et 50) ; pour France - Turquie, lien « Heure, chaîne et composition » (article 90) et lieu « Stade Atlantique, Bordeaux ». À compléter après Italie - France (12 novembre). Pas d'avant-match pour France - Italie ni France - Belgique (articles inexistants).

- **Mise à jour de `equipe-france.php` (8 novembre 2026)** : nouvelle section « Les Bleus de Zidane en Ligue des nations 2026-2027 » (`#ligue-des-nations`) : 10 points après 4 matchs (3 V, 1 N, 7 buts pour, 2 contre), deux cartes pour Italie - France (12 novembre, TF1/TF1+) et France - Turquie (15 novembre, Stade Atlantique, lien vers l'article), liens vers les 4 comptes rendus et vers le groupe A1 ; Zidane « nommé le 28 juillet 2026 ». Les chiffres sont issus des pages du site (groupe A1). À mettre à jour après le 12 et le 15 novembre.

- **Vidéo Facebook intégrée à l'article France - Turquie (8 novembre 2026)** : reel `4601476266794941` (iframe Facebook, `max-width:100%`) après l'introduction, avec lien nofollow vers la page Facebook.


### 3.89 Article Italie - France (heure, chaîne, composition) — 8 novembre 2026

- **Article id 91** `italie-france-heure-chaine-composition-ligue-des-nations-12-novembre-2026` (catégorie France, étiquettes `["Équipe de France", "Ligue des nations"]`), vignette `italie-france-ligue-des-nations-12-novembre-2026-san-siro.jpg` : jeudi 12 novembre 2026, 20h45, San Siro (Stadio Giuseppe Meazza), Milan, TF1 et TF1+, 5e journée du groupe A1 ; classement (France 10, Italie 7, Belgique 6, Turquie 0) calculé depuis la page du groupe ; rappel du match aller (1-1, article 56) ; section « route vers l'Euro 2028 » (mots-clés) ; composition **non inventée**.
- **Éléments du texte fourni NON repris** : commentateurs (Margotton, Lizarazu : non vérifiés) ; « un point suffit pour valider les quarts » reformulé en « selon nos calculs, un point de plus suffirait à éviter la 3e place, si l'on s'en tient aux deux premiers de chaque groupe » (calcul fait : avec 11 points la France ne peut pas être dépassée par deux équipes, car l'Italie et la Belgique se rencontrent).
- **Liens croisés** : article France - Turquie (90) vers l'article Italie - France ; `equipe-france.php` (carte du 12 novembre cliquable) ; `droits-tv-football.php` (lien + lieu San Siro) ; `ligue-des-nations-groupe-a1.php` (lieu San Siro, Milan). Tâche de mise à jour ajoutée à `todolist.md`.

- **Composition probable ajoutée à l'article Italie - France (8 novembre 2026)** : à la demande de l'utilisateur, section « La composition probable de l'équipe de France » (4-2-3-1 : Maignan ; Gusto, Konaté, Upamecano, Truffert ; Tchouaméni, Camavinga ; Olise, Doué, Barcola ; Mbappé), alternatives (Rabiot, Zaïre-Emery, Cherki, Thuram, Kalulu, Yoro, Jacquet) et absents (Dembélé, Saliba, Koundé, Koné, Lacroix, Akliouche, Lepaul). **Libellée « probable, non officielle »** car la source du texte fourni n'est pas citée ; tableau avec `<caption>` ; la composition officielle reste à renseigner le jour du match (voir `todolist.md`). Nuance : Akliouche n'était pas « indisponible » mais absent de la liste d'après l'article 85.


### 3.90 Ligue 2 : résultats J12 et calendrier J13 — 8 novembre 2026

- **Données** : `data/matchs.json` mis à jour (9 résultats de la J12 des 6 et 7 novembre ; 9 matchs de la J13 : vendredi 20 novembre 20h00 (5 matchs), samedi 21 novembre 14h00 (2) et 20h00 (1), lundi 23 novembre 20h45 Sochaux - USL Dunkerque ; ids 9000683 à 9000691). Le fichier est maintenant écrit en JSON standard (indentation 4) par un script Python.
- **Classement provisoire** (points, différence, buts marqués) : Saint-Etienne 28 (12 matchs), Montpellier 24, Nancy 22, Pau FC 20, Reims 18, Dijon 18, Metz 17, Red Star 17...
- **Lacune relevée** : **Reims - Sochaux et Red Star - Nancy (J11, programmés le 2 novembre à 20h45) sont encore « SCHEDULED » sans score** : les résultats n'ont jamais été fournis. Le classement de Nancy, Reims, Red Star et Sochaux (11 matchs au lieu de 12) est donc provisoire. À saisir dès que l'utilisateur donne les scores.

- **Lacune comblée (8 novembre 2026)** : Reims 2-0 Sochaux et Red Star 1-4 Nancy (J11, 2 novembre) saisis ; les 18 clubs ont maintenant 12 matchs. Classement : Saint-Etienne 28, **Nancy 25**, Montpellier 24, **Reims 21**, Pau FC 20, Dijon 18, Metz 17, Red Star 17.


### 3.91 Article Ligue 2 journée 12 (id 92) — 9 novembre 2026

- **Article** `ligue-2-journee-12-asse-laval-2-0-nancy-2026-2027` (catégorie L2, étiquettes `["ASSE", "Ligue 2"]`) : ASSE 2-0 Laval, leader avec 28 points (+14), Nancy 2e (25 pts) après 1-0 contre Sochaux et 4-1 au Red Star, Montpellier battu 3-2 par Metz (24 pts), Reims battu 3-2 à Grenoble (21 pts), prochain match de l'ASSE à Reims le 21 novembre à 20h. Tableau des résultats J12 et classement top 6 (calculés depuis `matchs.json`, avec `<caption>`), avis éditorial, lien vers l'article J11. Aucun buteur ni minute (non fournis).
- **Vignette** `ligue-2-journee-12-asse-laval-2-0-nancy-2026-2027.jpg`. Piège : un `sed` avec des `\` dans le chemin du script PowerShell a produit un fichier à la racine du dépôt (`-2-journee-12-...jpg`), déplacé dans `images/` avant tout commit.


### 3.92 Article Ligue 1 journée 10 (id 93) — 9 novembre 2026

- **Article** `ligue-1-journee-10-lens-om-2-1-psg-troyes-2026-2027` (catégorie L1, étiquettes `["OM", "Ligue 1"]`) : résultats J10 (6 au 8 novembre) lus dans `matchs.json` (alimenté par n8n), classement calculé (PSG 23, Lille 21, Paris FC 20, OM 18, Lyon 17, Nice 17, Monaco 16, Rennes 16 ; Le Havre dernier, 2 points), buteurs et minutes **vérifiés sur l'article Ligue 1** (Gouiri 2e, Thauvin 20e de la tête, Abdallah 82e ; Zabarnyi de la tête pour le PSG ; Sinayoko pour le Paris FC), prochaine journée du 20 au 22 novembre.
- **Vérifications faites sur le texte fourni** : OM 5 victoires de suite en L1 (données) ; PSG « huitième victoire de suite » exact **toutes compétitions** (7e en L1, confirmé par la Ligue 1) ; Lens « 3e défaite de rang » exact toutes compétitions (Lille, Côme en Ligue des champions, OM). Le buteur du Mans (« Colas ») n'est pas confirmé par la Ligue 1 : non repris.
- **Vignette** `ligue-1-journee-10-lens-om-2-1-psg-troyes-2026-2027.jpg`.


### 3.93 Série « Euro 2028 : les autres équipes » — article Ronaldo (id 94) — 11 novembre 2026

- **Décision** : développer le référencement Euro 2028 avec du contenu sur les équipes autres que la France : (1) page hub « Euro 2028 : les équipes », (2) Portugal, puis nations hôtes et prétendants, (3) pages par groupe après le tirage du 6 décembre (voir `todolist.md`).
- **Article id 94** `cristiano-ronaldo-retraite-internationale-portugal-euro-2028` (catégorie Euro, étiquettes `["Portugal", "Euro 2028"]`) : annonce de la retraite internationale de Cristiano Ronaldo le jeudi 5 novembre 2026 (vidéo Instagram). Faits **recoupés sur franceinfo, Paris Match Belgique (AFP) et Le Journal du Real** : 234 sélections et 146 buts (records), débuts en août 2003, 6 Mondiaux (2006-2026) et 6 Euros (2004-2024), 14 buts en phase finale d'Euro, Euro 2016 (1-0 contre la France), Ligues des nations 2019 et 2025, Portugal éliminé en huitièmes du Mondial 2026 par l'Espagne (1-0), départ du rassemblement le 30 septembre, procédure disciplinaire le 10 octobre, prochains matchs (Danemark à Braga le 14 novembre, pays de Galles à Cardiff trois jours plus tard).
- **Non repris (non vérifié ou sensible)** : la réaction de la Fédération et celle de Jorge Jesus (relayées seulement par des résumés de recherche, pas par les pages lues), le montant exact de l'amende (250 ou 255 euros selon les sources), un titre du 11 novembre disant que Ronaldo aurait « refusé de prendre sa retraite » (non confirmé), le détail du différend avec le sélectionneur. L'article précise qu'aucun match d'adieu n'est confirmé à ce jour.
- **Vignette** `cristiano-ronaldo-retraite-internationale-portugal-euro-2028.jpg`.

- **Vignette de l'article Ronaldo remplacée (11 novembre 2026)** : affiche « Fin d'une ère, Cristiano Ronaldo » fournie par l'utilisateur (PNG 1254 x 1254, générée par IA : silhouette de dos, sans visage ni écusson) placée au centre d'une vignette 1200 x 675 sur fond flou, convertie en **WebP** (116 Ko) avec ffmpeg : `cristiano-ronaldo-retraite-internationale-portugal-euro-2028-affiche.webp` (nouveau nom de fichier). Ancienne vignette générée supprimée. Version carrée 1080 x 1080 WebP (233 Ko) dans `_fb/` pour Facebook.


### 3.94 Page hub « Euro 2028 : les équipes » — 11 novembre 2026

- **Nouvelle page** `euro-2028-les-equipes.php` (ancres `#equipes-qualifiees`, `#nations-hotes`, `#qualification`, `#statut`, `#equipes-a-suivre`, `#ligue-a`, `#faq`) : 24 places et chiffres clés (0 équipe qualifiée à ce jour), 4 nations hôtes (stades et groupe de Ligue des nations), système de qualification (25 mars 2027 - 28 mars 2028, 12 groupes, 12 vainqueurs + 8 meilleurs deuxièmes, barrages mars 2028, tirage le 6 décembre 2026 à Belfast), tableau « statut des équipes » avec `<caption>`, équipes à suivre (Portugal avec l'article Ronaldo, France), tableau des 4 groupes de la Ligue A (liens vers les pages de groupe), FAQ HTML + JSON-LD (5 questions), actualités de la catégorie Euro, `$date_maj_page = 2026-11-11`.
- **Faits** : tous issus des pages existantes du site (`euro-2028.php`, `euro-2028-qualifications.php`, pages de groupes de la Ligue des nations) ; aucune équipe n'est présentée comme qualifiée. **À mettre à jour à chaque qualification, au tirage du 6 décembre 2026 et après chaque étape.**
- **Liens** : bandeau de navigation (chip « Les équipes ») sur `euro-2028.php` et `euro-2028-qualifications.php` ; lien « Voir le statut de toutes les équipes » dans la section « Quatre nations » d'`euro-2028.php` ; ajout au `sitemap.php`. Au passage, la date visible « mis à jour le » d'`euro-2028.php` était écrite en dur (31 octobre 2026) : elle suit maintenant `$date_maj_page`.
- **Suite de la série** (voir `todolist.md`) : pages/articles Portugal, nations hôtes, prétendants, puis pages par groupe après le tirage.

- **Article Italie - France (id 91) complété le 11 novembre 2026** : section « Le San Siro, La Scala del Calcio » (80 018 places, AC Milan et Inter, nom Giuseppe Meazza depuis 1980, grandes affiches, finale de la Ligue des nations 2021 gagnée par la France contre l'Espagne, première victoire officielle des Bleus dans ce stade) d'après Wikipédia (lien nofollow). Date d'inauguration non reprise (deux dates dans la source). `date_maj` au 11 novembre. Restent à ajouter : le reel Facebook (embed à fournir), l'affiche en vignette, la composition officielle le 12 novembre.

- **Vignette Italie - France remplacée (11 novembre 2026)** : affiche fournie par l'utilisateur (`Italie–France _ Zidane défie l'Italie à Milan.png`, 941 x 1672, générée par IA, avec portrait réaliste de Zidane), **recadrée sur le haut (1192 px sur 1672)** pour retirer la faute « quats de finale » (au lieu de « quarts ») et la phrase « Zidane attend une grande réaction de ses Bleus » (non sourcée), placée sur fond flou 1200 x 675 en WebP : `italie-france-ligue-des-nations-12-novembre-2026-affiche.webp` (nouveau nom). Ancienne vignette générée supprimée. **Si l'utilisateur régénère l'affiche avec « quarts »**, l'intégrer en entier. Point d'attention : portrait IA réaliste d'une personne réelle (à utiliser avec prudence en dehors du site). Reel Facebook à ajouter quand le code d'intégration sera fourni.

- **Reel Facebook intégré à l'article Italie - France (11 novembre 2026)** : reel `1100099546354059` (iframe `max-width:100%`) après l'introduction, avec lien nofollow vers la page Facebook.


### 3.95 Article « Ligue des Nations, journée 4 : tous les résultats » (id 95) — 11 novembre 2026

- **Article** `ligue-des-nations-2026-2027-resultats-journee-4` (catégorie Euro, étiquettes `["Ligue des nations", "Euro 2028"]`) : les **26 résultats** des 14 groupes de la journée 4 (4 au 6 octobre 2026) fournis par l'utilisateur, groupés par groupe (A1, B à N, correspondance équipes/groupes tirée des pages de groupe du site), tableau des 26 scores avec `<caption>`, tableau des leaders par groupe (classements des pages de groupe, cohérents avec les résultats), lien vers l'article « quatre matchs phares » (id 58), vers Italie - France (J5) et vers le hub Euro 2028. Aucun buteur (non fournis). Publié le 11 novembre 2026, en complément des articles J1 (49), J2 (54) et J4 « matchs phares » (58) ; il n'existe pas d'article de résultats pour la J3.
- **Vignette** `ligue-des-nations-2026-2027-resultats-journee-4.jpg`. Piège rencontré de nouveau : une concaténation `"a"+[char]0x..+"b"` dans un tableau PowerShell `@(...)` doit être mise entre parenthèses.


### 3.96 Article « Ligue des Nations : le programme des journées 5 et 6 » (id 96) — 11 novembre 2026

- **Article** `ligue-des-nations-2026-2027-programme-journees-5-et-6` (catégorie Euro, étiquettes `["Ligue des nations", "Euro 2028"]`) : programme des **52 matchs** (26 en journée 5 du 12 au 14 novembre, 26 en journée 6 du 15 au 17 novembre) fournis par l'utilisateur, avec groupe de chaque match (script de vérification : chaque match oppose deux équipes du même groupe), deux tableaux avec `<caption>`, les « matchs à ne pas manquer » (Italie - France, Pays-Bas - Grèce, Slovénie - Suisse, Portugal - Danemark, Espagne - Angleterre, France - Turquie / Belgique - Italie) avec les points après la journée 4 (pages de groupe), liens vers les articles Italie - France, France - Turquie, Ronaldo, résultats J4 et vers le hub Euro 2028. **Aucune chaîne de diffusion citée sauf TF1/TF1+ pour les Bleus** (non fournies pour les autres matchs). Horaires « heure de France » comme dans la source.
- **Vérifié** : les 26 matchs de la journée 6 se jouent à la même heure dans chaque groupe (argument de l'avis).
- **Vignette** `ligue-des-nations-2026-2027-programme-journees-5-et-6.jpg`. Piège : un titre trop long (64 pt) est coupé (`NoWrap`) ; garder le titre court et mettre le détail dans le sous-titre.

- **Diffusion ajoutée à l'article « programme journées 5 et 6 » (11 novembre 2026)** : section « Sur quelle chaîne voir les matchs ? » (`#chaines`) à partir du texte fourni par l'utilisateur (source non citée) : Bleus sur TF1 et TF1+ en direct et en clair (Italie - France le 12 novembre, France - Turquie le 15, 6 matchs en exclusivité TF1/TF1+) ; autres affiches de la Ligue A principalement sur L'Équipe et L'Équipe Live Foot (Turquie - Belgique, Angleterre - Croatie, Tchéquie - Espagne, Serbie - Allemagne, Pays-Bas - Grèce, Slovénie - Suisse, multiplex des 13 et 14 novembre). Libellé « diffusion annoncée, susceptible d'évoluer ». La diffusion des matchs de la journée 6 n'a pas été fournie. Le tableau « Équipe de France » de `droits-tv-football.php` est déjà cohérent (TF1 / TF1+).


### 3.97 Focus Turquie — article id 97 — 11 novembre 2026

- **Demande** : « la Turquie est bien référencée sur le site, fais un focus particulier ». Article `turquie-equipe-nationale-yalcin-ligue-des-nations-euro-2028` (catégorie Euro, étiquettes `["Turquie", "Euro 2028"]`) : nouveau sélectionneur **Sergen Yalçın** (nommé le 20 octobre 2026, contrat de 4 ans, 53 ans, ex-Beşiktaş, 37 sélections ; source Belga), limogeage de **Vincenzo Montella** le 9 octobre après 4 défaites, résultats du groupe A1 (0-1 France, 1-4 Italie, 0-3 Belgique, 1-3 Italie, tableau avec `<caption>`), calendrier (Belgique à Izmir le 12 novembre à 18h00 sur L'Équipe Live Foot, France - Turquie le 15 novembre à Bordeaux sur TF1/TF1+), joueurs de la liste du Mondial 2026 (Arda Güler, Kenan Yıldız, Hakan Çalhanoğlu, Ferdi Kadıoğlu ; source Foot Mercato), route vers l'Euro 2028 (qualifications dès le 25 mars 2027, tirage le 6 décembre 2026).
- **Non repris (non vérifié)** : l'élimination de la Turquie en phase de groupes du Mondial 2026 avec ses scores (présente seulement dans un résumé de recherche, pages source illisibles), le risque de relégation, les rumeurs Arda Turan. Aucune composition inventée.
- **Liens ajoutés** : paragraphe « La Turquie de Sergen Yalçın » dans l'article France - Turquie (id 90) ; carte Turquie dans la section « Les équipes à suivre » de `euro-2028-les-equipes.php`. Vignette `turquie-equipe-nationale-yalcin-ligue-des-nations-euro-2028.jpg`.


### 3.98 Mise à jour des qualifications Euro 2028 et page équipe Portugal — 11 novembre 2026

- **`euro-2028-qualifications.php` mise à jour** : `$date_maj_page = 2026-11-11` avec date visible, titre et meta (« dates, tirage au sort et équipes »), phrase d'intro (aucune équipe qualifiée à ce jour), section « La première liste des Bleus » (obsolète : liste du 18 septembre annoncée au futur) remplacée par « L'équipe de France avant les qualifications » (Zidane nommé le 28 juillet 2026, contrat jusqu'en 2030, 10 points dans le groupe A1, Italie - France le 12 novembre, France - Turquie le 15, liens vers les deux listes et la page Équipe de France), nouvelle section « Les autres équipes à suivre » (`#autres-equipes` : hub équipes, Portugal, Turquie, classements de la Ligue des Nations), FAQ remplacée (question sur la liste de Zidane -> situation des Bleus) et ajout d'une question « Quelles équipes sont qualifiées ? », JSON-LD synchronisé (4 questions, JSON validé).
- **Nouvelle page `euro-2028-portugal.php`** (ancres `#selection`, `#apres-ronaldo`, `#ligue-des-nations`, `#palmares`, `#euro-2028`, `#faq`) : sélectionneur Jorge Jesus (depuis 2026), capitaine Bruno Fernandes, 5e au classement FIFA (7 octobre 2026), retraite de Ronaldo (5 novembre 2026, 234 sélections, 146 buts), groupe D de la Ligue des Nations (12 points ; Danemark à Braga le 14 novembre, pays de Galles à Cardiff le 17 novembre à 20h45), palmarès (Euro 2016 et finaliste 2004, Ligues des nations 2019 et 2025, 3e du Mondial 1966, 3e de la Coupe des confédérations 2017, huitièmes du Mondial 2026 contre l'Espagne), Euro 2028 (doit se qualifier), FAQ HTML + JSON-LD (5 questions), actualités filtrées sur l'étiquette « Portugal », `$date_maj_page`. Sources : Wikipédia (équipe du Portugal), franceinfo, Paris Match Belgique (AFP), Le Journal du Real, pages de groupe du site.
- **Liens** : carte Portugal du hub `euro-2028-les-equipes.php` pointe vers la page ; lien ajouté dans l'article Ronaldo (id 94) ; ajout au `sitemap.php`. **À mettre à jour** après chaque match du Portugal (14 et 17 novembre) et au tirage du 6 décembre.


### 3.99 Page « Euro 2028 : les 4 nations hôtes » — 11 novembre 2026

- **Nouvelle page** `euro-2028-pays-hotes.php` (ancres `#angleterre`, `#ecosse`, `#pays-de-galles`, `#irlande`, `#qualification-hotes`, `#stades-villes`, `#faq`) : pour chaque nation hôte, tableau des stades (nom, ville, capacité indicative, matchs prévus) **avec lien vers l'ancre du stade sur `euro-2028-les-9-stades.php`** (`#wembley-stadium`, `#tottenham-hotspur-stadium`, `#etihad-stadium`, `#everton-stadium`, `#st-james-park`, `#villa-park`, `#hampden-park`, `#principality-stadium`, `#aviva-stadium`), groupe de Ligue des Nations avec classement après la J4 (Angleterre 2e à 9 points, Écosse 3e à 4, pays de Galles 3e à 3 à égalité avec la Norvège, Irlande 3e à 5 à égalité avec le Kosovo) et prochains matchs (12 au 17 novembre), statut de qualification ; section « Comment les hôtes se qualifient-ils ? » (tirage 6 décembre 2026, 25 mars 2027 - 28 mars 2028, 2 places réservées au maximum) ; liens vers les 9 stades et les 8 villes ; FAQ HTML + JSON-LD (5 questions, validé) ; actualités de la catégorie Euro ; `$date_maj_page`.
- **Faits** : stades, capacités et matchs repris de `euro-2028-les-9-stades.php` (Aviva Stadium désigné « Dublin Arena » par l'UEFA, Principality Stadium « National Stadium of Wales ») ; classements et matchs tirés des pages de groupe et du programme des journées 5 et 6. **Aucun sélectionneur cité** (non vérifié).
- **Liens** : bandeau de navigation (chip « Les 4 nations hôtes ») sur `euro-2028.php`, `euro-2028-les-equipes.php` et `euro-2028-qualifications.php` ; lien dans la section « Quatre nations » d'`euro-2028.php` et dans la section des nations hôtes du hub ; ajout au `sitemap.php`. **À mettre à jour** après chaque match des hôtes en Ligue des Nations (12 au 17 novembre) et au tirage du 6 décembre 2026.


### 3.100 Audit de la navigation vers les pages équipes Euro 2028 et corrections — 11 novembre 2026

- **Constat** (depuis `euro-2028.php`) : bandeau de navigation avec « Les équipes » et « Les 4 nations hôtes » (accès en 1 clic), mais **Portugal et Turquie à 2 clics seulement** (via le hub) ; `euro.php` (hub Euro, atteint depuis l'accueil) ne proposait **aucun lien vers les pages équipes** et gardait une carte obsolète (« première liste de Zidane » de septembre) ; **aucun lien vers Euro 2028 dans le pied de page ni l'en-tête** (accès uniquement par l'accueil -> `euro.php` -> `euro-2028.php`, soit 3 clics jusqu'au Portugal et 4 jusqu'à la Turquie).
- **Corrections** : section « Les équipes de l'Euro 2028 » (`#equipes`) sur `euro-2028.php` avec 4 cartes (toutes les équipes, 4 nations hôtes, Portugal, Turquie) -> Portugal et Turquie à 1 clic ; `euro.php` : cartes « Les équipes », « Les nations hôtes » et « Portugal » à la place de la carte obsolète ; **lien « Euro 2028 » ajouté dans `templates/footer.php`** (liste des compétitions) -> Euro 2028 accessible en 1 clic depuis toutes les pages. Parcours : accueil -> pied de page -> Euro 2028 -> Portugal = 2 clics.
- **Non fait (à décider)** : entrée « Euro 2028 » dans le menu de l'en-tête (`templates/header.php`, 5 entrées aujourd'hui) ; bandeau « Euro 2028 » sur l'accueil.

- **Menu du haut : entrée « Euro 2028 » ajoutée (11 novembre 2026)** dans `templates/header.php`. Test mobile préalable (375 px) sur le site en ligne : l'ancien menu (5 entrées, `flex gap-6` sans retour à la ligne) **écrasait déjà le logo** (le menu occupait presque toute la largeur) et mettait « Droits TV » sur deux lignes ; une 6e entrée aurait fait déborder la page. Correctif : `nav` en `flex-wrap` avec `gap-y-3`, logo `shrink-0`, menu `flex-wrap` avec `gap-x-5 gap-y-2 text-sm sm:text-base sm:gap-6`. Résultat mesuré à 375 px : logo visible (170 px) sur la 1re ligne, menu sur les lignes suivantes, pas de défilement horizontal ; sur écran large, le menu reste à droite du logo.

- **Carte « France » ajoutée à la section « Les équipes de l'Euro 2028 » d'`euro-2028.php` (11 novembre 2026)** : lien vers `/equipe-france.php#ligue-des-nations` ; la grille passe à 3 colonnes sur grand écran (5 cartes : toutes les équipes, France, 4 nations hôtes, Portugal, Turquie).


### 3.101 Article « Italie 3-1 France » (id 98) et mises à jour après le match — 13 novembre 2026

- **Résultat fourni par l'utilisateur** : Italie 3-1 France, jeudi 12 novembre 2026 à San Siro (5e journée du groupe A1) : Michael Olise ouvre le score (10e minute), l'Italie renverse la rencontre après la pause, doublé de Francesco Pio Esposito et but de Davide Frattesi ; première défaite de l'ère Zidane. Les minutes des buts italiens, la composition officielle et les autres détails n'ont pas été fournis : **non inventés**.
- **Article id 98** `italie-france-3-1-premiere-defaite-zidane-ligue-des-nations-euro-2028` (catégorie France, étiquettes `["Équipe de France", "Euro 2028"]`) : compte rendu, bilan des 5 matchs de Zidane (3 V, 1 N, 1 D), tableau des 5 matchs avec `<caption>`, groupe A1 (France et Italie à 10 points), calcul « une victoire contre la Turquie = 13 points et top 2 garanti, car la Belgique ne peut pas dépasser 12 points », section « Euro 2028 » (tirage 6 décembre, qualifications dès le 25 mars 2027, finale à Wembley), avis. **Vignette provisoire générée** (`...-euro-2028.jpg`) : à remplacer par l'image de l'utilisateur (format conseillé 1200 x 675 px, WebP, moins de 300 Ko).
- **Mises à jour** : article avant-match Italie - France (id 91, encadré « Résultat » en tête) ; article France - Turquie (id 90, paragraphe « enjeux » réécrit après la défaite) ; `ligue-des-nations-groupe-a1.php` (score 3-1 saisi, date de mise à jour) ; `droits-tv-football.php` (score, liens compte rendu/avant-match) ; `equipe-france.php` (bilan après 5 matchs, carte Italie 3-1 France, liste des matchs).
- **En attente** : le résultat de Turquie - Belgique (12 novembre, 18h00) n'a pas été fourni ; le classement complet du groupe A1 (Belgique, Turquie) et l'article sur la Turquie (id 97) restent à compléter.


### 3.102 Ligue des Nations journée 5 (résultats du 12 novembre) — 13 novembre 2026

- **Résultats fournis par l'utilisateur** (8 matchs du jeudi 12 novembre) : Arménie 1-1 Chypre, **Turquie 1-2 Belgique**, Italie 3-1 France (déjà traité, 3.101), Tchéquie 0-2 Espagne, Albanie 2-0 Finlande, Saint-Marin 0-2 Biélorussie, Angleterre 2-1 Croatie, Monténégro 2-1 Lettonie.
- **Pages de groupe mises à jour** (classements, `$date_maj_page` au 13 novembre, « après la journée 5 ») : **C** (Espagne 15, Angleterre 12, Croatie 3, Tchéquie 0), **I** (Albanie 12, Biélorussie 10, Finlande 7, Saint-Marin 0), **J** (Monténégro 13, Chypre 8, Arménie 5, Lettonie 1), **A1** (Turquie - Belgique ajouté : Italie 10, France 10, Belgique 9, Turquie 0). Les autres groupes jouent les 13 et 14 novembre.
- **Autres mises à jour** : article Turquie (id 97 : 5 défaites, 1-2 contre la Belgique pour les débuts de Yalçın, tableau des résultats), article France - Turquie (id 90 : paragraphe Turquie), article Italie 3-1 France (id 98 : Belgique 9 points), page des nations hôtes (Angleterre 2e avec 12 points après 2-1 contre la Croatie).
- **À faire** : saisir les résultats des 13 et 14 novembre (groupes B, E, F, G, H, K, L, M, N, D) puis la journée 6 (15 au 17 novembre) ; article « résultats de la journée 5 » à rédiger quand tous les matchs seront joués.

- **Vignette Italie 3-1 France remplacée (13 novembre 2026)** : affiche fournie par l'utilisateur (`Italie 3-1 France _ Passion Football.png`, 1672 x 941, 16/9, drapeaux, logo Ligue des Nations, cartes Olise / Esposito / Frattesi / la suite), vérifiée (texte conforme aux faits de l'article) puis redimensionnée en 1200 x 675 et convertie en **WebP** : `italie-france-3-1-premiere-defaite-zidane-ligue-des-nations-euro-2028-affiche.webp` (nouveau nom). Vignette provisoire générée supprimée. Une vidéo `italie france.mp4` (8,5 Mo) est aussi dans Téléchargements (non utilisée sur le site).


### 3.103 Amélioration du positionnement « Euro 2028 » (relevé GSC du 13 novembre 2026)

- **Constat** (voir `gsc-indexation.md`) : « euro 2028 » 2 846 impressions en position 10,9 ; « coupe d'europe 2028 » 1 634 (10,9) ; « euro 2028 lieu » 1 412 (9,2) ; « coupe du monde 2028 » 961 (7,0) ; « date euro 2028 » 370 (9,5) ; « calendrier qualification euro 2028 » 241 (10,2) ; « euro 2028 nombre d'équipe » 9 (11,2). Positions à la frontière page 1 / page 2.
- **Actions** : (1) `euro-2028.php` : title « Euro 2028 (Coupe d'Europe) : date, lieu, équipes et stades », meta description réécrite, H1 « Euro 2028 : date, lieu, équipes et calendrier », bloc `#en-bref` (date, lieu, nombre d'équipes, qualifications, précision Coupe d'Europe / pas de Coupe du monde en 2028) ; (2) `euro-2028-qualifications.php` : title « Calendrier des qualifications Euro 2028 : dates et tirage au sort », H1 « Qualifications Euro 2028 : calendrier, tirage au sort et équipes », section `#calendrier` (tableau avec `<caption>`) ; (3) `euro-2028-les-8-villes-hotes.php` : title « Où se joue l'Euro 2028 ? Les 8 villes hôtes et leurs stades » ; (4) `index.php` : bloc « Euro 2028 » (lien interne depuis la page la plus forte) ; (5) FAQ d'`euro-2028.php` : « de mars à novembre 2027 » précisé en « du 25 mars 2027 à novembre 2027 pour la phase de groupes, puis barrages en mars 2028 » (les deux formulations du site étaient compatibles : phase de groupes vs période complète).
- **À surveiller** : positions aux relevés du 15 et du 30 novembre 2026 ; autres leviers possibles : liens internes avec ancre « Euro 2028 » depuis les articles, article « Où se joue l'Euro 2028 ? », Wikimedia Commons pour des images de stades.

- **Mot-clé « pays hôte Euro 2028 » (13 novembre 2026)** — *note publiée par erreur avant la mise en œuvre (le script avait échoué sur une assertion de date) ; modifications réellement appliquées et déployées dans le commit suivant* : `euro-2028-pays-hotes.php` renforcée : title « Pays hôtes de l'Euro 2028 : les 4 nations et leurs stades », meta description (« Quels sont les pays hôtes de l'Euro 2028 ? »), H1 « Pays hôtes de l'Euro 2028 : Angleterre, Écosse, pays de Galles, Irlande », bloc de réponse directe `#en-bref` (4 pays hôtes, dates, ouverture à Cardiff, finale à Wembley, cas de l'Irlande du Nord), 2 questions FAQ ajoutées (« Quel est le pays hôte de l'Euro 2028 ? », « L'Irlande du Nord est-elle pays hôte ? »), FAQ HTML + JSON-LD (7 questions, JSON validé), fil d'Ariane. **Libellés des liens internes harmonisés** (« pays hôtes de l'Euro 2028 ») sur `euro-2028.php` (en bref, chips, section, carte), `euro-2028-les-equipes.php`, `euro-2028-qualifications.php` et le bloc de l'accueil.


### 3.104 Encadré « Dossier Euro 2028 » sur les articles (maillage interne SEO) et article CDM — 13 novembre 2026

- **Encadré automatique** dans `blog/index.php` (vue article), affiché pour tous les articles de la catégorie `Euro` ou ayant l'étiquette `Euro 2028` : texte d'introduction avec lien « Euro 2028 » (quatre pays hôtes, 9 juin - 9 juillet 2028) et 6 liens avec ancres ciblées : « Pays hôtes de l'Euro 2028 », « Les équipes de l'Euro 2028 », « Les 9 stades », « Où se joue l'Euro 2028 ? Les 8 villes », « Calendrier des qualifications », « Où regarder l'Euro 2028 ». Les nouveaux articles Euro 2028 profitent du maillage sans modification manuelle.
- **Site CDM 2026** (repo `coupe-du-monde-2026`, branche `deploy`) : article id 78 « Cristiano Ronaldo prend sa retraite internationale, après un sixième et dernier Mondial » (catégorie Portugal, étiquettes Portugal / Cristiano Ronaldo / CDM 2026), faits recoupés (franceinfo, Paris Match Belgique/AFP, Le Journal du Real) et données du site (groupe K : 1-1 RD Congo, 5-0 Ouzbékistan, 0-0 Colombie ; élimination en huitièmes par l'Espagne, sacrée championne), liens vers l'article et la page Portugal de Football Passion, vignette `ronaldo-retraite-internationale-fin-d-une-ere.jpg` (134 Ko), `articles.json` trié par id décroissant sans BOM, `sitemap.xml` et `sitemap-cdm2026.xml` régénérés depuis le sitemap en ligne (commits 1ec4e313 et e99d90f1).


### 3.105 Règle : pas de contenu dupliqué entre Football Passion et le site satellite CDM 2026 — 13 novembre 2026

- **Constat** (question de l'utilisateur) : l'article Ronaldo publié sur `coupe-du-monde-2026.info` (id 78) reprenait **28 % des suites de 8 mots** et **9 phrases quasi identiques** de l'article de Football Passion (même fond, mêmes chiffres, même structure) : du **contenu dupliqué entre deux sites du même éditeur**, risqué en SEO (concurrence entre les deux pages, valeur diluée). Ce n'est pas du plagiat de sources tierces (faits recoupés et reformulés, citations courtes attribuées), mais de l'auto-duplication.
- **Correction** : article CDM entièrement réécrit sous un **angle différent** (retour sur le Mondial 2026 : groupe K, record de six éditions, sortie en huitièmes contre le futur champion), nouveau titre « Ronaldo quitte le Portugal : le sixième Mondial 2026 était bien le dernier », **chevauchement mesuré : 0 %**, avec un simple renvoi vers l'article et la page Portugal de Football Passion pour le détail.
- **Règle à retenir** : un contenu publié sur un site satellite doit avoir **un angle propre** et **être court** ; les chiffres complets, le contexte et les mises à jour restent sur football-passion.fr, vers lequel on renvoie. Contrôle rapide avant publication : chevauchement des suites de 8 mots < 10 %. Les articles CDM précédents liés à Football Passion (ex. Bleues Mondial 2027, id 77) suivent déjà ce schéma (résumé + lien).

- **Règle anti-contenu dupliqué et outil de contrôle (13 novembre 2026)** : section « Règle anti-contenu dupliqué » ajoutée à `CLAUDE.md` (angle propre par site, texte réécrit, titres/meta distincts, contrôle obligatoire avant publication, canonique vers soi-même, pages hub sans recopie, images avec `alt` propre) et au `CLAUDE.md` du site CDM. **Script `scripts/check-duplicate-content.py`** : mesure le chevauchement en suites de 8 mots entre articles FP et CDM (et FP/FP) : < 10 % OK, 10 à 20 % à reformuler, > 20 % doublon (code retour 1). **Scan initial : 176 articles comparés, aucun couple au-dessus de 10 %** (après réécriture de l'article Ronaldo CDM). Vérification des balises canoniques : chaque page pointe vers elle-même sur les deux sites.

- **Avertissement automatique dans GitHub Actions (13 novembre 2026)** : étape « 🧬 Contrôle du contenu dupliqué » ajoutée à `.github/workflows/deploy.yml` (après la validation des données, avant le webhook), **non bloquante** (`continue-on-error: true`, `|| true`) : lance `scripts/check-duplicate-content.py --seuil 10` (FP contre FP : le dépôt du site CDM n'est pas disponible dans le workflow) et, si un couple dépasse 10 %, émet une **annotation `::warning::`** visible dans l'onglet Actions (jusqu'à 5 couples). Le déploiement n'est jamais retardé ni bloqué. Test local : le bloc `run` sous bash produit bien l'annotation quand le seuil est abaissé ; sur les données actuelles, le couple le plus proche est à 8,6 % (résultats L1 J7 / article OL - Nice), donc aucune annotation. Le contrôle FP ↔ CDM reste manuel (commande locale) car il nécessite les deux dépôts.


### 3.106 Article « Ligue des Nations, journée 5 » (id 99) et mise à jour Euro 2028 — 13 novembre 2026

- **Article** `ligue-des-nations-2026-2027-resultats-journee-5-jeudi-12-novembre` (catégorie Euro, étiquettes `["Ligue des nations", "Euro 2028"]`) : **seulement les 8 résultats du jeudi 12 novembre** (Turquie 1-2 Belgique, Italie 3-1 France, Arménie 1-1 Chypre, Tchéquie 0-2 Espagne, Albanie 2-0 Finlande, Saint-Marin 0-2 Biélorussie, Angleterre 2-1 Croatie, Monténégro 2-1 Lettonie), tableau avec `<caption>`, leaders des groupes A1, C, I, J (classements des pages de groupe mises à jour en 3.102), suite du programme, lien vers l'Euro 2028 ; **les 18 autres résultats des 13 et 14 novembre n'ont pas été fournis** : l'article l'indique et sera complété. Vignette `ligue-des-nations-2026-2027-resultats-journee-5-jeudi-12-novembre.jpg`. Contrôle de chevauchement exécuté (script anti-doublon).
- **Mise à jour des pages Euro 2028 après Italie 3-1 France** (textes périmés « en tête du groupe A1 / 10 points après quatre matchs ») : `euro-2028.php` (carte France, section « La France de Zidane »), `euro-2028-les-equipes.php` (cartes France et Turquie), `euro-2028-qualifications.php` (section Bleus, FAQ HTML et JSON-LD), `ligue-des-nations-2026-2027.php` (ligne du 12 novembre, bilan après la 5e journée, date de mise à jour au 13 novembre).

- **Reel Facebook intégré à l'article Italie 3-1 France (13 novembre 2026)** : reel `1637848703891903` (iframe 267 x 476, `max-width:100%`) après l'introduction, avec lien nofollow vers la page Facebook.

### 3.107 Page hub evergreen « Ligue des Nations » et convention d'URL — 15 novembre 2026

- Création de `ligue-des-nations.php` (sans année) : édition en cours, fonctionnement, tableau des 14 groupes (équipes relues dans les pages de groupe), palmarès 2019-2025 (source Wikipédia), lien Euro 2028, FAQ 5 questions + JSON-LD, articles étiquetés « Ligue des nations ».
- Pages d'édition avec saison dans l'URL (`ligue-des-nations-2026-2027.php`, puis `-2028-2029`) ; URLs de groupes existantes inchangées (indexées).
- Liens vers le hub : pied de page, bloc d'accueil, `euro-2028.php` (nouvelle section `#ligue-des-nations` + puce), fils d'Ariane (Accueil › Ligue des Nations › 2026-2027 › Groupe X), `sitemap.php`. Convention notée dans `CLAUDE.md`.

### 3.108 Ligue des Nations journée 5 complète (13-14 novembre) et bandeau défilant Euro 2028 — 15 novembre 2026

- Résultats des 18 matchs des 13 et 14 novembre fournis par l'utilisateur (texte collé, sans source officielle citée) : contrôlés (cohérence points/buts, concordance avec les classements après J4 et avec les 18 affiches du programme, article 96) avant publication. Le groupe C1 du texte était confus ; groupes C (A3), I et J inchangés (déjà à jour). Groupes M et N : classements sur 3 à 4 matchs.
- Classements mis à jour : groupes B, D, E, F, G, H, K, L, M, N (`$classement`, `$date_maj_page`, meta « après la journée 5 »).
- Article id 99 réécrit : tous les résultats de la J5 (26 matchs, tableau du plus récent au plus ancien, leaders des 14 groupes) ; `date_maj` 15/11 ; slug conservé. Vignette inchangée (mentionne le 12 novembre).
- `euro-2028.php` : bandeau défilant (26 résultats, 110 s, pause au survol).

### 3.109 Page hub « CAN 2027 » (éliminatoires masculins) — 15 novembre 2026

- Constat : le filtre `/blog/?cat=CAN` fonctionne (3 articles CAN), mais il n'y avait ni page dédiée, ni lien de navigation, ni article sur la journée 3. L'audit externe collé par l'utilisateur disait le contraire et son tableau de scores (J1 à J3) mélangeait les journées et se contredisait (Égypte placée en groupe K, Angola - Soudan du Sud 1-0 ou 2-0) : **non publié**.
- Création de `can-2027.php` : en bref, classements des 12 groupes après la J2 (points, source Africa Top Sports croisée avec Le360), programme complet J3 et J4 (48 matchs, source Le360), articles CAN, FAQ + JSON-LD. Lien dans le pied de page, encadré « Dossier CAN 2027 » sur les articles CAN, `sitemap.php`.
- À faire quand les scores vérifiés seront fournis : résultats de la J3 (12 au 14 novembre), mise à jour des classements, article « journée 3 ».

- **15 novembre 2026, suite** : les 12 groupes de la CAN 2027 sont renseignés après la journée 3 (résultats, classements, calendrier jusqu'au 28 mars 2027) à partir des pages « Calendrier » de Foot Mercato collées par l'utilisateur (script de génération, 3 matchs joués par équipe contrôlés). Les horaires à venir sont ceux de la source (heure française probable, 1 h de plus que Le360). Articles « journée 3 » et mise à jour des anciens articles : à faire à la demande.

- **15 novembre 2026, page TV** : création de `droits-tv-can-2027.php` (programme beIN SPORTS du 9 novembre 2026 collé par l'utilisateur : 48 matchs des journées 3 et 4, heures françaises, chaînes beIN SPORTS 1, 2, MAX 5 et MAX 6 pour 9 matchs de la J3 ; aucune chaîne pour les autres, rien d'inventé). Kenya - Afrique du Sud (17/11, 17h) ajouté d'après Foot Mercato (absent de la liste beIN). Le tableau Le360 de `can-2027.php` (heures décalées d'une heure) est remplacé par un lien vers cette page. Lien aussi dans `droits-tv-football.php` et `sitemap.php`.

- **15 novembre 2026, TV CAN (suite)** : ajout à `droits-tv-can-2027.php` des droits (beIN SPORTS en France, abonnement ; beIN Mena en Afrique du Nord ; Canal+ en Afrique subsaharienne francophone, source Afrik-Foot du 23/09/2026) et des 17 matchs des journées 1 et 2 diffusés avec leur chaîne. Deux orientations domicile/extérieur divergentes entre Afrik-Foot et Foot Mercato (Mozambique - Sénégal, Tunisie - Botswana) : Foot Mercato retenu. Dates de la phase finale : 19 juin au 18 juillet 2027 (Wikipédia) ou 17 juillet (Afrik-Foot) : mention « à confirmer ».

- **15 novembre 2026, fin de la CAN 2027 vérifiée** : annonce officielle de la CAF (2 mai 2026) = match d'ouverture le samedi 19 juin 2027, finale le samedi 17 juillet 2027 ; journées 5 et 6 des éliminatoires du 22 au 30 mars 2027. `can-2027.php` corrigé (18 juillet de Wikipédia remplacé par 17 juillet ; Foot Africa donnait « 18 juin - 19 juillet », erroné). Le pays hôte de l'ouverture et de la finale reste à annoncer.

- **15 novembre 2026, article CAN id 100** : « Algérie 1-0 Togo » (CAN 2027, groupe I, J3, but de Bensebaini 76e sur passe de Hadj Moussa), rédigé à partir de la fiche Flashscore collée (score, buteur, stats) sans reprise de texte ; classement du groupe recalculé depuis les résultats ; vignette `eliminatoires-can-2027-algerie-togo-1-0-bensebaini.jpg` ; contrôle anti-doublon OK (< 10 %). Cartons et remplacements non repris (libellés Flashscore ambigus).

- **15 novembre 2026, article France id 101** : « Zidane dément tout clash avec Mbappé » (conférence de presse du 14 novembre avant France - Turquie), d'après le texte et la source Le Figaro fournis par l'utilisateur ; reformulé (citations limitées à quelques mots, lien Le Figaro en nofollow), forfait de Mbappé contre l'Italie (gêne aux ischio-jambiers) attribué au Figaro ; vignette `zidane-dement-clash-mbappe-france-turquie-ligue-des-nations.jpg`. Composition officielle non connue : non écrite.

- **15 novembre 2026, bandeau de l'accueil** : en tête les 3 derniers articles (« À LA UNE »), puis les 4 derniers scores de chaque compétition (L1, L2, L3, C1, C3, C4 depuis `data/matchs.json`, plus Ligue des Nations et CAN depuis `data/resultats-selections.json`, fichier saisi à la main : 26 résultats de la J5 de la LDN et 24 de la J3 de la CAN), triés du plus récent au plus ancien ; chaque élément renvoie vers sa page. **À mettre à jour dans `data/resultats-selections.json` après chaque journée LDN/CAN.**

- **15 novembre 2026, titre_court** : champ `titre_court` ajouté à `data/articles-index.json` (9 derniers articles) pour le bandeau de l'accueil ; règle ajoutée dans `CLAUDE.md` (à renseigner à chaque nouvel article, choisi sans demander, 35 à 48 caractères) avec la section « Bandeaux défilants » (sources et fichiers à mettre à jour : `data/resultats-selections.json`, `templates/can-ticker.php`, `$ldnResultats` d'`euro-2028.php`).

- **15 novembre 2026, bandeaux unifiés** : tous les bandeaux (L1, L2, L3, Euro 2028, CAN 2027, TV CAN, catégorie CAN du blog) passent par `templates/ticker-resultats.php` : 3 derniers articles de la compétition (`titre_court`) puis scores de la compétition. `templates/can-ticker.php` et la liste en dur d'`euro-2028.php` supprimés. Règle mise à jour dans `CLAUDE.md`.

- **15 novembre 2026, relecture des notes (md)** : `CLAUDE.md` et `README.md` remis en cohérence avec le site actuel (arborescence complète, `articles.json` remplacé par `articles-index.json` + `articles/`, catégories L3 / Conference / Actu, CAN 2027, `data/resultats-selections.json`, `templates/ticker-resultats.php`, scripts, contrôles CI avant déploiement, vignettes WebP / JPG, mention Ligue des Nations et CAN dans la procédure manuelle, date de mise à jour). Note : l'entrée « titre_court » ci-dessus cite encore `can-ticker.php`, supprimé ensuite (voir « bandeaux unifiés »).

- **15 novembre 2026, soir : journée 6 de la Ligue des Nations (8 matchs du dimanche)** : résultats fournis par l'utilisateur (France 2-1 Turquie, Belgique 4-1 Italie, Espagne 2-3 Angleterre, Croatie 2-1 Tchéquie, Finlande 7-2 Saint-Marin, Biélorussie 0-2 Albanie, Chypre 1-4 Monténégro, Lettonie 0-0 Arménie). Classements finaux recalculés (A1 : France 13, Belgique 12, Italie 10, Turquie 0 ; C : Angleterre 15 devant l'Espagne 15 à la différence de buts après confrontations directes à égalité ; I : Albanie 15, Biélorussie 10 devant la Finlande 10 aux confrontations directes ; J : Monténégro 16). Pages mises à jour : groupes A1, C, I, J, édition 2026-2027, Équipe de France, Euro 2028 (page principale, équipes, qualifications, pays hôtes), droits TV (ligne des Bleus), `data/resultats-selections.json` (bandeaux). Article id 102 (résultats J6, vignette générée, anti-doublon OK après suppression du tableau du programme restant) ; mises à jour des articles 90 et 97 (note de résultat). **Buteurs et détails du match France - Turquie non fournis : non écrits.** Il reste 18 matchs les 16 et 17 novembre (groupes B, D, E, F, G, H, K, L, M, N).

- **15 novembre 2026, article France id 103** : compte rendu de France 2-1 Turquie, rédigé à partir du texte de L'Équipe fourni par l'utilisateur (buts : Topçu csc 47e, Kroupi 80e, Bardakci 90e ; Özer 7 arrêts ; Restes remplace Maignan à la pause ; Pagis premier joueur du Paris FC en Bleu depuis 1973), entièrement reformulé, sans citation ; source mentionnée en bas d'article (sans lien) ; contrôle anti-doublon OK (< 10 %). Vignette générée. Liens vers ce compte rendu ajoutés sur `equipe-france.php`, l'édition 2026-2027 (buteurs), `droits-tv-football.php`, `euro-2028-qualifications.php`, et dans les articles 90, 97 et 102.

- **16 novembre 2026, forme « vs » dans les articles de match** : « France vs Turquie » ajouté (intertitre, meta, alt) à l'article id 103 ; intertitres « France vs Turquie » / « Italie vs France » ajoutés aux articles 90, 91 et 98 ; règle ajoutée dans `CLAUDE.md` (au moins une fois « A vs B », titre en « A - B »).

- **16 novembre 2026, Ligue des Nations J6 du lundi 16 novembre** : 10 scores fournis par l'utilisateur ajoutés à `data/resultats-selections.json` ; classements mis à jour dans les groupes B, E, K, L, M, N (groupe B : Allemagne, Pays-Bas et Grèce à 11 pts, ordre par différence de buts faute des confrontations directes, à vérifier) ; fiche Écosse corrigée dans `euro-2028-pays-hotes.php` ; article id 104 (`titre_court` « J6 : Allemagne 5-0 Pays-Bas, Suisse 4-0 Écosse », vignette JPG générée) ; notes de mise à jour sur les articles 96 et 102 ; liens du hub mis à jour. Restent les 8 matchs du 17 novembre.

- **17 novembre 2026, groupe B** : ordre Allemagne, Pays-Bas, Grèce confirmé par les classements officiels (captures de l'utilisateur, tous groupes A à N sauf F et G concordent) ; réserve sur le départage retirée de l'article id 104.

- **17 novembre 2026, article id 105 Angleterre - Espagne 3-2** : texte reformulé à partir d'un article fourni par l'utilisateur ; non repris car non vérifiés : lieu du match (Madrid), minute du but contre son camp (49e dans le texte, 47e dans notre compte rendu), qualification des Anglais pour les quarts, hypothèse d'un quart France - Espagne ; groupe nommé « C » comme sur le site (« A3 » dans la source). Titre court « Angleterre 3-2 Espagne : le choc du groupe C », vignette JPG générée, forme « Angleterre vs Espagne » en H2/meta/alt.

- **18 novembre 2026, fin de la phase de groupes de la Ligue des Nations (journée 6 du 17 novembre)** : 8 scores ajoutés à `data/resultats-selections.json` ; classements finaux des groupes D, F, G, H (groupe D : Norvège devant le Danemark à égalité de points grâce aux deux confrontations directes gagnées, 3-2 le 24/09 et 3-2 le 17/11) ; pages `euro-2028-portugal.php` (retard rattrapé : 1-4 contre le Danemark le 14/11, 3-2 au pays de Galles, 15 pts) et `euro-2028-pays-hotes.php` (pays de Galles, Irlande) ; article id 106 (`titre_court` « J6 : Galles 2-3 Portugal, Danemark 2-3 Norvège », vignette JPG, forme « Pays de Galles vs Portugal ») ; note de mise à jour sur l'article 104 ; liens du hub mis à jour. Tous les groupes de la Ligue des Nations sont terminés.

- **18 novembre 2026, article id 106** : vignette fournie par l'utilisateur (« ldn j6.png », Téléchargements) convertie en WebP 1200 × 675 (`ligue-des-nations-j6-resultats-marquants-15-17-novembre-2026.webp`, 201 Ko), l'ancienne vignette JPG supprimée ; section « Les résultats marquants du 15 au 17 novembre » (6 matchs) ajoutée ; texte du post Facebook fourni non repris tel quel (« qualification arrachée dans les derniers instants » non vérifié).

- **18 novembre 2026, CAN 2027 journée 4 (16 et 17 novembre)** : 24 scores ajoutés à `data/resultats-selections.json`, `can-2027.php` (classements, calendriers, textes « après la journée 4 ») et `droits-tv-can-2027.php`. Le texte collé (attribué à RFI, sans lien) ne comptait que 20 matchs et mélangeait les jours ; scores recoupés avec le tableau complet d'Afrik-Foot (cohérent avec les classements de la journée 3 de la page) et, pour Togo 3-0 Algérie et Soudan 2-4 Sénégal, avec plusieurs médias. Réserve : Éthiopie - Mozambique, noté 0-1 (victoire du Mozambique) d'après Afrik-Foot, alors que le texte collé l'inversait ; non confirmé par une seconde source. Aucune qualification annoncée (non vérifiée).

- **18 novembre 2026, article id 107 CAN 2027 : les six qualifiés** : texte reformulé à partir de L'Équipe (fourni par l'utilisateur) : Maroc, Sénégal, Cameroun, Mali, Bénin, Burkina Faso qualifiés après la journée 4, plus les trois pays hôtes ; groupes D, H, L (une seule place) ; 4 éliminés (Soudan du Sud, Somalie, Érythrée, Madagascar) selon L'Équipe ; lieu du match Niger - Maroc non repris (non fourni). Vignette JPG générée, lien source nofollow. `can-2027.php` mis à jour (9 qualifiés, 15 places restantes). Les confirmations de qualification annoncées plus tôt comme non vérifiées sont désormais couvertes par cette source.

- **18 novembre 2026, article id 107** : vignette fournie par l'utilisateur (« can qualifie.png ») convertie en WebP 1200 × 675 (`can-2027-qualifies-apres-journee-4.webp`), ancienne vignette JPG supprimée.

- **18 novembre 2026, article id 106** : reel Facebook 1133594452803271 intégré sous l'introduction (iframe + lien nofollow vers la page Facebook).

- **23 novembre 2026, Ligue 2 journée 13** : 7 scores ajoutés dans `data/matchs.json` (Red Star 2-1 Pau FC, Metz 2-1 Boulogne, Guingamp 1-3 Rodez, FC Annecy 4-2 Clermont, Nancy 1-0 Dijon, Laval 1-0 Montpellier, Reims 0-1 Saint-Etienne) ; Nantes - Grenoble déplacé au 23/11 à 20h45 (indiqué « Aujourd'hui » par la source), Sochaux - USL Dunkerque reste au 23/11 à 20h45 (à saisir après le match) ; journée 14 ajoutée (9 matchs, 4 au 7 décembre 2026, ids 9000692 à 9000700). Classement calculé automatiquement par `ligue-2.php`.

- **23 novembre 2026, Ligue 3 journée 13** : 8 scores ajoutés dans `data/matchs.json` (Amiens 2-1 Caen, Bastia 4-2 Villefranche Beaujolais, La Roche VF 2-1 Concarneau, AS Cannes 0-0 Aubagne, Quevilly 2-0 Valenciennes, Versailles 3-0 Bourg-Peronnas, Fleury 91 1-0 Rouen, Le Puy Foot 43 0-0 Paris 13 Atletico) ; Orleans - Thionville déplacé au 23/11 à 20h45 (« Aujourd'hui » dans la source), score à saisir après le match ; journée 14 ajoutée (9 matchs, 3 et 5 décembre 2026, ids 9000701 à 9000709). Classement calculé automatiquement par `ligue-3.php`.

- **23 novembre 2026, article id 108 Ligue 1 journée 11** : scores contrôlés dans `data/matchs.json` (n8n) ; l'utilisateur en avait fourni 8 sur 9 (Troyes 3-1 Le Havre du 20/11 absent du texte, ajouté d'après matchs.json) ; classement calculé par script (points, différence de buts, buts marqués ; vérifié sur la journée 10) ; aucun buteur cité (non fournis) ; reel Facebook 1017131568103364 intégré ; titre court « L1 J11 : le PSG gagne à Nice, Le Mans bat l'OM », vignette JPG générée, forme « Marseille vs Le Mans ».

- **23 novembre 2026, article id 108** : vignette fournie par l'utilisateur (« l1 j11.png », format vertical 941 × 1672) placée sur un fond flouté 1200 × 675, convertie en WebP (`ligue-1-j11-resultats-nice-psg-marseille-le-mans-2026.webp`) ; ancienne vignette JPG supprimée.

- **23 novembre 2026, article id 108** : vignette remplacée par la version 16:9 fournie (« l1 j11 blog.png ») convertie en WebP 1200 × 675 (`ligue-1-j11-blog-resultats-nice-psg-marseille-le-mans.webp`) ; version verticale sur fond flouté supprimée.

- **23 novembre 2026, série Ligue 3 : deux portraits de clubs (ids 109 et 110)** : AS Cannes (`as-cannes-ligue-3-portrait-club-dragons-croisette-2026-2027`) et Valenciennes (`valenciennes-ligue-3-portrait-club-athenes-du-nord-2026-2027`), faits en avance sur le calendrier du `todolist.md`. Faits tirés de Wikipédia (texte brut lu via l'API, passages seulement résumés écartés : site officiel de Cannes, finale 1933 « contre Rouen » en contradiction avec l'article Rouen, etc.), liens nofollow, classement et tableaux calculés depuis `data/matchs.json` (J13 du 21 novembre incluse), résultats du plus récent au plus ancien. Vignettes au modèle fixe « CLUB | LIGUE 3 » **sans logo** : les logos des deux clubs sont des marques déposées non libres (catégorie « Image non libre de logo » sur fr.wikipedia, introuvables sur Commons), donc non téléchargés sans accord de l'utilisateur. Cross-liens entre les deux portraits (Cannes - Valenciennes 2-1 le 31 octobre, barrages de 1993).

- **23 novembre 2026, portraits Ligue 3 mis à jour après la journée 13** : Aubagne (65), Bastia (79), Caen (81), Versailles (82), Amiens (88) et Rouen (89) : paragraphe « début de saison » réécrit d'après `data/matchs.json` (rang, points, bilan, buts), ligne de la J13 ajoutée en haut du tableau des résultats, captions « journées 1 à 13 », prochain match (J14 des 3 et 5 décembre), avis ajusté (Caen 5e, Versailles 3e, Rouen à quatre points du leader, Amiens dix matchs sans défaite, Aubagne 16e), `date_maj` à 2026-11-23 dans les articles et l'index. Cannes et Valenciennes (109, 110) étaient déjà à jour.

- **23 novembre 2026, portrait d'Aubagne (id 65)** : infos pratiques du marché aux santons et à la céramique 2026 ajoutées, reformulées d'après un texte fourni par l'utilisateur (14 novembre au 27 décembre, 10h-19h, fermé le 25 décembre, horaires adaptés le 24, entrée libre, animaux non admis, chalets d'artisans, crèches de Daniel Scaturro du 21 novembre au 3 janvier 2027) ; l'ancienne mention « 15 novembre au 28 décembre, à confirmer » est remplacée ; liens nofollow vers l'office de tourisme et la région.

- **24 novembre 2026, Ligue 2 et Ligue 3 journée 13** : scores de Nantes 1-0 Grenoble et Sochaux 2-3 Dunkerque (L2) et Orléans 1-0 Thionville (L3) du 23/11 saisis dans `data/matchs.json` ; article L2 id 111 (`ligue-2-journee-13-reims-asse-nancy-sochaux-2026-2027`, buteur Davitashvili attribué à beIN Sports d'après le titre de vidéo fourni, séries calculées : Nancy 7 victoires de suite, Sochaux 5 défaites de suite) et article L3 id 112 (`ligue-3-journee-13-la-roche-fleury-rouen-bastia-versailles-2026-2027`, premier article de journée L3, liens vers les 8 portraits) ; classements calculés par script (6 premiers + 4 derniers) ; vignettes JPG générées ; portrait d'Aubagne : phrase sur Orléans corrigée (14 points). Les autres portraits (déjà à jour J13) n'ont pas changé de rang avec le résultat d'Orléans - Thionville.

- **24 novembre 2026, article Real Madrid / Barça (id 113)** : `real-madrid-celta-vigo-2-1-mbappe-penalty-rate-barca-liga-2026`, catégorie Actu, texte fourni reformulé, reel Facebook 1021739516889802 intégré, vignette `real mbappe.png` convertie en WebP 1200x675. Statistique « 42 % de penaltys » non reprise (non vérifiable) ; penalty du 4 septembre et série de 9 victoires attribués à la presse espagnole.

- **24 novembre 2026, article blessure Désiré Doué (id 114)** : `blessure-desire-doue-rupture-ligament-croise-psg-nice-2026`, catégorie L1, mots-clés « blessure Désiré Doué », « combien de temps absent », « durée de guérison », « qui est blessé au PSG ». Sources : communiqué psg.fr, franceinfo, Foot Mercato, Eurosport, Culturap, France-Jeunes (CNews illisible, 403 : seul son titre est cité). Salaire (≈ 500 000 €/mois, aperçu IA Google) non repris car non vérifié. Aperçu IA « Doué = ischio-jambiers » obsolète (trêve de novembre). Vignette générée par script `vign-doue.ps1` (JPG 1200x675), sans photo du joueur. Durée d'absence à mettre à jour quand le PSG communiquera.

- **24 novembre 2026, SEO long terme CDM 2030 (suite à la décision « commencer maintenant sur le hub »)** : nouvelle page `coupe-du-monde-2030-qualifications.php` (6 hôtes qualifiés d'office, format 48 équipes vs 64 contesté, 42 places à jouer, calendrier provisoire, FAQPage, `$date_maj_page`), liée depuis `coupe-du-monde-2030.php` et ajoutée au sitemap. Seuls les faits établis sont affirmés ; répartition des places, format définitif et dates des éliminatoires signalés comme non confirmés par la FIFA (sources : Wikipédia FR, FootLégende, Rezo Nòdwès). À mettre à jour dès annonce officielle. Redirection 301 de coupe-du-monde-2030.com vers `https://football-passion.fr/coupe-du-monde-2030.php` créée le 24/11/2026 dans le panneau Hostinger (Domaines > DNS > Redirections ; propagation jusqu'à 48 h ; le https du domaine dépendra du certificat SSL de Hostinger).

- **25 novembre 2026, article CAN 2025 / verdict du TAS (id 115)** : `can-2025-tas-rend-titre-senegal-maroc-verdict-24-novembre-2026`, catégorie CAN, texte fourni reformulé et recoupé (France 24, Foot Mercato, Goal ; le PDF du communiqué du TAS cité par l'utilisateur est introuvable sur le disque, composition de la formation reprise du texte fourni). Corrections : Ulrich Haas est membre de la formation du TAS (pas arbitre de match, arbitre de la finale = Jean-Jacques Ndala) ; le Maroc « prend acte » mais annonce vouloir utiliser tous les recours, contact avec Haas présenté comme allégation de la FRMF ; chronologie (17/03 CAF, 25/03 appel, 08/10 audience) et frais (FRMF 2/3, CAF 1/3) attribués. Vignette remplacée le jour même par `can 2025 blog.png` (Téléchargements) convertie en WebP 1200x675 (`can-2025-senegal-recupere-titre-tas-annule-decision-caf.webp`), l'image générée par script `can-2025-tas-rend-titre-...jpg` supprimée. À mettre à jour si le Maroc saisit le Tribunal fédéral suisse.

### 8 decembre 2026 - Droits TV Ligue 1 : beIN Sports attributaire

- Nouvel article id 128 (droits-tv-ligue-1-bein-sports-remporte-appel-offres-2027-2032), sources : communiqué LFP cité par Made in Foot, franceinfo, Foot Mercato, Ouest-France.
- Mise à jour des articles 125 (nouvelle vignette, ancienne supprimée) et 83, et des pages droits-tv-ligue-1.php et droits-tv-football.php.
- Non annoncés à cette date : prix, distribution, avenir de Ligue 1+ et de la Ligue 3.

### 8 decembre 2026 - Ligue 2 : Rodez 0-1 Reims

- Score saisi dans matchs.json (source utilisateur) ; article L2 J14 complété (résultats, classement, vignette renouvelée).

### 13 decembre 2026 - Nouveau logo ecusson et article tirage des Bleues (dossier d'echange Muse)

- Logo ecusson FP (fourni via Google Drive) : en-tete, accueil, favicons, image Open Graph par defaut, logo du schema article ; slogan ajoute sur l'accueil.
- Article id 129, texte Muse reecrit apres verification (Eurosport, Flashscore, Sport Business Club, Wikipedia).

### 13 decembre 2026 - Page Coupe du monde feminine 2027

- Nouvelle page coupe-du-monde-feminine-2027.php (sitemap, hub coupe-du-monde.php, lien depuis l'article 129).
- A mettre a jour : barrages (fevrier-mars 2027), repartition TV M6, resultats pendant le tournoi (date_maj_page).

### 13 decembre 2026 - Mise a jour des fichiers md

- CLAUDE.md : echange avec Muse et suppression des fichiers apres publication ; charte-graphique.md : logo ecusson ; todolist.md.
- Fichiers de l'article Bleues supprimes de 04 - Articles (corbeille Drive).

### 13 decembre 2026 - Scores deposes par Muse

- Consignes de format deposees pour Krokmou ; taches planifiees football-passion-scores-soir et football-passion-scores-vendredi.

### 13 decembre 2026 - Europa League J6

- 18 scores du 10 decembre saisis dans data/matchs.json (donnes par l'utilisateur) ; J7 et J8 deja au calendrier. Conference du 10 decembre : scores a recevoir.

### 13 decembre 2026 - Ligue Conference J5

- 18 scores du 10 decembre saisis dans data/matchs.json (donnes par l'utilisateur) ; J6 du 17 decembre deja au calendrier.

### 13 decembre 2026 - Ligue 2 J15 et J16

- 8 scores de la J15 (11-12 decembre) saisis, Sochaux-Montpellier le 14 ; calendrier J16 ajoute (2 et 4 janvier 2027), donnes par l'utilisateur.

### 13 decembre 2026 - Verification des scores tous les soirs

- Tache football-passion-scores-soir passee a tous les jours 23h45 ; tache du vendredi desactivee ; consignes Krokmou mises a jour.

### 13 decembre 2026 - Suivi du taux de reussite des scores

- Nouveau fichier suivi-scores.md ; n8n note en todolist, on garde l'integration avec verification par Claude Code.

### 14 decembre 2026 - Scores Ligue 3 J15 (fichier de Muse)

- 9 scores des 10 et 12 decembre saisis dans data/matchs.json, recoupes avec globalsportsarchive.com ; 8 scores de L2 du meme fichier deja en ligne et identiques. suivi-scores.md complete.

### 15 decembre 2026 - Score L2 du lundi (fichier de Muse)

- Sochaux-Montpellier 0-0 (J15, 14/12) saisi dans data/matchs.json ; source non recoupee (sportytrader bloque les acces automatises). suivi-scores.md complete.

### 15 decembre 2026 - Page et article Coupe de France

- Demande de Muse (A-FAIRE-claude-code-page-coupe-de-france.md). Nouvelle page coupe-de-france.php (32 matchs des 32es de finale, calendrier de l'edition, tirage, FAQ), 32 matchs saisis dans data/matchs.json (competition CDF), categorie « Coupe de France », entree footer, sitemap, calendrier, archives, bandeau.
- Article id 130 coupe-de-france-32es-de-finale-programme (texte de Muse corrige : titre exact avec le programme des 32 matchs, mention France 3 retiree car non recoupee, tableaux avec legende et date, FAQ, sources). Verifie : Lens tenant du titre (finale 2026, 3-1 contre Nice), PSG 16 titres, Milizac-PSG au tirage. Horaires et chaines : donnees FFF transmises par Muse, page fff.fr inaccessible a mon controle.
- Consignes de scores completees (CDF, tirs au but, liste de 64 clubs) ; tache du soir mise a jour.

### 15 decembre 2026 - Encart Coupe de France sur l'accueil

- Encart ajoute dans index.php (avant Euro 2028), texte statique a mettre a jour a chaque tour (voir todolist).

### 16 decembre 2026 - Article finale intercontinentale PSG - Mamelodi Sundowns

- Article id 131 (categorie Actu) depuis le texte de Muse. Verifie par recherche web : date, heure, stade, M6 et beIN SPORTS, Sundowns - Palmeiras 0-0 puis 5-4 aux t.a.b. Retires faute de source : « premier match officiel face a un club sud-africain », premiere confrontation PSG-Sundowns, paragraphe Luis Enrique (article Le Figaro non retrouve).
- Vignette de Muse refusee (texte coupe sur les cotes, « Demain 17h » faux le jour J) : vignette refaite avec le generateur du site (JPG).
- A faire apres le match : ajouter le resultat dans l'article (date_maj).

### 16 decembre 2026 - Nouveau logo « FP dynamique »

- Demande de Muse (A-FAIRE-claude-code-logo-fp-dynamique.md). Logo detoure (cle de couleur sur le fond bleu nuit, PIL), favicons et icone mobile du pack, favicon.ico regenere (16/32/48), image de partage 1200x630 tiree du bandeau. header.php, index.php, blog/index.php et charte-graphique.md mis a jour. Anciens fichiers *ecusson* laisses dans images/charte-graphique/.

### 16 decembre 2026 (soir) - Resultat finale intercontinentale dans l'article 131

- Demande de Muse (A-FAIRE-claude-article-psg-mamelodi-resultat.md). Score 2-0 (Torres 44', Ndjantou 87') verifie par recherche web : Eurosport, beIN SPORTS, Culture PSG, Ouest-France, ESPN. Article mis a jour (titre, meta, extrait, contenu, FAQ, sources, lien reel Facebook), date_maj. Vignette verticale de Muse (bandes noires) non utilisee, remplacee par une vignette generee. Ancienne vignette retiree.

### 18 decembre 2026 - Scores Muse du 17/12 (Conference J6)

Fichier scores-europe-2026-12-17.md : 18 matchs de la J6 de la Ligue Conference integres dans data/matchs.json (score + FINISHED), recoupes avec dailybaku.az. Aucune instruction detectee. Le lecteur G: n'etait pas monte : fichier lu via le connecteur Google Drive.

### 18 decembre 2026 - Deux nouveaux portraits Ligue 3 (ids 132 et 133)

- `fleury-91-ligue-3-portrait-club-essonne-2026-2027` (Fleury 91 : 5e, 27 pts apres J15) et `concarneau-ligue-3-portrait-thoniers-ville-close-2026-2027` (Concarneau : 7e, 23 pts). Sources Wikipedia FR (clubs et villes) reformulees ; bilans, dom/ext, tableaux de resultats calcules depuis `data/matchs.json` (controles par assertions). Vignettes au modele fixe « CLUB | LIGUE 3 », sans logo ni score ; titre Concarneau en police 54 pt (`vign-l3-long.ps1`). Pas de prochain match indique : J16 pas encore dans les donnees. Les 8 portraits restants passent a 6.

### 20 decembre 2026 - Scores Muse Coupe de France (32es, 18 et 19/12)

Fichiers scores-coupe-de-france-2026-12-18.md (9 matchs) et -19.md (12 matchs) : 21 scores integres dans data/matchs.json (FINISHED, tab_dom/tab_ext pour les 5 seances de tirs au but), recoupes par moi avec peuple-vert.fr. `$date_maj_page` de coupe-de-france.php passe au 20/12. Aucune instruction detectee dans les fichiers. Le fichier scores-europe-2026-12-17.md etait deja integre (18/12) : identique, rien a modifier.

### 20 decembre 2026 - Trois articles Muse (ids 134, 135, 136) + point retire a l'OM

- Articles : `om-dncg-point-retire-pas-d-appel-mercato-hiver-2026-2027` (L1, sources AFP/Capitol et Le Meridional lues, RMC Sport inaccessible), `versailles-nantes-3-0-but-gag-dupe-coupe-de-france-2026-2027` (Coupe de France ; sources FC Nantes, Tribune Nantaise, Le Sport a Nantes), `ligue-3-coupe-de-france-32es-de-finale-versailles-cannes-rouen-2026-2027` (Coupe de France ; resultats verifies dans data/matchs.json, dimanche 20/12 presente comme a jouer).
- Vignettes de Muse refusees (OM : carre avec bandes noires ; Versailles et L3 : meme fichier, titre coupe en haut) : 3 vignettes regenerees 1200x675, texte a 60 px des bords (`vign-spec.ps1`).
- Affirmations de Muse non retenues faute de source : « pressé par un attaquant versaillais » et « une des plus grosses boulettes de l'histoire » (beIN).
- `ligue-1.php` : ajout de `$penalitesPoints` (OM -1 point, DNCG 17/12/2026) pour que le classement affiche 26 points comme dans l'article.
- Scores Conference 17/12 et Coupe de France 18-19/12 : deja integres (voir entrees precedentes). Dimanche 20/12 : pas encore de fichier.

### 20 decembre 2026 (soir) - Scores 32es du dimanche + tirage des 16es

- scores-coupe-de-france-2026-12-20.md : 11 matchs integres dans data/matchs.json (FINISHED, Lyon-Nancy 4-1 t.a.b.). Recoupes eurofootnews / peuple-vert par Muse. Lens qualifie : Lens - Auxerre.
- Tirage des 16es : 16 affiches ajoutees dans coupe-de-france.php (tableau $tirage16). Sources : Flashscore, Eurosport, Foot Mercato. Divergences gardees telles quelles : ordre domicile/exterieur pour Nimes-Montpellier et Reims-Versailles ; Clermont ou Red Star (recours en cours). Dates : week-end des 9 et 10 janvier 2027 (Flashscore 8-10), horaires inconnus. Sochaux = L2 (3 sources, donnees du site).
- Article L3 en Coupe mis a jour (Concarneau et Versailles en 16es, 7 clubs de L3 elimines) ; articles Versailles-Nantes et OM : phrases de suite mises a jour. Teaser accueil mis a jour.

### 21 decembre 2026 - Page newsletter, article mercato, programme de la reprise

- Page `newsletter.php` creee (meme endpoint `newsletter-subscribe.php`, Brevo, pas de changement d'outil). Lien « Newsletter » ajoute dans le menu (header.php), la colonne Navigation du pied de page et le sitemap. Le bloc d'inscription du pied de page (present sur TOUTES les pages, pas seulement l'accueil) est remplace par un bandeau « Recevoir la newsletter » qui renvoie vers la page.
- Article mercato id 137 (`mercato-hiver-2027-ligue-1-dossiers-psg-om-ol-monaco-le-havre`) : sources lues (actu-football, BeFootball/OneFootball x3, footballclubdemarseille, actufoot). Non repris : « Maza » (absent de toutes les sources) ; propos de Lorenzi (aucune citation). Le Havre : retrogradation « conservatoire » (levable selon la presse) et non definitive. Vignette de Muse conforme, reutilisee. A mettre a jour pendant le mercato (1er janvier - 1er fevrier 2027).
- Programme : seul Metz - Nancy (L2) change dans matchs.json (samedi 2/1 14h00 -> lundi 4/1 20h45, selon Muse : sport.fr, kicker.ch, engagespourmetz.fr, non relus car bloques ; une page agregateur donne 14h45). Paris FC - Le Havre (3/1 17h15) et Annecy - Saint-Etienne (4/1 20h45) etaient deja bons.

### 22 decembre 2026 - Deux portraits Ligue 3 : Quevilly (id 138) et Le Puy (id 139)

- Articles `quevilly-ligue-3-portrait-finaliste-coupe-france-2012-2026-2027` et `le-puy-ligue-3-portrait-club-velay-2026-2027` (categorie L3). Sources : Wikipedia (clubs et villes) ; stade Charles-Massot (Espaly-Saint-Marcel, ~4 800 places) selon FotMob et Soccerway. Chiffres de la saison calcules depuis data/matchs.json (15 journees, 10e Quevilly 20 pts, 11e Le Puy 19 pts), controles par assertions.
- Non repris : couleurs du Puy (aucune source) ; date de fondation 1903 (un site de resultats) contredit Wikipedia (1941) : Wikipedia retenue et attribuee. Wikipedia indique « Ligue 3 depuis 2025-2026 » pour Le Puy : ecarte (incoherent avec nos donnees, premiere saison de la L3 en 2026-2027).
- Vignettes generees (vign-l3b.ps1, sans logo : aucun logo officiel disponible, jamais de logo genere). Restent a faire : Bourg-Peronnas, Paris 13 Atletico, Thionville, Villefranche Beaujolais.

- **26 décembre 2026, 3 demandes Muse (Drive 05)** : (1) `data/matchs.json` : Reims - Laval (L2 J16, id 9000734) passé du 2/1 19h00 au lundi 4/1/2027 20h45, chaîne beIN SPORTS 3 (LFP, 16/12/2026) ; Metz - Nancy déjà correct. (2) Article id 140 `endoume-bourg-peronnas-1-0-coupe-de-france-32es-de-finale-2026-2027` (cat. Coupe de France) : Endoume (R1) 1-0 Bourg-Péronnas (L3), Mangoni 90e, 16es contre l'OL (9-10/1/2027) ; passe de Bosca = déduite de la fiche OneFootball (non étiquetée), formulée avec réserve ; sources FCM, QuatreTroisTrois, OneFootball, Sky Sports ; vignette de Muse (webp 1200x675). (3) Article id 141 `om-harit-kondogbia-pas-de-prolongation-mercato-hiver-2027` (cat. L1) présenté comme informations de presse (L'Équipe) ; buts/passes d'Harit du post Facebook NON repris (absents des sources) ; salaire d'Harit attribué à Foot Marseille, celui de Kondogbia à L'Équipe (enquête d'avril) ; vignette de Muse. Validation et anti-doublons OK.

- **26 décembre 2026, mise à jour page Coupe de France (16es)** : `coupe-de-france.php` : horaires des 16es (vendredi 8 au dimanche 10 janvier 2027) repris du programme publié par psg.fr (source unique, présenté « à confirmer par la FFF » ; tv-direct du 21/12 parlait encore de prévisionnel) ; Thaon - OM aussi sur France Télévisions ; recours Red Star rejeté le 22/12 par la commission fédérale (fflose.com, source unique) donc Clermont - Le Mans, 6-1 homologué ; `date_maj_page` 2026-12-26 ; bannière `index.php` « du 8 au 10 janvier » ; article Endoume (id 140) corrigé (OL le vendredi 8/1 à 21h) avec `date_maj`. Page Ligue 3 contrôlée : à jour (J15, 12/12) ; programme J16 non publié.

- **26 décembre 2026, quatre portraits Ligue 3 (ids 142 à 145)** : Bourg-Péronnas, Paris 13 Atlético, Thionville, Villefranche Beaujolais (catégorie L3, slugs `*-ligue-3-portrait-club-*-2026-2027`). Sources : Wikipédia (clubs, stades, villes), attribuées dans le texte ; classement après J15 recalculé depuis `data/matchs.json`. Non repris : couleurs de Villefranche (aucune source fiable, mention explicite dans l'article). Vignettes 1200x675 sans logo (`vign-l3c.ps1`). Bloc « articles liés » du blog actif sur ces pages. Reste à faire : mise à jour des 18 portraits avec la J16 après la reprise (16 janvier 2027).

- **26 décembre 2026, ménage et maillage** : article mercato id 137 : lien vers l'article OM Harit/Kondogbia (id 141), `date_maj` 2026-12-26 ; `.gitignore` : `_fb/` et brouillon `qui-sera-meilleur-congolais…json` ; `todolist.md` : point de situation en tête. Programme officiel FFF des 16es de finale : non trouvé, horaires psg.fr conservés.

- **26 décembre 2026, règle « À lire aussi »** : ajout de l'étape 3 « Maillage interne » à la procédure obligatoire de nouvel article (`CLAUDE.md`) : 1 à 3 liens internes « À lire aussi » dans le texte + lien retour depuis 1 ou 2 articles proches.

- **29 décembre 2026, feu vert lots A et B (Muse)** : A1 `data/matchs.json` Reipertswiller-Lens corrigé (Lens 2-0, score inversé, id 9000768) ; A2 `calendrier.php`, `europa-league.php`, `conference-league.php` : les matchs « à venir » dont la date est passée sans score (36 tours préliminaires d'août) ne s'affichent plus, la reprise des 2-4 janvier remonte ; A3 pied de page : Instagram @football.passion.fr ; A4 bloc Black Friday retiré de `droits-tv-ligue-1.php` et `droits-tv-football.php` (Pass Ligue 1 à 19,99 €/mois, 2 écrans, engagement 12 mois) ; A5 16 matchs des 16es de finale ajoutés à `data/matchs.json` (ids 9000769 à 9000784, horaires psg.fr, Clermont-Le Mans samedi 9 janvier 15h). B6 `templates/partage-article.php` (Facebook, X, WhatsApp, copier le lien) en fin d'article ; B7/B8 `templates/newsletter-encart.php` (accroche « Résultats et mercato, avec fair-play » + boutons Suivre Facebook et Instagram) sur l'accueil et en fin d'article.

- **29 décembre 2026, GSC (relevé fourni par l'utilisateur)** : constats : requêtes de marque (« football passion », 374 impressions, position 6,3, CTR 4,8 %) ; « désiré doué blessure combien de temps » (685 impressions, position 8,5, CTR 0,7 %) ; « classement Espagne - Angleterre » (831 impressions, CTR 0,1 %) ; « Ligue 1+ connexion simultanée / partage » (plus de 300 impressions cumulées, 1 clic). Action : réécriture du `meta_title`/`meta_desc` de 3 articles (ids 114 Doué, 23 partage Ligue 1+, 105 Angleterre-Espagne), `date_maj` 2026-12-29. Pas de contenu inventé ; suivi du CTR au prochain relevé GSC (dans 15 jours).

- **31 décembre 2026, priorités du point du 28/12 (« fait tout »)** : nouvelle page `resultats-du-week-end.php` (fenêtre vendredi-lundi calculée en Europe/Paris, scores FINISHED de `data/matchs.json`, sitemap) ; bloc « Vu sur Facebook et Instagram » (`templates/reels-recents.php`, alimenté par `data/reels.json`, vide pour l'instant, rien n'est affiché sans entrée) ; liens « Résultats » et « Mercato » dans l'en-tête et le pied de page ; 404 avec les 3 derniers articles. Déjà existants et non refaits : classements L1/L2/L3 (pages compétitions), données structurées, sitemap dynamique, calendrier des prochains matchs. Dépôt d'attentes pour Krokmou : `A-FAIRE-krokmou-ce-que-claude-code-attend-2026-12-31.md` (Drive 05).

- **1er janvier 2027, article id 146 « Coupe de France, les 16es arrivent : les petits rêvent d'exploit »** (demande Jérôme/Krokmou, Drive 05) : programme officiel FFF des 16es intégré (`data/matchs.json` : Nîmes–Montpellier avancé au vendredi 8 à 20h45, Thaon–OM « France 3 et beIN SPORTS »), mentions « à confirmer » retirées de `coupe-de-france.php` (date_maj 2027-01-01, tirage des 8es dimanche 10 janvier 20h-20h30) et de l'article Endoume (id 140) ; vignette fournie 1200×675 ; liens retour depuis id 140 et id 133 (Concarneau) et depuis la page Coupe ; validate-data et check-duplicate OK.

*Dernière mise à jour : 1er janvier 2027*
