# Atelier Scrum — Valider l'incrément, animer la Sprint Review et la Rétrospective

**Projet technique :** Streamix — Plateforme de streaming / Films  

> **Important :** ce document fournit un exemple adapté au projet Streamix. Les scénarios doivent être exécutés sur l'application réelle. Les feedbacks ci-dessous sont des exemples simulés : ils doivent être remplacés ou confirmés par les réponses d'un utilisateur externe avant la soutenance.

---

## 1. Objectif de l'atelier

À la fin du Sprint 1, l'équipe examine le résultat obtenu, échange avec les utilisateurs et cherche à améliorer sa manière de travailler.

Deux événements Scrum sont organisés :

- **Sprint Review :** inspecter l'incrément avec les parties prenantes, recueillir leurs retours et adapter le Product Backlog si nécessaire.
- **Sprint Retrospective :** analyser la façon dont l'équipe a travaillé et décider d'améliorations pour le Sprint 2.

La Review concerne principalement le produit. La Retrospective concerne principalement l'équipe, ses pratiques et ses outils.

## 2. Notions fondamentales

### 2.1 Sprint Review

La Sprint Review est une réunion organisée à la fin du Sprint. Le développeur présente les fonctionnalités terminées dans le logiciel, explique ce qui a été réalisé par rapport à l'objectif du Sprint et recueille les réactions des parties prenantes.

Ce n'est pas une simple présentation de diapositives ni uniquement une séance de validation. C'est un échange qui permet de comprendre les besoins et, si nécessaire, de faire évoluer le Product Backlog.

### 2.2 Sprint Retrospective

La Sprint Retrospective est une réunion réservée à l'équipe Scrum. Elle permet d'inspecter la manière de travailler pendant le Sprint : organisation, communication, qualité du code, outils et difficultés rencontrées.

L'équipe choisit ensuite quelques actions concrètes pour améliorer son efficacité et la qualité du produit au Sprint suivant.

### 2.3 Définition de Done (DoD)

La **Definition of Done** est un ensemble commun de critères de qualité qui permet de savoir si un élément de travail est réellement terminé. Une fonctionnalité qui ne respecte pas la DoD ne doit pas être présentée comme terminée.

Pour Streamix, la checklist de vérification proposée est la suivante :

- [ ] La fonctionnalité prévue est développée et intégrée au projet.
- [ ] Le scénario d'utilisation fonctionne du début à la fin.
- [ ] Les données sont enregistrées et relues correctement.
- [ ] Les validations et messages d'erreur nécessaires sont présents.
- [ ] Les tests prévus ont été exécutés et leurs résultats sont vérifiés.
- [ ] Aucun défaut bloquant connu ne reste sur la fonctionnalité.
- [ ] Le code respecte les conventions retenues pour le projet.

**Résultat de la vérification :** à compléter après avoir testé chaque fonctionnalité sur l'application. Ne cocher que les critères réellement vérifiés.

## 3. Préparation et déroulement de la Sprint Review

### 3.1 Préparation

Avant la réunion, je prépare :

1. Une version fonctionnelle de Streamix et les données nécessaires à la démonstration.
2. Des scénarios simples qui représentent des besoins d'utilisation réels.
3. La checklist DoD pour vérifier les fonctionnalités présentées.
4. Un moyen de noter les questions, remarques et propositions des participants.

La démonstration est réalisée directement dans l'application. Les diapositives servent à expliquer le contexte et le bilan, mais ne remplacent pas la démonstration en direct.

### 3.2 Scénarios de démonstration — Streamix

Le projet Streamix est organisé autour de trois entités principales : **Réalisateur**, **Film** et **Genre cinématographique**. Les scénarios suivants sont à exécuter uniquement si les fonctionnalités correspondantes sont présentes dans la version du Sprint 1.

| N° | Besoin utilisateur | Démonstration en direct | Vérification attendue |
|---|---|---|---|
| 1 | Consulter les films disponibles | Ouvrir la page de liste des films. | Les films enregistrés s'affichent avec les informations prévues. |
| 2 | Ajouter un film | Saisir les informations d'un film puis enregistrer. | Le film est ajouté et apparaît dans la liste. |
| 3 | Associer un réalisateur | Choisir un réalisateur lors de la création ou modification d'un film. | L'association est enregistrée et correctement affichée. |
| 4 | Classer un film par genre | Choisir un genre cinématographique pour un film. | Le genre associé est correctement enregistré et affiché. |
| 5 | Consulter les détails d'un film | Ouvrir un film depuis la liste. | Les informations disponibles du film sont présentées correctement. |

**Scénarios réellement démontrés :** à compléter.  
**Fonctionnalités non terminées ou non démontrées :** à compléter et à ne pas présenter comme terminées.

### 3.3 Déroulement proposé de la réunion

1. Rappeler l'objectif du Sprint 1.
2. Présenter brièvement le périmètre réalisé.
3. Vérifier la DoD des éléments annoncés comme terminés.
4. Faire tester ou manipuler l'application aux participants lorsque cela est possible.
5. Recueillir les retours et répondre aux questions.
6. Identifier les adaptations éventuelles du Product Backlog.

## 4. Feedbacks utilisateurs et adaptation du Product Backlog

Un feedback est une remarque, une difficulté ou une proposition formulée par une personne qui découvre ou utilise l'application. Il doit être précis et lié à un besoin réel.

### 4.1 Exemples de feedbacks à recueillir

> **Exemples simulés pour préparer l'atelier.** Pendant la soutenance, demander à un utilisateur externe de tester Streamix, noter ses propres mots et remplacer les exemples si ses retours sont différents.

| Feedback exprimé par l'utilisateur | Besoin identifié | Ajustement proposé au Product Backlog | Priorité indicative |
|---|---|---|---|
| « Je veux retrouver rapidement un film précis. » | Retrouver un film sans parcourir toute la liste. | Ajouter une recherche par titre. | Haute |
| « Je veux voir facilement le genre du film. » | Comprendre la catégorie d'un film depuis la liste. | Afficher le genre dans les informations de la liste des films. | Moyenne |
| « Je ne sais pas quelles informations saisir dans le formulaire. » | Comprendre les champs obligatoires et corriger les erreurs. | Clarifier les libellés et afficher des messages de validation. | Moyenne |

### 4.2 Exemple de traduction en éléments du Product Backlog

- **US-01 — Recherche :** En tant que visiteur, je veux rechercher un film par son titre afin de le retrouver rapidement.
  - Critère d'acceptation : lorsqu'un titre ou une partie du titre est saisi, seuls les films correspondants sont affichés.
- **US-02 — Affichage du genre :** En tant que visiteur, je veux voir le genre d'un film afin de connaître sa catégorie.
  - Critère d'acceptation : le genre associé à chaque film est visible dans la liste ou dans sa fiche détaillée.
- **US-03 — Aide au formulaire :** En tant qu'administrateur, je veux comprendre les champs du formulaire et les erreurs afin d'enregistrer correctement un film.
  - Critère d'acceptation : les champs nécessaires sont clairement identifiés et un message compréhensible apparaît en cas de saisie invalide.

Ces éléments sont des propositions. Leur ordre définitif sera décidé en fonction de la valeur pour l'utilisateur, de l'effort et de l'objectif du Sprint 2.

## 5. Bilan de la Sprint Retrospective

La rétrospective est un échange bienveillant : on analyse le processus de travail, pas la valeur des personnes. On cherche les causes et des solutions, sans accusation.

### 5.1 Les trois questions clés

| Question | Bilan proposé pour Streamix — à confirmer par le bilan réel |
|---|---|
| Qu'est-ce qui a bien fonctionné ? | Le périmètre du projet est identifié autour des films, des réalisateurs et des genres. Le travail avance fonctionnalité par fonctionnalité. |
| Qu'est-ce qui a été difficile ? | Certaines tâches peuvent être trop grandes ou mal découpées. Les tests risquent d'être réalisés trop tard si on les reporte à la fin. |
| Qu'est-ce qu'on peut améliorer ? | Découper les tâches, tester chaque fonctionnalité après son développement et actualiser régulièrement le tableau Kanban. |

### 5.2 Plan d'actions d'amélioration pour le Sprint 2

Les actions sont limitées à trois pour rester réalistes. Chaque action possède un responsable et un indicateur vérifiable.

| Action prioritaire | Responsable | Échéance | Indicateur de réussite |
|---|---|---|---|
| Découper chaque fonctionnalité du Sprint 2 en petites tâches claires avant de commencer le développement. | Développeur du projet | Au début du Sprint 2 | Chaque tâche du Sprint Backlog possède une description et un résultat attendu ; aucune tâche ne dépasse une journée de travail prévue sans être redécoupée. |
| Tester chaque fonctionnalité après son développement et noter le résultat. | Développeur du projet | Pendant tout le Sprint 2 | 100 % des fonctionnalités déclarées terminées disposent d'un résultat de test vérifié. |
| Mettre à jour le tableau Kanban à la fin de chaque journée de travail. | Développeur du projet | Quotidiennement pendant le Sprint 2 | Le tableau reflète l'état réel des tâches chaque jour travaillé. |

## 6. Conclusion

La Sprint Review permet d'inspecter le produit avec les utilisateurs et les parties prenantes. Les retours peuvent conduire à modifier le Product Backlog. La Sprint Retrospective permet à l'équipe d'améliorer son organisation et sa façon de développer.

Pour Streamix, les retours sur la recherche, l'affichage des genres et la clarté du formulaire constituent des pistes d'évolution. Au Sprint 2, les trois engagements sont de mieux découper les tâches, de tester chaque fonctionnalité et de maintenir le Kanban à jour.

---

## 7. Informations à compléter avant la soutenance

- [ ] Vérifier chaque critère de la DoD sur l'application réelle.
- [ ] Garder uniquement les scénarios réellement fonctionnels.
- [ ] Faire tester Streamix par au moins un utilisateur externe.
- [ ] Remplacer les feedbacks simulés par les retours réellement recueillis, ou indiquer clairement qu'ils sont des exemples si aucun test externe n'a pu être organisé.
- [ ] Confirmer le bilan de rétrospective à partir de l'expérience réelle du Sprint 1.
- [ ] Confirmer que les responsables et les indicateurs des actions du Sprint 2 sont réalisables.
