# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003174 |
| **Nom et prénom** | RANARIVELO Miarisoa Fitahiana |
| **Date** | 28/12/2026 |
| **Durée réelle** | environ 5h (9h50 a 16h16, sans les pauses) |
| **Dépôt public** | https://github.com/Sunnyyhhh/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 11 - PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☒ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☒ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

> Les trois limites notees a la seance 3 sont traitees :
> 1. `action_enregistrer` faisait trop de choses : la lecture du formulaire est dans `PretController`, les verifications et le SQL dans `Pret`
> 2. Des requetes SQL se repetaient : chercher un equipement passe par `Equipement::trouver()`
> 3. Tout etait en fonctions globales : il y a maintenant des classes `Equipement` et `Pret`

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 9h50| 1 | Redaction de la classe et fonctions equipements | Recherche sur la fonction tous() | Adaptation de la requete vers la recherche %qqch% |
|10h45 | 2 | Affichage des 4 equipements via print_r + appel fonctions| Correction structure par rapport a seance 03| Recopier les elements perdus|
| 11h36 | 3 (fin 14h36, pause midi 12h03-12h45, environ 2h20) | Classes Request, Controller et Router, modele Pret, controleurs Accueil, Equipement et Pret, liens du menu, page d'erreur, nettoyage de helpers.php | Savoir quoi mettre dans le modele et quoi mettre dans le controleur : dans `rendre()` j'avais laisse `$_POST`, `erreur()` et `vue()` | Le modele garde seulement les requetes et les regles, la date est donnee en parametre par le controleur |
| 14h51 | 4 (fin 15h39, pause 15h06-15h36) | Script `tests/modeles.php` avec une base en memoire, fonction `verifier()` et 10 verifications | Comprendre quoi ecrire dans une verification | Une question posee au modele, puis la reponse attendue |
| 15h40 | 5 (fin 16h03) | Regle des 14 jours dans `Pret::valider()`, un test en plus, audit des dependances | `grep` n'existe pas dans PowerShell | `Select-String` |
| 16h12 | 6 (fin 16h15) | Defi C : route `/api/equipements` en JSON | Aucune | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une methode veut dire que cette methode peut etre appelee sans avoir a creer un objet c'est-a-dire que 
c'est la classe en elle meme qui peut faire appel a la methode.
La connexion est conservee dans une propriete statique parce que la donnee injectee a cette propriete appartient a la classe en elle 
meme et n'a donc pas besoin d'etre initialisee a chaque fois.
`self::` permet de faire des appels de methodes statiques tandis que `$this->` est utilise pour les appels concernant des objets (non statiques)

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
Le chargeur est appele par PHP quand PHP rencontre une classe qu'il ne connait pas. Apres il ne fait plus d'appel car il connait la classe. 
Si le nom de fichier ne correspond pas au nom de classe, une erreur en sortirait comme quoi la classe n'a pas ete trouvee.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :
`erreur()` est publique car router l'utilise aussi et donc a besoin de l'appeler. 
La validation regroupee dans un modele permet de pouvoir modifier les regles metier plus facilement si un jour le souhait se presentait.
Ces regles metier sont d'autant plus utilises pour n'importe quelle creation ou execution par exemple.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : 
Les controlleurs, le routeur et les vues ne peuvent etre testes ainsi car on a directement appele les modeles sans passer par une page.



**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :
La regle des 14j a pu modifie 2 fichiers : modeles.php et Pret.php. 
La modification des regles metier est plus simple a integrer par rapport a la seance 2 et car la logique est regroupee

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 12 écrites, 12 réussies (base en memoire au lieu d'un fichier temporaire : la vraie base n'est pas touchee et il n'y a rien a supprimer) | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Rien ne s'affiche (lancé avec `Select-String` sous PowerShell) | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Rien ne s'affiche | Oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Rien ne s'affiche | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 9 requetes curl sur 9 avec le code attendu (200, 404, 405). Redirections apres un pret et un retour vues dans le navigateur, code 302 pas encore verifie avec curl | Oui pour 200, 404 et 405 |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : un prêt de plus de 14 jours est refusé. Un seul fichier de l'application : `app/Models/Pret.php` (méthode `valider`), plus un test dans `tests/modeles.php`
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`, où la validation est mélangée avec le HTML, le SQL et la lecture de `$_POST`
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le meme, mais dans le modele la regle est a part du HTML et du SQL des pages. Elle peut etre testee sans navigateur, et elle s'applique partout ou on cree un pret

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 / guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Code de `Database.php` et `Equipement.php` envoye pour correction
- **Réponse retenue (résumé)** : Explication de `static` et correction de la recherche dans `tous()`
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `php init.php` et `essai.php` executes
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : 2 / guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Code de `autoload.php` et `index.php` envoye, avec les messages d'erreur
- **Réponse retenue (résumé)** : Remplacement de `\` par `/` dans le chargeur, et fichiers a reprendre de la seance 3
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Les 4 equipements s'affichent avec print_r
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « je comprends vrmt rien » (Request, Controller, Router)
- **Réponse retenue (résumé)** : Explication du role de chaque classe, puis travail etape par etape
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Pages affichees dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « regarde ce que j ai fait mais c est bourre d erreurs c est sur haha » (`Pret.php`)
- **Réponse retenue (résumé)** : Corrections : cles du tableau, `beginTransaction`, et `$_POST`, `erreur()`, `vue()` a sortir du modele
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture du code, puis pret et retour testes dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 5

- **Partie / niveau** : 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « je fais comment ici ? » et code de `EquipementController` et `PretController` envoye
- **Réponse retenue (résumé)** : Corrections, et morceaux de code donnes par l'IA : bloc `if` et fin de `enregistrer()`, une grande partie de `retour()`, liens du menu
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Pret, retour et cas d'erreur testes dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 6

- **Partie / niveau** : 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « on fait quoi mtnt » (tests)
- **Réponse retenue (résumé)** : Script PowerShell avec les 9 requetes curl, donne par l'IA
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 9 codes sur 9 conformes
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 7

- **Partie / niveau** : 4 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « hun tu veux que je fasse quoi je comprends rien » (tests)
- **Réponse retenue (résumé)** : Fonction `verifier()` et verifications donnees par l'IA, avec explications. Une base de reponse a la question de la partie 4 a aussi ete proposee
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `php tests/modeles.php` : 10 / 10, et un test volontairement faux pour voir ECHEC
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 8

- **Partie / niveau** : 5 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Demande de la suite apres les tests
- **Réponse retenue (résumé)** : Test et regle des 14 jours donnes par l'IA (`strtotime` avec `+14 days`), et comparaison avec la seance 2
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `php tests/modeles.php` : 11 / 11
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 9

- **Partie / niveau** : 6 / défi
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « azzy on fait la partie 6 la plus courte »
- **Réponse retenue (résumé)** : Code de `json()`, de `api()` et de la route, plus le texte de la section 7
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Adresse `/api/equipements` ouverte dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 10

- **Partie / niveau** : Auto-évaluation (section 8)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Reponses ecrites seule puis envoyees pour verification
- **Réponse retenue (résumé)** : Indices et erreurs signalees par l'IA, sans reponse redigee
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Reponses corrigees par moi
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 11

- **Partie / niveau** : Journal
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « complete direct ici stp », puis « complete mon journal mtnt »
- **Réponse retenue (résumé)** : Journal complete par l'IA a partir de nos echanges : lignes des parties 3 a 6, tests, comparaison avec la seance 2 et conclusion, limites de la seance 3, trois elements du bilan, journal IA et erreurs. Une reponse a la question de la partie 3 a aussi ete proposee
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : A relire
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Undefined constant "App\Core\DB_FILE"` (Database.php, ligne 13) | `config.php` etait vide | Recopier `config.php` depuis la seance 3 | Partir d'une copie complete de la seance precedente |
| `Call to undefined function connecter()` (init.php, ligne 9) | L'ancienne fonction n'existe plus, elle est remplacee par la classe Database | Utiliser `\App\Core\Database::connexion()` | Chercher les anciens appels apres avoir deplace une fonction |
| `no such table: equipements` (Equipement.php, ligne 19) | Les tables n'etaient pas creees, `schema.sql` etait vide | Recopier `schema.sql` puis relancer `php init.php` | Lancer `php init.php` avant de tester |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, reponse JSON
- **Démarche suivie** : methode `json()` dans le controleur de base, methode `api()` dans `EquipementController` et route `GET /api/equipements`. Code propose par l'IA, puis recopie et teste. Choix : `json()` est `protected` comme `vue()`, car seuls les controleurs l'utilisent, et `api()` reutilise `Equipement::tous()` sans changer le modele
- **Résultat** (captures dans `journal/seance-04/captures/`) : les 4 equipements s'affichent en JSON, et la recherche `?q=Rasp` en renvoie un seul
- **Limites constatées** : lecture seule, sans connexion ni pagination, et les erreurs 404 et 405 restent en HTML

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Un modele est une classe redigee pour constituer un element du code qui sera le modele exact de ce qui se passe en base.
Le modele peut aussi contenir et regrouper les fonctions qui correspondent a ces elements.
La vue permet d'afficher des elements dans le navigateur, et de rendre groupe les elements qui constituent l'affichage (bien separer les couches)
Le controleur permet d'etablir un lien entre la vue et le modele en utilisant des routes organisees pour ordonner la logique ainsi que l'affichage

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Une vue ne doit jamais acceder directement a un modele
Un modele ne doit pas contenir les parties de verifications venant de la vue. (ex : champs valides - attente champ via POST)

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

>
Le chargeur automatique permet de gerer les classes et leur acces : gerer le cas ou le chemin ou la classe n'est pas reconnue et de creer un chemin standardise pour appeler les modeles/controllers
L'association d'une classe a une fichier permet de rendre le code plus lisible et de regrouper les elements de code qui ont les memes attributions (ex : tout ce qui concerne les prets ensemble ...)

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Cette methode permet de verifier si les modeles sont rediges correctement et permet de voir ou sont les erreurs de maniere plus precise (ex : controlleur/ vue)

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> La methode `static` permet d'appeler une fonction d'une classe sans avoir a creer cette instance en particulier. 
Elle peut donc etre appelee juste via la classe et pas besoin de creer un objet a lui seul pour appeler une fonction.
Pour `static`, la methode `trouver` dans equipement.php par exemple et l'utilisation de la methode `erreur` qui requiert la creation d'une instance entiere dans la classe controller $this->vue qui va permettre a cette methode d'afficher une vue .

**6. Deux limites de ce MVC fait maison**

> Voici 2 limites du MVC fait maison : 
  - plus lent - fait perdre un peu plus de temps du au besoin du developpeur de s'adapter
  - ne suit pas les normes deja instaurees et suivies par de nombreux developpeur

---

## 9. Bilan

- **Une notion maintenant claire** : Modeles - Vues - Controllers lien et redaction
- **Une notion encore floue** : Routage
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur (`Router.php`)
  2. Le chargement automatique des classes (`autoload.php`)
  3. La validation du formulaire (`Pret::valider()`)
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [X] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-04/` du dépôt public
- [X] Captures dans `journal/seance-04/captures/`
- [X] Sources placées dans `seance-04/`, commits poussés
- [X] Tag `seance-04` créé et poussé