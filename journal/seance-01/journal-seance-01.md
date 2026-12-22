# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003174 
| **Nom et prénom** | RANARIVELO Miarisoa Fitahiana
| **Date** | 22/12/2026
| **Durée réelle** | 4 heures
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20h36 | 1 | Creation des pages HTML de base et du tableau des equipements | Le validateur du W3C etait hors ligne (incident de securite) |  |
| 20h53 | 2 | Formulaire Nouveau pret, tests champ vide et e-mail incorrect, clic sur les labels | `admin@test` est accepte par le navigateur alors qu'il n'y a pas de point | Comportement normal de `type="email"`, j'ai garde comme ca |
| 21h35 | 3 | Mise en forme avec Bootstrap : navbar, tableau, pastilles, boutons, formulaire, pied de page | Le menu et les boutons ne marchaient pas | Je lisais la doc de la v6 alors que la page charge la 5.3.3, je suis passee sur la doc 5.3 |
| 23h30 | 4 | Tests en mode mobile avec F12 | Je ne savais pas ou changer la largeur dans l'outil | Mode Reactif, puis taper la largeur en haut |
| 23h35 | 5 | Page detail.html suivre le modele | |  |
| 23h45 | 6 | Defi A : theme sombre avec un bouton | Le bouton n'avait pas d'`id` et son texte etait blanc sur fond blanc | Ajouter `id="btn-theme"` et changer la classe du bouton |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` dit au telephone d'utiliser la vraie largeur de son ecran. Sans ca il fait comme si l'ecran etait large
et affiche la page en tout petit, donc le menu ne se replie pas. `thead` contient les titres des colonnes et `tbody` les donnees,
ca separe les deux et c'est plus clair pour le style et les lecteurs d'ecran.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie un champ dans la page, il est unique et sert a le relier a son label. `name` est le nom envoye avec
la valeur quand on envoie le formulaire. C'est `name` qui servira a PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : elle se replie en dessous de 992 px (a 924 px le menu etait deja replie). C'est la classe `navbar-expand-lg` qui
commande ce seuil, a cause du `lg`.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 / formulaire
- **Essai seul avant le prompt** (durée, résultat) : 15min , je ne savais pas qu'un champ etait pouvait avoir un email requis specifiquement - Claude m appris qu'un champ pouvait l'etre et j ai utilise input type="email"
- **Prompt envoyé** : « dans un formulaire comment verifier si l'email est correct ou non »
- **Réponse retenue** (résumé) : utiliser `type="email"` avec `required`
- **Réponse rejetée ou modifiée**, avec la raison : le `pattern` pour obliger un point apres le @. Je ne l'ai pas mis, `type="email"` me suffisait
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans le navigateur : `admin` est bloque, `admin@test` et `admin@test.fr` passent
- **Apprentissage** (une phrase, avec vos mots) : le navigateur verifie la forme de l'e-mail, pas si l'adresse existe

### Échange n° 2

- **Partie / niveau** : Partie 3 / Bootstrap
- **Essai seul avant le prompt** : navbar copiee de la doc, mais le menu ne s'ouvrait pas (5 min)
- **Prompt envoyé** : « pq ici le menu deroulant ne marche pas » avec mon code
- **Réponse retenue** : les classes venaient de la doc v6, il faut prendre la doc 5.3
- **Réponse rejetée ou modifiée** : remplacer mes boutons « Voir » par des liens, j'ai garde les miens car il fallait des bords bleus + naviguer entre les pages du coup j'ai pense que ce serait plus esthetique et logique face a la demande
- **Vérification effectuée** : affichage dans le navigateur apres chaque changement
- **Apprentissage** : il faut toujours verifier que la version de la doc est la meme que celle chargee dans la page

### Échange n° 3

- **Partie / niveau** : Partie 3 / espaces du formulaire
- **Essai seul avant le prompt** : j'ai mis `row mb-3` mais au mauvais endroit, c'etait toujours serre
- **Prompt envoyé** : « pq remarques est colle ici » avec mon code
- **Réponse retenue** : un bloc `mb-3` par champ, et une seule `row` avec deux `col-md` pour les dates
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : affichage dans le navigateur
- **Apprentissage** : `row` c'est la ligne et `col-md` ce sont les colonnes dedans

### Échange n° 4

- **Partie / niveau** : Partie 6 / defi A
- **Essai seul avant le prompt** : aucun, j'ai demande directement
- **Prompt envoyé** : capture de la liste des defis
- **Réponse retenue** : le code de `theme.js` a ete propose par l'IA, avec le bouton dans la navbar
- **Réponse rejetée ou modifiée** : j'ai d'abord mis mon propre bouton, mais sans `id` il ne pouvait pas marcher
- **Vérification effectuée** : J'ai change le theme plusieurs fois et cela a fonctionne
- **Apprentissage** : le JavaScript change juste l'attribut `data-bs-theme` et Bootstrap change les couleurs

### Échange n° 5

- **Partie / niveau** : Section 6 / auto-evaluation
- **Essai seul avant le prompt** : premieres reponses ecrites seule, plusieurs etaient fausses
- **Prompt envoyé** : « aide moi ici stp, donne plus d'indices »
- **Réponse retenue** : des indices sur les questions 1, 2, 3 et 5, puis j'ai corrige avec mes mots
- **Réponse rejetée ou modifiée** : je n'ai pas repris toutes les corrections proposees (questions 1 et 3)
- **Vérification effectuée** : test du clic sur le label
- **Apprentissage** : `for` et `id` relient le label au champ, c'est `name` qui sert a PHP

### Échange n° 6

- **Partie / niveau** : Journal / redaction
- **Essai seul avant le prompt** : sections 1 et 6 remplies par moi
- **Prompt envoyé** : « tu pourrais completer le journal, base toi sur nos echanges »
- **Réponse retenue** : sections 2 a 5 redigees par l'IA a partir de nos echanges
- **Réponse rejetée ou modifiée** : A COMPLETER apres relecture
- **Vérification effectuée** : relecture (A COMPLETER)
- **Apprentissage** : noter les etapes pendant le travail, pas a la fin

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le menu deroulant ne s'ouvre pas, les boutons n'ont pas de style | Code copie de la doc Bootstrap v6 alors que la page charge la 5.3.3 | Reprendre les exemples de la doc 5.3 | Regarder la version dans l'adresse de la doc |
| Les colonnes du tableau sont decalees | 4 titres mais 5 cases par ligne (numero en trop) | Supprimer les `<th scope="row">` | Compter les cases par rapport aux titres |
| Des champs n'ont plus de `name` | Perdus en copiant les exemples de la doc | Remettre les `name` | Verifier `id` et `name` apres un copier-coller |
| Le label « Retour prevu » active la mauvaise date | `for="date_sortie"` copie deux fois | Mettre `for="date_retour"` | Cliquer sur chaque label pour tester |
| « Remarques » est colle aux autres champs | Pas de `mb-3`, et label mal place avec `form-floating` | Un bloc `mb-3` par champ | Garder la meme structure pour tous les champs |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, theme sombre
- **Démarche suivie** : tester `data-bs-theme="dark"` sur `<html>`, ajouter un bouton dans la navbar, puis un fichier `js/theme.js` qui change l'attribut au clic
- **Résultat** (captures dans `journal/seance-01/captures/`) : theme-sombre-liste.png
- **Limites constatées** : le choix du theme n'est pas garde quand on change de page, et les boutons « Voir » restent blancs en mode sombre car leur fond est ecrit en dur dans `style`

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> <footer></footer> contient les elements de bas de page, les copyrights et informations tierces
<header></header> permet de mettre les entetes de la page
<nav></nav> elabore un menu de navigation entre les pages
<main></main> definit les marges utilisees pour faire l'affichage (par rapport aux bords)

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> L'association de 'label' avec 'for' et 'id' est entretenu pour avoir une page plus elaboree et respectant les normes 
qui garantissent la qualite du code ainsi que son inclusivite. Ca permet aux utilisateurs d'utiliser un site intuitif et 
facile a gerer avec des indications implantes dans le code de maniere indirecte. ( ex : quand on clique sur le label d'un champ
ce champ est directement actif et pret a l'emploi)

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> a 500px, col-md-6 est vraiment tres etroit et donc deplace les colonnes pour les empiler entre eux, tandis que pour 900px,
les colonnes sont toujours cote a cote

**4. Différence entre `container` et `container-fluid`**

> Container-fluid s'adapte plus par rapport a l'ecran sur lequel la page est affichee donc laisse moins de marge vis-a-vis des bords
de la page

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Pour une meme propriete, la regle de lecture s'applique, la derniere regle lue est prise en compte

**6. Intérêt et coût d'un framework CSS**

> Un framework css permet de rediger un css qui est standardise et facilement comprehensible par les autres developpeurs.
Un gain de temps et une simplicite d'ecriture de code sont donc remarques. Par ailleurs l'utilisation de bootstrap necessite
un acces a la bibliotheque ainsi qu'une connexion internet pour avoir acces aux modeles et les utiliser et parce que ces derniers
sont charges via un lien.

---

## 7. Bilan

- **Une notion maintenant claire** : Structure squelettique, basiqued'un fichier html
- **Une notion encore floue** : Utilisation des elements bootstrap selon contexte ( ex : quand utiliser quel nav)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé