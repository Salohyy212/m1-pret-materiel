# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy |
| **Date** | 25/12/2026 - 27/12/2026|
| **Durée réelle** | 3h30 |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | deef693 |
| **Système et version de PHP** | Windows 11 – PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒  | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒  | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- Toutes les pages PHP pouvaient être ouvertes directement depuis le navigateur, au lieu de passer par un seul point d'entrée.
- Le traitement des requêtes et l'affichage étaient mélangés dans les mêmes fichiers, ce qui rendait le code moins organisé.
- Les fichiers internes comme la connexion à la base de données et les templates n'étaient pas bien séparés des fichiers accessibles depuis le navigateur.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17h50 - 18h18 | 1 | J'ai testé les quatre adresses demandées et observé les informations de chaque requête avec `REQUEST_METHOD`, `REQUEST_URI` et `parse_url()`. J'ai remarqué que la méthode restait GET, tandis que l'URI et le chemin changeaient selon l'adresse. Les paramètres situés après `?` étaient récupérés séparément. À ce stade, même une adresse inconnue renvoyait 200. J'ai ensuite complété `chemin_courant()` pour récupérer le chemin sans les paramètres et supprimer les `/` à la fin. Enfin, j'ai configuré l'application et déplacé la connexion PDO dans `src/db.php`. J'ai testé deux appels à `connecter()` et obtenu `bool(true)`, ce qui confirme que la même connexion était réutilisée. | J'ai eu quelques difficultés à comprendre les chemins avec `__DIR__`, le rôle de `parse_url()` et celui de `rtrim()`. J'ai aussi dû comprendre comment vérifier que la connexion PDO était réutilisée. | J'ai corrigé les chemins en tenant compte du dossier courant. J'ai testé `chemin_courant()` sur plusieurs adresses et vérifié la réutilisation de la connexion avec deux appels à `connecter()`. |
| 21h30 - 22h02 | 2 | J'ai complété le tableau des routes et le routeur, puis créé les six actions provisoires. J'ai également modifié `index.php` pour qu'il transmette les requêtes au routeur. Enfin, j'ai testé les différentes adresses avec `curl.exe` afin de vérifier le fonctionnement des routes. | J'ai eu du mal à comprendre comment relier les différents fichiers. J'ai également rencontré une erreur parce que la fonction `erreur()` n'existait pas encore. | J'ai corrigé les inclusions, ajouté la fonction `erreur()` et relancé les tests. Les routes fonctionnent maintenant comme prévu, y compris les réponses 404 et 405. |
| 10h00 - 10h58 | 3 | Migration de l'application vers la nouvelle architecture. J'ai regroupé les fonctions communes dans `src/helpers.php`, créé les actions dans `src/actions.php` et séparé l'affichage dans les templates. J'ai également créé la mise en page commune, adapté `init.php`, déplacé le CSS dans `public/` et supprimé les anciens fichiers devenus inutiles. Enfin, j'ai vérifié la syntaxe de tous les fichiers PHP et testé les principales pages. | Organisation des responsabilités entre les actions, les fonctions communes et les templates. J'ai également rencontré un problème d'accès au fichier CSS après le passage à `public/` comme racine du serveur. | J'ai séparé le traitement de l'affichage, centralisé la mise en page dans `layout.php` et déplacé le CSS dans `public/css/`. J'ai ensuite vérifié les fichiers PHP et confirmé que le CSS était accessible avec une réponse HTTP 200.
| 11h13- 11h23 | 4 | J'ai testé les neuf requêtes HTTP demandées avec `curl.exe` : les pages existantes, les équipements inexistants, les mauvaises méthodes HTTP et le retour d'un prêt déjà rendu. | J'ai dû vérifier l'état du prêt n°3 avant de tester le retour, car il était encore actif. | J'ai effectué le retour une première fois (302), puis refait la requête. Le deuxième essai a renvoyé 400, ce qui confirme qu'un prêt déjà rendu ne peut pas être rendu une seconde fois. |
| 11h38 - 12h00 | 5 | J'ai fait une copie de la base avant de la déplacer dans `public/`. J'ai ensuite vérifié si je pouvais y accéder depuis le navigateur et testé les autres fichiers avec `curl.exe`. Une fois les tests terminés, j'ai remis la base dans `data/` et corrigé le chemin dans `src/config.php`. | J'ai été surpris de constater que le fichier SQLite pouvait être téléchargé directement depuis le navigateur lorsqu'il était dans `public/`. | J'ai compris qu'il ne faut pas placer la base de données dans le dossier public. Après l'avoir remise à sa place, j'ai vérifié que l'application fonctionnait toujours avec un code HTTP 200. |
| 12h30 - 13h06 | 6 | J'ai choisi le défi B pour afficher un message de confirmation après l'enregistrement d'un prêt et après le retour d'un matériel. J'ai démarré une session PHP dans le point d'entrée, enregistré les messages dans `$_SESSION`, puis ajouté leur affichage dans la mise en page commune. Enfin, j'ai testé les deux cas et vérifié que les messages disparaissent après leur premier affichage. | J'ai d'abord placé le message de confirmation du prêt dans l'action de retour. J'ai également dû comprendre où afficher le message pour qu'il soit commun à toutes les pages. | J'ai replacé chaque message après le bon `commit()`. J'ai utilisé `unset()` après l'affichage pour supprimer le message de la session. Les deux tests fonctionnent correctement. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant `rtrim`, `/equipements` et `/equipements/` sont considérés comme deux chemins différents. Après `rtrim`, ils deviennent identiques. On utilise `public/` comme racine pour que les fichiers internes comme la base de données, la configuration et les templates ne soient pas directement accessibles depuis le navigateur.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : Les trois points permettent de transmettre les valeurs du tableau comme arguments séparés à la fonction. Le code 404 signifie que la page n'existe pas, tandis que 405 signifie que l'adresse existe mais que la méthode utilisée n'est pas autorisée. On convertit les paramètres en entiers pour transmettre des identifiants

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier PHP est directement accessible depuis le navigateur : public/index.php. Il constitue le point d'entrée unique de l'application. Les éléments communs, comme l'en-tête, la navigation et le pied de page, sont maintenant écrits une seule fois dans `templates/layout.php`. Les fonctions réutilisables sont regroupées dans `src/helpers.php`, tandis que le traitement des requêtes est centralisé dans `src/actions.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Le serveur web ne doit exposer que les fichiers nécessaires à l'application, pour empêcher les visiteurs d'accéder directement aux informations internes et sensibles.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui |
| `GET /equipements/` | 200 | Oui |
| `GET /equipements/3?q=x` | 200 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | 405 | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 400 | Oui |
| `GET /index.php` | 404 | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite - téléchargement réussi (code HTTP non relevé)
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois
- **Explication du risque** : si la base de données est placée dans le dossier public/, un visiteur peut la télécharger directement et consulter les données enregistrées ainsi que la structure des tables. Ce qui peut entraîner une fuite d'informations.
- **Règle d'architecture retenue** : Seuls les fichiers destinés à être accessibles depuis le navigateur doivent se trouver dans le dossier `public/`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : J'ai commencé par écrire le code et j'ai essayé de comprendre les chemins, mais j'ai eu besoin d'explications pour corriger certaines fonctions.
- **Prompt envoyé** : Demande d'aide pour comprendre et corriger chemin_courant(), et quelques ligne dan db.php.
- **Réponse retenue (résumé)** : Les explications sur parse_url(), rtrim(), __DIR__ et la réutilisation de la connexion PDO.
- **Réponse rejetée ou modifiée, avec la raison** : Certaines propositions de code ont été adaptées pour correspondre à mon organisation de fichiers.
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai testé plusieurs chemins et vérifié que deux appels à connecter() renvoient le même objet avec bool(true).
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment récupérer le chemin d'une adresse et pourquoi il faut garder les fichiers internes en dehors du dossier public.

### Échange n° 2

- **Partie / niveau** : Partie 2 / Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de compléter les routes et le routeur. Pour index.php, j'ai commencé à écrire les inclusions et l'appel du routeur, mais je n'étais pas sûr de la bonne façon de faire.
- **Prompt envoyé** : Demande d'indices pour construire public/index.php, puis demande de correction des actions provisoires.
- **Réponse retenue (résumé)** : Les explications sur preg_match(), intval, require, chemin_courant() et le fonctionnement du routeur. J'ai aussi utilisé les exemples pour créer les actions provisoires.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai adapté le code de index.php à l'organisation de mes fichiers.
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai vérifié la syntaxe PHP des fichiers et testé les routes avec curl.exe. J'ai obtenu les réponses attendues pour les routes GET et POST, ainsi que les codes 404 et 405.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment le routeur reconnaît une adresse et appelle la bonne fonction selon la méthode HTTP utilisée.

### Échange n° 3

- **Partie / niveau** : Partie 3 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai commencé à migrer les fichiers vers la nouvelle architecture en suivant le cahier des charges. J'ai créé les fonctions communes, les actions et les templates, mais j'ai eu besoin d'aide pour vérifier leur organisation.
- **Prompt envoyé** : Demande d'aide pour corriger et vérifier la migration de l'application vers la nouvelle architecture.
- **Réponse retenue (résumé)** : Les explications et corrections concernant les fonctions communes, les actions, les templates, la mise en page et le déplacement des ressources publiques.
- **Réponse rejetée ou modifiée, avec la raison** :  J'ai adapté les propositions à mon organisation de fichiers et conservé le CSS vide puisqu'il n'y avait pas de style personnalisé à récupérer.
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai vérifié la syntaxe de tous les fichiers PHP, contrôlé les références aux anciens fichiers et testé l'accès au CSS avec une réponse HTTP 200.
- **Apprentissage (une phrase, avec vos mots)** : J'ai mieux compris comment répartir les responsabilités entre les fichiers : les actions traitent les requêtes, les helpers regroupent les fonctions communes et les templates s'occupent de l'affichage.

### Échange n° 4

- **Partie / niveau** : Défi B / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai choisi le défi et réfléchi à la manière de conserver un message après une redirection. J'avais compris qu'il s'agissait d'une information temporaire, mais je ne savais pas encore comment l'implémenter.
- **Prompt envoyé** : exemple de mise en place d'un message flash après l'enregistrement d'un prêt et après le retour d'un matériel.
- **Réponse retenue (résumé)** : Les explications sur les sessions PHP, `session_start()`, `$_SESSION`, l'affichage dans la mise en page et `unset()`.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai corrigé l'emplacement du premier message après avoir constaté qu'il avait été placé dans l'action de retour au lieu de l'action d'enregistrement.
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai vérifié la syntaxe des trois fichiers PHP et testé les deux messages dans le navigateur. Ils disparaissent bien après leur premier affichage.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment une session permet de conserver temporairement une information entre deux requêtes HTTP.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Fatal error: Uncaught Error: Call to undefined function erreur() dans src/router.php, ligne 24 (pour le test 404), et ligne 22 (pour le test 405). | La fonction erreur() n'était pas encore définie dans src/helpers.php. | J'ai ajouté la fonction erreur() pour définir le code HTTP, afficher le message et arrêter l'exécution. | Vérifier que les fonctions utilisées par le routeur existent bien et que le fichier qui les contient est inclus. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J'ai utilisé les sessions PHP pour conserver temporairement un message après une redirection. J'ai ajouté `session_start()` dans `public/index.php`, enregistré les messages dans les actions de création et de retour, puis affiché le message dans `templates/layout.php` avec `e()`. Enfin, j'ai utilisé `unset()` pour le supprimer après son affichage.
- **Résultat** : Le message de confirmation apparaît après l'enregistrement d'un prêt et après le retour d'un matériel. Il disparaît après actualisation de la page.
- **Limites constatées** : Les messages sont actuellement définis directement dans les actions. Si plusieurs types de messages sont nécessaires, il faudra améliorer leur organisation.
---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un point d'entrée unique est un fichier par lequel passent toutes les requêtes de l'application. Dans notre projet, c'est `public/index.php`. Il charge les fichiers nécessaires et transmet la requête au routeur, qui appelle ensuite la bonne action.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le dossier `public/` contient uniquement les fichiers qui doivent être accessibles depuis le navigateur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> $_SERVER['REQUEST_URI'] contient l'URI demandée par le navigateur, avec les paramètres éventuels. On utilise parse_url() avec PHP_URL_PATH pour récupérer uniquement le chemin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : Not found / 405 : Method Not Allowed

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> Ces deux fonctions servent à capturer temporairement le HTML généré par un template au lieu de l'envoyer immédiatement au navigateur. `  ob_start()` : démarre la mise en mémoire tampon. `ob_get_clean()` : arrête le tampon.


**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

>  - Les requêtes SQL sont directement écrites dans actions.php, ce qui mélange la logique métier et l'accès aux données.                     - Les fonctions sont globales, ce qui peut provoquer des conflits de noms et compliquer l'organisation du projet.

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement du routeur, le rôle du point d'entrée unique et la différence entre les erreurs HTTP 404 et 405.
- **Une notion encore floue** : Le fonctionnement détaillé de la mise en mémoire tampon et son utilité dans l'organisation des templates.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Aucune ligne précise pour le moment.
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les requêtes SQL sont encore directement dans `actions.php`.
  2. La gestion des erreurs et la validation des données ne sont pas encore assez centralisées.
  3. L'organisation du code pourrait être améliorée pour faciliter les futures modifications.
- **Question à poser en début de séance 4** : Comment mieux séparer les requêtes SQL, la logique métier et la gestion des erreurs pour rendre l'application plus facile à maintenir et à faire évoluer ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
