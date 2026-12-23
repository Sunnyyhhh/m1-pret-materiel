# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |  ETU003174 |
| **Nom et prénom** |  RANARIVELO Miarisoa Fitahiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Sunnyyhhh/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows - PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. Repetition de code
  2. Code logique php au milieu d'html
  3. Mal organisation du code (refactorisation possible pour reutiliser le code au max)

Visite des liens : /, /equipements, /equipements/3?q=cam et /n-importe-quoi.
On peut observer que la methode reste GET pour les tests effectues dans le navigateur. Aussi, la combinaison entre le chemin et la requete forment a eux deux l'URI. La requete contient les parametres passes via le lien et le chemin indique le simple processus a suivre 

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17h00| 1 | Point d'entree unique de l'application | configuration fichiers | demander de faire des trous et donner des indices sur les demarches par une IA|
| 18h00| 2 | Routage generalise| fonctions actions | redaction fonction simple avec echo |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : 
Avec l'utilisation de rtrim, /equipements et /equipements/ sont consideres comme egaux car rtrim enleve les caracteres speciaux et espaces a la fin cote droit d'une chaine de caracteres, d'apres la configuration actuelle, seul le '/' est retire. Avant l'utilisation de rtrim, /equipements et /equipements/ etaient donc traites differemment.
public/ est passe racine du serveur car le fichier index.php s'y trouve mais aussi pour des raisons de securite , en ne laissant qu'un point d'entree unique dans l'application => public/index.php le point d'entree

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : 
... deballe le tableau, chaque case devient un parametre de la fonction
On distingue 404 et 405 pour reconnaitre plus facilement les erreurs et les traiter comme il se doit . Ca peut aussi etre utilise pour reperer d'eventuelles attaques de securites par exemple. 
404 est pour indique qu'un lien / chemin n'existe pas et 405 veut dire que le lien existe bien mais que la methode utilisee pour l'appeler est fausse (ex : get au lieux de post)
On convertit justement les parametres en entier pour eviter une injection XSS potentielle mais aussi parce que la fonction a explicitement besoin d'un entier comme argument

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 
Actuellement, on ecrit la logique par rapport a une lien une seule fois grace a actions.php contrairement a avant ou il fallait ecrire ca directement dans le fichier concerne + avec repetitions possibles comme avant on devait initier la connexion a la base a chaque page, appeler header et footer a chaque page aussi.
1 fichier est accessible directement depuis le navigateur: index.php qui est le point d'entree unique de l'application

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :
Ils ne doivent pas etre accessibles via le navigateur, il faut les proteger et garder le fait que le seul point d'entree de l'application est /public/index.php

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui, la page d'accueil s'affiche |
| `GET /equipements/` | 200 | Oui, `rtrim` enleve le `/` de la fin |
| `GET /equipements/3?q=x` | 200 | Oui, `?q=x` ne fait pas partie du chemin |
| `GET /equipements/999` | 404 | Oui, l'equipement n'existe pas dans la base |
| `GET /equipements/abc` | 404 | Oui, `abc` n'est pas un nombre, aucune route ne correspond |
| `POST /equipements` | 405 | Oui, l'adresse existe mais seulement en GET |
| `GET /prets/3/retour` | 405 | Oui, l'adresse existe mais seulement en POST |
| `POST /prets/3/retour` (prêt déjà rendu) | 404 | Oui, teste avec le pret 1 qui est deja rendu dans ma base |
| `GET /index.php` | 404 | Oui, aucune route ne correspond a `/index.php` |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite code 200, le fichier se telecharge tout seul
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois
- **Explication du risque** : n'importe qui connait l'adresse peut telecharger toute la base, avec les noms et les emails des emprunteurs, sans mot de passe
- **Règle d'architecture retenue** : ne mettre dans `public/` que ce que tout le monde peut voir (index.php, css, js). La base, la configuration et les mots de passe restent en dehors

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
