# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003174 |
| **Nom et prénom** | Ranarivelo Miarisoa Fitahiana |
| **Date** |  29/12/2026 |
| **Durée réelle** | |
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
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
`composer.lock` contient la version de chaque bibliotheque utilitaire utilisee par l'application a une version precise
Elle est versionnee pour avoir les memes versions d'utilitaires utilises pour toute personne faisant partie de l'edification du projet
`compose install` installe les utilitaires necessaires des elements dans compose.lock a la version qui y est redigee tandis que `composer update` qui installe les versions les plus recentes

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
L'objet controleur est cree par Flight
Si une methode controleur declare un parametre `int $id`, une erreur se produira alors sans cast car Flight lit directement les elements dans une URL en etant des chaines de caracteres (string)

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
| `GET /` | Redirection vers la page d'accueil avec menu| Oui |
| `GET /equipements/2` | Erreur quand l'argument est (int $id) - Redirection vers la fiche quand argument est (string $id) | - |
| `GET /equipements/abc` | Erreur 404 | Non |
| `GET /equipements/999` | Erreur 500 | Oui |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | 12/12 tests effectues | Oui |

---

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
- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : matchUrl dans Route.php
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : erreur 405 Method not allowed - fonction route dans Router.php
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : methode _redirect dans Engine.php 

---

## 6. Journal IA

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

## 7. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 8. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 9. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 10. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 11. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
