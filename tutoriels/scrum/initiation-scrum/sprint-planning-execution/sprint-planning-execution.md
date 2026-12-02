# Fiche technique — Planifier, découper et piloter un Sprint

## 1. Présentation de l'atelier

**Mission :** M5 — Collaborer au sein d'une équipe technique agile  
**Compétence :** C.351 — Piloter un projet avec Scrum  
**Projet support :** Streamix — Plateforme de streaming / films  
**Sujet :** Sprint Planning et pilotage quotidien du Sprint

Cette fiche présente un exemple de planification pour Streamix. Les User Stories et les estimations ci-dessous constituent une proposition de travail à adapter au Product Backlog réel du projet.

### Contexte du projet

Streamix permet aux visiteurs de découvrir un catalogue de films. Le projet utilise la stack définie pour le projet technique :

- **Frontend :** HTML, JavaScript et Tailwind CSS.
- **Backend :** PHP.
- **Échanges :** Fetch API.
- **Stockage :** fichiers JSON.
- **Données principales :** Réalisateur, Film et Genre cinématographique.

## 2. Notions fondamentales

### 2.1. Sprint Goal

Le **Sprint Goal** est l'objectif commun que l'équipe veut atteindre à la fin du Sprint. Il donne une direction au travail et explique la valeur attendue pour l'utilisateur. Il ne représente pas une simple liste de tâches.

**Sprint Goal proposé pour Streamix :**

> Permettre au visiteur de consulter le catalogue des films et d'accéder aux informations principales de chaque film, notamment son réalisateur et son genre.

### 2.2. Sprint Backlog

Le **Sprint Backlog** regroupe l'objectif du Sprint, les User Stories sélectionnées pour ce Sprint et le plan de travail nécessaire pour les réaliser. Les développeurs choisissent les éléments réalisables en tenant compte de la capacité disponible et discutent du plan avec le Product Owner.

### 2.3. Découpage en micro-tâches

Une User Story est découpée en tâches techniques simples, réalisables et vérifiables. Pour cet atelier, chaque micro-tâche doit durer **entre 1 et 3 heures**.

Une bonne micro-tâche décrit un résultat concret : préparer les données, développer un endpoint PHP, afficher les données ou tester le résultat. Une tâche trop longue doit être découpée davantage.

### 2.4. Tableau Kanban et WIP

Le tableau Kanban rend le travail visible. Chaque carte représente une tâche et se déplace d'une colonne à l'autre selon son état.

| Colonne | Signification |
|---|---|
| À faire | Tâches sélectionnées, pas encore commencées. |
| En cours | Tâches actuellement réalisées. |
| À vérifier / Tester | Tâches terminées par le développeur, en attente de vérification. |
| Terminé | Tâches vérifiées et conformes aux critères d'acceptation. |

**WIP (Work In Progress)** signifie « travail en cours ». Une limite WIP fixe le nombre maximal de tâches autorisées dans une colonne. Elle évite de commencer trop de tâches en même temps et aide l'équipe à terminer le travail déjà commencé.

**Règles WIP proposées :**

- Maximum **2 tâches** dans la colonne « En cours ».
- Maximum **2 tâches** dans la colonne « À vérifier / Tester ».
- Lorsqu'une limite est atteinte, l'équipe aide à terminer ou à débloquer une tâche avant d'en commencer une nouvelle.

Une tâche bloquée reste visible sur le tableau avec une étiquette **Bloquée** et une courte description du problème.

### 2.5. Daily Scrum

Le **Daily Scrum** est un événement quotidien de 15 minutes maximum. Il permet aux développeurs d'inspecter l'avancement vers le Sprint Goal, de coordonner leur travail et d'identifier les obstacles.

Pour cet atelier, l'équipe utilise les trois questions suivantes :

1. **Qu'ai-je réalisé depuis le dernier Daily Scrum ?**
2. **Que vais-je réaliser avant le prochain Daily Scrum ?**
3. **Est-ce que je rencontre un blocage qui m'empêche d'avancer ?**

Ces questions constituent un format pratique de discussion. L'essentiel est de vérifier l'avancement vers l'objectif et d'adapter le plan de travail.

## 3. Planification du Sprint pour Streamix

### 3.1. User Stories sélectionnées

Les deux User Stories suivantes contribuent directement au Sprint Goal.

| ID | User Story | Priorité |
|---|---|---|
| US01 | En tant que visiteur, je veux consulter la liste des films afin de découvrir le catalogue. | Haute |
| US02 | En tant que visiteur, je veux consulter les informations principales d'un film afin de mieux le connaître. | Haute |

**Périmètre de ce Sprint :** afficher la liste des films, puis afficher pour un film les informations disponibles concernant son titre, son réalisateur et son genre. Le filtrage, la recherche et les autres fonctionnalités ne sont pas inclus dans cet exemple de Sprint.

### 3.2. Sprint Backlog et découpage technique

| User Story | Micro-tâche technique | Estimation |
|---|---|---:|
| US01 | Préparer et vérifier les données des films dans le fichier JSON. | 1 h |
| US01 | Développer en PHP l'endpoint qui renvoie la liste des films au format JSON. | 2 h |
| US01 | Récupérer les données avec Fetch API et afficher la liste dans l'interface HTML/Tailwind. | 2 h |
| US02 | Développer en PHP l'endpoint qui renvoie les informations d'un film sélectionné. | 2 h |
| US02 | Récupérer et afficher le titre, le réalisateur et le genre du film. | 2 h |
| US02 | Tester l'affichage des détails et les cas où un film n'est pas trouvé. | 1 h |
| | **Charge totale estimée** | **10 h** |

Chaque tâche est estimée entre 1 et 3 heures, conformément à la consigne. Ces estimations sont indicatives et doivent être ajustées selon l'état réel du code et les compétences de la personne qui réalise le travail.

### 3.3. Conditions de validation des User Stories

**US01 — Liste des films :**

- La page affiche les films présents dans les données JSON.
- Les informations affichées correspondent aux données reçues du backend PHP.
- Un message adapté est affiché si la liste est vide ou si le chargement échoue.

**US02 — Détails d'un film :**

- Le visiteur peut ouvrir les détails d'un film sélectionné.
- Les informations disponibles du film, de son réalisateur et de son genre sont affichées correctement.
- Un message adapté est affiché lorsque le film demandé n'existe pas ou que le chargement échoue.

### 3.4. Organisation du Kanban

Au démarrage, les six micro-tâches sont placées dans « À faire ». Lorsqu'une tâche commence, elle passe dans « En cours ». Après son développement, elle passe dans « À vérifier / Tester ». Elle rejoint « Terminé » uniquement lorsque le résultat a été vérifié.

| À faire | En cours (WIP 2) | À vérifier / Tester (WIP 2) | Terminé |
|---|---|---|---|
| Les tâches non commencées | Maximum 2 tâches | Maximum 2 tâches | Les tâches vérifiées |

**Règles de fonctionnement :**

1. Une tâche possède un responsable et un résultat attendu.
2. Une seule personne ne commence pas plusieurs tâches au-delà de la limite WIP.
3. Une tâche ne passe à « Terminé » qu'après vérification.
4. Tout blocage est signalé sur la carte et discuté pendant le Daily Scrum.

## 4. Simulation d'un Daily Scrum et résolution d'un blocage

**Situation :** le développeur a terminé l'endpoint PHP de la liste des films. Lorsqu'il utilise Fetch API depuis la page du catalogue, le navigateur reçoit une erreur **404 Not Found**.

| Question | Réponse du développeur |
|---|---|
| Qu'ai-je réalisé ? | J'ai développé l'endpoint PHP qui doit retourner la liste des films au format JSON. |
| Que vais-je faire ? | Je vais connecter la page du catalogue à l'endpoint avec Fetch API et afficher les films. |
| Quel est mon blocage ? | Fetch API reçoit une réponse 404 : l'adresse appelée ne correspond pas à une ressource disponible. |

**Action décidée par l'équipe :**

- Vérifier le chemin réel du fichier PHP et l'URL appelée dans Fetch API.
- Vérifier que le serveur PHP est démarré et que le fichier est accessible.
- Corriger l'URL si nécessaire, puis retester la réponse JSON dans le navigateur.

**Résultat attendu :** l'endpoint répond correctement et la page peut récupérer les films. La carte reste visible comme bloquée jusqu'à ce que le problème soit résolu et vérifié. Le Daily Scrum sert à identifier le blocage ; le travail de résolution peut continuer après la réunion.

## 5. Organisation et suivi du Sprint

- **Avant le Sprint :** clarifier les User Stories, vérifier leur priorité et confirmer que l'équipe comprend le Sprint Goal.
- **Pendant le Sprint :** faire avancer les cartes Kanban, respecter les limites WIP et tenir le Daily Scrum chaque jour.
- **En cas de blocage :** rendre le problème visible, identifier une action et solliciter la personne qui peut aider.
- **À la fin du Sprint :** vérifier les User Stories, présenter le résultat obtenu et relever les améliorations possibles pour le prochain Sprint.

## 6. Conclusion

La planification du Sprint transforme les besoins du Product Backlog en un plan de travail concret. Le Sprint Goal donne la direction, le Sprint Backlog organise les User Stories et les micro-tâches, le Kanban rend l'avancement visible et le Daily Scrum aide l'équipe à se coordonner et à traiter les blocages. Pour Streamix, le résultat attendu de cet exemple est un catalogue consultable avec l'accès aux informations principales de chaque film.
