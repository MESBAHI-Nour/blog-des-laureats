---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    font-family: Arial, sans-serif;
    background: #ffffff;
    color: #20242b;
    padding: 52px;
    font-size: 26px;
  }
  h1, h2 { color: #1f5aa6; }
  h1 { font-size: 2.0em; }
  h2 { font-size: 1.45em; }
  h3 { color: #1f5aa6; }
  strong { color: #1f5aa6; }
  section.title {
    background: #172b4d;
    color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  section.title h1, section.title h2 { color: #ffffff; }
  section.small { font-size: 22px; }
---

<!-- _class: title -->
![Logo OFPPT](../../../images/ofppt-logo.png) ![Logo SoliCode](../../../images/solicode-logo.png)
# Planifier et piloter un Sprint

## Sprint Goal · Sprint Backlog · Kanban · Daily Scrum

---

# 1. Objectif de l'atelier

- Organiser le travail d'un Sprint.
- Transformer les User Stories en tâches courtes.
- Suivre l'avancement et gérer les blocages.

**But :** livrer une valeur utile à l'utilisateur.

---

# 2. Le Sprint Goal

**Définition**

- Objectif commun de l'équipe.
- Donne une direction au Sprint.
- Exprime la valeur attendue.

**Exemple Streamix**

Permettre au visiteur de consulter le catalogue des films et les informations principales de chaque film.

---

# 3. Le Sprint Backlog

Le Sprint Backlog contient :

- Le Sprint Goal.
- Les User Stories sélectionnées.
- Le plan pour réaliser ces stories.

**Sélection proposée**

| ID | User Story | Priorité |
|---|---|---|
| US01 | Consulter la liste des films | Haute |
| US02 | Consulter les détails d'un film | Haute |

---

# 4. Découper en micro-tâches

**Règle de l'atelier : 1 à 3 heures par tâche.**

| Micro-tâche US01 | Durée |
|---|---:|
| Préparer les données JSON | 1 h |
| Développer l'endpoint PHP | 2 h |
| Afficher les films avec Fetch API | 2 h |

**Total US01 : 5 heures**

---

# 5. Micro-tâches de la US02

| Micro-tâche | Durée |
|---|---:|
| Créer l'endpoint PHP d'un film | 2 h |
| Afficher titre, réalisateur et genre | 2 h |
| Tester les détails d'un film | 1 h |

**Total US02 : 5 heures**

**Charge totale estimée du Sprint : 10 heures.**

---

# 6. Le tableau Kanban

| À faire | En cours | À vérifier | Terminé |
|---|---|---|---|
| Non commencé | Développement | Test | Vérifié |

- Chaque carte représente une micro-tâche.
- Les cartes avancent selon leur état.
- Un blocage reste visible sur le tableau.

---

# 7. La limite WIP

**WIP = Work In Progress**

Nombre maximal de tâches en cours.

- En cours : maximum **2 tâches**.
- À vérifier : maximum **2 tâches**.
- Une tâche terminée avant d'en commencer trop.

**Pourquoi ?** Éviter la surcharge et terminer le travail commencé.

---

# 8. Le Daily Scrum

**15 minutes maximum — chaque jour**

1. Qu'ai-je réalisé depuis le dernier Daily Scrum ?
2. Que vais-je réaliser avant le prochain Daily Scrum ?
3. Est-ce que je rencontre un blocage ?

**Objectif :** se coordonner et avancer vers le Sprint Goal.

---

# 9. Simulation : un blocage technique

**Développeur :**

- Hier : endpoint PHP de la liste créé.
- Aujourd'hui : connexion avec Fetch API.
- Blocage : erreur **404 Not Found**.

**Conséquence :** les films ne s'affichent pas dans le catalogue.

---

# 10. Lever le blocage

**Action décidée :**

- Vérifier le chemin du fichier PHP.
- Vérifier l'URL utilisée par Fetch API.
- Tester le serveur et la réponse JSON.

**Résultat attendu :** l'endpoint répond et les films s'affichent.

---

# 11. Résultat attendu du Sprint

- Le visiteur consulte la liste des films.
- Le visiteur accède aux détails d'un film.
- Les informations disponibles sont affichées correctement.

**Validation :** chaque User Story respecte ses critères d'acceptation.

---

<!-- _class: title -->

# Conclusion

**Planifier · Découper · Visualiser · Communiquer**

Un Sprint réussi repose sur un objectif clair, un travail réaliste et un suivi régulier.

**Streamix : un catalogue de films consultable.**
