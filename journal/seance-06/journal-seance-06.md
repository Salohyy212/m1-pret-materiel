# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy |
| **Date** | 01/01/2027 - 02/01/2027 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | b40b7d5 |
| **Système et version de Docker** | Windows 11 - PHP 8.5.14 - Composer 2.11.4 - Docker version 29.10.2 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ |  ☒ | ☐ | ☐ |
| Lire un `Dockerfile` | ☒ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose |  ☒ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données |  ☒ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ |  ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
 - `docker --version` : 
 ```bash
 Docker version 29.10.2, build 57d3ebd
 ```

 - `docker run hello-world` : 
 ```bash
Unable to find image 'hello-world:latest' locally
latest: Pulling from library/hello-world
4f55086f7dd0: Pull complete 
d5e71e642bf5: Download complete 
Digest: sha256:8c1bdbe92e92a6c632bd8ece95b3547a40c7607df1e44fd91f649a030a4abdd1
Status: Downloaded newer image for hello-world:latest
Hello from Docker!
This message shows that your installation appears to be working correctly.
To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.
To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash
Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/
For more examples and ideas, visit:
 https://docs.docker.com/get-started/
```

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21h30 - 21h58 | 1 | Exécution des commandes | Aucune | Non applicable |
| 22h03 - 22h33 | 2 | Création des fichiers Docker, construction de l'image et test de l'application. | Aucune. | Non applicable. |
| 22h43 - 23h56  | 3 | Configuration de Docker Compose, utilisation de DB_FILE et vérification de la persistance des prêts.  | Aucune. | Non applicable. |
| 14h20 - 14h44 | 4 | test de la persistance des données avec et sans volume | Aucune. | Non applicable. |
| 14h44 - 15h02 | 5 | mesure du cache, construction des deux images et execution des commandes et modification des deux fichiers | Aucune. | Non applicable. |
| 15h02 - 15h16 | 6 | Ajout et vérification du healthcheck Docker. | Aucune. | Non applicable. |

### Partie 1 - Premiers conteneurs : sortie et interprétation

**1. `docker run --rm hello-world`**

Sortie : 
```bash
Hello from Docker!
This message shows that your installation appears to be working correctly.
To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.
To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash
Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/
For more examples and ideas, visit:
 https://docs.docker.com/get-started/`
```
Interprétation : lance un conteneur et le supprime automatiquement après son arrêt.

**2. `docker run --rm php:8.3-cli php -v`**

Sortie : 
```bash
Unable to find image 'php:8.3-cli' locally
8.3-cli: Pulling from library/php
7f268cb208f4: Pull complete 
95e67d9a68c4: Pull complete 
0c512769c254: Pull complete 
729e5e614fa5: Pull complete 
57f08b5e6e72: Pull complete 
fd426132cc46: Pull complete 
2353db6fb655: Pull complete 
b07f20d7dfa7: Pull complete 
03387bf029d0: Pull complete 
f6cd98373707: Pull complete 
90fafbd714e7: Download complete 
f02713bdb8d8: Download complete 
Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies
```
Interprétation : utilise PHP 8.3 dans Docker, indépendamment du PHP installé sur Windows (8.5.14).

**3. `docker run --rm php:8.3-cli php -m`**

Sortie : 
```bash
PS C:\Users\ZERAMBAY\m1-pret-materiel> docker run --rm php:8.3-cli php -m
[PHP Modules]
Core
ctype
curl
date
dom
fileinfo
filter
hash
iconv
json
libxml
mbstring
mysqlnd
openssl
pcre
PDO
pdo_sqlite
Phar
posix
random
readline
Reflection
session
SimpleXML
sodium
SPL
sqlite3
standard
tokenizer
xml
xmlreader
xmlwriter
Zend OPcache
zlib

[Zend Modules]
Zend OPcache
```
Interprétation : permet de vérifier les extensions disponibles dans le conteneur.

**4. `docker images`**

Sortie :
```bash
PS C:\Users\ZERAMBAY\m1-pret-materiel> docker images
                                                                                                                                    i Info →   U  In Use
IMAGE                ID             DISK USAGE   CONTENT SIZE   EXTRA
hello-world:latest   8c1bdbe92e92       25.9kB         9.49kB    U   
php:8.3-cli          19b402dd653a        750MB          188MB        
```
Interprétation : affiche les images téléchargées localement.

**5. `docker ps -a`**

Sortie : 
```bash
PS C:\Users\ZERAMBAY\m1-pret-materiel> docker ps -a
CONTAINER ID   IMAGE         COMMAND    CREATED       STATUS                   PORTS     NAMES
0d38eca7b556   hello-world   "/hello"   2 hours ago   Exited (0) 2 hours ago             confident_hypatia
```
Interprétation : affiche tous les conteneurs, y compris ceux arrêtés.

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm supprime automatiquement le conteneur après son arrêt. -v permet de partager un dossier ou un fichier entre la machine hôte et le conteneur. La version de PHP peut être différente car le conteneur utilise celle définie dans son image Docker, indépendamment de celle installée sur la machine.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : Pour installer les dépendances avant de copier le code. Ainsi, si seul le code change, Docker peut réutiliser la couche des dépendances au lieu de les réinstaller. Docker réutilise les couches déjà construites grâce au cache. Parce que public/ est le point d'entrée de l'application.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Les variables d'environnement permettent de modifier la configuration sans changer le code. docker compose down supprime les conteneurs et le réseau, mais conserve les volumes. Avec -v, les volumes sont également supprimés.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : `/var/lib/docker/volumes/seance-06_donnees/_data`; la base sqlite

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : À chaque modification d'un fichier du projet, Docker devrait recalculer COPY . ., puis relancer composer install. Cela ralentirait les constructions.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Application accessible et fonctionnelle. | Oui |
| Logs du premier démarrage : création de la base | « Première exécution : création de la base », puis « Base créée : 4 équipements ». | Oui |
| Logs d'un second démarrage : pas de recréation | Le message de création de la base n'est pas réapparu. | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt créé est toujours présent après redémarrage. | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Le volume a été supprimé puis recréé. Une nouvelle base a été initialisée avec 4 équipements. | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Fonctionne après initialisation de la base avec php init.php | Oui |
| `php tests/modeles.php` sur la machine hôte | 12 tests réussis, 0 échec. | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : 
Avec volume : le prêt était conservé
Avec `down -v` : le volume a été supprimé, et la base réinitialisée.
Sans volume : l'équipement redevient disponible.
- **Expérience B : durée de la 2e construction sans modification** : 11,31s
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : COPY . ., RUN composer dump-autoload --optimize, COPY docker/entrypoint.sh et RUN chmod +x /usr/local/bin/entrypoint.sh; pour `composer.json` : COPY composer.json composer.lock ./, RUN composer install, COPY . ., RUN composer dump-autoload --optimize, COPY docker/entrypoint.sh et RUN chmod +x /usr/local/bin/entrypoint.sh.
- **Expérience B : taille de l'image et couche la plus lourde** : 775 MB sur disque (196 MB de contenu). Dans le Dockerfile, installation des paquets système : 38 MB.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 - Niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : Tentative de configuration de Docker Compose, avec quelques difficultés.
- **Prompt envoyé** : exemple de  configuration Docker Compose
- **Réponse retenue (résumé)** : Configuration de `DB_FILE`, création du volume nommé et vérification de la persistance des prêts.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : `docker compose config`, tests PHP et redémarrage de l'application avec et sans volume.
- **Apprentissage (une phrase, avec vos mots)** : Un volume permet de conserver les données même lorsque le conteneur est supprimé.

### Échange n° 2

- **Partie / niveau** : Partie 6 - Niveau 3.
- **Essai seul avant le prompt (durée, résultat)** : j'ai choisi le défi B, et j'ai essayé de commencer le controle de santé mais j'ai oublié quelque notion.
- **Prompt envoyé** : comment ajouter un healthcheck à Docker Compose ?
- **Réponse retenue (résumé)** : Ajout d'un contrôle HTTP dans le service web pour vérifier la disponibilité de l'application.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `docker compose config`, `docker compose up --build -d` et `docker compose ps`.
- **Apprentissage (une phrase, avec vos mots)** : Le healthcheck permet à Docker de vérifier automatiquement si un service fonctionne correctement.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout d'un healthcheck dans docker-compose.yml, avec vérification HTTP de la page d'accueil toutes les 30 secondes.
- **Résultat** (captures dans `journal/seance-06/captures/`) : docker compose ps affiche Up (healthy).
- **Limites constatées** : Le contrôle vérifie uniquement que la page d'accueil répond avec le statut HTTP 200. Il ne garantit pas que toutes les fonctionnalités de l'application fonctionnent.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> une image est un modèle qui contient les éléments nécessaires à l'application. Un conteneur est une instance créée à partir de cette image

**2. Rôle d'un volume et exemple de donnée à y placer**

> un volume permet de conserver les données même si le conteneur est supprimé.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> pour éviter une réinitialisation des dépendances à chaque modification du code, je penses.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> ça permet de modifier la configuration, comme le chemin de la base de données, sans modifier le code source.

**5. À quoi sert un fichier `.dockerignore` ?**

> il indique les fichiers et dossiers que Docker doit exclure du contexte de construction de l'image

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> avantage : Docker permet d'avoir un environnement identique sur plusieurs machines. Limite : le téléchargement des images et la construction des conteneurs peuvent prendre du temps et consommer de l'espace disque.
---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement des volumes Docker et la conservation des données.
- **Une notion encore floue** : Le fonctionnement du cache Docker et l'ordre des instructions dans le Dockerfile.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : test: ["CMD", "php", "-r", ...]
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. Stockage de données(sqlite : dans un fichier et un serveur : utilise un service)
  2. sqlite ne nécessite pas de serveur à démarrer, contrairement à MySQL ou PostgreSQL.
  3. un serveur de base de données est généralement mieux adapté à plusieurs utilisateurs et connexions simultanées.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☒ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
