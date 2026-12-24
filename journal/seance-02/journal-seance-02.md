# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy |
| **Date** | 22/12/2026 - 24/12/2026 |
| **Durée réelle** | 5h |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | bbf0e89 |
| **Système et version de PHP** | Windows 11 – PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|14h46 - 15h15 | 1 | Création du schéma SQLite avec les tables equipements et prets, définition des contraintes et insertion des données initiales. Configuration de la connexion PDO dans inc/db.php, puis création de init.php pour exécuter le schéma et compter les équipements. Exécution du script à deux reprises pour vérifier la réinitialisation de la base. | Aucune difficulté majeure | Non applicable |
| 15h49 – 16h20 | 2 | Mise en place de l'affichage dynamique des équipements dans `liste.php` à l'aide de PDO et d'une boucle `foreach`. Ajout des badges de couleur selon l'état, du message « Aucun équipement » si la liste est vide et des liens vers les pages de détail. Correction de l'encodage UTF-8. | Compréhension de la condition permettant de choisir la classe Bootstrap selon l'état. | Explication du fonctionnement de `if`, `elseif` et `else`, puis intégration et vérification du code. |
|17h49 - 19h49 | 3 | Création du formulaire dynamique de prêt avec récupération des équipements disponibles depuis SQLite. Mise en place de la conservation des valeurs saisies, des validations côté serveur (nom, e-mail, dates et disponibilité de l'équipement), puis insertion du prêt et mise à jour de l'état de l'équipement dans une transaction PDO. Ajout de la redirection après enregistrement et réalisation des tests fonctionnels et de sécurité. | Compréhension de la conservation des valeurs après soumission, de la transaction PDO et de la vérification de la disponibilité réelle de l'équipement. | Explications progressives, correction du code et tests dans le navigateur, notamment avec la modification de l'identifiant envoyé depuis les outils de développement. |
| 21h39 – 21h58 | 4 | Transformation de `detail.php` en page dynamique avec récupération des informations de l'équipement et de son historique depuis SQLite. Ajout de l'affichage conditionnel du bouton d'emprunt, de la gestion des identifiants invalides avec HTTP 404 et modification de la redirection après l'enregistrement d'un prêt. | Compréhension de la récupération des données associées à un équipement et de leur affichage dynamique. | Utilisation de requêtes préparées, de `fetch()` et `fetchAll()`, puis vérification de plusieurs identifiants dans le navigateur. |
| 22h05 – 22h23 | 5 | Factorisation des éléments communs aux pages liste.php, formulaire.php et detail.php. Création de inc/header.php et inc/footer.php, puis remplacement des blocs HTML répétés par des inclusions PHP. Mise en place d'un titre et d'un lien de navigation actif adaptés à chaque page. | Compréhension du partage des variables entre les fichiers inclus et de la gestion des éléments communs. | Utilisation de include, définition des variables $titrePage et $pageActive, puis tests des trois pages et du changement de thème. |
| 05h26 – 05h56 | 6 | Ajout d'une recherche d'équipements par désignation avec le paramètre GET `q`. Réalisation d'un test d'injection SQL avec une requête construite par concaténation, puis remplacement par une requête préparée. Réalisation d'un test XSS en affichant temporairement le nom de l'emprunteur sans échappement, puis restauration de la fonction `e()`. | Compréhension des risques liés à la concaténation des valeurs utilisateur dans une requête SQL et à l'affichage de données sans échappement. | Comparaison des résultats avant et après les corrections, avec des tests dans le navigateur. |
| 7h27 - 7h57 | 7 | Ajout d'un bouton « Enregistrer le retour » dans l'historique des prêts en cours. Création de retour.php pour traiter les retours avec une requête POST, vérifier l'identifiant et l'existence du prêt, enregistrer la date de retour effective et remettre l'équipement à l'état « Disponible » dans une transaction. | Erreur liée à la variable $pdo non initialisée dans retour.php. | Appel de connecter() après l'inclusion de inc/db.php, puis tests du refus des requêtes GET et de l'enregistrement effectif d'un retour. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Lors de la première exécution de php init.php, la base de données est créée avec les deux tables et les données initiales sont insérées. Lors de la deuxième exécution, les tables existantes sont supprimées puis recréées grâce aux instructions DROP TABLE IF EXISTS. Le résultat reste donc le même : 4 équipements. PDO::ERRMODE_EXCEPTION permet de déclencher une exception lorsqu'une erreur survient lors d'une opération sur la base de données. Le fichier .sqlite n'est pas versionné parce qu'il contient la base de données générée localement.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est une syntaxe courte permettant d'afficher directement le résultat d'une expression. Elle équivaut à `<?php echo ... ?>`juste celui-ci utilise l'insctruction echo. `(int)` permet de convertir l'identifiant en entier avant de l'insérer dans l'URL, afin de garantir qu'il soit transmis sous forme numérique.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un enregistrement réussi, la redirection vers liste.php permet à F5 de recharger la page sans renvoyer le formulaire. Sans redirection, le navigateur pourrait proposer de renvoyer les données POST, ce qui risquerait de créer un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, 66 lignes de structure HTML et de code commun étaient identiques dans les trois pages. Certaines valeurs variaient selon la page, notamment le titre et le lien actif de navigation. Elles ont été remplacées par des variables pour permettre leur personnalisation depuis chaque fichier. 'include' et 'require' permettent tous les deux d'intégrer le contenu d'un autre fichier PHP. La différence est que si le fichier est introuvable, include génère un avertissement mais le script continue, tandis que require provoque une erreur bloquante et arrête l'exécution. Le partage de variables entre fichiers est fragile parce que le fichier inclus dépend des variables définies dans la page principale.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requête préparée protège les requêtes SQL contre les injections en séparant la structure de la requête des valeurs fournies par l'utilisateur. Cependant, elle ne protège pas l'affichage des données dans une page HTML. `htmlspecialchars()` permet d'échapper les caractères spéciaux pour empêcher le navigateur d'interpréter ces données comme du code HTML ou JavaScript. Ces deux protections sont donc complémentaires et ne sont pas interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Les erreurs concernant le nom, l'e-mail, les dates et l'équipement sont affichées. | Oui |
| E-mail invalide | La validation avec FILTER_VALIDATE_EMAIL est intégrée ; l'e-mail vide est également rejeté. | Oui, validation vérifiée |
| Retour antérieur à la sortie | Un message d'erreur spécifique est affiché et les valeurs saisies sont conservées. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est enregistré et l'équipement choisi passe à l'état « Prêté ». | Oui |
| Actualisation (F5) après enregistrement | Après l'enregistrement, redirection automatique vers liste.php. L'actualisation de cette page ne renvoie pas le formulaire. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse l'enregistrement et affiche « L'équipement choisi n'est pas disponible. ». | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference`
- **Recherche normale** (valeur saisie et résultat) : Vidéoprojecteur et un seul équipement affiché.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`, les 4 équipements se sont affichés, la concaténation directe de la valeur saisie permet de modifier la structure de la requête SQL et de contourner le filtre de recherche.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare( "SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference"); $requete->execute(['recherche' => '%' . $q . '%']); $equipements = $requete->fetchAll();`
- **Résultat après correction** : Aucun equipement afficher.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Une notification JavaScript intitulée « XSS » est apparue.
- **Explication** : Sans échappement, le navigateur interprète le contenu enregistré comme du code JavaScript et l'exécute.
- **Correction appliquée et résultat** : Restauration de `<?= e($pret['emprunteur']) ?>`. Après actualisation, le contenu est affiché comme du texte et le script n'est plus exécuté.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 2 – Mise en place de la base SQLite et connexion avec PDO.
- **Essai seul avant le prompt** : Création du schéma SQL et première rédaction des fichiers `schema.sql` `db.php` et `init.php` à partir des consignes du TP.
- **Prompt envoyé** : Demande d'explications concernant le fonctionnement des méthodes PDO utilisées dans `init.php`.
- **Réponse retenue (résumé)** : Explications sur les méthodes `exec()`, `query()` et `fetchColumn()`, ainsi que sur la configuration de la connexion PDO.
- **Réponse rejetée ou modifiée, avec la raison** : Quelques éléments de code ont été ajustés après clarification et vérification.
- **Vérification effectuée** : Exécution de `init.php` à deux reprises. Les deux exécutions ont affiché `Base créée : 4 équipements`.
- **Apprentissage** : Meilleure compréhension du fonctionnement de PDO et de son utilisation pour communiquer avec une base SQLite.

### Échange n° 2

- **Partie / niveau** : Partie 2 / Niveau 1 – Affichage dynamique de la liste.
- **Essai seul avant le prompt** : Mise en place de la requête PDO et de la boucle `foreach` pour afficher les équipements.
- **Prompt envoyé** : Demande d'aide pour comprendre et intégrer les conditions permettant d'afficher les badges de couleur selon l'état des équipements.
- **Réponse retenue (résumé)** : Explications sur les conditions `if`, `elseif`, `else` et leur utilisation pour choisir les classes Bootstrap.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée** : Test de `liste.php` dans le navigateur. Vérification des quatre équipements, des couleurs, des liens et de l'affichage UTF-8.
- **Apprentissage** : Compréhension de l'affichage dynamique avec PHP, des boucles et des conditions.

### Échange n° 3

- **Partie / niveau** : Partie 3 / Niveau 2 – Création et traitement du formulaire de prêt.
- **Essai seul avant le prompt** : connexion PDO, récupération des équipements disponibles et début de la génération dynamique du formulaire.
- **Prompt envoyé** : Demandes d'explications et d'accompagnement pour la génération des options du formulaire, la conservation des valeurs saisies, les validations côté serveur et l'enregistrement transactionnel d'un prêt.
- **Réponse retenue (résumé)** : Explications sur $_POST, $_GET, trim(), filter_var(), les requêtes préparées, les transactions PDO, rowCount() et la redirection après un POST.
- **Réponse rejetée ou modifiée, avec la raison** : Ajustements du code après clarification, notamment pour conserver les valeurs du formulaire et vérifier que l'équipement est toujours disponible avant de valider la transaction.
- **Vérification effectuée** : Tests du formulaire vide, des dates incohérentes, d'un prêt valide, de l'actualisation après enregistrement et de la modification de l'identifiant de l'équipement dans les outils de développement.
- **Apprentissage** : Compréhension du traitement d'un formulaire POST, de la validation côté serveur, de l'utilisation d'une transaction pour maintenir la cohérence des données et du principe POST/Redirect/GET.

### Échange n° 4

- **Partie / niveau** : Partie 4 / Niveau 2 – Création de la page détail.
- **Essai seul avant le prompt** : Utilisation de la structure HTML existante de `detail.php` pour commencer à rendre les informations dynamiques.
- **Prompt envoyé** : Demandes d'explication pour la récupération des informations d'un équipement et son historique de prêts depuis SQLite, puis afficher ces données dynamiquement.
- **Réponse retenue (résumé)** : Explications sur `filter_input()`, les requêtes préparées, `fetch()`, `fetchAll()`, les boucles `foreach` et la gestion des erreurs HTTP 404.
- **Réponse rejetée ou modifiée, avec la raison** : Correction du placement de la requête de récupération de l'historique afin qu'elle soit exécutée dans un bloc PHP.
- **Vérification effectuée** : Test de plusieurs identifiants, vérification de l'historique des prêts, du bouton d'emprunt, de la présélection de l'équipement dans le formulaire et du message d'erreur pour un identifiant inexistant.
- **Apprentissage** : Compréhension de la récupération de données liées entre deux tables et de leur affichage dynamique dans une page détail.

### Échange n° 5

- **Partie / niveau** : Partie 5 / Niveau 2 – Factorisation des éléments communs avec `include`.
- **Essai seul avant le prompt** : Création des fichiers `inc/header.php` et `inc/footer.php` pour regrouper les éléments HTML communs aux pages.
- **Prompt envoyé** : Demande d'accompagnement pour factoriser les pages `liste.php`, `formulaire.php` et `detail.php` à l'aide de fichiers inclus.
- **Réponse retenue (résumé)** : Explications sur `include`, les variables partagées entre fichiers et la séparation des éléments communs du contenu spécifique à chaque page.
- **Réponse rejetée ou modifiée, avec la raison** : Adaptation des trois pages pour utiliser les fichiers communs tout en conservant leurs fonctionnalités.
- **Vérification effectuée** : Tests des trois pages dans le navigateur, de la navigation, du changement de thème et des fonctionnalités existantes.
- **Apprentissage** : Compréhension de la factorisation du code et de l'utilisation de variables pour personnaliser un en-tête commun.

### Échange n° 6

- **Partie / niveau** : Partie 6 / Niveau 2 – Expériences de sécurité : injection SQL et faille XSS.
- **Essai seul avant le prompt** : Mise en place de la recherche par désignation et réalisation des premiers tests avec une requête construite par concaténation.
- **Prompt envoyé** : Demandes d'explications et d'accompagnement pour comprendre les injections SQL, corriger la recherche avec une requête préparée et réaliser un test XSS.
- **Réponse retenue (résumé)** : Explications sur les risques de la concaténation SQL, l'utilisation de `prepare()` et `execute()`, ainsi que le rôle de `htmlspecialchars()` dans la protection de l'affichage HTML.
- **Réponse rejetée ou modifiée, avec la raison** : Remplacement de la requête construite par concaténation par une requête préparée. Restauration de l'échappement du nom de l'emprunteur après le test XSS.
- **Vérification effectuée** : Test de recherche normale avant correction, test d'injection SQL avant et après correction, puis test XSS avec restauration de l'échappement.
- **Apprentissage** : Compréhension de la différence entre la protection des requêtes SQL et la protection des données affichées dans le navigateur.

### Échange n° 7

- **Partie / niveau** : Partie 7 / Niveau 3 – Défi A : Retour de prêt.
- **Essai seul avant le prompt** : Ajout du formulaire de retour dans l'historique des prêts en cours.
- **Prompt envoyé** : Demandes de vérification de mon code retour.php, traiter les retours uniquement en POST et mettre à jour le prêt et l'état de l'équipement dans une transaction.
- **Réponse retenue (résumé)** : Explications sur la validation de l'identifiant, la vérification de l'existence du prêt, les requêtes UPDATE, les transactions PDO et la redirection après le traitement.
- **Réponse rejetée ou modifiée, avec la raison** : Correction de l'initialisation de la connexion PDO après la découverte d'une erreur liée à la variable $pdo non définie.
- **Vérification effectuée** : Test de l'accès direct en GET, puis enregistrement du retour du prêt de Hery pour PC-014. Vérification de la date de retour, du nouvel état de l'équipement et de la disparition du bouton.
- **Apprentissage** : Compréhension de la mise à jour de plusieurs tables dans une transaction et du traitement d'une action de retour à partir d'un formulaire POST.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Warning: Undefined variable $pdo puis Fatal error: Uncaught Error: Call to a member function prepare() on null dans retour.php, ligne 19. | La connexion à la base de données n'avait pas été initialisée dans retour.php. | Ajout de $pdo = connecter(); après require __DIR__ . '/inc/db.php';. | Vérifier que la fonction de connexion est appelée avant d'utiliser $pdo. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajout d'un formulaire POST dans l'historique des prêts en cours, création de retour.php, validation de l'identifiant du prêt, vérification de son existence et de son état, puis utilisation d'une transaction pour enregistrer la date de retour effective et remettre l'équipement à l'état « Disponible ».
- **Résultat** (captures dans `journal/seance-02/captures/`) : Fonctionnement vérifié avec le prêt de Hery pour l'équipement PC-014. Après validation, l'équipement est passé de « Prêté » à « Disponible », avec une date de retour effective au 24/12/2026. Le bouton n'apparaît plus après le retour.
- **Limites constatées** : Aucune limite particulière constatée lors des tests réalisés

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET récupère des données et post envoye des ddonnées au serveur 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Protection contre les injections SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

> transforme certains caractères spéciaux en entités HTML pour qu'ils soient affichés comme du texte plutôt qu'interprétés comme du code HTML ou JavaScript.

**4. Pourquoi rediriger après un POST réussi ?**

> La redirection permet surtout d'éviter qu'un rafraîchissement de la page renvoie à nouveau le formulaire POST et répète l'action, par exemple enregistrer deux fois le même prêt.

**5. Différence entre `include` et `require`**

> `include` inclut un fichier. Si le fichier est introuvable, PHP produit un avertissement, mais continue généralement l'exécution. `include` c'est pour dire que quelque chose est obligatoire

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le code HTML et PHP sont mélangés dans les mêmes fichiers, ce qui rend la lecture et la maintenance plus difficiles.

---

## 9. Bilan

- **Une notion maintenant claire** : le fonctionnement des requêtes préparées avec PDO, ou le traitement d'un formulaire POST.
- **Une notion encore floue** : la séparation entre include et require, ou la protection contre les XSS.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
 <?= (int) $valeurs['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
    1.Utilisation de SELECT * : certaines requêtes récupèrent toutes les colonnes alors que seules quelques-unes sont nécessaires.
    2.JavaScript intégré dans footer.php : le script de changement de thème pourrait être placé dans un fichier .js séparé.
    3.Validation des dates perfectible : dans formulaire.php, je vérifie que les dates sont présentes et dans le bon ordre, mais je ne vérifie pas explicitement leur validité avec PHP.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
