# UI Kit — Blog des Lauréats

## 1. Objectif

Ce UI Kit définit les règles visuelles de la page d’accueil du **Blog des Lauréats**. Il sert de référence pour garder une interface cohérente, accessible et responsive sur les différentes pages du projet.

**Technologies :** Tailwind CSS pour les styles et JavaScript natif (Vanilla JS) pour les interactions. Les composants Preline UI peuvent servir de référence visuelle, sans dépendre de leur système JavaScript.

## 2. Palette de couleurs

| Usage | Classes Tailwind CSS | Rôle |
|---|---|---|
| Couleur principale | `bg-indigo-600`, `text-indigo-600`, `hover:bg-indigo-700` | Actions principales, liens actifs et éléments de marque |
| Fond principal | `bg-slate-50` | Fond général de la page |
| Surface | `bg-white` | Cartes, champs et fenêtres modales |
| Texte principal | `text-slate-900` | Titres et contenu important |
| Texte secondaire | `text-slate-600` | Descriptions et paragraphes |
| Texte discret | `text-slate-500` | Dates, temps de lecture et métadonnées |
| Bordures | `border-slate-200` | Séparation des composants |
| Carrière | `bg-emerald-100 text-emerald-800` | Conseils de carrière, stages et entretiens |
| Laravel | `bg-amber-100 text-amber-800` | Tutoriels Laravel et PHP |
| Insertion professionnelle | `bg-violet-100 text-violet-800` | Recherche d’emploi et intégration en entreprise |
| Architecture | `bg-sky-100 text-sky-800` | Architecture logicielle et bonnes pratiques |

## 3. Typographie

| Élément | Classes Tailwind CSS | Utilisation |
|---|---|---|
| Titre principal | `text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight` | Titre de la Hero Section |
| Titre de section | `text-2xl md:text-3xl font-bold` | Titres des grandes sections |
| Titre d'article | `text-lg font-semibold leading-snug` | Titre des cartes |
| Sous-titre | `text-base md:text-lg text-slate-600` | Introduction et descriptions |
| Texte courant | `text-sm md:text-base text-slate-600 leading-7` | Paragraphes et contenu des articles |
| Métadonnées | `text-xs font-medium text-slate-500` | Auteur, date et temps de lecture |

## 4. Formes, bordures et ombres

- **Boutons et champs :** `rounded-lg`.
- **Badges :** `rounded-full`.
- **Cartes et modales :** `rounded-2xl`.
- **Bordure standard :** `border border-slate-200`.
- **Ombre standard :** `shadow-sm`.
- **Survol des cartes :** `hover:-translate-y-1 hover:shadow-lg transition`.
- **Espacement des cartes :** `p-5 md:p-6`.
- **Conteneur commun :** `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`.

## 5. Composants et classes de référence

### 5.1 Boutons

| Variante | Classes de base | Utilisation |
|---|---|---|
| Principal | `inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2` | Explorer les articles, se connecter, confirmer |
| Secondaire | `inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:ring-2 focus:ring-indigo-500` | Actions secondaires |
| Discret | `rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900` | Navigation et actions légères |

Les boutons doivent avoir un libellé explicite, une zone cliquable confortable et un état de focus visible.

### 5.2 Badges

- **Base :** `inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold`.
- **Carrière :** `bg-emerald-100 text-emerald-800`.
- **Laravel :** `bg-amber-100 text-amber-800`.
- **Insertion professionnelle :** `bg-violet-100 text-violet-800`.
- **Architecture :** `bg-sky-100 text-sky-800`.
- **Filtre actif :** `bg-indigo-600 text-white`.
- **Filtre inactif :** `bg-white text-slate-600 border border-slate-200 hover:bg-slate-100`.

### 5.3 Champ de recherche

- **Classes :** `w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100`.
- **Rôle :** rechercher un article par titre, résumé, catégorie ou auteur.
- **Comportement :** la recherche actualise les résultats sans recharger la page.
- **Accessibilité :** associer le champ à un label accessible et conserver un indicateur de focus visible.

### 5.4 Header / Navbar

- **Rôle :** donner accès à l’accueil, aux articles, à la recherche et à l’espace réservé aux lauréats.
- **Ordinateur :** logo, navigation, champ de recherche et bouton « Espace Lauréat » sur une même ligne.
- **Mobile :** logo et bouton hamburger ; les liens et l’accès à l’espace lauréat sont affichés dans un menu repliable.
- **Classes :** `sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur`, `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`, `flex items-center justify-between`.
- **Interaction :** JavaScript natif contrôle l’ouverture et la fermeture du menu mobile en modifiant les classes CSS et l’attribut `aria-expanded`.

### 5.5 Hero Section

- **Rôle :** présenter la vocation du blog et orienter le visiteur vers les publications.
- **Contenu :** titre d’accroche, texte de présentation, indicateurs des objectifs du projet et bouton « Explorer les articles ».
- **Ordinateur :** contenu spacieux, centré ou réparti sur deux colonnes.
- **Mobile :** contenu empilé, titre adapté et bouton sur toute la largeur si nécessaire.
- **Classes :** `bg-indigo-50`, `py-14 md:py-20`, `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`, `text-3xl sm:text-4xl lg:text-5xl font-bold`.

### 5.6 Carte d'article

- **Rôle :** présenter les informations essentielles pour permettre au lecteur de choisir un article.
- **Contenu :** catégorie, titre, résumé, auteur, date et temps de lecture.
- **Ordinateur :** grille de trois colonnes à partir des grands écrans.
- **Mobile :** une carte par ligne.
- **Classes :** `flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg`, `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6`.
- **Interaction :** un clic ouvre une modale de lecture rapide. Le composant Card de Preline UI peut servir de référence visuelle ; l’ouverture de la modale est gérée en JavaScript natif.

### 5.7 Pied de page (Footer)

- **Rôle :** présenter le projet et regrouper les liens utiles.
- **Contenu :** présentation courte, liens de navigation, informations sur l'établissement et mention de droits d'auteur.
- **Ordinateur :** contenu réparti en plusieurs colonnes.
- **Mobile :** colonnes empilées verticalement.
- **Classes :** `bg-slate-900 text-slate-100 py-10 md:py-12`, `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`, `grid grid-cols-1 gap-8 md:grid-cols-3`.
- **Liens :** `text-slate-300 hover:text-white underline-offset-4 hover:underline`.

## 6. Responsive et accessibilité

- Adopter une approche mobile-first : `sm:`, `md:`, `lg:` adaptent progressivement la mise en page.
- Utiliser `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3` pour la grille des articles.
- Garder les boutons et champs utilisables au toucher et au clavier.
- Respecter la hiérarchie des titres (`h1`, `h2`, `h3`) et associer un libellé aux champs.
- Ajouter `aria-label`, `aria-expanded` et `aria-controls` aux contrôles de navigation lorsque nécessaire.
- Vérifier le contraste des textes et ne pas communiquer une information uniquement par la couleur.
- Prévoir les états de chargement, d'absence de résultat et d'erreur dans la version connectée aux données.

## 7. Fichiers associés

- Maquette interactive : [`maquettes/index.html`](./maquettes/index.html).
- Parcours utilisateur : [`user-flow.md`](./user-flow.md).