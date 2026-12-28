# Procès-verbal de Sprint Review 1 : Consultation d'article

## 1. Fiche d'identification de la séance

- **Sprint évalué :** Sprint 1 — Socle persistant & Consultation publique d'un article
- **Date et modalité :** 2026-12-28 
- **Participants :** Product Owner, Scrum Master et Lead Tech / Équipe de développement
- **Sprint Goal rappelé :** Permettre aux visiteurs de consulter les articles publiés sous Laravel 13 connecté à MySQL, avec une architecture en couches et une gestion propre des erreurs 404.

## 2. Démonstration contradictoire de l'incrément

- **Parcours 1 — Page d'accueil (`/`) :** Affichage des 5 articles publiés depuis MySQL par ordre antéchronologique ; le brouillon reste masqué.
- **Parcours 2 — Détail d'article (`/articles/{id}`) :** Affichage complet avec auteur, date, temps de lecture et retour vers l'accueil.
- **Parcours 3 — Résilience 404 :** L'accès à un identifiant inexistant ou à un article brouillon retourne la page `errors/404.blade.php` avec une réponse HTTP 404.

### Test utilisateur de l'incrément Sprint 1

- **Résultat Sprint 1 :** Voir [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md). L'incrément a été validé par les utilisateurs.
- **Besoin identifié :** Besoin de filtre confirmé pour le Sprint 2.

## 3. Audit de conformité à la Definition of Done

- **Rapport DoD :** Voir [rapport-dod-sprint-1.md](../docs/qualite/rapport-dod-sprint-1.md). Tous les critères sont validés.
- **Tests PHPUnit :** 11 tests réussis, 23 assertions.
- **Build Vite :** OK en 2.85 secondes.

## 4. Bilan d'acceptation des User Stories

- **US-01 — Lecture d'un article complet (2 Story Points) :** Acceptée.
- **Vélocité acquise :** 2 Story Points.

## 5. Décision collégiale

### Décision : GO

L'incrément Sprint 1 satisfait la Definition of Done. Le Product Owner autorise le lancement du **Sprint 2 — Page d'accueil dynamique & CRUD Catégories**.
