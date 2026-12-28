# Test utilisateur — Incrément du Sprint 1 : Consultation d’un article

## 1. Cadre du test

- **Projet :** Blog des Lauréats
- **Incrément évalué :** Sprint 1 — consultation publique des articles
- **Parcours concernés :** page d’accueil (`/`), page de détail (`/articles/{id}`) et page d’erreur `404`
- **Date du test :** 28 décembre 2026
- **Documents de référence :** [Planification du Sprint 1](../../sprints/sprint-1.md) et [Personas de l’itération 1](../analyse/personas-iteration-1.md)

### Participants

- **Youssef — Visiteur / Apprenant :** évalue la facilité de consultation des articles sur mobile et sur ordinateur.
- **Sara — Lauréate / Auteure :** vérifie la lisibilité et la présentation du contenu éditorial.
- **Karim — Modérateur / Administrateur :** vérifie que les brouillons ne sont pas accessibles au public et que la page `404` s’affiche correctement.

## 2. Scénarios évalués

### Scénario 1 — Consulter les articles publiés

L’utilisateur ouvre la page d’accueil et parcourt les cinq articles publiés. Il vérifie que seuls les articles accessibles au public sont affichés et qu’aucun brouillon n’apparaît dans la liste.

### Scénario 2 — Lire un article dans son intégralité

L’utilisateur sélectionne un article depuis la page d’accueil. Il consulte son titre, son auteur, sa date de publication et son contenu complet, puis utilise le lien de retour pour revenir à l’accueil. Le temps de lecture estimé est également observé lorsqu’il est disponible ; cet élément relève de l’évolution prévue par **US-10** et ne constitue pas un critère d’acceptation de **US-01**.

### Scénario 3 — Consulter une page inexistante ou non accessible

L’utilisateur tente d’accéder à un article inexistant (par exemple `/articles/999`) ou à un brouillon. Il vérifie que l’application retourne une réponse `404` et que le message affiché lui permet de comprendre la situation et de revenir à l’accueil.

## 3. Synthèse des retours utilisateurs

### Points appréciés (+)

- La lecture est jugée agréable sur mobile (largeur d’écran de 375 px) comme sur ordinateur.
- La présentation des informations de l’article facilite sa consultation.
- Le lien de retour vers la page d’accueil rend la navigation plus simple.
- La page `404`, rédigée en français et accompagnée d’un bouton de retour, aide l’utilisateur à reprendre sa navigation.
- Lorsque le temps de lecture estimé est affiché, cette indication est considérée comme utile.

### Difficultés et points à améliorer (-)

- En l’absence de filtre ou de recherche, retrouver un sujet précis devient plus difficile lorsque le nombre d’articles augmente.
- L’absence d’indication de catégorie rend le classement des articles moins évident.

### Questions soulevées (?)

- Comment retrouver rapidement les articles portant sur un thème précis, comme Laravel, la carrière ou les entretiens ?
- Selon quels critères les articles récents seront-ils mis en avant sur la page d’accueil ?

### Idées et décisions (!) 

- Étudier la mise en avant des trois articles les plus récents dans le cadre de **US-02**.
- Donner une priorité élevée au filtrage par catégorie prévu dans **US-03**.
- Reporter ces besoins dans le backlog afin de les prendre en compte lors de la préparation du Sprint 2.

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-01` conforme aux attentes de lecture publique).