# Procès-verbal de Sprint Review 1 : Consultation d'article

## 1. Fiche d'identification de la séance

- **Sprint évalué :** Sprint 1 — Socle persistant & Consultation publique d'un article
- **Date et modalité :** 2026-12-29
- **Participants :** Product Owner, Scrum Master, Lead Tech et équipe de développement
- **Sprint Goal rappelé :** Permettre aux visiteurs de consulter les articles publiés sous Laravel 13 connecté à MySQL, avec une architecture en couches et une gestion propre des erreurs 404.

## 2. Démonstration de l'incrément

L'équipe présente les fonctionnalités développées durant le Sprint 1 à travers les parcours suivants :

- **Parcours 1 — Page d'accueil (`/`) :** Affichage des cinq articles publiés depuis MySQL par ordre antéchronologique. Les brouillons restent masqués.
- **Parcours 2 — Détail d'article (`/articles/{id}`) :** Affichage du titre, de l'auteur, de la date de publication, du contenu et du temps de lecture, avec un lien de retour vers l'accueil.
- **Parcours 3 — Gestion des erreurs 404 :** L'accès à un identifiant inexistant ou à un article brouillon retourne la page `errors/404.blade.php` avec une réponse HTTP 404.

### Test utilisateur de l'incrément Sprint 1

- **Résultat du test :** Voir [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md).
- **Verdict :** L'incrément n'a pas été accepté par les utilisateurs.
- **Problème principal :** La page d'accueil développée ne correspond pas à la maquette validée lors du Sprint 0. Les utilisateurs ont exprimé leur déception concernant la présentation visuelle et l'expérience de navigation.
- **Conséquence :** Les utilisateurs ont refusé de poursuivre l'évaluation de l'incrément tant que les problèmes UX/UI ne seraient pas corrigés.
- **Besoin identifié :** Reprendre l'interface de la page d'accueil afin de respecter la maquette et les attentes des utilisateurs.

## 3. Audit de conformité à la Definition of Done

- **Rapport DoD :** Voir [rapport-dod-sprint-1.md](../docs/qualite/rapport-dod-sprint-1.md).
- **Résultat :** Tous les critères techniques de la Definition of Done sont validés.
- **Tests PHPUnit :** 11 tests réussis, 23 assertions.
- **Build Vite :** Réussi en 2,85 secondes.

**Observation :** La validation de la DoD technique confirme le bon fonctionnement des éléments vérifiés par l'équipe. Cependant, elle ne signifie pas que l'interface répond aux attentes UX/UI des utilisateurs. Le retour négatif du test utilisateur reste donc à traiter.

## 4. Bilan d'acceptation des User Stories

- **US-01 — Lecture d'un article complet (2 Story Points) :** Fonctionnalités développées et vérifiées techniquement, mais incrément non accepté par les utilisateurs en raison de la non-conformité de l'interface.
- **Vélocité technique :** 2 Story Points réalisés, selon les critères techniques de la DoD. Cette mesure ne doit pas être confondue avec l'acceptation utilisateur.

**Action à prévoir :** Reprendre la présentation de la page d'accueil et organiser un nouveau test utilisateur après les corrections.

## 5. Décision collégiale

### Décision : NO GO pour l'acceptation utilisateur — GO conditionnel pour le Sprint 2

L'incrément du Sprint 1 est fonctionnel sur le plan technique et satisfait les critères de la DoD technique. Toutefois, il n'est pas accepté par les utilisateurs en raison des écarts importants entre la page d'accueil développée et la maquette validée.

Le Product Owner demande donc à l'équipe de :

- Faire de la correction UX/UI de la page d'accueil une priorité du Sprint 2.
- Respecter la maquette validée lors du Sprint 0.
- Vérifier la conformité visuelle et ergonomique avant toute nouvelle présentation.
- Organiser un nouveau test utilisateur après les corrections.

Le lancement du **Sprint 2 — Page d'accueil dynamique & CRUD Catégories** est autorisé, à condition d'intégrer cette correction comme priorité dans sa planification.