# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU003174 |
| **Système** (Windows, macOS, Linux et version) | Windows |
| **Méthode d'installation** | Archive officielle |
| **Durée de l'installation** | 30 minutes |


## Résultats des tests


**Test 1, `php -v` :**


PS C:\Users\miari> php -v
PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
Copyright © The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce

**Test 2, extensions :**

PS C:\Users\miari> php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"

mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**


PS C:\Users\miari\Documents\test-php> php test.php
PHP 8.6.1 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) : Fonctionne

PS C:\Users\miari\Documents\test-php> php -S localhost:8000
[Wed Dec 23 09:04:36 2026] PHP 8.6.1 Development Server (http://localhost:8000) started
[Wed Dec 23 09:04:53 2026] [::1]:61809 Accepted
[Wed Dec 23 09:04:53 2026] [::1]:61809 [200]: GET /
[Wed Dec 23 09:04:53 2026] [::1]:61809 Closing
[Wed Dec 23 09:04:53 2026] [::1]:52683 Accepted
[Wed Dec 23 09:04:53 2026] [::1]:61010 Accepted
[Wed Dec 23 09:04:53 2026] [::1]:52683 [200]: GET /favicon.ico
[Wed Dec 23 09:04:53 2026] [::1]:52683 Closing



## Difficultés rencontrées


## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| `grep : Le terme «grep» n'est pas reconnu comme nom d'applet de commande, fonction, fichier de script ou programme exécutable.` (commande : `php -m \| grep -i -E "pdo_sqlite\|sqlite3\|mbstring"`) | Utilisation sans faire exprès de la commande pour macOS et Linux | Relecture du guide et utilisation de la commande pour Windows |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :



