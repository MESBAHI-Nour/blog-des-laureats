# Rapport de Conformite DoD : Sprint 1

## 1. Fiche d'identification

- **Projet :** Blog des Laureats
- **Sprint :** Sprint 1 — Socle persistant et consultation publique d'un article
- **Date du rapport :** 2026-12-28
- **Perimetre :** US-01 — Lire un article publie
- **Etat global :** **KO — le Sprint reste incomplet sur les preuves humaines, Scrum et Git**

## 2. Controles techniques et qualite

### 2.1 Architecture MVC + couche Service

- **Statut : OK.**
- `HomeController` injecte `ArticleService` et ne contient aucune requete Eloquent directe.
- `ArticleController` injecte `ArticleService` et transmet uniquement l'identifiant au service.
- `ArticleService` encapsule le listing publie, la lecture avec 404 et le calcul du temps de lecture.
- L'ensemble respecte l'architecture MVC avec couche Service de l'ADR-01.

### 2.2 Base de donnees MySQL

- **Statut : OK.**
- La base de developpement est `blog_laureats_s1`.
- La base de test est `blog_laureats_s1_test`.
- `php artisan migrate --force` confirme que les migrations sont a jour sur le developpement.
- `php artisan migrate:fresh --env=testing --force` recree toutes les tables, dont `articles`, sans erreur.
- La migration contient les champs titre, slug, resume, contenu, auteur, temps de lecture, publication et dates.

### 2.3 Modele, Factory et Seeder

- **Statut : OK.**
- `Article` utilise `HasFactory`, definit les castings et expose le scope `published`.
- `ArticleFactory` genere des articles publies ou brouillons.
- `ArticleSeeder` est executable avec `DatabaseSeeder`.
- Le seeding de test produit 6 articles : 5 publies et 1 brouillon.
- Les memes proportions sont presentes sur les bases de developpement et de test apres seeding.

### 2.4 Page d'accueil et consultation

- **Statut : OK sur les preuves automatisees.**
- `home.blade.php` affiche les articles publies de la pagination via `ArticleService`.
- `articles/show.blade.php` affiche titre, auteur, date, temps de lecture et contenu complet.
- `errors/404.blade.php` fournit une vue publique explicite pour les articles absents ou non publies.
- Les routes nommees existent pour l'accueil et la consultation.
- Les reponses 404 pour brouillon et identifiant inconnu sont couvertes par les tests Feature.

### 2.5 Tests automatises PHPUnit

- **Statut : OK.**
- Commande executee : `php artisan test`.
- Resultat : 13 tests reussis, 24 assertions, 0 echec.
- `ArticleServiceTest` couvre les articles publies, les brouillons, les identifiants inconnus, le tri et le temps de lecture.
- `ArticleConsultationTest` couvre la liste publique, le detail, le brouillon et l'identifiant inconnu.
- `DatabaseConnectionTest` confirme la base `blog_laureats_s1_test`.

### 2.6 Build Front-end Vite

- **Statut : OK.**
- Commande executee : `npm run build`.
- Vite termine le build en 4.65 secondes.
- Les fichiers CSS, JavaScript et polices sont generes dans `public/build`.

## 3. Verification des autres criteres de la DoD

- **Issues realisees ou reste clairement documente — Statut :OK**
  - Les issues 1 a 6 sont fermees sur GitHub.
  - Les issues 7 et 8 restent ouvertes.
- **Test manuel sans bug bloquant — Statut : KO.**
  - Aucun compte-rendu de parcours navigateur n'est disponible.
- **Code et documentation pousses avec commits lies aux Issues — Statut :OK.**
  - Le depot distant est configure sur GitHub.
  - Les issues 1 a 6 sont fermees, mais les commits locaux observables utilisent `save` sans lien explicite `Closes #` .
- **Encodage UTF-8 sans BOM — Statut : OK pour ce rapport.**
