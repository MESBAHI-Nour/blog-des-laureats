# User Flow : Page d'Accueil du Blog des Lauréats

## 1. Objectifs et Acteurs du Parcours

### Acteurs Cibles

- **Youssef (Apprenant lecteur) :** Consulte le blog pour découvrir des retours d'expérience, obtenir des conseils pour les entretiens et accéder à des tutoriels techniques.
- **Sara (Lauréate auteure) :** Souhaite accéder facilement à son espace personnel pour rédiger des articles et consulter ses publications.
- **Visiteur extérieur / Recruteur :** Découvre les parcours des lauréats et les compétences développées au sein de l'établissement.

### Objectifs Principaux du Parcours

1. Comprendre rapidement la vocation du blog dès l'arrivée sur la page d'accueil.
2. Parcourir et filtrer les articles par catégorie de manière simple et rapide.
3. Consulter les résumés des articles et accéder à leur contenu complet.
4. Découvrir le profil professionnel des auteurs et leurs réseaux LinkedIn et GitHub.
5. Permettre aux lauréats et aux modérateurs d'accéder à leur espace de connexion.

---

## 2. Modélisation du Parcours Utilisateur

La navigation sur la page d'accueil est organisée en cinq étapes principales, depuis l'arrivée sur le site jusqu'à la consultation des articles ou l'accès aux profils des auteurs.

```mermaid
flowchart TD
    A["1. Accès à la page d'accueil (/)"] --> B["2. Découverte de la Hero Section"]
    B --> C["3. Consultation des catégories et recherche"]
    
    C --> D{"Action de l'utilisateur"}
    D -- "Choisir une catégorie" --> E["Filtrage dynamique des articles"]
    D -- "Saisir un mot-clé" --> F["Recherche par mot-clé"]
    D -- "Accéder à l'espace Lauréat" --> G["Page de connexion (/login)"]
    
    E --> H["Affichage des résultats"]
    F --> H
    
    H --> I{"Résultat"}
    I -- "Articles disponibles" --> J["Affichage de la grille d'articles"]
    I -- "Aucun résultat" --> K["Affichage de l'état vide"]
    
    J --> L{"Action de lecture"}
    L -- "Cliquer sur un article" --> M["Modale de lecture rapide"]
    M --> N["Accéder à l'article complet"]
    L -- "Cliquer sur le profil auteur" --> O["Fiche publique du lauréat"]
    
    K --> P["Réinitialiser les filtres"]
    P --> C
    
    J --> Q["Navigation entre les pages"]
```

---

## 3. Description des Étapes et des Réponses du Système

### Étape 1 — Arrivée sur le Site et Navigation (Navbar)

- **Point d'entrée :** L'utilisateur accède à la page d'accueil via l'URL `/`.
- **Éléments affichés :** Logo du Blog des Lauréats, barre de recherche, lien vers les articles et bouton « Espace Lauréat ».
- **Comportement sur mobile :** Les liens de navigation sont regroupés dans un menu déroulant accessible depuis une icône hamburger, géré avec Alpine.js.

### Étape 2 — Découverte de la Hero Section

- **Contenu :** Un titre présentant la mission du blog, accompagné d'un court texte expliquant sa valeur : partager les expériences et les conseils des anciens lauréats.
- **Éléments complémentaires :** Badge Solicode Tanger et indicateurs clés du projet (nombre de lauréats et nombre d'articles publiés).
- **Bouton d'action principal (CTA) :** « Explorer les articles », permettant de faire défiler directement la page vers la section des articles.

### Étape 3 — Recherche et Filtrage par Catégorie

- **Composants :** Une barre de recherche et des filtres sous forme de badges cliquables :
  - Tous (sélectionné par défaut).
  - Conseils Carrière.
  - Tutoriels Laravel.
  - Insertion Professionnelle.
  - Architecture et Bonnes Pratiques.

- **Comportement du système :** Lorsqu'un utilisateur sélectionne une catégorie ou saisit un mot-clé, Alpine.js actualise les résultats à partir de l'état courant (`activeCategory` et du terme de recherche), sans recharger la page.

### Étape 4 — Consultation des Cartes d'Articles

Chaque carte d'article présente les informations essentielles :

- Un badge indiquant la catégorie de l'article, avec une couleur dédiée.
- Le titre et un court résumé du contenu.
- L'avatar et le nom de l'auteur.
- La date de publication.
- Le temps de lecture estimé.

**Actions possibles :**

- **Cliquer sur un article :** Ouvrir une modale permettant de consulter rapidement son contenu.
- **Lire l'article complet :** Accéder à la page détaillée de l'article.
- **Cliquer sur le nom ou l'avatar de l'auteur :** Consulter son profil public et accéder à ses liens LinkedIn et GitHub.

### Étape 5 — Pagination et Navigation entre les Articles

- **Comportement :** Les articles sont affichés par groupes de neuf.
- **Pagination :** Des commandes permettent de passer d'une page à une autre lorsque le nombre d'articles dépasse neuf.
- **Objectif :** Faciliter la consultation des publications sans surcharger la page d'accueil.

---

## 4. Gestion des Situations Particulières (Edge Cases)

### État Vide (Empty State)

Lorsqu'aucun article ne correspond à la recherche ou aux filtres sélectionnés :

- Afficher une illustration simple.
- Présenter le message : « Aucun article trouvé pour cette recherche ou cette catégorie. »
- Proposer un bouton « Réinitialiser les filtres » pour revenir à la liste complète.

### Affichage Mobile (Mobile State)

Sur les écrans de petite taille :

- Afficher les articles sur une seule colonne.
- Permettre le défilement horizontal des filtres.
- Remplacer la navigation classique par un menu mobile rétractable.
- Adapter les textes, les boutons et les espacements à la largeur de l'écran.

### État d'Erreur (Error State)

En cas d'indisponibilité d'une page ou d'une ressource :

- Afficher un message clair expliquant que le contenu demandé est temporairement indisponible.
- Proposer un bouton « Retour à l'accueil » pour faciliter la navigation.

