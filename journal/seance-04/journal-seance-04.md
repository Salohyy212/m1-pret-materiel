# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU005831  |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy  |
| **Date** | 28/12/26 - 29/12/26  |
| **Durée réelle** | 4h30 |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 47bdacc |
| **Système et version de PHP** | Windows 11 – PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☒ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

1. Les requêtes SQL sont encore directement dans `actions.php`.
2. La gestion des erreurs et la validation des données ne sont pas encore assez centralisées.
3. L'organisation du code pourrait être améliorée pour faciliter les futures modifications.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 16h49 - 18h00 | 1 | Complétion de la classe Database et du modèle Equipement. Création des méthodes trouver(), tous(), disponibles(), estDisponible() et decompte(). | Aucune. | Non applicable |
| 7h48 - 8h34 | 2 | Création de l'autoload, adaptation de index.php et init.php, puis test de Equipement::tous(). | Aucune. | Non Applicable |
| 8h50 - 10h00 | 3 | Création du routeur, du contrôleur de base, des contrôleurs et du modèle Pret. Déplacement des vues et vérification des routes et des opérations de prêt et de retour. | Mise en place de la communication entre les différentes couches MVC. | Tests des pages, des codes HTTP et du cycle de prêt et de retour. |
| 19h55 - 20h25 | 4 | Création d'un script de test utilisant une base SQLite temporaire. Vérification de 11 comportements des modèles, avec 11 réussites et 0 échec. | Gestion de la base temporaire et de sa connexion. | Adaptation de config.php, ajout de Database::fermer() et suppression de la base temporaire dans finally. |
| 20h35 - 20h58 | 5 | Ajout de la règle limitant la durée d'un prêt à 14 jours, ajout d'un test automatisé, audit des dépendances avec grep et vérification des routes HTTP. | Compréhension des commandes grep et adaptation du test de durée. | Utilisation de Git Bash pour l'audit et ajout d'un test avec une date de retour dépassant 14 jours. |
| 20h58 - 21h19 | 6 |Création de la classe Validateur avec les méthodes obligatoire(), email() et date(). Utilisation de cette classe dans Pret::valider(). | Aucune. | Non applicable |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : Une méthode `static` appartient à la classe et peut être appelée directement sans créer d'objet. La connexion PDO est conservée dans une propriété statique afin de pouvoir la réutiliser au lieu de créer une nouvelle connexion à chaque appel. `self::` permet d'accéder aux éléments statiques de la classe, tandis que `$this->` permet d'accéder aux propriétés et méthodes de l'objet courant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur lorsqu'une classe non encore chargée est utilisée. Si le fichier correspondant est introuvable, la classe ne peut pas être chargée et PHP déclenche une erreur.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode erreur() est publique pour pouvoir être appelée depuis le routeur. Regrouper la validation dans le modèle permet de centraliser les règles métier.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les vues, l'affichage HTML et la navigation entre les pages ne sont pas testés directement. Le script teste les modèles sans navigateur et ne simule pas les interactions HTTP.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14 jours a demandé de modifier deux fichiers : app/Models/Pret.php, pour ajouter la règle de validation, et tests/modeles.php, pour vérifier automatiquement son fonctionnement. Par rapport à la séance 2, la modification est plus simple grâce à la centralisation de la logique métier dans le modèle. Il n'est plus nécessaire de disperser la règle dans plusieurs pages.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 12 réussies sur 12 | oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucun résultat | oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun résultat | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | oui | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : Un prêt ne peut pas dépasser 14 jours et modification de `app/Models/Pret.php` et `tests/modeles.php`.
- **Même modification dans la séance 2 : fichiers concernés** : Dans l'organisation précédente, la validation et le traitement étaient davantage répartis entre les pages, notamment `formulaire.php` et `actions.php`.
- **Conclusion sur la séparation des responsabilités** : c'est plus simple grâce a la centralisation des logiques métiers.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de compléter moi-même les méthodes Database et Equipement.
- **Prompt envoyé** : Demande de vérification de mes implémentations des méthodes du modèle Equipement.
- **Réponse retenue (résumé)** : Explications sur les méthodes statiques, les requêtes PDO, les requêtes préparées, fetch(), fetchAll() et les propriétés statiques.
- **Réponse rejetée ou modifiée, avec la raison** :  J'ai modifié ma requête de recherche pour respecter la consigne, qui demandait de filtrer uniquement par désignation. J'ai également corrigé le filtre des équipements disponibles en utilisant la colonne etat.
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture de schema.sql
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris qu'une méthode statique s'appelle directement depuis une classe et que fetchAll() permet de récupérer plusieurs lignes d'un résultat SQL.

### Échange n° 2

- **Partie / niveau** : Partie 2 / Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de compléter l'autoload et index.php, mais j'avais des difficultés à comprendre leur fonctionnement.
- **Prompt envoyé** : Aide à la création de essai.php et vérification de l'autoload.
- **Réponse retenue (résumé)** : Explications sur l'autoload, les namespaces et la connexion PDO.
- **Réponse rejetée ou modifiée, avec la raison** : Modification : Adaptation de init.php aux nouveaux chemins.
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de init.php et essai.php, vérification avec php -l, puis suppression de essai.php.
- **Apprentissage (une phrase, avec vos mots)** : L'autoload permet à PHP de retrouver automatiquement les classes sans multiplier les require.

### Échange n° 3

- **Partie / niveau** : Partie 3 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de mettre en place les classes du routeur, du contrôleur et du modèle Pret.
- **Prompt envoyé** : Demande d'aide pour vérifier et corriger l'organisation MVC et le fonctionnement des différentes classes.
- **Réponse retenue (résumé)** : Explications sur le routage, les contrôleurs, les modèles, les vues et la séparation des responsabilités.
- **Réponse rejetée ou modifiée, avec la raison** : ajout des titres des pages dans les contrôleurs et vérification des chemins des vues.
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification syntaxique avec php -l, test des routes et vérification du prêt et du retour d'un équipement.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que le routeur dirige les requêtes vers les contrôleurs, qui utilisent les modèles pour accéder aux données et les vues pour afficher les pages.

### Échange n° 4

- **Partie / niveau** : Partie 4 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai étudié les consignes et essayé de comprendre comment isoler les tests de la vraie base de données. J'ai essayé d'écrire le test modeles.php
- **Prompt envoyé** :  Demande d'aide pour analyser mon script et corriger en cas d'erreur zvec explication. 
- **Réponse retenue (résumé)** : Explications et mise en place d'une base SQLite temporaire, de la fonction verifier() et des tests des modèles Equipement et Pret.
- **Réponse rejetée ou modifiée, avec la raison** : Adaptation de config.php pour permettre de définir DB_FILE avant son inclusion et ajout de Database::fermer() pour libérer la connexion.
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de php tests/modeles.php : 11 vérifications réussies, 0 échec et code de sortie 0.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris qu'on peut tester les modèles indépendamment du navigateur en utilisant une base temporaire pour ne pas toucher aux données réelles.

### Échange n° 5

- **Partie / niveau** : Partie 5 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé d'ajouter la règle des 14 jours dans le modèle Pret et de comprendre comment vérifier les dépendances entre les différentes couches.
- **Prompt envoyé** : Demande d'aide pour vérifier la règle des 14 jours, les tests et l'audit MVC avec grep sous Windows.
- **Réponse retenue (résumé)** : Explications sur la validation des dates, les tests automatisés et les commandes grep pour contrôler la séparation des responsabilités.
- **Réponse rejetée ou modifiée, avec la raison** : Utilisation de Git Bash plutôt que PowerShell pour exécuter les commandes grep exactes du TP.
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de 12 tests automatisés, tous réussis. Exécution des trois commandes grep sans résultat. Vérification des routes HTTP : 200, 404 et 405.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris qu'une règle métier centralisée dans le modèle peut être testée automatiquement et que grep permet de vérifier certaines séparations de responsabilités dans le code.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Création de App\Core\Validateur avec trois méthodes de validation : obligatoire(), email() et date() et modification de Pret::valider() pour utiliser ces méthodes.
- **Résultat** (captures dans `journal/seance-04/captures/`) : lasse créée, intégration effectuée et 12 tests réussis sur 12. Capture du résultat des tests dans `journal/seance-04/captures/`.
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modèle c'est pour gérer la logique métier et les données ; vue c'est pour l'affichage en HTML pour les utilisateurs et contrôleur lui reçoit les requetes http, appelle les modèles nécessaire et choisit la vue à afficher.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La vue ne doit pas accéder directement à la base de données et le modèles ne doit pas dépendre du contrôleur ou de la vue.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> L'autoload permet à PHP de charger automatiquement une classe lorsqu'elle est utilisée, sans devoir écrire un require pour chaque fichier. Le namespace permet de retrouver le chemin correspondant à la classe.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> pour avoir un test automatisé

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode statique appartient à la classe et peut être appelée sans créer d'objet. Une méthode d'instance nécessite de créer un objet avec new. 
Equipement::tous(); // statique

$request = new Request();
$request->methode(); // méthode d'instance

**6. Deux limites de ce MVC fait maison**

>  Il ne possède pas automatiquement tous les outils d'un framework moderne, comme un système complet de sécurité, de validation et d'injection de dépendances; Il faut développer soi-même beaucoup de fonctionnalités qu'un framework fournit déjà.

---

## 9. Bilan

- **Une notion maintenant claire** : Le rôle du modèle dans la gestion des données et des règles métier.
- **Une notion encore floue** : La gestion des dépendances entre les différentes couches MVC.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
        catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le système de routage.
  2. Le chargement automatique des classes.
  3. Le contrôleur de base et ses méthodes communes.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
