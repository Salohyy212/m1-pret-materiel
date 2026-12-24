# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 |
| **Méthode d'installation** | Archive officielle PHP pour Windows (x64, Non Thread Safe) |
| **Durée de l'installation** | 30 min |

## Résultats des tests

**Test 1, `php -v` :**

Commande exécutée :

```powershell
C:\php85\php.exe -v
```

Résultat obtenu : PHP 8.5.14 (CLI), architecture x64, build Non Thread Safe.

**Test 2, extensions :**

Commande exécutée :

```powershell
C:\php85\php.exe -m
```

Extensions détectées :
- mbstring
- pdo_sqlite
- sqlite3

**Test 3, `php test.php` :**

Commande exécutée :

```powershell
C:\php85\php.exe test-php\test.php
```

Résultat obtenu :

```text
PHP 8.5.14 fonctionne
SQLite OK : Aina
```

Le test de connexion PDO SQLite, de création de table, d'insertion et de lecture a réussi.

**Test 4, serveur intégré** (fonctionne : oui ou non) :

**Oui.** Le serveur intégré a démarré avec la commande :

```powershell
C:\php85\php.exe -S localhost:8000 -t test-php
```

La page `http://localhost:8000` a affiché correctement :

```text
Bonjour depuis PHP 8.5.14
```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| `VCRUNTIME140.dll` introuvable / avertissement de compatibilité Visual C++ | Problème de compatibilité avec la première version PHP 8.6.1 (VS18 x64 NTS) | Installation de PHP 8.5.14 (VS17 x64 NTS) dans `C:\php85`. |

## Usage de l'IA (si utilisée)

**Prompt envoyé (résumé) :** demande d'aide pour diagnostiquer le problème de compatibilité de PHP avec Visual C++ et configurer PHP sous Windows.

**Réponse retenue :** explication du problème de compatibilité et accompagnement pour installer une version fonctionnelle de PHP, activer les extensions nécessaires et vérifier PDO SQLite.

**Vérification effectuée :** les commandes ont été exécutées localement dans PowerShell. Les extensions, les opérations SQLite et le serveur web intégré ont été testés avec succès.