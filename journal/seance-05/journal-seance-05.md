# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy |
| **Date** | 30/12/2026 - 31/12/2026  |
| **Durée réelle** | 4h30 |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | c3ab1b4 |
| **Système et version de Composer et PHP** | Windows 11 - PHP 8.5.14 - Composer 2.11.4  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
1. Le système de routage.
2. Le chargement automatique des classes.
3. Le contrôleur de base et ses méthodes communes.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 7h59 – 8h09 | 1 | Configuration de l'autoload PSR-4, remplacement des anciens chargements manuels et suppression de l'ancien autoloader. | Erreur de syntaxe JSON lors de la configuration de composer.json : virgule manquante. | Correction de la structure JSON, génération de l'autoloader avec composer dump-autoload et vérification avec les tests des modèles. |
| 8h40 - 9h43  | 2 | Configuration des premières routes Flight (/, /equipements, /equipements/@id). Transformation des contrôleurs en classes simples, sans héritage du contrôleur de base. Suppression des anciennes classes Router, Request et Controller. Adaptation de l'affichage des vues avec Flight. | Erreur lors de l'utilisation de Flight::run(), puis erreur HTTP 500 avec le paramètre typé int $id. | Remplacement de Flight::run() par Flight::start(). Utilisation de $id sans typage et validation de l'identifiant avec filter_var(). Suppression des anciennes classes après vérification des références. |
| 13h40 - 15h | 3 | Migration des six routes vers Flight, adaptation des contrôleurs et des vues, ajout des fonctions afficher() et erreur(), puis tests des routes et des prêts. | Difficultés avec l'affichage des erreurs et le fonctionnement de Flight::stop(). | Affichage des erreurs directement dans les contrôleurs avec return, puis vérification des routes, des redirections et des données enregistrées. |
|15h30 - 16h18 | 4 | Comparaison de l'architecture de la séance 4 avec celle de la séance 5, identification des fonctionnalités prises en charge par Flight et estimation du code remplacé. | Aucune. | Non Applicable. |
| 21h - 21h30 | 5 | Lecture du code source de Flight, analyse des expressions régulières, vérification du statut HTTP 405 et du code de redirection par défaut. | Aucune. | Non applicable. |
| 9h – 9h33 | 6 | création de deux routes API JSON et test des réponses pour la liste, un équipement et un identifiant inexistant. | Aucune. | Non applicable. |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient les versions exactes des dépendances installées, on le versionne pour que tous les développeurs et environnements utilisent les mêmes versions. `composer install` installe les versions indiquées dans le fichier lock, tandis que `composer update` recherche et installe les versions les plus récentes autorisées par les contraintes de `composer.json`, puis met à jour le fichier lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Flight crée et appelle le contrôleur à partir de la classe et de la méthode indiquées dans la déclaration de route. Lorsque j'ai déclaré public function detail(int $id), la requête GET /equipements/2 a renvoyé une erreur HTTP 500 Internal Server Error. Le serveur PHP n'a pas affiché de message détaillé.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : 

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | Lecture de la requête HTTP avec Request | Flight::request() | 8 |
| Correspondance des routes | Routeur écrit à la main | Flight::route() | 18 |
| Paramètres d'URL | Extraction et transmission par le routeur | Paramètre @id dans la route | 5 |
| Lecture de GET et POST | Lecture via la classe Request | Flight::request()->query et data | 8 |
| Rendu des vues | Méthode vue() du contrôleur de base | Flight::render() | 20 |
| Réponses 404 et 405 | Gestion dans le routeur et le contrôleur | Gestion par Flight et Flight::map('notFound', ...) | 10 |
| Redirection | Méthode de redirection | Flight::redirect() | 5 |
| Chargement des classes | Autoloader écrit à la main, puis Composer | Autoload PSR-4 de Composer | 11 |

Conclusion : Flight prend en charge les tâches techniques comme le routage, la lecture des requêtes, les réponses HTTP, les redirections et le rendu des vues. En revanche, je dois toujours gérer les modèles, la validation des données, les gabarits et les règles de gestion propres à mon application.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight automatise la gestion des routes et des erreurs HTTP, contrairement à notre routeur développé manuellement en séance 4. La lecture du code source permet de comprendre précisément le fonctionnement interne de Flight, au-delà de ce que présente la documentation.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | oui |
| `GET /equipements/2` | 200 | oui |
| `GET /equipements/abc` | 404 | oui |
| `GET /equipements/999` | 404 | oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec les erreurs de validation | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers /equipements/3 | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | oui |
| `php tests/modeles.php` | 12 tests réussis, 0 échec | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php, ligne 156.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405(method not allowed), décidé dans `Engine.php`, lignes 914 à 918.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, séance 4 : 302.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 – Niveau 1.
- **Essai seul avant le prompt (durée, résultat)** : Configuration des routes et transformation des contrôleurs. Difficultés avec le démarrage de Flight et les paramètres.
- **Prompt envoyé** : Demande d'aide pour terminer la migration vers Flight et corriger les erreurs.
- **Réponse retenue (résumé)** : Utilisation de Flight::start(), adaptation des contrôleurs et suppression des anciennes classes.
- **Réponse rejetée ou modifiée, avec la raison** : Retrait du type int $id après une erreur HTTP 500.
- **Vérification effectuée (documentation, test, relecture du code)** : Tests des quatre routes et des 12 tests des modèles.
- **Apprentissage (une phrase, avec vos mots)** : Flight gère le routage et l'appel des contrôleurs, mais je dois adapter mes classes et vérifier les paramètres.

### Échange n° 2

- **Partie / niveau** : Partie 3 – Niveau 2.
- **Essai seul avant le prompt (durée, résultat)** :  Migration des contrôleurs et des routes. Plusieurs routes fonctionnaient, mais j'avais encore des difficultés avec les erreurs et les redirections.
- **Prompt envoyé** : Demande d'explications sur le fonctionnement de Flight, les erreurs rencontrées et les étapes de migration.
- **Réponse retenue (résumé)** : Explications sur Flight::request(), les fonctions afficher() et erreur(), ainsi que les redirections.
- **Réponse rejetée ou modifiée, avec la raison** : Modification de la gestion des erreurs après avoir constaté que Flight::stop() pouvait produire une réponse vide.
- **Vérification effectuée (documentation, test, relecture du code)** : Tests des routes, des erreurs HTTP, des redirections et des prêts. Les 12 tests des modèles ont réussi.
- **Apprentissage (une phrase, avec vos mots)** :  J'ai compris comment Flight gère les requêtes et les routes, mais je dois toujours vérifier les réponses et gérer correctement les erreurs.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Expected comma | Virgule manquante dans composer.json. | Ajout de la virgule au bon endroit. | Vérifier la syntaxe JSON et les séparateurs entre propriétés. |
| 500 Internal Server Error | L'appel de la méthode avec un paramètre typé int $id provoque une erreur dans cette configuration. Le détail interne n'a pas été affiché. | Retrait du type int et validation de $id avec filter_var(). | Vérifier le type des paramètres transmis par le framework et tester les routes. |
| Flight::run() : run must be a mapped method | Utilisation d'une méthode incorrecte pour démarrer Flight. | Remplacement par Flight::start(). | Vérifier le nom des méthodes de démarrage dans l'API du framework. |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** :  création des méthodes `apiListe()` et `apiDetail()` dans `EquipementController`, puis déclaration des deux routes API dans `config/routes.php`, ensuite réutilisation des méthodes `Equipement::tous()` et `Equipement::trouver()`, avec `Flight::json()` pour les réponses.
- **Résultat** (captures dans `journal/seance-05/captures/`) :  
  - `GET /api/equipements` : 200 
  - `GET /api/equipements/3` : 200 
  - `GET /api/equipements/999` : 404 

- **Limites constatées** : Pas encore d'opération d'ajout ou de modification ou de suppression

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> il gère les dépendances et l'autoloading

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock garantit les mêmes versions des dépendances, tandis que vendor/ peut être recréé avec Composer.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> avec Flight::route()

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> toute les methode sont simplifier avec les classes de flight comme flight::json ou flight::map

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> les modeles et les views

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Utiliser un micro-framework : gagner du temps grâce aux fonctionnalités déjà fournies. S'en passer : garder le contrôle total sur le code et éviter une dépendance externe.

---

## 9. Bilan

- **Une notion maintenant claire** : Déclarer des routes et renvoyer des données JSON avec Flight.
- **Une notion encore floue** : Le fonctionnement interne du routage de Flight.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `vendor/flightphp/core/flight/net/Route.php`, ligne 156 : transformation du paramètre de route en expression régulière.
- **Part du travail assistée par l'IA** (estimation en %) :  20%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. WSL 2 installé avec Ubuntu.
  2. Docker Desktop installé et configuré avec le moteur WSL 2.
  3. Commandes `docker --version` et `docker run hello-world` testées avec succès.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
