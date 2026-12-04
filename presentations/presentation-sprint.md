---
marp: true
theme: default
paginate: true
header: "Solicode N3 - Sprint Review 0 : Cadrage et Maquette d'Accueil"
footer: "Encadrant : ESSARRAJ Fouad | Solicode Tanger"
---

<!-- _class: lead -->
# Sprint Review 0 : Blog des Lauréats
### Cadrage, Empathie Usagers et Maquette de la Page d'Accueil

- **Apprenant :** Apprenant Solicode
- **Encadrant :** ESSARRAJ Fouad
- **Établissement :** Solicode Tanger
- **Domaine :** Développement Web & Conduite de Projet Agile
- **Compétence :** Cadrer un produit numérique et prototyper l'interface
- **Date :** 2026-12-03

---

# 1. Objectif du Sprint 0 (Sprint Goal)

- **Timebox :** 10 jours ouvrés (80 heures indicatives).
- **Objectif :**
  - Cadrer le périmètre initial du *Blog des Lauréats*.
  - Comprendre les utilisateurs par le Design Thinking.
  - Prioriser le Product Backlog selon MoSCoW.
  - Livrer une maquette HTML/CSS responsive et validée.
- **Engagement Sprint 0 :** 4 User Stories prioritaires (**11 Story Points**).

---

# 2. Périmètre du Produit (In / Out-of-Scope)

- **In-Scope (MVP ciblé) :**
  - Page d'accueil dynamique avec articles récents et filtres par catégorie.
  - Lecture d'articles détaillés et profils publics des lauréats.
  - Espace de rédaction avec cycle de validation (*Brouillon*, *Soumis*, *Publié*).
- **Out-of-Scope (Exclusions formelles) :**
  - Messagerie instantanée ou forum entre membres.
  - Application mobile native dans les premiers sprints web.
  - Monétisation, publicités ou commentaires anonymes.

---

- **Éléments révélés ou précisés pendant les échanges, à étudier avant toute intégration au périmètre :**
  - Des contenus pratiques sur la recherche de stage, la préparation aux entretiens et la compréhension du marché du travail.
  - Un annuaire des lauréats consultable avec des filtres, ainsi qu'une éventuelle visibilité pour les recruteurs.
  - La présentation de portfolios publics et la vérification des profils/contenus par l'administration.
- **Statut :** ces éléments sont des besoins ou pistes complémentaires ; ils ne remplacent pas le périmètre initial du MVP
  
---

# 3. Stack Technique Validée

- **Backend :** Laravel 13 (PHP 8.2+), architecture MVC + couche Service.
- **Base de données :** MySQL (relations Articles, Catégories, Utilisateurs).
- **Interface :** Tailwind CSS et bibliothèque **Preline UI**.
- **Réactivité client :** Alpine.js pour filtres, menus et modales.
- **Sécurité :** Policies / Gates Laravel et rôles **Spatie RBAC**.
- **Tests :** PHPUnit pour les tests unitaires et fonctionnels.
- **Mobile** :kotlin

---

# 4. Immersion Usagers & Rapport d'Empathie

- **Panel terrain :** 9 entretiens (6 apprenants, 1 administrateur, 2 formateurs).

- **Douleurs identifiées :**
  - Perte de contact après la formation et profils non actualisés spontanément.
  - Faible participation aux opportunités déjà partagées et manque de coordination du suivi.
  - Difficulté à trouver des retours concrets sur le marché marocain et les parcours des lauréats.

---

- **Opportunités retenues :**
  - **Pour les apprenants :** interface simple et moderne, articles courts, filtres (vues, âge), profils des lauréats, mode sombre et commentaires.
  - **Pour les formateurs :** garder le contact, suivre la situation pro, rechercher par année/entreprise, coordination avec le Career Center.
  - **Pour l'administrateur :** annuaire des lauréats, portfolios publics validés, protection des données personnelles.

- **Point à approfondir :** le besoin dépasse la lecture d'articles ; les apprenants recherchent des expériences concrètes et une aide à l'insertion professionnelle.

---

# 5. Personas Cibles & Vision Produit

- **Youssef (Apprenant, 21 ans) :** cherche des retours concrets sur les entretiens et stages.

- **Karim (Formateur, 36 ans) :** souhaite fédérer les promotions et garantir la qualité technique.

- **Ahmed (Administrateur, 40 ans) :** vérifie les comptes, contrôle les portfolios et protège les données personnelles.

- **Nabil (Recruteur, 35 ans,hypothèse) :** consulte les compétences et portfolios publics et filtre les profils correspondant à ses besoins.

- **Product Goal :** offrir un média institutionnel pérenne, structuré par catégories et modéré par l'établissement.


---

# 6. Product Backlog MoSCoW (Focus Sprint 0)

- **US-01 (Must — 3 SP) :** Consulter la liste des articles publiés sur l'accueil.
- **US-02 (Must — 2 SP) :** Lire un article complet avec fiche auteur.
- **US-03 (Must — 3 SP) :** Filtrer les articles par catégorie thématique.
- **US-08 (Must — 3 SP) :** Disposer d'un référentiel clair de catégories.
- **Total prototypé :** 11 / 11 Story Points.

---

# 7. UI Kit & User Flow

- **UI Kit (`ui-kit.md`) :**
  - Couleur primaire `indigo-600`, neutres `slate-50 / slate-900`.
  - Badges sémantiques : Carrière (`emerald`), Laravel (`amber`), Architecture (`sky`).
  - Contrastes conformes **WCAG AA** (ratio supérieur à 4.5:1).
- **User Flow (`user-flow.md`) :**
  - Atterrissage Hero $\rightarrow$ Recherche / Filtres $\rightarrow$ Grille d'articles $\rightarrow$ Modale de lecture rapide.

---

# 8. Démonstration Live de la Maquette

- **Support exécutable :** `docs/conception/maquettes/index.html`.
- **Scénarios démontrés en séance :**
  1. Chargement de la Hero Section et des 4 indicateurs d'impact.
  2. Filtrage instantané par catégorie avec Alpine.js et retour via "Tous".
  3. Recherche textuelle en direct sur les cartes d'articles.
  4. Ouverture et fermeture de la modale de lecture complète.
  5. Adaptation responsive mobile (375px) et menu hamburger.

---

# 9. Tests d'Utilisabilité & Audit DoD

- **Tests utilisateurs (4 participants) :**
  - 4/4 comprennent l'accueil en moins de 5 secondes.
  - 4/4 filtrent, recherchent et ouvrent une modale sans blocage.
  - 4/4 valident la lisibilité sur écran mobile 375px.
- **Audit Definition of Done :** **6 / 6 critères conformes** (HTML/CSS autonome, responsive, zéro erreur JS, WCAG AA, sync UI Kit/User Flow, validation PO).

---

<!-- _class: lead -->
# 10. Décision Go / No-Go & Cap Sprint 1

- **Décision collégiale :** **GO !** (11 / 11 Story Points acceptés).
- **Actions retenues en Rétrospective 0 :**
  - Maintenir une architecture stricte en 2 couches (Contrôleur $\rightarrow$ Service).
  - Écrire les tests fonctionnels Laravel dès chaque nouvelle route.
  - Réaliser des commits atomiques clairs sur la branche du sprint.
- **Actions méthodologiques retenues après la Sprint Review :**
  - Préparer des scénarios d'usage concrets pour les prochains tests.
  - Privilégier les questions ouvertes et éviter de se limiter à demander si l'interface plaît.
  - Observer les comportements et les blocages réels, puis ajuster le backlog à partir des retours obtenus.