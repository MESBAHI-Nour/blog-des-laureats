# Rétrospective du Sprint 1

## 1. Fiche d'identification

- **Projet :** Blog des Lauréats
- **Sprint évalué :** Sprint 1 — Socle persistant et consultation publique d'un article
- **Date :** 29 décembre 2026
- **Participants :** Product Owner, Scrum Master, Lead Tech et équipe de développement
- **Cadre :** bilan collectif orienté amélioration continue, sans recherche de responsabilité individuelle

## 2. Analyse selon les quatre piliers

### Ce qui a fonctionné

- L'architecture MVC avec couche Service a été mise en place et les contrôleurs restent séparés de la logique Eloquent.
- La migration, le modèle `Article`, la factory, le seeder et les bases MySQL de développement et de test ont permis d'obtenir des données reproductibles.
- Les routes publiques, les vues Blade, la gestion des 404 et les tests PHPUnit ont validé les parcours techniques prévus.
- Les livrables Scrum, techniques et de qualité ont été organisés dans des dossiers cohérents et reliés au plan du Sprint.

### Ce qui a freiné

- La page d'accueil réalisée n'était pas suffisamment fidèle à la maquette validée, ce qui a conduit les utilisateurs à rejeter l'incrément pendant la Sprint Review.
- L'écart entre la maquette UX/UI et le développement n'a pas été détecté avant la démonstration au Product Owner.
- Les preuves de test utilisateur ont identifié des scénarios non évalués du fait du rejet initial de l'interface.
- Les commits locaux ont utilisé des messages génériques et n'ont pas systématiquement lié les livrables aux Issues avec `Closes #`.

### Ce qu'on a appris

- La réussite technique ne garantit pas l'acceptation utilisateur : une vérification DoD doit être complétée par une revue UX/UI observable.
- Une maquette validée doit servir de contrat visuel vérifiable, avec un contrôle d'écarts avant la démonstration.
- Les scripts de test, les bases dédiées et les preuves d'exécution sont indispensables pour distinguer une fonctionnalité implémentée d'une fonctionnalité réellement démontrée.
- Chaque livrable documentaire ou applicatif doit être relié à son Issue dès sa préparation pour rendre la clôture Git vérifiable.

### Opportunités

- Ajouter une revue visuelle comparant la maquette aux écrans développés avant chaque Sprint Review.
- Raccourcir la boucle de retour utilisateur en planifiant une démonstration intermédiaire sur les fonctionnalités à forte valeur UX.
- Vérifier régulièrement l'état des Issues, des commits et des livrables afin d'éviter une fermeture tardive.
- Commencer les maquettes S2 au début du Sprint 2, sans déborder sur le périmètre documentaire du Sprint 1.

## 3. Actions d'amélioration

### Action 1 — Contrôle UX avant démonstration

- **Responsable :** Lead Frontend et Product Owner.
- **Mise en œuvre :** réaliser une grille de comparaison maquette/implémentation couvrant disposition, couleurs, typographie, parcours, responsive et états principaux.
- **Critère de mesure :** 100 % des écrans présentés sont comparés à la maquette avant la Sprint Review et aucun écart bloquant n'est accepté sans décision documentée.

### Action 2 — Commits reliés aux Issues

- **Responsable :** Scrum Master avec validation des développeurs.
- **Mise en œuvre :** utiliser un format de commit fonctionnel explicite et ajouter `Closes #<numéro>` aux commits qui clôturent une Issue.
- **Critère de mesure :** sur les Issues du sprint suivant, 100 % des Issues fermées sont référencées par un commit contenant `Closes #<numéro>` correspondant.

### Action 3 — Test utilisateur anticipé

- **Responsable :** Scrum Master.
- **Mise en œuvre :** programmer une démonstration intermédiaire à mi-Sprint et préparer des scénarios nominaux et d'état vide avant la revue finale.
- **Critère de mesure :** au moins un test utilisateur intermédiaire est réalisé dans chaque sprint et ses observations sont consignées avant la Sprint Review.

### Action 4 — Discipline de vérification Git

- **Responsable :** Lead Tech.
- **Mise en œuvre :** vérifier avant chaque livraison que la branche est correcte, que l'arbre de travail est propre après les fichiers prévus, que les tests passent et que les livrables sont présents.
- **Critère de mesure :** aucun push de fin de sprint ne contient de fichier attendu absent ; chaque push est précédé d'un contrôle technique documenté.

## 4. Engagement pour le Sprint 2

Le Sprint 2 démarre avec le prototypage des maquettes S2 au début du sprint. L'équipe mettra d'abord un accord visuel sur US-02, US-03A et US-03B, puis développera les fonctionnalités et vérifiera leur conformité avant la Sprint Review.
