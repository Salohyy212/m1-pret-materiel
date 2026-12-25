# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU005831 |
| **Nom et prénom** | ZERAMBAY Antsanarindra Salohy |
| **Date** | 21/12/2026 - 22/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Salohyy212/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | ff2be65 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19h35-20h10 | 1 |Travail sur "liste.html", structuration de la navigation avec <ul> et <li>, création du tableau et rappel et compréhension des balises HTML sémantiques | Hésitation sur charset, meta viewport et structure header/nav; problème d'accès au validateur W3C | Explication sur les attributs HTML et les balises sémantiques.Correction du structure après vérification du squelette du TP. utilisation de HTML validate en local pous la validation des fichiers HTML. |
| 22h10-22h25 | 2 |Création du formulaire HTML avec les champs de saisie, le choix d'équipement, les dates et les remarques. Tests de validation native et association des labels.|Vérification du fonctionnement des champs obligatoires et de l'identification des données.|Utilisation de required, type="email", for, id, name. |
| 22h28-23h20 | 3 |Intégration du CDN Bootstrap 5.3.3 dans les deux pages; Création d'une barre de navigation responsive avec une marque et deux liens; Mise en forme du tableau avec les classes Bootstrap; Ajout de badges colorés pour représenter l'état des équipements; Mise en forme des champs du formulaire et disposition des dates sur deux colonnes à partir du breakpoint md. et ajout d'un footer commun aux deux pages. |Difficulté à me rappeler certaines classes Bootstrap et leur fonctionnement, notamment celles de la navbar et du menu repliable. |Utilisation des explications et exemples de l'IA pour comprendre la structure de la navbar, les classes Bootstrap et leur rôle dans la mise en forme des composants. |
| 23h49-00h10 | 4 | Test du responsive des pages liste.html et formulaire.html aux largeurs de 360 px, 768 px et 1280 px. Réalisation et enregistrement de six captures d'écran dans le dossier captures/. | Le tableau dépassait la largeur de l'écran sur mobile et certaines colonnes n'étaient pas visibles immédiatement. | Vérification de la classe table-responsive permettant le défilement horizontal du tableau sur les petits écrans. Aucun changement supplémentaire nécessaire. Vérification du comportement de la navbar avec navbar-expand-lg. |
| 13h49-14h13 | 5 | Création de detail.html à partir de la maquette. Ajout des informations sur l'équipement, du badge de disponibilité, du lien d'emprunt et de l'historique des prêts. | Aucune difficulté particulière| Non applicable |
| 14h54-15h24 | 6 | Réalisation du défi A : ajout d'un bouton de changement de thème dans la navbar. Utilisation de data-bs-theme pour passer du thème clair au thème sombre et ajout d'icônes soleil/lune avec Bootstrap Icons. |Compréhension de l'enchaînement des instructions Javascript et de la modification des classes de l'icône | Utilisation de getElementById(), addEventListener(), getAttribute(), setAttribute() et classList. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. La balise `thead` contient l'en-tête du tableau, notamment les titres des colonnes, tandis que `tbody` contient les lignes de données du tableau.  



**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :`id` identifie un élément dans la page HTML, pour associer un label à un champ tandis que `name` définit le nom de la donnée transmise au serveur lors de l'envoi du formulaire. C'est donc `name` qui sera utilisé par PHP pour récupérer les valeurs.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie en dessous de 992 px, c'est la classe navbar-expand-lg qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 1 - HTML sémantique.
- **Essai seul avant le prompt** (durée, résultat) : Travail individuel sur le squelette "liste.html", avec tentative de compléter les éléments manquants et de construire le tableau.
- **Prompt envoyé** : Demande de correction de mon code HTML c'est-à-dire des trous que j'ai rempli et demande d'explication des éléments incorrects.
- **Réponse retenue** (résumé) : Explications sur les balises ul, li, header, nav, les attributs lang et charset, les références des équipements et les liens vers detail.html.
- **Réponse rejetée ou modifiée**, avec la raison : La première suggestion indiquant que header n'était pas nécessaire a été réexaminée après vérification du squelette original du TP. Celui-ci prévoyait explicitement une balise header autour du titre et de la navigation. J'ai donc corrigé ma structure en conséquence.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Tentative d'accès au validateur W3C, mais le serveur a retourné une erreur 503. La validation reste à effectuer
- **Apprentissage** (une phrase, avec vos mots) : Révision et consolidation des connaissances sur les balises HTML sémantiques. Rappel des bonnes pratiques pour structurer une liste de navigation et un tableau HTML. 

### Échange n° 2

- **Partie / niveau** : Partie 2 / Niveau 1 - Formulaire HTML
- **Essai seul avant le prompt** :Création individuelle du formulaire dans formulaire.html à partir des consignes du TP. Les différents champs ont été ajoutés et les premiers tests ont été réalisés dans le navigateur.
- **Prompt envoyé** : Présentation de mon code formulaire.html pour vérifier sa structure et demander une correction des éventuelles erreurs.
- **Réponse retenue** : Explications et vérifications concernant les attributs required, type="email", for, id et name. Correction du nom de la donnée de l'emprunteur et ajout d'une option vide dans la liste des équipements pour obliger l'utilisateur à faire un choix.
- **Réponse rejetée ou modifiée** : Aucune réponse importante rejetée. Les corrections proposées ont été retenues pour améliorer la cohérence et le fonctionnement du formulaire.
- **Vérification effectuée** : Test de la validation des champs obligatoires, saisie d'une adresse e-mail incorrecte et vérification de l'association entre les labels et les champs. Les trois tests ont fonctionné.
- **Apprentissage** : J'ai compris comment créer un formulaire HTML, utiliser les champs adaptés à chaque donnée et distinguer id, qui identifie un élément dans la page, de name, qui permet de transmettre les données au serveur.

### Échange n° 3

- **Partie / niveau** : Partie 3 / Niveau 2 - Intégration de Bootstrap 5.3.3
- **Essai seul avant le prompt** : Tentative de création de la navbar Bootstrap à partir des connaissances acquises et des consignes du TP. J'avais compris les éléments à réaliser, mais j'avais des difficultés à me rappeler les classes Bootstrap nécessaires et leur utilisation.
- **Prompt envoyé** : Présentation de mes fichiers liste.html et formulaire.html pour demander de l'aide dans leur mise en forme avec Bootstrap 5.3.3, conformément au cahier des charges.
- **Réponse retenue** : Explications et exemples concernant la création d'une navbar responsive, la mise en forme du tableau avec les classes Bootstrap, l'utilisation des badges colorés, la mise en forme des champs du formulaire, l'organisation des dates avec le système de grille et l'ajout d'un footer.
- **Réponse rejetée ou modifiée** : Les exemples proposés ont été adaptés à mes fichiers existants. J'ai conservé les données et la structure de mes pages tout en intégrant les classes Bootstrap nécessaires. Une correction a également été apportée à l'utilisation de la classe active dans la navbar du formulaire.
- **Vérification effectuée** : Comparaison des deux pages avec les sept exigences du cahier des charges. Vérification des classes utilisées et correction de la navigation active. les tests responsive ont été effectués dans la partie 4
- **Apprentissage** : J'ai découvert comment utiliser les classes Bootstrap pour améliorer la présentation d'une page HTML, notamment avec la navbar, les tableaux, les badges, les formulaires et le système de grille. Certaines classes et leur fonctionnement restent à approfondir.

### Échange n° 4

- **Partie / niveau** : Partie 4 / Niveau 2 - Tests responsive
- **Essai seul avant le prompt** : Réalisation des tests aux différentes largeurs d'écran et observation du comportement des pages.
- **Prompt envoyé** : Question sur le débordement apparent du tableau sur mobile et sur le fonctionnement de table-responsive.
- **Réponse retenue** : Explication du défilement horizontal du tableau et du comportement attendu sur un petit écran. Rappel du breakpoint de la classe navbar-expand-lg.
- **Réponse rejetée ou modifiée** : Aucune correction de code nécessaire, car le défilement horizontal fonctionnait correctement.
- **Vérification effectuée** : Tests à 360 px, 768 px et 1280 px sur les deux pages, avec six captures enregistrées.
- **Apprentissage** : J'ai compris qu'un tableau qui dépasse visuellement la largeur d'un écran mobile n'est pas nécessairement une erreur si le défilement horizontal permet d'accéder à toutes les colonnes.

### Échange n° 5

- **Partie / niveau** : Partie 6 / Niveau 3 - Défi A : Thème sombre
- **Essai seul avant le prompt** : Début de réalisation du bouton de changement de thème dans la navbar de liste.html.
- **Prompt envoyé** : Demande d'aide pour mettre en place un bouton permettant de basculer entre les thèmes clair et sombre avec Bootstrap et JavaScript.
- **Réponse retenue** : Explications et proposition d'une solution utilisant data-bs-theme et JavaScript pour gérer le changement de thème ainsi que l'icône associée.
- **Réponse rejetée ou modifiée** : Adaptation de la solution à la structure existante de la page et utilisation de Bootstrap Icons pour améliorer l'affichage du bouton.
- **Vérification effectuée** : Test du changement de thème et de l'actualisation de l'icône dans le navigateur.
- **Apprentissage** : Compréhension du changement de thème avec Bootstrap et de l'utilisation de JavaScript pour gérer les interactions avec les éléments HTML

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Liens directement placés dans ul | Absence de li | Placer chaque lien dans un élément li | Se rappeler qu'une liste ul contient des éléments li |
|Même référence pour les trois équipements|références répétées|Attribuer une référence unique à chaque équipement|vérifier les données du tableau|
|Absence de "header" autour du titre et de la navigation|Mauvaise interprétation du squelette fourni|Ajouter "header" autour du titre et de nav|Vérifier chaque emplacement à compléter dans les consignesavant de coder|
|Difficulté à retrouver les classes Bootstrap nécessaires à la navbar |Méconnaissance de certaines classes et de leur rôle|Utiliser les classes navbar, navbar-toggler, navbar-expand-lg et collapse|Revoir la documentation Bootstrap et s'entraîner à constrire une navbar|
|Utilisation de active comme attribut HTML|Confusion entre un attribut HTML et une classe CSS|Remplacer par class="nav-link active|Vérifier que les classes Bootstrap sont placées dans l'attribut class|
|Le tableau dépasse la largeur de l'écran sur mobile|Le tableau contient plusieurs colonne qui ne tiennent pas dans 360px|Utilisation de table-responsive pour permettre le défilement horizontal ce qui a déja été implémenter pour eviter ce genre de cas|Toujours entourer les tableaux Bootstrap d'un conteneur table-responsive pour les petis écrans|
---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajout de l'attribut data-bs-theme="light" à la balise <html> pour définir le thème initial. Ajout d'un bouton dans la barre de navigation de liste.html, formulaire.html et detail.html. Utilisation de JavaScript pour détecter le clic, lire le thème actif et basculer entre les thèmes clair et sombre. Ajout de Bootstrap Icons pour afficher une icône soleil ou lune selon le thème.
- **Résultat** (captures dans `journal/seance-01/captures/`) :Le changement de thème fonctionne correctement. L'icône change également en fonction du thème actif.
- **Limites constatées** :  Le choix du thème n'est pas conservé après le rechargement de la page ou lors de la navigation vers une autre page.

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

> main : contenu principal; header : en-tête de la page; nav : zone de navigation; footer : pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> parce que cela associe explicitement le texte du label au champ étant donné que for dans labeldoit correspondre à l'id du champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500 px : la colonne occupe toute la largeur disponible ; à 900 px : la colonne occupe 50 % de la largeur disponible

**4. Différence entre `container` et `container-fluid`**

> container : largeur maximal adaptée au différents breakpoints et container-fluid : occupe 100 % de la largeur disponible je penses.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> cela dépend de plusieur facteurs comme : la spécificité des sélecteurs CSS, l'ordre de chargements des feuilles de style lorsque les r-gles ont la même importance et la même spécificité et l'utilisation éventuelle de !important. Par exemple, si Bootstrap et style.css définissent la même propriété avec des sélecteurs de même spécificité, et que style.css est chargé après Bootstrap, c'est généralement style.css qui l'emporte.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : gagner du temps dans le développement, disposer de composants et de classes déja prêts, faciliter la création d'interface responsive et uniformiser l'apparence du site. Concernant le coût, il y a une augmentation possible du poids des fichiers CSS et javascript et nécessité d'apprendre les classes et conventions du framework.

---

## 7. Bilan

- **Une notion maintenant claire** : Structure des balises HTML sémantiques, fonctionnement de la grille Boostrap avec les classes container, row et col, notamment la façon dont les colonnes s'adaptent selon la largeur de l'écran.
- **Une notion encore floue** : La priorité des règles CSS et le fonctionnement de la spécificité lorsqu'il y a plusieurs styles qui ciblent le même élément.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Question à poser en début de séance 2** : Comment mieux comprendre JavaScript et apprendre à manipuler les éléments HTML du DOM de manière autonome ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
