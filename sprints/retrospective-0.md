# Rétrospective de Sprint 0 : Cadrage, Conception et Maquette

## 1. Fiche d'Identification de la Cérémonie

- **Projet :** Blog des Lauréats — Solicode Tanger.
- **Sprint évalué :** Sprint 0 — Cadrage, analyse des utilisateurs, conception et préparation technique.
- **Date :** À compléter selon la date réelle de la rétrospective.
- **Participants :** Formateur (Product Owner), Scrum Master et équipe projet.
- **Cadre :** Bilan collectif orienté vers l'amélioration continue, sans recherche de responsabilité individuelle.

## 2. Bilan Réflexif — Les 4 Piliers

### Ce qui a bien fonctionné

- La vision produit, les cartes d'empathie et les personas ont clarifié les besoins des apprenants, des lauréats et des formateurs.
- Le Product Backlog a organisé les fonctionnalités en quatre Epics et douze User Stories priorisées avec MoSCoW et estimées à 42 Story Points.
- Le User Flow et l'UI Kit ont donné une référence commune pour concevoir la page d'accueil.
- La maquette HTML/Tailwind permet de présenter le parcours de consultation avant de connecter les écrans au backend Laravel.
- La séparation entre documentation (`docs/`), gestion Scrum (`scrum/`, `sprints/`) et code (`src/`) facilite le suivi du projet.

### Ce qui a ralenti ou posé problème

- Plusieurs documents devaient être ajustés pour conserver les mêmes informations, chemins et choix techniques.
- La maquette a d'abord été envisagée avec Alpine.js, puis adaptée à la demande du projet : les interactions doivent désormais être réalisées en JavaScript natif, sans Alpine.js.
- La configuration de `.env.testing` nécessite une attention particulière pour isoler les tests et éviter d'utiliser les données de développement.
- Une erreur de type sur `HelloWorldController::index()` a été rencontrée à cause de l'import de `View` : Laravel retourne `Illuminate\View\View`, et non `App\Http\Controllers\View`.
- La validation du socle technique demande des preuves d'exécution : fonctionnement de `/hello`, connexion MySQL et résultat réel de `php artisan test`.

### Ce qu'on a appris

- Les User Stories et les parcours doivent être accompagnés de critères d'acceptation vérifiables.
- Une maquette interactive ne garantit pas à elle seule le bon fonctionnement du backend.
- Les choix techniques doivent rester cohérents entre le code, l'UI Kit, le README et les documents de sprint.
- En Laravel, il faut vérifier les namespaces et les imports des classes utilisées dans les contrôleurs.
- Un environnement de test distinct (`.env.testing`) et une base de données dédiée permettent d'exécuter les tests sans risquer les données de développement.

### Opportunités d'amélioration

- Automatiser davantage les vérifications du code et des liens de documentation.
- Écrire les tests PHPUnit au fur et à mesure du développement, plutôt qu'à la fin d'une fonctionnalité.
- Tester la maquette avec des tâches concrètes et observer les difficultés des utilisateurs, au lieu de demander uniquement leur avis général.

## 3. Plan d'Actions d'Amélioration Continue — Sprint 1

### Action 1 — Tester chaque fonctionnalité Laravel dès son développement

- **Responsable :** Développeur.
- **Mise en œuvre :** ajouter des tests Feature pour chaque nouvelle route et couvrir le cas nominal ainsi que les cas d'erreur importants, notamment la page 404.
- **Critère de mesure :** `php artisan test` passe sans échec avant chaque livraison de fonctionnalité.

### Action 2 — Garder une documentation alignée avec la stack réelle

- **Responsable :** Responsable documentation / équipe projet.
- **Mise en œuvre :** conserver Tailwind CSS pour le style et JavaScript natif pour les interactions de la maquette ; ne pas réintroduire Alpine.js. Mettre à jour les documents lorsqu'un choix technique change.
- **Critère de mesure :** aucun document actif ne présente Alpine.js comme une dépendance de la maquette ; les chemins relatifs et les instructions correspondent à l'arborescence réelle.

### Action 3 — Sécuriser l'environnement de test

- **Responsable :** Développeur backend.
- **Mise en œuvre :** configurer `.env.testing` avec une base de données réservée aux tests et vérifier que les tests ne modifient pas les données de développement.
- **Critère de mesure :** les tests s'exécutent avec la configuration de test et la base de développement reste intacte.

### Action 4 — Vérifier les parcours de la maquette sur plusieurs écrans

- **Responsable :** Équipe projet.
- **Mise en œuvre :** tester la recherche, les filtres, la modale, l'état vide, la pagination et le menu mobile sur ordinateur et sur un écran mobile d'environ 375 px.
- **Critère de mesure :** tous les scénarios sont vérifiés et aucun blocage fonctionnel ou débordement majeur n'est constaté.

### Action 5 — Améliorer le suivi du travail avec Git

- **Responsable :** Toute l'équipe.
- **Mise en œuvre :** faire des commits courts et explicites, liés à une tâche ou à une fonctionnalité, et vérifier la branche avant chaque push.
- **Critère de mesure :** chaque fonctionnalité du Sprint 1 est identifiable dans l'historique Git et les modifications sont poussées sur la branche prévue.

## 4. Règles d'Équipe pour le Sprint 1

- Mettre à jour la documentation dès qu'une décision de conception ou de technologie évolue.
- Démontrer les fonctionnalités avec des scénarios d'utilisation concrets.
- Exécuter `php artisan test` avant de considérer une fonctionnalité backend comme terminée.
- Exécuter `npm run build` lorsque les assets front-end sont modifiés et que le projet utilise Vite.
- Ne jamais versionner les mots de passe, clés ou autres secrets présents dans les fichiers d'environnement.
- Signaler rapidement les blocages et demander une revue dès qu'un problème empêche l'avancement.

