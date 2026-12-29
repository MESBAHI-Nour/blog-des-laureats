# Backlog Refinement — Sprint 2

## 1. Objectif du Sprint 2

Livrer une page d'accueil dynamique, fidèle aux maquettes validées, qui présente les trois derniers articles publiés et permet de filtrer les articles par catégorie avec un état vide lisible. Ajouter l'administration complète des catégories sur `/admin/categories` afin de préparer la gestion évolutive du contenu.

**Sprint Goal :**

> Permettre au lecteur de découvrir rapidement les dernières publications et de filtrer les articles par catégorie, tout en permettant à l'administrateur de créer, modifier et supprimer les catégories depuis une interface dédiée.

## 2. Périmètre priorisé

| User Story | Résultat attendu |
|---|---|
| US-02 | Carrousel des trois derniers articles publiés sur la page d'accueil |
| US-03A | Filtrage des articles par catégorie et affichage d'un état vide |
| US-03B | CRUD des catégories sur `/admin/categories` |

## 3. Critères d'acceptation testables

### US-02 — Carrousel des 3 derniers articles

1. La page d'accueil affiche au maximum trois articles publiés dans un carrousel.
2. Les articles affichés sont triés par date de publication décroissante ; le cas échéant, une date d'identification identique utilise `id` décroissant comme ordre secondaire déterministe.
3. Lorsqu'au moins quatre articles publiés existent, les trois articles les plus récents sont visibles et le quatrième ne figure pas parmi ces trois éléments.
4. Chaque carte affiche au minimum le titre, une date de publication lisible, une catégorie lorsque disponible et un lien vers le détail.
5. Le lien suivant permet d'afficher les éléments suivants du carrousel, le lien précédent revient à l'étape précédente et les contrôles restent accessibles au clavier.
6. Avec moins de trois articles publiés, aucun emplacement vide factice ne doit être affiché.
7. Un test Feature vérifie le tri, la sélection limitée à trois articles publiés et l'exclusion des brouillons.

### US-03A — Filtrage par catégorie et état vide

1. La page d'accueil propose les catégories disponibles comme filtres actifs.
2. La sélection d'une catégorie ne retourne que les articles publiés associés à cette catégorie.
3. La sélection est reflétée dans l'URL ou dans l'état visible afin que le filtre puisse être reproduit après rechargement.
4. Lorsqu'une catégorie ne contient aucun article publié, l'interface affiche un état vide explicite contenant un message et une action permettant de réinitialiser le filtre.
5. Le bouton ou lien « Tous »/équivalent réinitialise le filtre et affiche à nouveau les articles publiés.
6. Une catégorie inexistante est traitée comme une sélection invalide : aucun article filtré n'est affiché et l'état vide est présenté avec une réponse HTTP adaptée.
7. Les tests Feature couvrent au moins le filtrage nominal, une catégorie sans résultat, une catégorie invalide et la réinitialisation.

### US-03B — CRUD `/admin/categories`

1. Une catégorie possède au minimum un nom unique et un slug unique.
2. `GET /admin/categories` affiche la liste paginée des catégories avec leur nom, leur slug et les actions disponibles.
3. Un utilisateur autorisé peut ouvrir le formulaire de création et enregistrer une catégorie valide.
4. Une création échoue avec des messages visibles si le nom ou le slug est vide, déjà utilisé ou non conforme.
5. Un utilisateur autorisé peut ouvrir une catégorie existante et modifier son nom ou son slug.
6. Une modification échoue si les nouvelles valeurs enfreignent les règles d'unicité ou de validation.
7. Un utilisateur autorisé peut supprimer une catégorie existante ; la suppression affiche une confirmation ou emploie une action explicite empêchant une suppression accidentelle.
8. Une catégorie utilisée par des articles est supprimée sans laisser de données incohérentes : le produit doit définir et appliquer une règle documentée, retenue pour ce sprint sous forme de détachement des catégories des articles ou d'interdiction de la suppression tant qu'elle est utilisée.
9. Toute route `/admin/categories` refuse l'accès aux utilisateurs non autorisés avec une réponse HTTP 403.
10. Les tests Feature couvrent création valide, validation invalide, modification, suppression, unicité et accès non autorisé.

## 4. Checklist DoR — Ready for Sprint

- [x] **Objectif Sprint 2 formulé :** page d'accueil dynamique, filtres et administration des catégories.
- [x] **US-02, US-03A et US-03B estimées et priorisées :** les critères sont assez précis pour produire les tâches techniques.
- [x] **Critères d'acceptation testables :** chaque comportement possède un scénario vérifiable.
- [x] **Dépendance MySQL vérifiée :** MySQL est disponible, les bases de développement et de test sont séparées, les migrations `articles` sont à jour et une table `categories` pourra être créée avec migration, modèle et données de test.
- [x] **Architecture cible connue :** MVC Laravel avec contrôleurs minces et couche Service pour la logique métier concernée.
- [x] **Routes et accès connus :** page d'accueil publique, filtres publics et espace `/admin/categories` protégé.
- [ ] **Maquettes S2 :** leur prototypage démarre au début du Sprint 2. Elles ne sont pas à créer ni à livrer dans le Sprint 1.
- [x] **Tests prêts à être écrits :** PHPUnit Feature/Service, environnement `.env.testing` et base MySQL de test disponibles.
- [x] **Éléments UX non réalisés remontés :** la fidélité de la page d'accueil à la maquette validée reste prioritaire dans le Sprint 2.

> Décision : les éléments fonctionnels et techniques sont prêts. Le prototypage des maquettes S2 est explicitement planifié au début du Sprint 2 ; aucune maquette S2 n'est créée pendant le Sprint 1.
