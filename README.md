# Timer · Harmonie Games

Chrono de sessions de création, par projet. Vit sur le NAS, ouvert depuis l'accueil, avec les données sur le NAS.

## Ce que fait la V1

- Plusieurs projets en parallèle, chacun avec une discipline choisie dans une liste : Figurine, Illustration, Jeu, Pixel art ou Autre. Elle se change depuis la fiche projet.
- Choisir un projet → **Démarrer** → aller filmer → revenir → **Terminer la session**.
  Le chrono enregistre l'heure de départ : tu peux quitter l'app, verrouiller le téléphone ou même la fermer, le temps restera juste.
- Une note facultative à la fin de chaque session.
- Fiche projet : nombre de sessions, temps total, moyenne par session, dates.
- **Marquer comme terminé** : l'œuvre passe dans « Terminés » avec son bilan (ex. « 9 sessions · 11 h 40 »).
- Ajouter une session oubliée, corriger ou supprimer une session.
- **Idées** : dans la fiche projet, choisir une ambiance (Libre, Cosy, Sombre, Drôle, Épique, Étrange) et un nombre de 1 à 5, puis **Générer**. Les idées dépendent de la discipline et mélangent amorces simples et consignes plus complexes. **Garder** enregistre une idée, **×** l'écarte. Tout se passe sur le téléphone, sans réseau ni service externe.
- **Sujet** : l'étoile ☆ à côté d'une idée gardée en fait le sujet du projet. Il s'affiche en haut de la fiche et sur l'écran du chrono.
- **Bilan** : temps de la semaine et du mois, série de jours d'affilée et record, graphique des 7 derniers jours, répartition par discipline et projets les plus travaillés.
- **Session oubliée** : après 4 h de chrono, l'app propose de corriger l'heure de fin. **Terminer à une autre heure** permet aussi de le faire à tout moment.
- Sur ordinateur, le chrono s'affiche dans le titre de l'onglet.
- Hors ligne : tout reste sur le téléphone et part sur le NAS au retour du réseau.

## Installation sur le NAS

1. Sur l'accueil du NAS, l'app « Timer » pointe vers `/timer/` avec le dépôt `HarmonieG/timer`. Touche **Installer**.
2. Dans l'ancienne app (iPhone, page GitHub) : **Réglages → Copier mes données**. Si le bouton n'y est pas, ferme l'app et rouvre-la avec du réseau.
3. Dans le Timer du NAS : **Réglages → Reprendre l'ancien Timer**, colle, valide. Recommencer ne crée pas de doublon.

Les données sont dans `/volume1/apps-donnees/timer`, un fichier par personne, avec 30 copies quotidiennes dans `copies`. La connexion est celle de l'accueil.

`donnees.php` n'accepte une écriture que si le fichier n'a pas changé depuis la lecture ; sinon la page relit, fusionne et recommence. `widget.php` et `recherche.php` servent l'accueil (format dans le README de `nas-home`).

La page GitHub (`harmonieg.github.io/timer`) reste en place le temps du déménagement, avec son ancienne synchro facultative vers `timer-data`.

## Au quotidien

- Le point en haut à droite indique l'état : **Sur le NAS**, **Synchro…**, **Hors ligne** ou **Erreur**. Touche-le pour synchroniser.
- Hors ligne, le chrono marche et tout part au retour du NAS.
- Si tu modifies `sw.js` ou la liste des fichiers, change aussi `timer-v2` au début du fichier.

## Format des données

```json
{
  "version": 1,
  "projects": [
    { "id": "…", "name": "Figurine Chopper", "discipline": "Figurine | Illustration | Jeu | Pixel art | Autre",
      "status": "active | done", "createdAt": 0, "finishedAt": null, "updatedAt": 0,
      "ideas": [ { "id": "…", "text": "Un nain forgeron dans une forge", "createdAt": 0 } ],
      "subject": "Un nain forgeron dans une forge" }
  ],
  "sessions": [
    { "id": "…", "projectId": "…", "start": 0, "end": 0, "note": "", "createdAt": 0, "updatedAt": 0 }
  ],
  "running": { "projectId": null, "start": null, "updatedAt": 0 }
}
```

Les dates sont en millisecondes (timestamp Unix). Les éléments supprimés restent dans le fichier avec `"deleted": true`, pour que la suppression se propage aux autres appareils. Ce format simple pourra être lu plus tard depuis Unity ou un script.
