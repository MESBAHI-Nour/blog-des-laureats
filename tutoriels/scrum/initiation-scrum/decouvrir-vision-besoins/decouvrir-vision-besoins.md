# **Projet Technique : Plateforme de logement étudiant**

## **1. Explication des concepts**

- **POV (Point of View) :** exprime le problème d'un utilisateur précis, son besoin et pourquoi il en a besoin.
- **Product Goal :** définit l'objectif principal que le produit cherche à atteindre et la valeur qu'il apporte.
- **User Story INVEST :** décrit une fonctionnalité du point de vue de l'utilisateur.

**INVEST signifie :**

- **I — Independent :** indépendante des autres User Stories.
- **N — Negotiable :** négociable et adaptable.
- **V — Valuable :** apporte une valeur à l'utilisateur.
- **E — Estimable :** facile à estimer.
- **S — Small :** suffisamment petite pour être réalisée.
- **T — Testable :** vérifiable avec des critères d'acceptation.

Format : **En tant que** [utilisateur], **je veux** [fonctionnalité], **afin de** [bénéfice].

## **2. Application au projet technique**

### **A. POV**

Les étudiants qui cherchent un logement ont besoin d'une plateforme centralisée pour consulter des annonces de logements adaptées à leur budget et à leurs besoins, afin de trouver plus facilement un logement et de contacter les propriétaires ou les agences.

### **B. Product Goal**

Créer une plateforme qui facilite la recherche de logements pour les étudiants en regroupant les annonces, les informations et les moyens de contact avec les propriétaires et les agences, en commençant par la ville de Tanger.

### **C. User Stories**

**US01 — Rechercher un logement**

**User Story :**

En tant qu'étudiant, je veux consulter et filtrer les annonces de logements selon la ville et mon budget afin de trouver un logement adapté à mes besoins.

**Critères d'acceptation :**

1. La plateforme affiche les annonces de logements disponibles.
2. L'étudiant peut filtrer les annonces par ville et budget.
3. Chaque annonce affiche le prix, la localisation et les informations principales du logement.
4. Un message s'affiche si aucun logement ne correspond aux critères.

**US02 — Publier une annonce**

**User Story :**

En tant que propriétaire, je veux publier une annonce de logement afin de proposer mon logement aux étudiants.

**Critères d'acceptation :**

1. Le propriétaire peut ajouter une annonce avec le titre, la description, le prix et la localisation.
2. Les champs obligatoires doivent être renseignés.
3. Le propriétaire reçoit un message de confirmation après publication.
4. L'annonce publiée apparaît dans le catalogue des logements.