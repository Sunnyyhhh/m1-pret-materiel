# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003174 |
| **Nom et prénom** | RANARIVELO Miarisoa Fitahiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 3 heures|
| **Dépôt public** | https://github.com/Sunnyyhhh/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `735d4e1` (dernier commit de code) |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 (XAMPP), `pdo_sqlite` active |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☒ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Schéma SQL, connexion PDO, script `init.php`. Base créée avec 4 équipements et 3 prêts | La commande `php` n'est pas reconnue dans le terminal | Lancer `C:\xampp\php\php.exe` avec son chemin complet |
| | 2 | Tableau de `liste.php` rempli depuis la base, pastilles de couleur, message « Aucun équipement » testé avec une base vide |  |  |
| | 3 | Formulaire en GET et POST, validation côté serveur, transaction, redirection |  |  |
| | 4 | Page détail avec historique, erreur 404, bouton « Emprunter » si disponible. La redirection du formulaire mène à cette page |  |  |
| | 5 | Création de `inc/header.php` et `inc/footer.php`, utilisés par les 4 pages |  |  |
| | 6 | Recherche dans la liste. Injection SQL et XSS reproduites en local puis corrigées |  |  |
| | 7 | Défi D : nombre d'équipements par état sur `index.php` | `GROUP BY` ne renvoie pas un état qui n'a aucun équipement | Partir d'un tableau avec les trois états à 0 |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Le résultat est le même : « Base créée : 4 équipements ». Le script supprime les tables puis les recrée, donc les prêts ajoutés entre-temps sont perdus. `ERRMODE_EXCEPTION` fait lever une exception par PDO quand une requête échoue, donc l'erreur se voit tout de suite. Le fichier `.sqlite` n'est pas versionné car il se recrée avec `init.php` et contient des données qui changent.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a pas de différence de résultat : `<?= ... ?>` est la forme courte de `<?php echo ... ?>`. `(int)` force un nombre entier, donc rien d'autre ne peut se glisser dans le lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : F5 recharge seulement la page de détail avec une requête GET. Le prêt n'est pas enregistré deux fois. Sans la redirection, F5 renvoie le POST. Un essai sur une copie sans redirection donne « Cet équipement n'est pas disponible » au deuxième envoi : la validation bloque le doublon, mais l'utilisateur voit une erreur. Sans cette validation, le prêt serait enregistré deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 37 lignes non vides étaient identiques entre les 4 pages (45 entre l'accueil, la liste et le détail). Si le fichier manque, `include` affiche un avertissement et la page continue, alors que `require` arrête tout. Le partage de variables est fragile : `header.php` attend `$titre` et `$page`. Si une page oublie de les définir ou change leur nom, l'en-tête ne marche plus bien.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. La requête préparée protège la base contre l'injection SQL, mais elle enregistre `<script>` comme un texte normal. Il faut l'échappement HTML au moment de l'affichage. Les deux ne sont pas interchangeables : l'une protège la requête SQL, l'autre protège la page HTML.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Le navigateur bloque l'envoi (« Veuillez renseigner ce champ. »). Sans ce contrôle, le serveur affiche 5 erreurs | Oui |
| E-mail invalide | Avec `abc`, le navigateur bloque l'envoi. Envoyé avec curl, le serveur affiche « L'e-mail n'est pas valide. » et garde la saisie | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas être avant la sortie. » La saisie est conservée | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt ajouté dans l'historique, RP-003 passe à « Prêté » | Oui |
| Actualisation (F5) après enregistrement | Une requête GET sur la page détail, toujours un seul prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Valeur changée en `2` par JavaScript dans la page : « Cet équipement n'est pas disponible. » Rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Cam` affiche seulement CA-007, Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent (`injection-avant.png`)
  - Explication : l'apostrophe ferme le texte SQL et la suite est lue comme du SQL. La condition devient `LIKE '%'`, qui est vraie pour toutes les lignes. Une apostrophe seule provoque une erreur SQL
- **Correction appliquée** (copiez la ligne de code) :
  - `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');`
  - `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : la même recherche affiche « Aucun équipement » (`injection-apres.png`). `Cam` marche toujours

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une alerte « XSS » s'ouvre dans Chrome au chargement. Le nom est vide dans l'historique (`xss-avant.png`)
- **Explication** : le nom est envoyé tel quel dans le HTML, donc le navigateur l'exécute comme un script
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. Plus d'alerte, le nom s'affiche comme du texte (`xss-apres.png`)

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
| `Le terme «php» n'est pas reconnu comme nom d'applet de commande, fonction, fichier de script ou programme exécutable.` | PHP est dans `C:\xampp\php`, mais le PATH contient `D:\xampp\php` | Utiliser le chemin complet | Corriger le PATH |
| `PHP Warning:  Module "openssl" is already loaded in Unknown on line 0` | L'extension est chargée deux fois par PHP | Aucune, cela ne gêne pas l'application | Vérifier les lignes `extension=` de `php.ini` |
| `SQLSTATE[HY000]: General error: 1 unrecognized token` dans `liste.php` | Recherche d'une apostrophe avec la requête concaténée (partie 6) | Requête préparée | Ne jamais concaténer une valeur saisie |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord
- **Démarche suivie** : une seule requête `SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat`, puis une carte par état
- **Résultat** (captures dans `journal/seance-02/captures/`) : `tableau-de-bord.png`. 2 disponibles, 1 prêté, 1 en panne. Après un prêt : 1, 2 et 1
- **Limites constatées** : les trois états sont écrits en dur dans `index.php`

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les donnees dans l'adresse de la page, on peut les voir. Je l'utilise pour la recherche dans la liste (`liste.php?q=...`)
POST envoie les donnees dans la requete, elles ne sont pas dans l'adresse Je l'utilise pour enregistrer un pret

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une concatenation, quelqu'un peut taper du SQL dans un champ et changer la requete (injection SQL). Avec une requete preparee,
la valeur est envoyee a part, donc elle reste une simple valeur

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle transforme les caracteres speciaux comme `<` et `>` pour qu'ils s'affichent comme du texte. Ca evite la faille XSS,
quand quelqu'un met un `<script>` dans un champ et que le navigateur l'execute

**4. Pourquoi rediriger après un POST réussi ?**

> Sans redirection, si on actualise la page avec F5, le formulaire peut etre envoye une deuxieme fois. Avec la redirection,
F5 recharge juste la page affichee

**5. Différence entre `include` et `require`**

> Si le fichier n'existe pas, `include` affiche un avertissement et la page continue. `require` provoque une erreur et tout s'arrete

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le SQL, le PHP et le HTML sont melanges dans le meme fichier, c'est difficile a lire. Et le meme code se repete
dans plusieurs pages, donc il faut le changer partout

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL est au milieu des pages HTML
  2. La lecture d'un équipement et le test « Disponible » sont répétés dans `detail.php` et `formulaire.php`
  3. Les noms de fichiers sont écrits en dur dans les liens
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
