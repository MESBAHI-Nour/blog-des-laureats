# **Projet Technique : Streamix**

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

Les personnes qui souhaitent découvrir des films ont besoin d'une plateforme simple pour consulter un catalogue, rechercher des films et découvrir leurs informations, afin de trouver facilement des films qui les intéressent.

### **B. Product Goal**

Créer une plateforme de catalogue de films permettant aux visiteurs de rechercher et consulter des films par titre, genre et réalisateur, tout en permettant à l'administrateur de gérer les fiches des films.

### **C. User Stories**

**US01 — Rechercher un film par son titre**

**User Story :**

En tant que visiteur, je veux rechercher un film par son titre afin de le retrouver rapidement dans le catalogue.

**Critères d'acceptation :**

1. Le visiteur peut saisir tout ou une partie du titre dans un champ de recherche.
2. La plateforme affiche uniquement les films correspondant au texte saisi.
3. La recherche fonctionne même si les majuscules et minuscules sont différentes.
4. Si aucun film ne correspond, un message « Aucun film trouvé » est affiché.

**US02 — Ajouter un film**

**User Story :**

En tant qu'administrateur, je veux ajouter un film au catalogue afin de proposer de nouveaux films aux visiteurs.

**Critères d'acceptation :**

1. L'administrateur peut ajouter un film en renseignant son titre, son réalisateur et son genre.
2. Les champs obligatoires doivent être renseignés.
3. Un message de confirmation s'affiche après l'ajout du film.
4. Le nouveau film apparaît dans le catalogue.