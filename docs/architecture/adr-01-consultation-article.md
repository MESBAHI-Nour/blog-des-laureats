# ADR-01 : Architecture MVC + Couche Service

- **Statut :** Accepté
- **Date :** 2026-12-22

## 1. Contexte

Dans le Sprint 1, l'objectif de l'US-01 est de permettre à un lecteur de consulter un article publié dans son intégralité. Cette fonctionnalité nécessite notamment de récupérer l'article demandé, de vérifier qu'il est publié et de préparer les informations à afficher.

Avec une architecture MVC classique, placer les requêtes et les traitements métier directement dans le Contrôleur risque de le rendre trop lourd. Le Contrôleur aurait alors plusieurs responsabilités : gérer la demande HTTP, accéder aux données, appliquer les règles métier et préparer l'affichage. Le code deviendrait plus difficile à lire, à maintenir et à tester.

Deux possibilités ont été examinées : conserver toute la logique dans le Contrôleur, ou ajouter une couche Service. L'ajout d'une couche Repository en plus du Service représenterait une abstraction supplémentaire qui n'est pas nécessaire pour le besoin actuel.

## 2. Décision

Pour le Sprint 1, nous adoptons une architecture **MVC + Couche Service**. La couche Service prend en charge la logique métier liée à la consultation des articles. Le Contrôleur coordonne les différentes couches sans contenir directement les requêtes métier.

Le schéma suivant représente le flux général de consultation d'un article :

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur"]
    CTRL --> SVC["Couche Service"]
    SVC --> MODEL["Modèle"]
    MODEL --> DB[("Base de données")]
    CTRL --> VIEW["Vue"]
```

### Responsabilité de chaque couche

- **Utilisateur / Navigateur :** déclenche une demande de consultation et reçoit la page affichée.
- **Contrôleur :** reçoit la demande, coordonne le traitement en appelant le Service et sélectionne la Vue à retourner. Il ne contient pas directement les requêtes métier.
- **Couche Service :** applique les règles métier nécessaires à la consultation, notamment la récupération d'un article publié et la préparation des données utiles à l'affichage.
- **Modèle :** représente les données des articles et assure l'accès aux données auprès de la base de données.
- **Base de données :** conserve les articles et les informations nécessaires à leur consultation.
- **Vue :** présente à l'utilisateur les informations de l'article sous forme de page HTML.

## 3. Conséquences

### Avantages

- Chaque couche possède une **responsabilité claire**, ce qui rend l'organisation de l'application plus compréhensible.
- Le Contrôleur reste léger : il coordonne le traitement sans regrouper les requêtes et les règles métier.
- La logique métier est isolée dans le Service, ce qui facilite son test et sa réutilisation.
- Cette organisation rend le code plus facile à maintenir et à faire évoluer lors des prochains sprints.

### Limites

- Pour une opération très simple, créer un fichier Service supplémentaire peut ajouter une étape et du code qui ne seraient pas indispensables.
