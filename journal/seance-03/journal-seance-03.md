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

- **Partie / niveau** : Partie 2 / routeur
- **Essai seul avant le prompt (durée, résultat)** : j'ai lu la partie mais je n'ai pas compris les motifs (duree : A COMPLETER)
- **Prompt envoyé** : « explique moi ca, je capte pas » avec `routes.php`
- **Réponse retenue (résumé)** : explication des routes et des motifs, puis des indices pour remplir les trous
- **Réponse rejetée ou modifiée, avec la raison** : aucune, mais je me suis trompee en remplissant : `\d` sans le `+`, et `'int'` au lieu de `'intval'`
- **Vérification effectuée (documentation, test, relecture du code)** : test des adresses dans le navigateur et avec curl
- **Apprentissage (une phrase, avec vos mots)** : le routeur lit l'adresse et la methode, et appelle la bonne fonction

### Échange n° 2

- **Partie / niveau** : Partie 3 / migration
- **Essai seul avant le prompt (durée, résultat)** : A COMPLETER
- **Prompt envoyé** : mon `actions.php` et mes gabarits, pour savoir ce qu'il restait a changer
- **Réponse retenue (résumé)** : les fonctions de `helpers.php` (dont `vue()`), `afficher_formulaire()` et `action_retour()` proposees par l'IA. J'ai deplace le reste de mon code de la seance 2 moi-meme
- **Réponse rejetée ou modifiée, avec la raison** : l'IA mettait la date de retour dans la fiche, j'ai garde ma page de retour car je la preferais
- **Vérification effectuée (documentation, test, relecture du code)** : test d'un pret et d'un retour, et les 9 tests curl
- **Apprentissage (une phrase, avec vos mots)** : `ob_start` garde le HTML au lieu de l'afficher, pour le mettre dans la mise en page

### Échange n° 3

- **Partie / niveau** : Partie 6 / defi B et journal
- **Essai seul avant le prompt (durée, résultat)** : aucun pour le defi
- **Prompt envoyé** : aide pour le defi B et relecture de mes reponses
- **Réponse retenue (résumé)** : brouillon du message de confirmation, aide pour rediger le journal, indices pour l'auto-evaluation
- **Réponse rejetée ou modifiée, avec la raison** : j'ai garde mes propres mots pour plusieurs reponses
- **Vérification effectuée (documentation, test, relecture du code)** : F5 apres un pret, le message disparait
- **Apprentissage (une phrase, avec vos mots)** : la session garde une information d'une page a l'autre

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Call to undefined function action_liste()`, `router.php` ligne 17 | La fonction n'etait pas ecrite dans `actions.php` | Ajouter `action_liste()` | Verifier qu'il y a une fonction par route |
| `no such table: equipements`, `actions.php` ligne 29 | La base etait vide | Lancer `php init.php` | Lancer `init.php` apres avoir copie le projet |
| `PDO::exec(): Argument #1 ($statement) must not be empty`, `init.php` ligne 10 | `schema.sql` etait vide | Copier celui de la seance 2 | Verifier le contenu des fichiers copies |
| `Call to undefined function vue()`, `actions.php` ligne 35 | `vue()` n'etait pas dans `helpers.php` | Ajouter la fonction | Ecrire les fonctions d'aide avant de les utiliser |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation
- **Démarche suivie** : brouillon propose par l'IA. Le message est mis dans la session avant la redirection, car les variables sont perdues quand on change de page. `vue()` le lit puis l'efface avec `unset`, et `layout.php` l'affiche
- **Résultat** (captures dans `journal/seance-03/captures/`) : `flash-pret.png` (le message s'affiche apres un pret) et `flash-apres-f5.png` (il disparait apres F5)
- **Limites constatées** : un seul message a la fois, et il faut que les cookies soient acceptes dans le navigateur, sinon la session ne marche pas

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entree unique est la seule partie de l'application accessible via le navigateur et expose vers l'exterieur
Le probleme resolu est que maintenant le code a un point d'entree unique et qu'un seul element est expose donc maintenant le code est bien organise + mieux securise

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour assurer une securite maximale en n'exposant qu'un element (pas la base ni les pages)

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Cela contient le path utilise par l'application (ex dans http://localhost:8000/equipements?id=2), l'URI est id=2
qui permet aussi de definir les actions effectuees en fonction de cet appel et de passer les parametres necessaires a cette action.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 -> path n'existe pas
405 -> path existe mais la methode est recalee (ex: methode POST exigee)

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> Dans la fonction vue() ob_start() et ob_get_clean() permettent de charger et stocker HTML avant de l'afficher pour s'assurer qu'il sera au bon endroit.
Charger sans afficher au debut puis stocker la valeur

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 
1 . Une fonction contient beaucoup d'elements a la fois par exemple dans actions : requetes SQL, erreurs,...
2 . Fonctions generalisees a envisager pour eviter les repetitions

---

## 9. Bilan

- **Une notion maintenant claire** : Structure code organise
- **Une notion encore floue** : redaction fonctions actions convenables a des chemins
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Une fonction fait trop de choses a la fois : `action_enregistrer` lit le formulaire, verifie les erreurs et fait le SQL
  2. Des requetes SQL se repetent dans plusieurs actions (ex : chercher un equipement dans `action_detail` et `action_enregistrer`)
  3. Tout est en fonctions globales, il n'y a pas de classe pour representer un equipement ou un pret
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
