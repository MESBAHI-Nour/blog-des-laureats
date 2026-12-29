# Sprint 1 — Création de la Page d'Accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil sous Laravel
- **Niveau d'encadrement :** Découvrir (Imiter)
- **Durée prévue :** 10 jours ouvrés
- **Date de début :** 22/12/2026
- **Date de fin :** 01/01/2027
- **User Story principale :** US-01 — Lire un article (Epic 1, 2 pts)

## 2. Objectif du Sprint (Sprint Goal)

Permettre aux lecteurs d'accéder aux articles publiés depuis la page d'accueil et de consulter le contenu complet d'un article.

**User Story sélectionnée — US-01 :**

> En tant que lecteur, je veux lire un article publié dans son intégralité afin de découvrir les conseils et expériences d'un lauréat.

Le Sprint 1 vise à mettre en place le parcours de consultation d'un article avec Laravel, en respectant une architecture MVC avec une couche Service.

**Périmètre fonctionnel :**

- Afficher sur la page d'accueil les articles publiés disponibles.
- Permettre au lecteur d'ouvrir un article depuis cette liste.
- Afficher les informations et le contenu complet de l'article.
- Refuser l'accès aux articles non publiés ou inexistants avec une page 404.

> **Note de périmètre :** l'affichage de la liste des articles sur l'accueil se rapproche de US-02 dans le Product Backlog. Dans ce Sprint, il est limité à une liste simple servant de point d'entrée vers US-01 ; les fonctionnalités complètes de US-02 restent à planifier séparément si nécessaire.

## 3. Critères d'acceptation de US-01

US-01 est considérée comme terminée lorsque les critères suivants sont vérifiés :

1. Un lecteur peut accéder à la page d'accueil sans être authentifié.
2. La page d'accueil affiche uniquement les articles publiés.
3. Chaque article affiché permet d'accéder à sa page de consultation.
4. La page d'un article affiche son titre, son auteur, sa date de publication et son contenu complet.
5. Un article en brouillon, non publié ou inexistant n'est pas accessible au lecteur et retourne une réponse 404.
6. Les routes de consultation sont nommées et fonctionnelles.
7. Les tests automatisés couvrant le service et la consultation de l'article passent au vert.

## 4. Travail à réaliser — Issues GitHub

Chaque bloc de travail correspond à une **Issue GitHub**. Le commit dédié doit inclure `Closes #<numéro>` afin de fermer automatiquement l'Issue lors du push vers GitHub.

### Issue #1 — Planifier le Sprint 1 et publier les Issues

- **Travail :** Découper US-01 en tâches techniques, rédiger `sprints/sprint-1.md` et créer les Issues GitHub correspondantes dans le dépôt.
- **Livrable :** `sprints/sprint-1.md` et Issues GitHub de US-01.
- **Commit :** `docs(scrum): planifier sprint 1 et publier les issues US-01 (Closes #1)`

### Issue #2 — Architecture MVC, couche Service et ADR-01

- **Travail :** Comprendre les responsabilités du modèle MVC et de la couche Service, puis rédiger la fiche ADR-01 justifiant le choix de l'architecture **MVC + Couche Service** pour la consultation des articles.
- **Livrable :** `docs/architecture/adr-01-consultation-article.md`.
- **Commit :** `docs(architecture): documenter architecture MVC + Service et ADR-01 (Closes #2)`

### Issue #3 — Modélisation UML : contexte, cas d'utilisation et classes statiques 

- **Travail :** Réaliser les diagrammes de contexte, les cas d'utilisation par acteur et par Sprint, ainsi que le diagramme de classes statique centré sur `Article`.
- **Livrables :**
  - `docs/analyse/uml-contexte-iteration-1.md`
  - `docs/analyse/uml-cas-visiteur-iteration-1.md`
  - `docs/analyse/uml-cas-sprint-1-iteration-1.md`
  - `docs/conception/uml-classes-iteration-1.md`
- **Commit :** `docs(uml): modeliser contexte, cas d'utilisation et classes statiques iteration 1 (Closes #3)`

### Issue #4 — Base de données MySQL, modèle, Factory et Seeder 

- **Travail :** Créer la migration de la table `articles`, le modèle Eloquent `Article`, `ArticleFactory` et `ArticleSeeder`. Préparer des données de test permettant de distinguer les articles publiés des brouillons.
- **Livrables :** migration `articles`, modèle `Article`, factory et seeder.
- **Commit :** `feat(db): creer migration, modele Article, factory et seeder (Closes #4)`

### Issue #5 — Service métier `ArticleService` (`T.321.131`)

- **Travail :** Créer `ArticleService` afin d'isoler les requêtes Eloquent nécessaires à la récupération de la liste des articles publiés et à la consultation d'un article publié.
- **Livrable :** classe `ArticleService`.
- **Commit :** `feat(service): creer ArticleService pour lister et consulter les articles (Closes #5)`

### Issue #6 — Contrôleurs, routes, vues Blade, page 404 et pagination

- **Travail :** Développer `HomeController` et `ArticleController`, déclarer les routes nommées, ajouter `favicon.svg` et le layout `app.blade.php`, puis créer les vues `home.blade.php`, `articles/show.blade.php` et `errors/404.blade.php`. Ajouter la pagination de la liste si elle est prévue dans le périmètre technique du Sprint.
- **Livrables :** contrôleurs, routes, layout Blade, vues d'accueil et de consultation, page 404 et pagination prévue.
- **Commit :** `feat(web): ajouter HomeController, ArticleController, vues Blade, 404 et pagination (Closes #6)`

### Issue #7 — Tests automatisés PHPUnit (`T.331.121`, `T.331.122`, `T.331.123`)

- **Travail :** Configurer `RefreshDatabase` avec la base de test et écrire les tests `ArticleServiceTest` et `ArticleConsultationTest`. Tester notamment la récupération des articles publiés, l'affichage d'un article publié et le refus d'accès à un brouillon ou à un article inexistant.
- **Livrables :** `ArticleServiceTest` et `ArticleConsultationTest`.
- **Commit :** `test(phpunit): ajouter tests unitaires et feature pour US-01 (Closes #7)`

### Issue #8 — Contrôle DoD, Sprint Review 1, Refinement S2 et rétrospective

- **Travail :** Vérifier la Definition of Done, préparer et animer la Sprint Review 1 avec une démonstration de l'application et un test utilisateur, préparer le backlog refinement du Sprint 2, puis réaliser la rétrospective du Sprint 1.
- **Livrables :**
  - `docs/qualite/rapport-dod-sprint-1.md`
  - `sprints/pv-review-1.md`
  - `docs/design-thinking/test-utilisateur-sprint-1.md`
  - `scrum/backlog-refinement-s2.md`
  - `sprints/retrospective-1.md`
- **Commit :** `docs(scrum): verifier DoD, animer review 1, raffiner sprint 2 et cloturer sprint 1 (Closes #8)`

## 5. Productions attendues

### Documentation

- Fiche de planification du Sprint 1 et Issues GitHub associées à US-01.
- Diagramme de contexte, diagrammes de cas d'utilisation et diagramme de classes statique de l'itération 1.
- Fiche ADR-01 justifiant l'architecture MVC avec couche Service.
- Rapport de vérification de la DoD.
- Compte-rendu de Sprint Review, test utilisateur, refinement du Sprint 2 et rétrospective.

### Application

- Migration de la table `articles`, modèle `Article`, `ArticleFactory` et `ArticleSeeder`.
- `ArticleService`, `HomeController` et `ArticleController`.
- Routes nommées et vues Blade : `home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php` et layout `app.blade.php`.
- Page d'accueil présentant les articles publiés et page de consultation d'un article.
- Tests automatisés PHPUnit : `ArticleServiceTest` et `ArticleConsultationTest`, exécutés avec succès.

## 6. Definition of Done (DoD) du Sprint 1

Le Sprint 1 est considéré comme terminé lorsque :

- [ ] Les tâches prévues dans les Issues du Sprint sont réalisées ou leur état restant est clairement documenté.
- [ ] Le code respecte l'architecture retenue dans ADR-01 : MVC avec une couche Service pour la logique métier concernée.
- [ ] La migration `articles` s'exécute correctement sur MySQL.
- [ ] Le modèle `Article`, la factory et le seeder fonctionnent.
- [ ] La page d'accueil affiche les articles publiés prévus dans le périmètre du Sprint.
- [ ] La page de consultation affiche le titre, l'auteur, la date de publication et le contenu complet d'un article publié.
- [ ] Un article non publié ou inexistant retourne une réponse 404.
- [ ] Les tests `ArticleServiceTest` et `ArticleConsultationTest` passent au vert.
- [ ] L'application est testée manuellement et ne présente pas de bug bloquant sur le parcours de consultation.
- [ ] Le code et la documentation sont poussés sur le dépôt Git avec des commits explicites liés aux Issues.
- [ ] La Sprint Review et la rétrospective sont réalisées et leurs comptes-rendus sont enregistrés.
- [ ] Les éléments non terminés et les améliorations sont reportés dans le backlog approprié.

## 7. Vérification du travail

À la fin du Sprint, vérifier les scénarios suivants :

| Scénario | Résultat attendu |
|---|---|
| Le lecteur ouvre la page d'accueil | La page affiche les articles publiés prévus dans le périmètre. |
| Le lecteur sélectionne un article publié | La page de détail de l'article s'affiche. |
| Le lecteur consulte un article | Le titre, l'auteur, la date et le contenu complet sont visibles. |
| Le lecteur tente d'ouvrir un brouillon | Une réponse 404 est affichée. |
| Le lecteur ouvre une URL d'article inexistante | Une réponse 404 est affichée. |
| L'équipe exécute les tests PHPUnit | `ArticleServiceTest` et `ArticleConsultationTest` passent au vert. |
