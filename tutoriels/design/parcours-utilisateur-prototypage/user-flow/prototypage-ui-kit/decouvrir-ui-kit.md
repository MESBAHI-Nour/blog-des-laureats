# UI Kit — Streamix

## 1. Objectif

L'UI Kit définit les règles visuelles de Streamix afin de garder une apparence cohérente sur toutes les pages. Streamix utilise une interface sombre inspirée du cinéma, avec une couleur principale vive pour les actions importantes.

## 2. Couleurs et typographie

### Palette de couleurs

| Usage | Classes Tailwind CSS | Rôle |
|---|---|---|
| Couleur principale | `bg-rose-600`, `hover:bg-rose-700`, `text-rose-500` | Boutons principaux, liens et éléments importants. |
| Fond principal | `bg-slate-950` | Fond général de l'application. |
| Fond secondaire | `bg-slate-900` | Cartes, navigation et sections secondaires. |
| Texte principal | `text-white` | Titres et informations principales. |
| Texte secondaire | `text-slate-300` | Descriptions et informations complémentaires. |
| Texte discret | `text-slate-400` | Métadonnées et indications secondaires. |
| Bordures | `border-slate-800` | Séparation des cartes et des sections. |

### Couleurs des genres

| Genre | Classes Tailwind CSS |
|---|---|
| Action | `bg-rose-500/10 text-rose-300` |
| Comédie | `bg-amber-500/10 text-amber-300` |
| Drame | `bg-sky-500/10 text-sky-300` |
| Science-fiction | `bg-violet-500/10 text-violet-300` |

### Tailles de texte

| Élément | Classes Tailwind CSS |
|---|---|
| Grand titre (Hero) | `text-3xl sm:text-4xl lg:text-5xl font-bold` |
| Titre de section | `text-2xl md:text-3xl font-bold` |
| Titre d'une carte | `text-lg font-semibold` |
| Texte normal | `text-base text-slate-300` |
| Texte secondaire | `text-sm text-slate-400` |

### Bordures et ombres

- **Cartes :** `rounded-xl shadow-sm`.
- **Boutons :** `rounded-lg`.
- **Champs de recherche :** `rounded-lg border border-slate-700`.
- **Images :** `rounded-t-xl` pour les images placées en haut d'une carte.

## 3. Les 4 composants principaux

### A. Header / Navbar

**Rôle :** permettre à l'utilisateur de naviguer entre l'accueil, le catalogue et les différentes rubriques de Streamix, et d'accéder à la recherche.

- **Sur ordinateur :** logo à gauche, liens de navigation et recherche visibles sur une même ligne.
- **Sur mobile :** logo et bouton de menu visibles ; les liens s'affichent dans un menu déroulant.
- **Classes de base :** `bg-slate-900 border-b border-slate-800`, `flex items-center justify-between`, `px-4 py-3`, `max-w-7xl mx-auto`.
- **Responsive :** `hidden md:flex` pour les liens sur ordinateur et `md:hidden` pour le bouton de menu mobile.

### B. Hero Section

**Rôle :** présenter Streamix dès l'arrivée sur la page d'accueil et donner un accès rapide au catalogue ou à la recherche d'un film.

- **Sur ordinateur :** grand titre, court texte et bouton d'action à côté d'un visuel de film.
- **Sur mobile :** contenu empilé, avec le titre et le bouton avant le visuel.
- **Classes de base :** `bg-slate-950`, `max-w-7xl mx-auto`, `px-4 py-12`, `grid grid-cols-1 md:grid-cols-2 gap-8`, `items-center`.
- **Bouton principal :** `bg-rose-600 hover:bg-rose-700 text-white rounded-lg px-5 py-3`.

### C. Movie Card / Carte de film

**Rôle :** présenter rapidement un film dans le catalogue avec son affiche, son titre, son réalisateur et son genre. La carte permet d'ouvrir la fiche détaillée du film.

- **Sur ordinateur :** plusieurs cartes affichées sur une même ligne.
- **Sur mobile :** une ou deux cartes par ligne selon la largeur de l'écran.
- **Classes de base :** `bg-slate-900 border border-slate-800 rounded-xl shadow-sm overflow-hidden`.
- **Image :** `w-full aspect-[2/3] object-cover`.
- **Contenu :** `p-4`, titre en `text-lg font-semibold`, informations en `text-sm text-slate-400`.
- **Grille responsive :** `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6`.

### D. Footer

**Rôle :** afficher les informations complémentaires : nom de la plateforme, liens utiles et mentions légales.

- **Sur ordinateur :** informations réparties sur plusieurs colonnes ou sur une ligne.
- **Sur mobile :** éléments empilés verticalement et faciles à lire.
- **Classes de base :** `bg-slate-900 border-t border-slate-800`, `px-4 py-8`, `max-w-7xl mx-auto`.
- **Responsive :** `flex flex-col gap-4 md:flex-row md:items-center md:justify-between`.

## 4. Règles de cohérence

- Utiliser la même couleur principale pour les actions importantes.
- Garder le même style de boutons, de cartes et de champs sur toutes les pages.
- Utiliser les mêmes tailles de titres pour les mêmes niveaux de contenu.
- Prévoir les états `hover` et `focus` pour rendre les interactions visibles.
- Vérifier que les textes restent lisibles sur les fonds sombres et que les composants s'adaptent aux écrans mobiles.