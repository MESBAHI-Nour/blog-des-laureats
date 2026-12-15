# User Flow — Streamix

## 1. Objectif du parcours

Ce User Flow décrit le parcours principal d'un visiteur qui arrive sur Streamix, recherche un film par son titre et consulte sa fiche. Il prévoit également le cas où aucun film ne correspond à la recherche.

## 2. Scénario principal

1. Le visiteur arrive sur la page d'accueil de Streamix.
2. Il accède au catalogue des films.
3. Il saisit le titre (ou une partie du titre) dans le champ de recherche.
4. Streamix affiche les résultats correspondants.
5. Si un film est trouvé, le visiteur sélectionne ce film et consulte sa fiche détaillée.
6. Si aucun film n'est trouvé, Streamix affiche un message et le visiteur peut modifier sa recherche ou revenir au catalogue.

## 3. Diagramme Mermaid

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir la page d'accueil de Streamix]
    B --> C[Accéder au catalogue des films]
    C --> D[Saisir un titre dans le champ de recherche]
    D --> E[Afficher les résultats de recherche]
    E --> F{Film correspondant trouvé ?}
    F -->|Oui| G[Choisir un film]
    G --> H[Consulter la fiche du film]
    H --> I([Fin : informations du film consultées])
    F -->|Non| J[Afficher « Aucun film trouvé »]
    J --> K{Que souhaite faire le visiteur ?}
    K -->|Modifier la recherche| D
    K -->|Revenir au catalogue| C
```
