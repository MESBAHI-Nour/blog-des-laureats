# Procès-verbal de Sprint Review 0 — Blog des Lauréats

## 1. Identification de la séance

- **Projet :** Blog des Lauréats — Solicode Tanger.
- **Sprint évalué :** Sprint 0 — Cadrage, analyse, conception et préparation technique.
- **Date et modalité :** À compléter lors de la séance de revue.
- **Participants :** Formateur (Product Owner), apprenant / équipe projet. Ajouter les autres participants présents.
- **Sprint Goal :** disposer d'un projet cadré, d'une analyse des utilisateurs, d'un backlog initial priorisé, d'une maquette responsive de la page d'accueil et d'un environnement Laravel/MySQL prêt pour le développement.

## 2. Démonstration de la maquette

La démonstration porte sur `docs/conception/maquettes/index.html`.

- **Scénario 1 — Accueil et navigation :** présenter le logo, le menu, la proposition de valeur du blog et les objectifs du projet : 30 lauréats contributeurs la première année et 50 articles durant les six premiers mois.
- **Scénario 2 — Recherche :** saisir un mot-clé et vérifier que les articles correspondants sont affichés sans rechargement de la page.
- **Scénario 3 — Filtres par catégorie :** sélectionner « Conseils Carrière », « Tutoriels Laravel », « Insertion Professionnelle » ou « Architecture & Bonnes Pratiques », puis revenir à « Tous ».
- **Scénario 4 — Lecture rapide :** ouvrir une carte pour afficher la modale, lire le résumé et le contenu de démonstration, puis fermer la fenêtre.
- **Scénario 5 — État vide et pagination :** rechercher un terme sans résultat, réinitialiser les filtres et vérifier la pagination au-delà de neuf articles. La maquette contient dix articles fictifs pour illustrer ce comportement.
- **Scénario 6 — Affichage mobile :** réduire la fenêtre à environ 375 px, ouvrir et fermer le menu mobile et vérifier l'affichage des cartes sur une seule colonne.

**Choix technique de la maquette :** Tailwind CSS pour la présentation et JavaScript natif (Vanilla JS) pour les interactions. Alpine.js n'est pas utilisé. Les articles affichés sont des exemples de démonstration et ne proviennent pas encore du backend Laravel.

## 3. Présentation des livrables du Sprint 0

### Cadrage et analyse

- `docs/cadrage/note-cadrage.md` — contexte, périmètre et objectifs du projet.
- `stack-technique.md` — technologies retenues et rôle de chaque outil (chemin exact à confirmer dans le dépôt).
- `docs/produit/vision-produit.md` — vision, valeur apportée et objectifs chiffrés.
- `docs/analyse/empathie.md` — cartes d'empathie de Youssef, Sara et Karim, avec Pains, Gains et opportunités.
- `docs/analyse/personas.md` — deux personas primaires et un persona secondaire.
- `scrum/product-backlog.md` — quatre Epics et douze User Stories priorisées selon MoSCoW, pour une estimation initiale totale de 42 Story Points.

### Conception

- `docs/conception/user-flow.md` — parcours de l'utilisateur depuis l'accueil jusqu'à la recherche et à la lecture d'un article.
- `docs/conception/ui-kit.md` — palette Indigo/Slate, couleurs des catégories, typographie et composants réutilisables.
- `docs/conception/maquettes/index.html` — prototype interactif responsive de la page d'accueil.

### Socle technique

- `src/` — application Laravel avec la route `/hello` et une vue de réponse.
- Configuration de la connexion MySQL et migrations initiales.
- Environnement de test isolé dans `.env.testing`.
- Tests automatisés exécutés avec `php artisan test`.

**État de démonstration technique :** la préparation de la route `/hello`, de la configuration `.env.testing` et des tests a été abordée. Une erreur de type liée à l'import de `Illuminate\View\View` a notamment été identifiée pendant le travail. Le fonctionnement final de la route, la connexion MySQL et le résultat des tests doivent être démontrés et consignés pendant la revue ; ils ne sont pas considérés comme validés sans preuve d'exécution.

## 4. Vérification de la Definition of Done

- **Documentation :** les documents de cadrage, d'analyse, de vision et le Product Backlog sont préparés et doivent être vérifiés dans la branche `sprint0`.
- **Cohérence fonctionnelle :** la maquette reprend les parcours décrits dans le User Flow et les composants du UI Kit.
- **Interactions front-end :** recherche, filtres, modale, état vide, pagination et menu mobile sont présents dans le code de la maquette.
- **Responsive :** le code prévoit une grille mobile à une colonne et une mise en page adaptée aux écrans plus larges ; la vérification visuelle sur navigateur et à 375 px reste à effectuer ou à confirmer en séance.
- **Laravel :** la route `/hello` doit répondre correctement après correction de l'import de la classe View.
- **MySQL :** la connexion et les migrations doivent être exécutées avec succès.
- **Tests :** la commande `php artisan test` doit être lancée depuis `src/` et son résultat réel doit être ajouté au présent procès-verbal.
- **Sécurité :** aucun mot de passe ni secret ne doit être commité dans le dépôt Git.

**Résultat de `php artisan test` :** À renseigner après exécution (nombre de tests réussis et échoués).

**Preuve technique :** Ajouter le résultat du terminal ou une capture de l'exécution de la route `/hello`, de la connexion MySQL et des tests.

## 5. Retours et arbitrages du Product Owner

À compléter pendant la séance, avec les remarques réellement formulées.

- **Livrables acceptés :** À compléter.
- **Corrections demandées :** À compléter.
- **Éléments à ajouter ou réordonner dans le Product Backlog :** À compléter.
- **Priorités retenues pour le Sprint 1 :** À confirmer avec le Product Owner.

## 6. Décision Go / No-Go

**Avis préparatoire : NO-GO provisoire tant que le socle Laravel/MySQL et les tests automatisés n'ont pas été démontrés.** Les documents et la maquette sont préparés, mais la validation technique ne peut pas être déclarée acquise sans résultat réel de `php artisan test` et démonstration de `/hello`.

- **Décision officielle du Product Owner :** À prononcer pendant la revue : **GO** si les critères techniques et documentaires sont vérifiés ; **NO-GO** si des corrections bloquantes restent nécessaires.
- **Conditions pour prononcer GO :** route `/hello` fonctionnelle, connexion MySQL opérationnelle, migrations exécutées, tests `php artisan test` réussis, maquette vérifiée sur ordinateur et mobile, et livrables acceptés par le Product Owner.
- **Date de décision :** À compléter.
- **Nom et validation du Product Owner :** À compléter.

## 7. Cap proposé pour le Sprint 1

Sous réserve de la décision GO du Product Owner :

- Mettre en place le modèle Eloquent `Article` et les relations nécessaires avec les auteurs et les catégories.
- Développer la consultation publique d'un article, en cohérence avec l'US-01 du Product Backlog.
- Prévoir une page 404 lorsque l'article demandé n'existe pas.
- Ajouter des tests Feature pour les routes et les principaux cas d'utilisation dès leur développement.
- Maintenir la documentation, le code et les choix techniques alignés : Tailwind CSS et JavaScript natif pour la maquette, sans Alpine.js.
