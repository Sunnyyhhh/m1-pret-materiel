# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU 003174|
| **Nom et prénom** | RANARIVELO Miarisoa Fitahiana|
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Sunnyyhhh/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | commit refonte seance-02 partie 7|
| **Système et version de PHP** | Windows - php PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08h00 | 1 | Ajout de la partie preparation pour seance 2 - Refonte seance 2 apres brouillon - creation base de donnees | Completer les pages de connexion a la base | demande aide IA pour completer |
| 09h00 | 2 | Modification de la liste statique en liste dynamique | Oubli des fonctions d'appels et modeles d'appel de requetes| Documentation IA |
| 11h30 | 3 | Ajout metier emprunt + tests| verification integrite formulaire | utilisation de $_SERVER['REQUEST_METHOD'] === 'POST' + conditions |
| 12h00 | 4 | Modification de la page detail (+ de precisions metier) | - | - |
| 13h00| 5 | Inclusion header et footer | -  | -  |
| 14h00 | 6 | Tests securite A et B | -  |  - |
| 15h00 | 7 | Defi A | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La difference entre le lancement de php init.php une premiere fois et d'autres fois est que la premiere fois, cette commande creee la base de donnees or que les autres fois, elle met a jour la base de donnee qui existe deja de maniere radicale en supprimant ce qui existe et en reconstruisant la totalite de la base. 
Le fichier .sqlite n'est pas versionne car c'est directement la base de donnee utilisee et actuelle.
PDO::ERRMODE_EXCEPTION permet de reperer les erreurs possibles dans les requetes SQL

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : La difference entre `<?= ... ?>` et `<?php echo ... ?>` est que la representation avec <?php ?> permet de rediger du code dans la balise (boucle / condition ou autre) mais la premiere balise ne permet que d'afficher qu'un seul element.

(int) est mis devant pour pouvoir transformer la valeur a afficher en nombre entier et eviter d'y mettre un script non desire potentiellement dangeureux

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection, F5 recharge juste la page liste, rien n'est enregistre une deuxieme fois
Sans la redirection, le navigateur demande si on veut renvoyer le formulaire. Si on accepte, le pret est envoye une deuxieme fois
Dans mon application, il serait quand meme bloque car l'equipement est deja « Prêté »

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, 46 lignes de mes fichiers etaient identiques. `include` et `require` inserent tous les deux un fichier.
Si le fichier n'existe pas, `include` affiche un avertissement et la page continue, alors que `require` arrete la page.
Le partage de variables est fragile car `header.php` a besoin de `$titre` et `$page`, mais c'est a chaque page de les definir avant.
Si on oublie ou si on se trompe de nom, on a une erreur ou un mauvais titre.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requete preparee ne suffit pas a assurer la securite de l'application et ces deux methodes ne sont pas interchangeables car chacune a sa fonction 
preparation requete -> eviter injection SQL
echappement HTML -> eviter injection XSS
---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Erreur - obligation remplir les champs| Oui |
| E-mail invalide | | |
| Retour antérieur à la sortie | Pas d'enregistrement, demande d'une date valide| Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Changement etat de l'equipement - enregistrement pret | Oui |
| Actualisation (F5) après enregistrement | Pas de demande d'une action double| Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Refus d'enregistrement | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :     $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";

- **Recherche normale** (valeur saisie et résultat) : cam - camera ...
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : 
Requete obtenue : "SELECT * FROM equipements WHERE designation LIKE 'or '1'=1' ORDER BY reference"

La liste de tous les equipements est affichee car la condition  OR '1'='1 est toujours vraie . Ceci est du a la concatenation de la requete
- **Correction appliquée** (copiez la ligne de code) :
Securiser la requete en la preparant et supprimant la concatenation : 
$q = $_GET['q'] ?? '';
    $sql = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
    $sql->execute(["%$q%"]);
    $equipements = $sql->fetchAll();
- **Résultat après correction** : 
Apres correction, le test avec OR '1'='1 ne retourne plus aucun equipement.

### Expérience B : faille XSS

- **Ligne de code sans échappement** :             <li><?= $histo['emprunteur'] ?>· <?= e($histo['date_sortie'])?> <?php if($histo['date_retour_effective']) {?>→ <?= e($histo['date_retour_effective'])?><?php }?></li>
- **Valeur enregistrée** : le nom de la personne qui emprunte est null + les autres valeurs sont mises en base 
- **Comportement observé dans la page** : - changement de statut vers prete , affichage d'une alerte XSS
- **Explication** : un script javascript a pu etre injecte au code car le code n est pas echappe et n'a donc pas traite la partie <script> comme etant du simple html mais a vraiment execute le code
- **Correction appliquée et résultat** : Retour vers echappement pour l'affichage - le script injecter devient un html futile

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : 
Ajout de bouton rendre si pas encore de date_retour_effective
Ajout de la logique de retour dans page retour.php
Ajout de formulaire de retour avec seulement la date dans retour.php
- **Résultat** (captures dans `journal/seance-02/captures/`) : Fait
- **Limites constatées** : le retour de plusieurs equipements en meme temps devrait etre faisable

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoi les donnees via URL et affichee dans le lien directement.
POST envoie les donnees sans afficher ces dernieres dans l'url
GET est utilise pour faire la recherche dans la liste par exemple tandis que POST est utilise pour soumettre les formulaires.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour eviter de subir une attaque SQL , assurer plus de securite a l'application et eviter les fuites de donnees 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars permet d'echapper les affichages dans le front et evite l'attaque XSS ou injection de script

**4. Pourquoi rediriger après un POST réussi ?**

> Pour eviter de faire la meme action 2 fois de suite => fausser les donnees

**5. Différence entre `include` et `require`**

> require est essentiel et la page ne fonctionne pas sans l'utilisation / oubli tandis que include permet quand meme a la page de marcher mais n'affiche juste pas ce qui lui concerne. Tous les deux permettent d'importer des fichiers + faire affichage 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Les logiques metiers se repetent et sont directement faits en haut de page, possibilite de repetition de code dans detail et retour on fetch les donnees sur l'equipement specifique

---

## 9. Bilan

- **Une notion maintenant claire** : Notion de securite contre les injections, traitement formulaires et utilisation GET/POST
- **Une notion encore floue** : Connexion POO
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Repetition de code
  2. Code logique php au milieu d'html
  3. Page dediee au retour or que c'est juste la date qu'on fournit -> possibilite de modal
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
