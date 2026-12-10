# WP Stage 2026 — comprendre le thème

Thème WordPress custom du rapport de stage d’Elisa Bouchouieff, porté depuis l’intégration statique
`Travaux/WP-Stage_static/Correction_Etienne` (Bootstrap 5.3 + Sass). Éditeur classique, champs ACF (version gratuite).

Ce document s’adresse à Elisa : il explique **le vocabulaire**, **comment WordPress choisit un fichier**,
**comment les fichiers PHP s’assemblent**, puis **à quoi servent les CPT et ACF**. La partie
[Démo](#7-démo--ajouter-un-sous-titre-aux-articles) se suit pas à pas, et la partie [Debug](#9-debug--méthode)
sert de méthode quand quelque chose ne marche pas.

📄 **Le guide de correction pas à pas (PDF)** : <https://el-cassegrain.github.io/correction-theme-wp-stage/>
— à suivre dans l’ordre, en prenant des notes.

Sommaire

0. [Récupérer et installer le thème](#0-récupérer-et-installer-le-thème)
1. [Le vocabulaire](#1-le-vocabulaire)
2. [L’architecture du thème](#2-larchitecture-du-thème)
3. [PHP : comment les fichiers s’assemblent](#3-php--comment-les-fichiers-sassemblent)
4. [La hiérarchie des templates](#4-la-hiérarchie-des-templates)
5. [Les CPT (custom post types)](#5-les-cpt-custom-post-types)
6. [ACF (Advanced Custom Fields)](#6-acf-advanced-custom-fields)
7. [Démo : ajouter un sous-titre aux articles](#7-démo--ajouter-un-sous-titre-aux-articles)
8. [Exemple : l’en-tête « cover » des articles et des projets](#8-exemple--len-tête--cover--des-articles-et-des-projets)
9. [Debug : méthode](#9-debug--méthode)
10. [Passer le site local en HTTPS (« Non sécurisé »)](#10-passer-le-site-local-en-https--non-sécurisé-)
11. [Référence : installation, réglages, contenu de démo](#11-référence)

---

## 0. Récupérer et installer le thème

Sans Git, en 6 étapes (le détail, clic par clic, est à l’étape 0 du guide PDF) :

1. Local > clic droit sur ton site > **Export** : sauvegarde avant tout.
2. Sur la page du dépôt GitHub : bouton vert **&lt;&gt; Code** > **Download ZIP**, puis clic droit sur le zip > **Extraire tout…**
3. Renommer le dossier qui contient directement `style.css` en **`wp-stage-correction`**.
4. Local > **Go to site folder** > `app/public/wp-content/themes/` : y coller le dossier.
5. Admin > Extensions > Ajouter : installer et activer **Advanced Custom Fields** (WP Engine), **Classic Editor**, **Query Monitor**.
6. Apparence > Thèmes : activer **WP Stage 2026**, puis Réglages > Permaliens > **Enregistrer**.

Ensuite, le contenu de démo (Local > clic droit > **Open site shell**) :

```bash
wp eval-file wp-content/themes/wp-stage-correction/tools/demo-content.php
wp eval-file wp-content/themes/wp-stage-correction/tools/demo-images.php
```

Avec Git (plus tard) : `git clone https://github.com/El-Cassegrain/correction-theme-wp-stage.git wp-stage-correction`
dans le dossier `themes`.

---

## 1. Le vocabulaire

Les mots de WordPress ne correspondent pas toujours au sens courant. Ceux du thème :

| Mot | Ce que c’est | Dans ce thème |
|---|---|---|
| **Thème** | Dossier dans `wp-content/themes/` qui décide de l’**affichage**. Le contenu, lui, est en base de données. | `wp-stage/` |
| **Template** (modèle) | Fichier PHP qui affiche **un type de page** entier. | `single.php`, `page.php`, `home.php`… |
| **Template part** | Morceau de template réutilisé par plusieurs templates. | `template-parts/card-journal.php` (une carte d’article) |
| **Post** (article) | Contenu daté, classé par catégories. Chez nous : une entrée du **journal de bord**. | onglet *Articles* de l’admin |
| **Page** | Contenu fixe, sans date ni catégorie. | Accueil, À propos, Crédits… |
| **CPT** (*custom post type*) | Un **nouveau type de contenu**, à côté des articles et des pages. | `projet` (le portfolio), onglet *Projets* |
| **Taxonomie** | Une façon de **classer** des contenus. Les catégories en sont une. | `type_projet` (Application web, WordPress, Design) |
| **Terme** | Une valeur d’une taxonomie. | « Application web » |
| **Single** | La page d’**un seul** contenu. | `single.php` (un article), `single-projet.php` (un projet) |
| **Archive** | La page qui **liste** plusieurs contenus. | `archive-projet.php` (/portfolio/), `archive.php` (une catégorie) |
| **Front page** | La page d’accueil du site (`/`). | `front-page.php` |
| **Home** | ⚠️ Pas l’accueil ! C’est la page qui liste **les articles** (Réglages > Lecture > *Page des articles*). | `home.php` = le journal de bord |
| **La Boucle** (*The Loop*) | Le code qui parcourt les contenus de la page (`while ( have_posts() ) : the_post();`). Sur une single, un seul tour : `the_post();`. | `single.php` ligne 14 |
| **Image mise en avant** / **image à la une** / *featured image* / *thumbnail* | Trois noms pour la même chose : l’image principale d’un contenu. | `has_post_thumbnail()`, `the_post_thumbnail()` |
| **Extrait** (*excerpt*) | Résumé court d’un contenu. | chapô des projets, texte des cartes |
| **Slug** | Le nom d’un contenu dans l’URL. | `a-propos` dans `/a-propos/` |
| **Permalien** | L’URL complète d’un contenu. | `get_permalink()`, `the_permalink()` |
| **Hook** | Un « point d’accroche » où WordPress te laisse exécuter ton code. Deux sortes : **action** (faire quelque chose à un moment) et **filtre** (modifier une valeur). | `add_action( 'init', … )`, `add_filter( 'excerpt_length', … )` |
| **Enqueue** | Déclarer un CSS/JS pour que WordPress l’ajoute dans `<head>` ou avant `</body>`. On n’écrit jamais `<link>` à la main. | `inc/setup.php` |
| **Champ ACF** | Un champ de saisie ajouté dans l’admin (texte, image, lien…). | « Semaine du stage » sur les articles |
| **Groupe de champs ACF** | Un ensemble de champs, affiché sur certains écrans d’édition (sa *location*). | « Journal de bord », « Étude de cas »… |

### Les noms de fonctions : `the_…` contre `get_the_…`

C’est la règle qui évite la moitié des bugs d’affichage :

```php
the_title();               // AFFICHE le titre (fait l'echo pour toi)
$titre = get_the_title();  // RENVOIE le titre, sans rien afficher → à toi de faire echo
echo esc_html( $titre );   // … en l'échappant
```

Même logique pour `the_permalink()` / `get_permalink()`, `the_excerpt()` / `get_the_excerpt()`, etc.

### Le préfixe `wp_stage_`

Toutes les fonctions et variables du thème commencent par `wp_stage_` (`wp_stage_field()`, `$wp_stage_week`).
WordPress et les extensions partagent le même espace de noms PHP : sans préfixe, une fonction `field()`
pourrait entrer en conflit avec celle d’une extension et casser le site.

---

## 2. L’architecture du thème

```
wp-stage/
├── style.css                 ← carte d'identité du thème (nom, version). Aucun style dedans.
├── functions.php             ← exécuté à chaque page : il charge les fichiers de inc/
│
├── inc/                      ← la « logique » : du PHP qui ne produit pas de HTML directement
│   ├── setup.php             supports, menus, chargement CSS/JS, <title>, meta description
│   ├── post-types.php        CPT « projet » + taxonomie « type_projet »
│   ├── acf-fields.php        tous les champs ACF, déclarés en PHP
│   ├── template-tags.php     petites fonctions d'affichage réutilisées (fil d'Ariane, titres, dates…)
│   ├── menus.php             classes Bootstrap ajoutées aux menus
│   ├── class-wp-bootstrap-navwalker.php   sous-menus en dropdown Bootstrap
│   └── contact.php           traitement du formulaire de contact
│
├── header.php / footer.php   ← haut et bas de TOUTES les pages
├── front-page.php            ← les TEMPLATES : un fichier par type de page (voir § 4)
├── home.php, archive.php, single.php, page.php, page-a-propos.php …
├── single-projet.php, archive-projet.php, taxonomy-type_projet.php
├── 404.php, index.php
│
├── template-parts/           ← morceaux réutilisés (cartes, carrousel, modale, SVG)
├── assets/
│   ├── css/main.css          CSS compilé depuis le Sass du projet statique : NE PAS modifier à la main
│   ├── css/theme.css         CSS propre à WordPress (ce que Bootstrap ne sait pas faire) : c'est ici qu'on écrit
│   ├── js/main.js
│   └── vendor/bootstrap/
└── tools/                    ← scripts de contenu de démo (jamais chargés par le site)
```

**La règle à retenir** : un **template** décide *quelle page* on affiche, un **template part** évite de copier-coller
un bloc, et **`inc/`** contient ce qui *configure* WordPress (types de contenu, champs, CSS…).

### Correspondance avec le site statique

| Page statique | Template |
|---|---|
| `index.html` | `front-page.php` (+ `template-parts/gallery-carousel.php`) |
| `a-propos.html` | `page-a-propos.php` (modèle « À propos ») |
| `journal.html` | `home.php`, `archive.php` → `template-parts/journal-list.php` |
| `journal-article.html` | `single.php` |
| `portfolio.html` | `archive-projet.php`, `taxonomy-type_projet.php` |
| `portfolio-projet.html` | `single-projet.php` |
| `credits.html`, `mentions-legales.html` | `page.php` (contenu dans l’éditeur, onglet Texte) |
| `plan-du-site.html` | `page-plan-du-site.php` (généré automatiquement) |
| `404.html` | `404.php` |
| header / footer / modale | `header.php`, `footer.php`, `template-parts/contact-modal.php` |

---

## 3. PHP : comment les fichiers s’assemblent

### `require` / `include` : coller un fichier dans un autre

PHP peut exécuter un autre fichier comme si son code était écrit à cet endroit :

| Instruction | Si le fichier manque | Si on l’appelle deux fois |
|---|---|---|
| `include 'x.php'` | simple avertissement, la page continue | le fichier est relu |
| `require 'x.php'` | **erreur fatale**, la page s’arrête | le fichier est relu |
| `require_once 'x.php'` | erreur fatale | **chargé une seule fois** |

`functions.php` utilise `require_once` : les fichiers de `inc/` sont indispensables (sans eux le site casse,
autant le savoir tout de suite) et ne doivent être chargés qu’une fois (sinon PHP dirait qu’une fonction
est déclarée deux fois).

```php
// functions.php
foreach ( [ 'setup', 'post-types', 'class-wp-bootstrap-navwalker', 'menus', 'template-tags', 'acf-fields', 'contact' ] as $wp_stage_file ) {
	require_once get_template_directory() . '/inc/' . $wp_stage_file . '.php';
}
```

`get_template_directory()` renvoie le chemin du dossier du thème sur le disque
(`C:/Users/…/themes/wp-stage`). Pour une **URL** (CSS, image), on utilise `get_theme_file_uri()`.

### Les versions WordPress de `include`

Dans les templates, on n’écrit jamais `include 'header.php'`. WordPress fournit des fonctions qui font
l’include **et** laissent les extensions intervenir :

| Fonction | Fichier chargé |
|---|---|
| `get_header()` | `header.php` |
| `get_footer()` | `footer.php` |
| `get_template_part( 'template-parts/card-projet' )` | `template-parts/card-projet.php` |
| `get_template_part( 'template-parts/card-journal', null, [ 'heading' => 'h3' ] )` | idem, en lui passant des données, lues dans le fichier via `$args['heading']` |

### Le chemin d’une page, du début à la fin

Quand on ouvre `http://elisa.local/on-branche-supabase/` :

```
1. WordPress démarre, charge les extensions (ACF…) puis functions.php → tous les fichiers de inc/
      → les hooks sont enregistrés : « à l'init, déclare le CPT », « à l'enqueue, ajoute main.css »…
2. WordPress lit l'URL et interroge la base : « c'est l'article on-branche-supabase »
3. Hiérarchie des templates (§ 4) → il choisit single.php
4. single.php s'exécute :
      get_header()   → header.php → wp_head() imprime <title>, les CSS, la meta description
      the_post()     → l'article devient le « contenu courant » : get_the_title(), get_field()… le visent
      … HTML de la page …
      get_footer()   → footer.php → wp_footer() imprime les JS
```

### Mélanger PHP et HTML dans un template

```php
<?php if ( $wp_stage_week ) : ?>                       ← PHP : une condition
	<li>Semaine <?php echo esc_html( $wp_stage_week ); ?></li>   ← HTML, avec une valeur PHP échappée
<?php endif; ?>
```

- La syntaxe `if … : … endif;` (avec deux-points) est faite pour les templates : plus lisible que des `{ }` au
  milieu du HTML.
- **Toujours échapper ce qu’on affiche** : `esc_html()` pour du texte, `esc_url()` pour un lien,
  `esc_attr()` pour un attribut HTML. Sans ça, un `<` saisi dans l’admin casse la page (ou pire, injecte du code).

### Les hooks : brancher son code sur WordPress

Les fichiers de `inc/` ne font presque rien tout de suite : ils déclarent des fonctions puis disent
*quand* WordPress doit les appeler.

```php
function wp_stage_register_post_types() {
	register_post_type( 'projet', [ … ] );
}
add_action( 'init', 'wp_stage_register_post_types' );  // « au moment init, appelle ma fonction »

add_filter( 'excerpt_length', fn() => 24 );            // « quand tu calcules la longueur des extraits, renvoie 24 »
```

---

## 4. La hiérarchie des templates

Pour chaque URL, WordPress **essaie une liste de noms de fichiers, du plus précis au plus général**, et prend
le **premier qui existe** dans le thème. `index.php` est le filet de sécurité final : il existe toujours.

C’est pour ça que le **nom d’un fichier est une instruction** : renommer `single-projet.php` en `projet.php`
suffit pour que WordPress ne l’utilise plus.

### Les cas de ce site

| URL | Ce que c’est | Fichiers essayés, dans l’ordre (✅ = celui qui existe) |
|---|---|---|
| `/` | page d’accueil | ✅ `front-page.php` |
| `/journal-de-bord/` | page des articles | ✅ `home.php` → `index.php` |
| `/on-branche-supabase/` | un article | `single-post-on-branche-supabase.php` → `single-post.php` → ✅ `single.php` |
| `/portfolio/tableau-de-bord/` | un projet (CPT) | `single-projet-tableau-de-bord.php` → ✅ `single-projet.php` |
| `/portfolio/` | archive du CPT | ✅ `archive-projet.php` |
| `/type-de-projet/wordpress/` | un terme de taxonomie | `taxonomy-type_projet-wordpress.php` → ✅ `taxonomy-type_projet.php` |
| `/category/missions-annexes/` | une catégorie | `category-missions-annexes.php` → `category-12.php` → `category.php` → ✅ `archive.php` |
| `/a-propos/` | une page | *modèle choisi dans l’admin* ✅ `page-a-propos.php` |
| `/plan-du-site/` | une page | ✅ `page-plan-du-site.php` (trouvé grâce au **slug**) |
| `/credits/` | une page | `page-credits.php` → `page-7.php` → ✅ `page.php` |
| `/nimporte-quoi/` | introuvable | ✅ `404.php` |

(`12` et `7` sont des exemples d’ID.)

### Les trois pièges

1. **`home.php` n’est pas l’accueil.** C’est la liste des articles. L’accueil est `front-page.php`.
2. **Deux façons de cibler une page précise :**
   - par son **slug** : `page-plan-du-site.php` est utilisé automatiquement pour la page dont le slug est
     `plan-du-site` (si on change le slug, le template n’est plus utilisé !) ;
   - par un **modèle** : `page-a-propos.php` commence par `Template Name: À propos`. Il apparaît alors dans
     *Attributs de la page > Modèle* et peut être choisi pour n’importe quelle page. Un modèle choisi passe
     avant tout le reste.
3. **CPT : le nom du fichier reprend le nom technique**, pas l’URL. Le CPT s’appelle `projet` (son URL est
   `/portfolio/`), donc : `single-projet.php` et `archive-projet.php`, pas `single-portfolio.php`.

Schéma complet : <https://developer.wordpress.org/themes/basics/template-hierarchy/>

> 💡 Pour savoir **quel fichier** affiche la page en cours : extension **Query Monitor**, menu « Template »
> dans la barre d’admin. Indispensable pour débugger.

---

## 5. Les CPT (custom post types)

### Pourquoi

Les projets du portfolio ne sont **pas des articles** : pas de date à afficher, pas de catégories du journal,
des champs à eux (rôle, outils, liens…), leur propre liste (`/portfolio/`) et leur propre mise en page. Si on
les rangeait dans *Articles*, ils se mélangeraient au journal de bord.

Un CPT crée un **nouveau type de contenu** avec son menu dans l’admin (*Projets*), ses URL et ses templates.

### Comment (`inc/post-types.php`)

```php
register_post_type(
	'projet',                         // nom technique : sert dans les noms de fichiers et les requêtes
	[
		'label'       => 'Projets',       // nom dans le menu de l'admin
		'public'      => true,            // visible sur le site
		'has_archive' => 'portfolio',     // crée la liste /portfolio/ → archive-projet.php
		'rewrite'     => [ 'slug' => 'portfolio' ],   // URL d'un projet : /portfolio/mon-projet/
		'menu_icon'   => 'dashicons-portfolio',
		'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt' ],  // les zones de l'écran d'édition
	]
);

register_taxonomy( 'type_projet', 'projet', [ … ] );  // une « catégorie » réservée aux projets
```

### Récupérer des projets ailleurs que sur leurs pages

```php
$projets = new WP_Query( [ 'post_type' => 'projet', 'posts_per_page' => 3 ] );
while ( $projets->have_posts() ) : $projets->the_post();
	get_template_part( 'template-parts/card-projet' );
endwhile;
wp_reset_postdata();  // ← obligatoire : rend la main au contenu « principal » de la page
```

> ⚠️ **Après toute modification de `post-types.php` : Réglages > Permaliens > Enregistrer.**
> Sinon WordPress ne connaît pas les nouvelles URL et `/portfolio/` renvoie une 404.

---

## 6. ACF (Advanced Custom Fields)

### Pourquoi

L’éditeur de WordPress donne **une seule grande zone de texte**. Or la maquette a des blocs structurés :
une semaine de stage, une liste de compétences, des chiffres clés, une galerie… Si on mettait tout dans
l’éditeur, il faudrait taper du HTML et la mise en page casserait au premier oubli.

ACF ajoute des **champs de saisie dédiés** dans l’admin. Le template récupère chaque valeur et la place
où il faut. Bilan : le contenu est saisi dans l’admin et la mise en page vit dans le code.

### Où sont déclarés les champs

Dans **`inc/acf-fields.php`**, en PHP, et **pas** dans *ACF > Groupes de champs* : ils sont versionnés
avec le thème et ne se perdent pas d’un site à l’autre.
⚠️ Conséquence : **ils n’apparaissent pas dans le menu ACF** de l’admin, mais bien dans les écrans d’édition.

Un groupe = un titre, des champs, et une **location** (sur quels écrans il s’affiche) :

```php
acf_add_local_field_group(
	[
		'key'      => 'group_wp_stage_article',
		'title'    => 'Journal de bord',
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ] ] ],  // sur les articles
		'position' => 'side',                                                                    // colonne de droite
		'fields'   => [
			wp_stage_acf( 'semaine', 'Semaine du stage', 'number', [ 'min' => 1, 'max' => 8 ] ),
			//            ↑ nom       ↑ libellé admin     ↑ type   ↑ réglages en plus
		],
	]
);
```

`wp_stage_acf()` est un raccourci du thème qui fabrique le tableau que demande ACF (avec une clé unique).

| Groupe | S’affiche sur | Champs |
|---|---|---|
| Accueil — hero | page d’accueil | titre, introduction, étudiante, formation (+ lien, précision), entreprise, durée |
| À propos | modèle « À propos » | entreprise, missions, déroulé (une ligne par semaine), compétences, appel à l’action |
| Journal de bord | articles | semaine, compétences mobilisées |
| Étude de cas | projets | fiche (contexte, rôle, durée, outils, liens), objectifs, démarche, résultats, galerie, bilan |

ACF gratuit n’a pas de champ « Répéteur » : les blocs répétés (3 missions, 4 étapes…) sont des champs
« Groupe » numérotés (`mission_1`, `mission_2`…). Un bloc laissé vide est masqué.

### Lire un champ dans un template

```php
$semaine = wp_stage_field( 'semaine' );      // ← le NOM du champ, pas son libellé
if ( $semaine ) {
	echo esc_html( $semaine );
}
```

`wp_stage_field()` (dans `inc/template-tags.php`) appelle `get_field()` d’ACF, mais renvoie `''` au lieu de
faire planter le site si l’extension ACF est désactivée.

En vidéo : [Grafikart — « Plugin ACF »](https://grafikart.fr/tutoriels/wordpress-acf-1289) (formation
[Créer un thème WordPress](https://grafikart.fr/formations/creer-theme-wordpress)). On utilise ACF **gratuit** :
ce qui concerne ACF PRO (répéteur, blocs) ne s’applique pas ici.

---

## 7. Démo : ajouter un sous-titre aux articles

Objectif : un champ « Sous-titre » dans l’admin des articles, affiché sous le titre de l’article.
C’est le trajet complet d’une donnée : **déclarer le champ → le remplir → l’afficher**.

### Étape 1 — déclarer le champ (`inc/acf-fields.php`)

Dans le groupe `group_wp_stage_article`, ajouter une ligne dans `fields` :

```php
'fields'   => [
	wp_stage_acf( 'sous_titre', 'Sous-titre', 'text' ),   // ← nouveau
	wp_stage_acf( 'semaine', 'Semaine du stage', 'number', [ 'min' => 1, 'max' => 8 ] ),
	wp_stage_acf( 'competences', 'Compétences mobilisées', 'textarea', [ 'rows' => 5, 'instructions' => 'Une par ligne.' ] ),
],
```

✔ Vérifier : *Articles > modifier un article*, le champ apparaît dans la colonne de droite. Le remplir, **Mettre à jour**.

### Étape 2 — l’afficher (`single.php`)

Dans l’en-tête « cover », juste après la ligne `wp_stage_heading( get_the_title(), … )` :

```php
<?php if ( wp_stage_field( 'sous_titre' ) ) : ?>
	<p class="lead mb-4"><?php echo esc_html( wp_stage_field( 'sous_titre' ) ); ?></p>
<?php endif; ?>
```

✔ Vérifier : recharger l’article ; le sous-titre est blanc sur l’image (l’en-tête est en `data-bs-theme="dark"`).
Un article **sans** sous-titre n’affiche rien de plus : c’est le rôle du `if`.

### Étape 3 (bonus) — sur les cartes du journal (`template-parts/card-journal.php`)

Même code, sous le titre de la carte, avec `small` à la place de `lead`. La carte est appelée **dans la boucle** :
`wp_stage_field()` vise donc automatiquement l’article de la carte.

### Si ça ne marche pas

| Symptôme | Cause probable |
|---|---|
| Le champ n’apparaît pas dans l’admin | ajouté dans le mauvais groupe (vérifier la `location`) ; ou fichier non enregistré |
| Le champ est rempli mais rien ne s’affiche | le nom ne correspond pas (`sous_titre` ≠ `sous-titre` ≠ `Sous-titre`) ; ou `echo` oublié |
| Page blanche / « Il y a eu une erreur critique » | erreur de syntaxe PHP : virgule manquante dans le tableau, `;` oublié, `<?php` / `?>` mal fermé → voir § 9 |

---

## 8. Exemple : l’en-tête « cover » des articles et des projets

Sur `single.php` et `single-projet.php`, l’image mise en avant occupe toute la largeur et le titre est posé dessus.

```html
<header class="cover position-relative d-flex align-items-end bg-dark text-body" data-bs-theme="dark">
	<img class="cover-img object-fit-cover" …>     ← the_post_thumbnail( 'full', … )
	<div class="cover-overlay"></div>                ← dégradé noir, plus foncé en bas
	<div class="container position-relative …">     ← fil d'Ariane, catégorie, titre, infos
</header>
```

- **Contraste** : du texte blanc sur une photo peut devenir illisible (ciel clair, mur blanc…). Le
  `.cover-overlay` assombrit l’image, surtout en bas où se trouve le texte : le titre reste lisible quelle que
  soit la photo.
- **`data-bs-theme="dark"`** : Bootstrap passe toutes ses couleurs du bloc en mode sombre. Texte, liens du fil
  d’Ariane et `text-body-secondary` deviennent clairs, sans CSS en plus.
- **Le CSS** est dans `assets/css/theme.css` (et pas dans `main.css`, qui est recompilé depuis le Sass). Il ne
  contient que ce que Bootstrap ne fait pas : la hauteur du bloc, l’image en `position: absolute`, le dégradé.
- **Sans image mise en avant**, l’en-tête reste un bandeau sombre : la page ne casse pas.

Pour le projet, la fiche (contexte, rôle, durée, outils) est passée dans un bandeau gris sous l’en-tête.

---

## 9. Debug : méthode

### 1. Allumer les messages d’erreur

Dans `app/public/wp-config.php`, remplacer `define( 'WP_DEBUG', false );` par :

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // écrit les erreurs dans wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', true );  // et les affiche dans la page
```

Une page blanche devient alors un message du type
`Parse error: syntax error, unexpected '}' in …/single.php on line 42` : **le fichier et la ligne**.
(À remettre à `false` avant une mise en ligne.)

### 2. Se poser les questions dans l’ordre

1. **Est-ce le bon fichier ?** Query Monitor > Template. Sinon : revoir la hiérarchie (§ 4).
2. **La donnée existe-t-elle ?** Afficher temporairement la valeur brute :
   `<?php var_dump( wp_stage_field( 'sous_titre' ) ); ?>` — `string(0) ""` veut dire « vide ou mauvais nom ».
3. **Le HTML sort-il ?** Clic droit > *Afficher le code source* : si la balise est là, le problème est en CSS.
4. **Le CSS s’applique-t-il ?** Inspecteur du navigateur (F12) : règle barrée = écrasée par une autre.

### 3. Les classiques

| Symptôme | Réflexe |
|---|---|
| `/portfolio/` ou un projet en 404 | Réglages > Permaliens > Enregistrer |
| Le CSS modifié ne change rien | recharger sans cache (Ctrl + F5), ou augmenter `Version` dans `style.css` |
| Le titre reste foncé sur fond sombre | `--bs-heading-color` (voir le commentaire dans `theme.css`) |
| Défilement horizontal sur mobile | un élément dépasse : chercher une `row g-5` (gouttière plus large que le padding du `.container`) |
| Un champ ACF vide alors qu’il est rempli | nom du champ, ou appel hors de la boucle (penser à passer l’ID : `wp_stage_field( 'x', $post_id )`) |
| Les mauvais contenus après une `WP_Query` | `wp_reset_postdata()` oublié |
| « Non sécurisé » dans la barre d’adresse | voir § 10 |

---

## 10. Passer le site local en HTTPS (« Non sécurisé »)

À faire à la main, sans IA : chaque étape se vérifie avant de passer à la suivante.
Dans les commandes ci-dessous, remplace `mon-site.local` par le domaine de ton site (Local > Overview > *Site domain*).

### Comprendre avant de cliquer

- **HTTP** : le navigateur et le serveur échangent en clair. Le navigateur affiche « Non sécurisé ».
- **HTTPS** : l’échange est chiffré. Pour ça, le serveur présente un **certificat** qui prouve son identité.
- Sur un vrai site, le certificat est signé par une autorité reconnue (Let’s Encrypt…). En local, **Local fabrique
  lui-même** le certificat de `mon-site.local` : il est « auto-signé », donc le navigateur s’en méfie tant qu’on
  ne dit pas à Windows de lui faire confiance (étape 1).
- **WordPress enregistre l’adresse du site dans la base de données**, avec le `http://` ou le `https://`.
  Tous les liens qu’il génère partent de cette adresse (étape 2).
- Les liens **déjà saisis** dans le contenu (liens personnalisés des menus, champs ACF « lien », liens écrits dans
  l’éditeur, images insérées dans les articles) gardent l’ancienne adresse en `http://`. Ils ne changent pas tout
  seuls (étape 3). Un seul de ces liens suffit à faire retomber en http quand on clique dessus.

> 💡 La règle : avoir un certificat ne suffit pas, il faut que **toutes les adresses** soient en `https://`.

### Étape 1 — Faire approuver le certificat par Windows

1. Ouvrir **Local** et sélectionner le site.
2. Onglet **Overview**, ligne **SSL** : cliquer sur **Trust**. Windows demande une confirmation : accepter.
3. Fermer et rouvrir le navigateur.

✔ Vérifier : ouvrir `https://mon-site.local` (en tapant bien le **s**). La page s’affiche sans page d’alerte
« Votre connexion n’est pas privée ». Si la ligne SSL indique déjà que le certificat est approuvé, rien à faire.

### Étape 2 — Changer l’adresse du site dans WordPress

1. Admin WordPress > **Réglages > Général**.
2. Champs **Adresse web de WordPress (URL)** et **Adresse web du site (URL)** : remplacer `http://` par `https://`.
   Rien d’autre ne change.
3. **Enregistrer les modifications**.

⚠️ **WordPress te déconnecte** : c’est normal, la session était liée à l’ancienne adresse. Se reconnecter sur
`https://mon-site.local/wp-admin/`.

✔ Vérifier : sur une page du site, clic droit > *Afficher le code source*, puis Ctrl + F `http://mon-site.local`.
Les liens générés par WordPress (CSS, menus de pages, articles) sont maintenant en `https://`. S’il en reste,
ce sont ceux de l’étape 3.

> 🧯 Si tu t’es trompée dans l’adresse et que l’admin est inaccessible : Local > **Database** > **Open Adminer**,
> table `wp_options`, corriger les lignes `siteurl` et `home`.

### Étape 3 — Remplacer les anciens liens dans la base de données

C’est une opération sur **toute la base** : on commence toujours par une sauvegarde.

1. **Sauvegarder** : Local > clic droit sur le site > **Export** (crée un `.zip` du site et de sa base).
2. Local > clic droit sur le site > **Open site shell**. Une fenêtre de commande s’ouvre, déjà placée dans le site.
3. Simulation d’abord, avec `--dry-run` : la commande **montre** ce qu’elle remplacerait, **sans rien modifier**.

   ```bash
   wp search-replace 'http://mon-site.local' 'https://mon-site.local' --all-tables --dry-run
   ```

   Lire le tableau : une ligne par table, avec le nombre de remplacements. Quelques dizaines au maximum sur un
   site comme le nôtre. Si le chiffre est énorme ou si les adresses ne sont pas les bonnes, **s’arrêter** et
   vérifier l’orthographe du domaine.
4. Si le résultat est cohérent, relancer **la même commande sans `--dry-run`** :

   ```bash
   wp search-replace 'http://mon-site.local' 'https://mon-site.local' --all-tables
   ```

Pourquoi `wp search-replace` et pas un « Rechercher / Remplacer » dans la base ? WordPress et ACF stockent
certaines données sous une forme (« sérialisée ») qui contient la **longueur** des textes. `https` a une lettre
de plus que `http` : un remplacement brut fausse ces longueurs et casse les données. `wp search-replace` les recalcule.

**Sans le shell**, on peut corriger à la main les liens repérés à l’étape 2 :

- **Apparence > Menus** : ouvrir chaque *lien personnalisé* et corriger son URL ;
- les **champs ACF de type lien** (ex. *Projets > [projet] > Fiche > Lien « Voir en live »*) ;
- les liens et images écrits dans l’**éditeur** (onglet *Texte*).

### Étape 4 — Vérifier

1. Recharger sans cache : **Ctrl + F5**.
2. Le cadenas apparaît dans la barre d’adresse.
3. Cliquer sur **chaque lien du menu et du footer** : on doit rester en `https://` partout.
4. Code source de chaque type de page (accueil, journal, un article, portfolio, un projet) : Ctrl + F
   `http://mon-site.local` → **0 résultat**.
5. Mettre à jour ses favoris avec l’adresse en `https://`.

| Problème après coup | Cause |
|---|---|
| Cadenas barré ou « partiellement sécurisé » | une image ou un fichier est encore appelé en `http://` (*contenu mixte*) : F12 > onglet *Console*, le navigateur indique l’adresse fautive |
| « Votre connexion n’est pas privée » | certificat pas approuvé : refaire l’étape 1, puis redémarrer le navigateur |
| Boucle de redirection, page qui ne charge jamais | l’adresse des Réglages > Général est mal tapée : la corriger dans Adminer (voir l’étape 2) |
| Déconnectée en boucle de l’admin | effacer les cookies du site (cadenas > *Cookies et données de site*), puis se reconnecter en `https://` |

---

## 11. Référence

### Prérequis

- WordPress 6+, PHP 8+
- Extensions **Classic Editor** et **Advanced Custom Fields**
- Recommandé en développement : **Query Monitor**

### Réglages (faits par le script de démo)

- Réglages > Lecture : accueil = « Accueil », articles = « Journal de bord » ; 9 articles par page
- Apparence > Menus : « Principal » → Menu principal ; « Footer » → Menu du footer
- Réglages > Permaliens : « Titre de la publication », puis **Enregistrer** après tout changement du CPT

Le chapô d’un projet est son **extrait** ; le visuel principal et les vignettes viennent de l’**image mise en avant**.

### Contenu de démonstration

Avec WP-CLI (Local > clic droit sur le site > Open site shell) :

```bash
wp eval-file wp-content/themes/wp-stage/tools/demo-content.php   # pages, articles, projets, menus, champs ACF
wp eval-file wp-content/themes/wp-stage/tools/demo-images.php    # photos Lorem Picsum (connexion requise)
```

(Remplacer `wp-stage` par le nom du dossier du thème, par exemple `wp-stage-correction`.)

Les deux scripts peuvent être relancés : ils mettent à jour au lieu de dupliquer.

### Formulaire de contact

Posté sur `admin-post.php` (action `wp_stage_contact`), envoyé à l’e-mail d’administration avec Reply-To
du visiteur. En local, les messages arrivent dans **Mailpit** (Local > Tools).
