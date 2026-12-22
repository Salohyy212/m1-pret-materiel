\# Préparation de la séance 2 — Installation de PHP

\## Informations générales


| Élément | Information |

|---|---|

| Numéro ETU | ETU005831 |

| Système d'exploitation | Windows 11 |

| Version de PHP | PHP 8.5.14 |

| Architecture | x64 |

| Type de build | Non Thread Safe (NTS) |

| Date de réalisation | 22 décembre 2026 |



\## 1. Installation de PHP


L'installation a été réalisée à partir de l'archive officielle PHP pour Windows.


Une première tentative avec PHP 8.6.1 (VS18 x64 NTS) a rencontré un problème de compatibilité avec la bibliothèque Visual C++ présente sur le système.


Pour résoudre ce problème, PHP 8.5.14 (VS17 x64 NTS) a été installé dans le répertoire `C:\\php85`.


La version a été vérifiée avec la commande :


```powershell

C:\\php85\\php.exe -v

```


Résultat : PHP 8.5.14 fonctionne correctement.


\## 2. Configuration de PHP


Le fichier `php.ini-development` a été copié et renommé en `php.ini`.


Les extensions suivantes ont été activées :


```ini

extension\_dir = "ext"



extension=mbstring

extension=pdo\_sqlite

extension=sqlite3

```


Le chargement des extensions a été vérifié avec :


```powershell

C:\\php85\\php.exe -m

```


Les trois extensions nécessaires ont été détectées :

\- mbstring

\- pdo\_sqlite

\- sqlite3


\## 3. Vérification du fonctionnement de PHP et SQLite


Un fichier `test.php` a été créé afin de vérifier l'exécution du code PHP et les opérations sur une base SQLite en mémoire.


Les opérations réalisées étaient :

\- Création d'une connexion SQLite avec PDO.

\- Création d'une table.

\- Insertion d'une donnée.

\- Lecture de la donnée enregistrée.


Commande utilisée :


```powershell

C:\\php85\\php.exe test-php\\test.php

```


Résultat obtenu :


```text

PHP 8.5.14 fonctionne

SQLite OK : Aina

```

Le test a été réussi.

\## 4. Vérification du serveur web intégré

Un fichier `index.php` a été créé pour tester l'affichage d'une page PHP dans un navigateur.

Le serveur web intégré a été lancé avec :


```powershell

C:\\php85\\php.exe -S localhost:8000 -t test-php

```

La page a ensuite été consultée à l'adresse :


`http://localhost:8000`


Résultat : le navigateur affiche correctement :

\*\*Bonjour depuis PHP 8.5.14\*\*

Le test du serveur web est réussi.

\## 5. Difficultés rencontrées
La première installation de PHP 8.6.1 a généré un avertissement lié à une incompatibilité de version de la bibliothèque `VCRUNTIME140.dll`.
Après vérification et mise à jour du Redistributable Visual C++, le problème persistait.

Une autre version de PHP a donc été installée : PHP 8.5.14 (VS17 x64 NTS). Cette version fonctionne correctement et répond aux exigences de préparation.

\## 6. Utilisation de l'intelligence artificielle
L'intelligence artificielle a été utilisée comme outil d'accompagnement pour :

&#x20;- Diagnostiquer le problème de compatibilité rencontré lors de la première installation.

&#x20;- Comprendre les étapes de configuration de PHP et l'activation des extensions.

&#x20;- Comprendre les commandes utilisées pour vérifier le fonctionnement de PHP et SQLite.

Les commandes et les tests ont été exécutés localement afin de vérifier les résultats.

\## 7. Conclusion
L'installation et la configuration de PHP 8.5.14 sont opérationnelles.
Les tests d'exécution en terminal, de connexion à SQLite et d'affichage dans le navigateur ont été réussis.
L'environnement est prêt pour aborder les travaux pratiques de la séance 2.