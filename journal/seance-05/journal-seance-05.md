# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003174 |
| **Nom et prénom** | Ranarivelo Miarisoa Fitahiana |
| **Date** |  29/12/2026 |
| **Durée réelle** | environ 4h (13h44-16h33 puis 19h27-20h41) |
| **Dépôt public** |  https://github.com/Sunnyyhhh/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | Windows - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
- Routage (pour les urls)
- Autoload (pour charger les classes)
- Lecture des methodes (GET et POST)
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13h44 | 1 (fin 15h13) | Installation de Flight avec Composer, `autoload` PSR-4 dans `composer.json`, suppression de `app/autoload.php` | Composer bloque : extensions `openssl` et `curl` desactivees | Activation dans `php.ini`, puis `composer require` relance |
| 15h27 | 2 (fin 16h09) | `Flight::start()`, 3 routes, `afficher()` et `erreur()`, `AccueilController` et `EquipementController` sans heritage | Erreurs 500 : constructeur de l'ancien `Controller`, `$chemin` non definie, `int $id` | `flight.debug` pour voir le message, puis correction une par une |
| 16h14 | 3 (fin 16h33) | Migration de `PretController`, `Flight::redirect`, message flash, page 404 avec `Flight::map('notFound')`, suppression de `Router.php`, `Request.php` et `Controller.php` | Erreur 500 : `namespace` efface dans `PretController` | Remettre `namespace App\Controllers;` juste apres `<?php` |
| 19h27 | 4 (fin 19h46) | Tableau de comparaison et conclusion | Difference entre la methode HTTP et les valeurs GET et POST | Methode : faite par le routage. Valeurs : `query` et `data` |
| 19h46 | 5 (fin 20h07) | Lecture de `Route.php`, `Router.php` et `Engine.php`, tests du 405 et de la redirection avec curl | Trouver la bonne fonction (`matchUrl` et pas `hydrateUrl`) | Suivre le code et comparer avec mon routeur |
| 20h07 | 6 (fin 20h41) | Defi A : `/api/equipements` et `/api/equipements/@id` en JSON | Crochets oublies dans la route, et `erreur()` qui renvoie du HTML | `[Classe::class, 'methode']` et `Flight::json(..., 404)` |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
`composer.lock` contient la version de chaque bibliotheque utilitaire utilisee par l'application a une version precise
Elle est versionnee pour avoir les memes versions d'utilitaires utilises pour toute personne faisant partie de l'edification du projet
`composer install` installe les utilitaires necessaires des elements dans `composer.lock` a la version qui y est redigee tandis que `composer update` qui installe les versions les plus recentes

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
L'objet controleur est cree par Flight
Si une methode controleur declare un parametre `int $id`, une erreur se produira alors sans cast car Flight lit directement les elements dans une URL en etant des chaines de caracteres (string)
Message exact : `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given`

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : - Conclusion 
Flight permet de generaliser et rendre le code plus leger et mieux comprehensible. Il prend notamment en charge, les requetes, le routage, la gestion des reponses, ainsi que la redirection et le chargement de classes.
Ce qui reste a ma charge concerne les controleurs, classes principales comme les modeles , redaction des vues.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Mon routeur affichait le 405 dans ma mise en page avec `erreur()`. Flight renvoie juste un texte simple, mais il ajoute l'en-tete `Allow` avec les methodes autorisees.
Mon routeur convertissait l'id en nombre, alors que Flight le donne en texte. Pour la redirection, j'avais 302 et Flight utilise 303.
Lire le code source permet de voir exactement ce qui se passe et ou, par exemple la valeur 303 par defaut dans `_redirect`. La documentation explique surtout comment utiliser les fonctions, pas toujours ce qu'elles font a l'interieur.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil affichee avec menu | Oui |
| `GET /equipements/2` | Erreur 500 quand l'argument est (int $id), puis 200 et fiche affichee quand l'argument est (string $id) | Oui |
| `GET /equipements/abc` | Erreur 404 | Oui |
| `GET /equipements/999` | Erreur 404 avec le message « Equipement introuvable » | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, le formulaire revient avec les erreurs et les valeurs tapees | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers la fiche de l'equipement (302 a la seance 4) | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, avec l'en-tete `Allow: POST, OPTIONS` | Oui |
| `php tests/modeles.php` | 12/12 tests effectues | Oui |

---

## 4. Tableau de comparaison (partie 4)

| Fonction | Séance 4 (code écrit par moi) | Séance 5 (Flight) | Lignes supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `methode()` et `chemin()` dans `Request.php` | Fait par `Flight::start()`, chemin avec `Flight::request()->url` | 10 |
| Correspondance des routes | `repartir()` dans `Router.php`, avec `preg_match` | `Flight::route('GET /equipements', ...)` | 25 |
| Paramètres d'URL | `(\d+)` dans le motif, converti en nombre par le routeur avec `intval` | `@id:[0-9]+` dans la route, reçu en texte et converti dans le contrôleur avec `(int)` | 3 |
| Lecture de GET et POST | `get()` et `post()` dans `Request.php`, avec `$_GET` et `$_POST` | `Flight::request()->query` et `Flight::request()->data` | 8 |
| Rendu des vues | `vue()` dans `Controller.php`, avec `extract`, `ob_start()` et `require` | `Flight::render()` deux fois, dans `afficher()` | 5 |
| Réponses 404 et 405 | Décidées à la fin de `Router.php`, puis `$this->erreur(code, message)` | 404 avec `Flight::map('notFound', ...)` et `erreur()`, 405 renvoyé directement par Flight | 6 |
| Redirection | Utilisation rediriger dans controller fonction explicite | Utilisation de `Flight::redirect` de Flight | 4 |
| Chargement des classes | `app/autoload.php`, avec `spl_autoload_register` | `vendor/autoload.php` de Composer, règle PSR-4 dans `composer.json` | 10 |


## 5. Expérience de la partie 5 : lire le code de Flight
vendor/flightphp/core/flight/net/Router.php et Route.php
- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : matchUrl dans Route.php. `@id:[0-9]+` devient `(?P<id>[0-9]+)`
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : erreur 405 Method not allowed - fonction route dans Router.php (adresse trouvee mais mauvaise methode), puis `_methodNotFound` dans Engine.php qui envoie le 405
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : methode _redirect dans Engine.php : 303 par defaut, contre 302 a la seance 4 avec `header('Location: ...')`

---

## 6. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 / guidé
- **Essai seul avant le prompt (durée, résultat)** : Premiere reponse ecrite seule, avec `install` et `update` confondus
- **Prompt envoyé** : « donne moi un peu ta reponse » (question sur `composer.lock`)
- **Réponse retenue (résumé)** : Explication de `composer.lock`, `install` et `update`, avec une reponse proposee
- **Réponse rejetée ou modifiée, avec la raison** : Reponse reecrite avec mes mots
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : 2 / guidé
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Trous de `index.php`, de `routes.php` et de `liste()`, puis messages d'erreur 500
- **Réponse retenue (résumé)** : `start`, `[0-9]+`, `query`, et le code de `afficher()` et `erreur()`
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : `/`, `/equipements`, `/equipements/2`, `/equipements/abc` dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Code de `routes.php` et de `PretController` envoye
- **Réponse retenue (résumé)** : Migration etape par etape, avec des morceaux de code donnes par l'IA (`$valeurs`, `notFound`, `api()`)
- **Réponse rejetée ou modifiée, avec la raison** : Route de l'API ajoutee par moi
- **Vérification effectuée (documentation, test, relecture du code)** : 10 requetes curl sur 10 et 12 / 12 aux tests
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 5

- **Partie / niveau** : 4 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** : 3 lignes remplies seule, dont une fausse (GET et POST)
- **Prompt envoyé** : « aide moi un peu pour le reste stp »
- **Réponse retenue (résumé)** : 2 lignes donnees en exemple, 2 corrigees et 3 donnees par l'IA
- **Réponse rejetée ou modifiée, avec la raison** : Conclusion ecrite par moi
- **Vérification effectuée (documentation, test, relecture du code)** : Comparaison avec le code de la seance 4
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 6

- **Partie / niveau** : 5 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** : J'avais trouve `hydrateUrl`, qui fait l'inverse
- **Prompt envoyé** : « c est hydrateUrl ou quoi ? »
- **Réponse retenue (résumé)** : `matchUrl`, `_methodNotFound` et `_redirect`, avec une reponse proposee a la question
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture du code source et `curl -i` (405 et 303)
- **Apprentissage (une phrase, avec vos mots)** :


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 7. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `The openssl extension is required for SSL/TLS protection but is not available` (Factory.php de Composer, ligne 659) | Extension desactivee dans `php.ini` | Enlever le `;` devant `extension=openssl` | Verifier avec `php -m` avant d'installer |
| `stream_context_create(): Argument #1 ($options) must be an array with valid callbacks as values` (StreamContextFactory.php, ligne 56) | Extension `curl` desactivee, Composer utilisait sa methode de secours | Activer `extension=curl` | Verifier avec `php -m` |
| `App\Core\Controller::__construct(): Argument #1 ($requete) must be of type App\Core\Request, flight\Engine given` (Dispatcher.php, ligne 341) | Le controleur heritait encore de l'ancien `Controller` | Enlever `extends Controller` | Enregistrer et verifier l'heritage |
| `Undefined variable $chemin` (layout.php, ligne 24) | Variable utilisee dans le menu mais jamais creee | `$chemin = chemin_courant();` en haut du layout | Tester avec les erreurs affichees |
| `EquipementController::detail(): Argument #1 ($id) must be of type int, string given` (Dispatcher.php, ligne 344) | Flight donne les parametres en texte | `string $id` puis `(int) $id` | Convertir dans le controleur |
| `The use statement with non-compound name 'Flight' has no effect` (PretController.php, ligne 4) | `namespace` efface | Remettre `namespace App\Controllers;` | Ne pas toucher a la ligne `namespace` en changeant les `use` |
| `flight\Engine::_route(): Argument #3 ($pass_route) must be of type bool, string given` (Engine.php, ligne 783) | Crochets oublies autour de la classe et de la methode | `[EquipementController::class, 'apiDetail']` | Copier la forme des autres routes |

---

## 8. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Redaction methode apiDetail dans EquipementController - ajout de la route avec methode Get dans routes.php
- **Résultat** (captures dans `journal/seance-05/captures/`) : OK
- **Limites constatées** :
Lecture seulement via l'api. On ne peut pas modifier via l'api.
Pas de connexion -> permission pour tous pour l'utilisation des API
Une adresse comme `/api/equipements/abc` renvoie la page 404 en HTML et pas en JSON.
Le mode debug est reste active.

---

## 9. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer permet de rediger un code et de l'exploiter de maniere a ce que les participants du projet n'aient pas de conflits de versions sur les utilitaires utilises lors du developpement. Son utilisation permet aussi de rediger un code plus court et optimise.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` est versionnee en raison du fait qu'elle contienne les versions successives des utilitaires utilises au fil du projet.
`vendor/` n'est pas versionnee car ce dossier contient juste la logique de perception du schema de framework et leur gestion en general 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight associe une route a une methode controleur grace a la declaration de cette route dans routes.php sous la forme : 
Flight::route('METHODE /test/@id:[0-9]+,[Controller::class,methodeDansLaClasse])

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight permet de definir explicitement les methodes a utiliser (GET/POST/autre) contrairement a mon code qui n'envoyait que des headers incomplets

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> L'integration metier dans les classes basiques ainsi que les controleurs en eux memes ou se trouvent les actions a effectuer en fonction de la route empruntee

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 
- L'utilisation d'un framework allege la charge de travail et assure un code plus commun
- Les fonctionnalites trop specifiques ne sont pas disponibles (ex : une vraie demande personnalisee pour l'action router)

---

## 10. Bilan

- **Une notion maintenant claire** : Integration router - controleur dans un framework
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☒ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☒ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 11. Liste de contrôle avant rendu

- [X] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [X] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-05/` du dépôt public
- [X] Captures dans `journal/seance-05/captures/`
- [X] Sources placées dans `seance-05/`, commits poussés
- [X] Tag `seance-05` créé et poussé