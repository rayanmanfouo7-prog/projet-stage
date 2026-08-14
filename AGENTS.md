# AGENTS.md — Description des Œuvres Littéraires par QR Code

> Dernière mise à jour : **2026-08-14 v2** — par Kiro (analyse MCD officiel crebas.sql + fiche publique + nettoyage)
> Ce fichier est la source de vérité du contexte projet. **Le lire intégralement avant toute action.**
> En cas d'incohérence entre ce fichier et le code réel, signaler immédiatement et corriger ce fichier.

---

## 1. Vue d'ensemble

**Nom :** Œuvres Littéraires QR
**Objectif métier :** Application web permettant à des visiteurs inscrits de gérer un catalogue d'œuvres littéraires et de générer automatiquement un QR code pour chaque œuvre. Le scan du QR code redirige vers la fiche publique de l'œuvre (titre, auteur, genre, résumé, thèmes, autres œuvres de l'auteur).
**Public cible :** Bibliothécaires, enseignants, étudiants, passionnés de littérature souhaitant présenter physiquement des œuvres avec accès numérique instantané.
**Statut global :** **MVP en cours** — authentification complète + CRUD œuvres + génération QR fonctionnels. Pas encore en production. Environnement local XAMPP uniquement.

---

## 2. Stack technique

| Composant | Choix | Version |
|---|---|---|
| Langage backend | PHP | 8.2.12 |
| Serveur local | Apache via XAMPP | — |
| Base de données | MariaDB | 10.4.32 |
| Extension PHP DB | PDO (MySQLi abandonné en cours de projet) | — |
| Frontend | HTML5 + CSS3 vanilla + JS vanilla | — |
| Icônes | Font Awesome CDN | 6.5.0 |
| Génération QR | API externe `api.qrserver.com` | REST gratuite, sans clé |
| Gestion de session | Sessions PHP natives sécurisées | — |
| Hashage mot de passe | `password_hash()` / `password_verify()` bcrypt | — |
| Versioning | Git (dépôt local + remote origin) | branche `main` |
| Build/déploiement | Aucun (copie manuelle dans `htdocs/`) | — |
| CI/CD | Aucun | — |

**Pas de framework PHP, pas de Composer, pas de dépendances externes installées localement.**
Toutes les librairies CSS/JS sont chargées via CDN.

---

## 3. Architecture

### Structure des dossiers

```
oeuvre/                          ← Racine du projet (htdocs/oeuvre/)
│
├── .htaccess                    ← Redirige tout vers public/ (règle RewriteRule)
│
├── config/
│   └── config.php               ← Constantes DB, BASE_URL, APP_NAME + session_start()
│
├── core/                        ← Noyau MVC réutilisable
│   ├── Database.php             ← Singleton PDO — connexion unique partagée
│   ├── Controller.php           ← Classe abstraite : render(), redirect(), requireAuth()
│   └── Router.php               ← Routeur basé sur ?route=xxx (pas d'URL rewriting)
│
├── app/
│   ├── models/
│   │   ├── Visiteur.php         ← CRUD table `visiteur` (auth, inscription, profil)
│   │   └── Oeuvre.php           ← CRUD table `oeuvre` (getAll, getById, creer, modifier, supprimer)
│   │
│   ├── controllers/
│   │   ├── AuthController.php   ← login, loginForm, register, registerForm, logout
│   │   ├── DashboardController.php ← index (stats globales + dernières œuvres)
│   │   ├── OeuvreController.php ← liste, detail, ajouterForm, ajouter, modifierForm, modifier, supprimer
│   │   ├── QrcodeController.php ← index (galerie), generer (QR plein écran)
│   │   └── ProfilController.php ← index (affichage), modifier (POST)
│   │
│   └── views/
│       ├── layouts/
│       │   ├── sidebar.php      ← Sidebar partagée, reçoit $activeRoute pour surligner le lien actif
│       │   └── topbar.php       ← Topbar partagée, reçoit $pageTitle
│       ├── auth/
│       │   ├── login.php        ← Layout 2 colonnes : panneau décoratif gauche + formulaire droite
│       │   └── register.php     ← Idem + barre de force mot de passe JS + vérif confirmation
│       ├── dashboard/
│       │   └── index.php        ← 4 stat-cards + tableau dernières œuvres + actions rapides
│       ├── oeuvre/
│       │   ├── liste.php        ← Tableau + recherche + toast + modal suppression
│       │   ├── form.php         ← Formulaire unifié ajout/modification (mode passé en variable)
│       │   └── detail.php       ← Fiche complète + QR miniature + modal suppression
│       ├── qrcode/
│       │   ├── index.php        ← Galerie grille de tous les QR codes
│       │   └── generer.php      ← QR plein écran + sélecteur de taille + copie URL
│       └── profil/
│           └── index.php        ← Édition nom/prénom/email/mot de passe + infos session
│
├── public/                      ← SEUL dossier exposé publiquement
│   ├── index.php                ← Point d'entrée unique — charge config + Router + toutes les routes
│   ├── .htaccess                ← Redirige les routes inconnues vers index.php
│   └── assets/css/
│       ├── auth.css             ← Style pages login/register (thème sombre doré)
│       └── dashboard.css        ← Style toutes pages dashboard (sidebar, topbar, cards, etc.)
│
├── visiteur.sql                 ← DDL table `visiteur` (à importer dans phpMyAdmin)
│
├── AGENTS.md                    ← CE FICHIER — mémoire persistante du projet
│
└── ⚠️ FICHIERS RÉSIDUELS À SUPPRIMER :
    ├── inscription.php          ← Ancien formulaire pre-MVC, non utilisé
    ├── styleinscription.css     ← Ancien CSS pre-MVC, non utilisé
    ├── cou.png                  ← Image non référencée dans le code actuel
    ├── for.png                  ← Image non référencée dans le code actuel
    └── crebas.sql2              ← Fichier SQL résiduel, contenu inconnu
```

### Pattern architectural

**MVC strict sans framework** — choix délibéré pour un contexte pédagogique/stage.

- **M** : Models dans `app/models/` — PDO préparé, aucune logique de présentation
- **V** : Views dans `app/views/` — PHP pur, `htmlspecialchars()` systématique sur toutes les sorties
- **C** : Controllers dans `app/controllers/` — héritent de `core/Controller.php`
- **Router** : basé sur `?route=controller/action` (query string). Pas de mod_rewrite pour les URLs propres — décision consciente pour éviter les problèmes de config Apache sur XAMPP local.

### Flux de données principal (authentification)

```
Navigateur → public/.htaccess → public/index.php
    → config/config.php (session_start + constantes)
    → Router::dispatch(?route=auth/login)
    → AuthController::loginForm() → render('auth/login')
    ↓ POST
    → AuthController::login()
        → Visiteur::authentifier(email, mdp)
            → PDO::prepare() → bcrypt verify
        → session_regenerate_id(true)
        → $_SESSION['user'] = [id, nom, prenom, email]
    → redirect(?route=dashboard)
    → DashboardController::index()
        → requireAuth() ← vérifie $_SESSION['user']
        → stats PDO → render('dashboard/index')
```

### Flux génération QR code

```
OeuvreController::detail() ou QrcodeController::generer()
    → Construit URL : BASE_URL . '?route=oeuvre/detail&id=X'
    → Vue construit src img :
      https://api.qrserver.com/v1/create-qr-code/?size=NxN&data=URL_ENCODÉE
    → Téléchargement : même URL + &format=png
```
*Aucune génération server-side — tout passe par l'API externe en frontend.*

---

## 4. État actuel du projet

### ✅ TERMINÉ et intégré

| Fonctionnalité | Fichiers concernés | Notes |
|---|---|---|
| Authentification complète | `AuthController`, `Visiteur`, `auth/login.php`, `auth/register.php` | Bcrypt, session sécurisée, auto-login post-inscription |
| Inscription visiteur | idem | Validation : email unique, mdp ≥ 8 chars, confirmation |
| Déconnexion | `AuthController::logout()` | Destruction session complète |
| Protection routes | `Controller::requireAuth()` | Toutes les routes dashboard la vérifient |
| CRUD œuvres complet | `OeuvreController`, `Oeuvre`, vues `oeuvre/` | Liste, détail, ajout, modification, suppression |
| Recherche œuvres | `Oeuvre::getAll($search)` | LIKE sur titre/auteur/genre |
| Génération QR code | `QrcodeController`, `qrcode/generer.php` | API externe, sélecteur taille 300/400/600px |
| Galerie QR codes | `qrcode/index.php` | Grille responsive avec hover overlay |
| Dashboard stats | `DashboardController` | 4 compteurs + tableau 5 dernières œuvres |
| Édition profil | `ProfilController`, `Visiteur::mettreAJour()` | MDP optionnel (null = pas de changement) |
| Design thème sombre | `auth.css`, `dashboard.css` | Palette noire + or (#c8a45a), Font Awesome 6.5 |
| Layout 2 colonnes auth | `auth/login.php`, `auth/register.php` | Panneau décoratif masqué sur mobile |
| Barre force mot de passe | `register.php` (JS inline) | 4 niveaux, JS vanilla |
| Modal suppression | `liste.php`, `detail.php` (JS inline) | Backdrop blur, animation scale |
| Toast notifications | `liste.php` | Auto-dismiss 4s |
| Animation scan QR | `qrcode/generer.php` + CSS | Ligne animée CSS keyframes |
| Copie URL presse-papier | `qrcode/generer.php` (JS) | `navigator.clipboard.writeText()` |
| Sidebar partagée | `layouts/sidebar.php` | Lien actif via `$activeRoute` |
| Responsive mobile | `auth.css`, `dashboard.css` | Sidebar toggle hamburger |

### 🔄 EN COURS / INCOMPLET

| Fonctionnalité | Blocage / Note |
|---|---|
| Table SQL `oeuvre` | **Non générée** — seul `visiteur.sql` existe. La table `oeuvre` avec colonnes (id, titre, auteur, genre, parution, description, autre_oeuvre, themes) doit être créée manuellement ou via un script SQL à écrire. Le `DashboardController` gère l'absence avec un try/catch. |
| Nettoyage racine | `inscription.php`, `styleinscription.css`, `cou.png`, `for.png`, `crebas.sql2` toujours présents à la racine — à supprimer |
| Fiche publique sans auth | La route `oeuvre/detail` est protégée par `requireAuth()`. Pour que le QR code soit scannable sans compte, cette route doit être rendue publique (retirer `requireAuth()` de `OeuvreController::detail()`). **Non fait.** |

### 📋 PLANIFIÉ / NON COMMENCÉ

| Fonctionnalité | Priorité |
|---|---|
| Script SQL complet `oeuvre` table | HAUTE — bloquant pour le CRUD |
| Page fiche publique (sans auth) | HAUTE — c'est l'objectif métier du QR code |
| Pagination liste œuvres | MOYENNE |
| Export PDF / impression fiche | BASSE |
| Upload image de couverture | BASSE |
| Rôles (admin vs visiteur simple) | BASSE |
| Déploiement production | NON PRÉVU — projet scolaire/stage |

---

## 5. Journal des décisions techniques (ADR)

### ADR-001 — MVC sans framework
- **Décision** : MVC artisanal, pas de Laravel/Symfony
- **Alternatives** : Laravel (trop lourd pour un projet de stage), Slim (inconnu de l'étudiant)
- **Raison** : Contexte pédagogique, l'étudiant apprend PHP procédural → POO. Zéro dépendance Composer.
- **Date** : 2026-08-14

### ADR-002 — Router par query string (`?route=xxx`)
- **Décision** : Routage via `$_GET['route']`, pas de clean URLs
- **Alternatives** : `mod_rewrite` pour `/auth/login` → problèmes courants avec XAMPP local (AllowOverride, chemins relatifs des assets)
- **Raison** : Fiabilité garantie sur XAMPP sans configuration Apache supplémentaire. Les assets CSS/JS fonctionnent sans calcul de chemin relatif complexe.
- **Date** : 2026-08-14

### ADR-003 — QR code via API externe (api.qrserver.com)
- **Décision** : Génération côté client via `<img src="https://api.qrserver.com/...">`, aucune lib PHP
- **Alternatives** : `endroid/qr-code` (Composer), `BaconQrCode` → nécessitent Composer, pas installé
- **Raison** : Aucune dépendance, zéro installation, gratuit, suffisant pour usage local/démo.
- **Contrainte connue** : Requiert une connexion internet active pour afficher les QR codes.
- **Date** : 2026-08-14

### ADR-004 — PDO Singleton remplaçant MySQLi
- **Décision** : `core/Database.php` est un Singleton PDO
- **Alternatives** : MySQLi (utilisé dans `connexion.php` original, supprimé)
- **Raison** : MySQLi original mélangé avec logique métier, pas de requêtes préparées, vulnérable SQL injection. PDO + `ERRMODE_EXCEPTION` permet une gestion d'erreur propre.
- **Date** : 2026-08-14

### ADR-005 — ID visiteur en string `uniqid('VIS_', true)`
- **Décision** : `ID_VISITEUR_` est un `varchar(250)` généré par `uniqid()`
- **Alternatives** : Auto-increment integer
- **Raison** : Schéma SQL existant imposait un varchar comme PK. Non modifié pour ne pas recréer la table.
- **Conséquence** : Les jointures futures avec cette PK seront moins performantes qu'un INT. À migrer si le projet évolue.
- **Date** : 2026-08-14

### ADR-007 — Schéma DB aligné sur MCD complet — DÉCIDÉ le 2026-08-14
- **Décision** : Option A adoptée — code PHP aligné sur le MCD `crebas.sql`.
- **Tables implémentées** : VISITEUR, BIBLIOTECAIRE, CATEGORIE, OEUVRE_LITERAIRE, QR_CODE, CONSULTER (+ ADMINISTRATEUR dans install.sql, pas encore de contrôleur)
- **Corrections vs MCD brut** :
  1. FK circulaire `OEUVRE_LITERAIRE ↔ QR_CODE` résolue : `QR_CODE` référence `OEUVRE_LITERAIRE` sens unique
  2. `IMAGE_OEUVRE` = `VARCHAR(500)` chemin fichier (upload PHP) au lieu de `LONGBLOB`
  3. `DATE_DE_PUBLICATION` = `INT` (année) au lieu de `BIGINT` timestamp
  4. `STATUT_QR_CODE` = `ENUM('actif','inactif','expiré')` au lieu de `TEXT`
- **Fichier à importer** : `install.sql` (remplace `oeuvre.sql`)
- **Date** : 2026-08-14

### ADR-006 — Pas de template engine
- **Décision** : PHP pur dans les vues, pas de Twig/Blade
- **Alternatives** : Twig (Composer requis), Blade (Laravel only)
- **Raison** : Cohérence avec ADR-001 (zéro Composer). `htmlspecialchars()` appliqué manuellement à chaque sortie.
- **Date** : 2026-08-14

---

## 6. Conventions du projet

### Nommage
- **Contrôleurs** : PascalCase + suffixe `Controller` → `AuthController.php`
- **Modèles** : PascalCase, nom de l'entité → `Visiteur.php`, `Oeuvre.php`
- **Vues** : snake_case, organisées par entité → `views/oeuvre/liste.php`
- **Routes** : `entite/action` en minuscule → `oeuvre/ajouter`, `auth/login`
- **Variables de vue** : snake_case → `$activeRoute`, `$pageTitle`, `$totalOeuvres`
- **Colonnes DB table `visiteur`** : MAJUSCULES (`NOM`, `PRENOM`, `ADDRESSE_MAIL`) — schéma hérité, ne pas changer
- **Colonnes DB table `oeuvre`** : minuscules (`titre`, `auteur`, `genre`) — convention normale

### Sécurité — règles non négociables
1. **Tout `$_POST` / `$_GET` affiché dans une vue passe par `htmlspecialchars()`**
2. **Toutes les requêtes SQL utilisent des requêtes préparées PDO** (jamais de concaténation)
3. **`session_regenerate_id(true)`** appelé après chaque connexion réussie
4. **`requireAuth()`** appelé en première ligne de chaque méthode de contrôleur protégée

### Organisation des commits Git
- Pas de convention formelle définie pour ce projet
- Branche unique : `main`

### Règles métier
- Un visiteur = un compte email unique
- Le mot de passe doit faire ≥ 8 caractères
- L'ID visiteur est généré côté application (pas auto-increment DB)
- Les champs obligatoires d'une œuvre : `titre`, `auteur`, `genre` (les autres sont optionnels)
- Les genres acceptés : `roman`, `poesie`, `theatre`, `essai`, `nouvelle`, `discours`, `autre`

---

## 7. Pièges connus / erreurs déjà rencontrées

### ⚠️ Table `oeuvre` absente de la DB
- **Situation** : Seul `visiteur.sql` a été créé. La table `oeuvre` n'existe pas encore en base.
- **Symptôme** : Le Dashboard affichera 0 partout (grâce au try/catch dans `DashboardController`). Le CRUD œuvres lancera une `PDOException`.
- **Solution** : Créer la table `oeuvre` avec ce DDL :
```sql
CREATE TABLE `oeuvre` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `titre` VARCHAR(500) NOT NULL,
  `auteur` VARCHAR(250) NOT NULL,
  `genre` VARCHAR(100) NOT NULL,
  `parution` INT DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `autre_oeuvre` TEXT DEFAULT NULL,
  `themes` VARCHAR(500) DEFAULT NULL,
  `qr_code` VARCHAR(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### ⚠️ MCD officiel (crebas.sql) vs schéma implémenté (oeuvre.sql) — ÉCART MAJEUR

- **Situation** : `crebas.sql` (ex `crebas.sql2`) est le MCD officiel généré par PowerAMC pour le projet de stage. Il contient 7 tables avec un modèle relationnel complet. Notre code n'implémente qu'un sous-ensemble simplifié.
- **Écarts critiques** :

| Élément MCD | Statut | Note |
|---|---|---|
| `VISITEUR` | ✅ Implémenté | Noms colonnes identiques |
| `OEUVRE_LITERAIRE` | ⚠️ Simplifié | On utilise `oeuvre` avec PK INT au lieu de varchar + noms de colonnes différents |
| `QR_CODE` (table dédiée) | ❌ Non implémenté | On génère QR à la volée via API externe |
| `CATEGORIE` | ❌ Non implémenté | On utilise un `genre` varchar libre |
| `BIBLIOTECAIRE` | ❌ Non implémenté | Rôle non géré |
| `ADMINISTRATEUR` | ❌ Non implémenté | Rôle non géré |
| `CONSULTER` (traçabilité) | ❌ Non implémenté | Aucun historique de consultation |

- **Problèmes dans le MCD original** (documentés dans `crebas.sql`) :
  1. Dépendance circulaire FK entre `OEUVRE_LITERAIRE` et `QR_CODE`
  2. `IMAGE_OEUVRE` et `CODE_QR` en `LONGBLOB` — stocker des binaires en DB est déconseillé
  3. Fautes de frappe : `OEUVRE_LITTTERAIRE` (3×T), `DESCEIPTION_CATEGORIE`, `ADDDRESSE_MAIL`
  4. Toutes les PK en `varchar(250)` — jointures coûteuses

- **Décision à prendre** : Faut-il aligner le code PHP sur le MCD complet (Option A) ou conserver le schéma simplifié actuel (Option B) ? **Attente de confirmation du développeur.**

### ⚠️ Fiche œuvre — CORRIGÉ le 2026-08-14
- `OeuvreController::detail()` n'appelle plus `requireAuth()`.
- La vue `oeuvre/detail.php` reçoit `$estConnecte` (bool) et affiche conditionnellement les boutons Modifier/Supprimer/QR plein écran uniquement si connecté.
- Un visiteur non connecté voit la fiche complète + un encart "Se connecter / Créer un compte".

### ✅ Fichiers résiduels — SUPPRIMÉS le 2026-08-14
- `inscription.php`, `styleinscription.css`, `cou.png`, `for.png` — supprimés définitivement.
- `crebas.sql2` → converti en `crebas.sql` propre avec commentaires explicatifs.

### ⚠️ Colonne `ADDRESSE_MAIL` (double D)
- La colonne est nommée `ADDRESSE_MAIL` (faute de frappe dans le schéma original).
- Tous les `WHERE` et `INSERT` du code utilisent bien ce nom exact — **ne pas "corriger" sans faire une migration**.

### ⚠️ `MOT_DE_PASSE` varchar(250) — longueur bcrypt
- Le hash bcrypt fait 60 caractères. `varchar(250)` est suffisant.
- **Ne pas réduire** à moins de 72 caractères sous peine de tronquer le hash.

### ⚠️ QR codes non fonctionnels hors connexion internet
- `api.qrserver.com` est une API externe. Sans connexion, les `<img>` QR affichent une image brisée.
- Pour un usage offline, il faudrait une lib PHP locale (voir ADR-003).

### ⚠️ `BASE_URL` hardcodée
- `BASE_URL = 'http://localhost/oeuvre/public/'` est en dur dans `config/config.php`.
- Si le projet est déplacé dans un autre répertoire ou déployé, **modifier cette constante en premier**.

### ⚠️ `config.php` original (racine) vs `config/config.php`
- L'ancien `config.php` à la racine a été supprimé. L'unique source de config est `config/config.php`.
- Ne jamais recréer un `config.php` à la racine.

---

## 8. Variables d'environnement & configuration

Pas de fichier `.env` — configuration en dur dans `config/config.php`.

| Constante | Valeur actuelle | À changer si... |
|---|---|---|
| `DB_HOST` | `localhost` | Serveur DB distant |
| `DB_USER` | `root` | Utilisateur DB dédié en prod |
| `DB_PASS` | `''` (vide) | Toujours mettre un MDP en prod |
| `DB_NAME` | `oeuvre` | Nom de la DB change |
| `BASE_URL` | `http://localhost/oeuvre/public/` | Changement de dossier ou déploiement |
| `APP_NAME` | `Œuvres Littéraires QR` | Renommage de l'application |

**Pour production :** Déplacer ces valeurs vers des variables d'environnement Apache (`SetEnv`) ou un `.env` parsé par une lib légère.

---

## 9. Prochaines étapes prioritaires

Les tâches sont ordonnées par dépendance et priorité métier.

```
[RÉSOLU] 1. ✅ Option A — Alignement sur MCD complet
              Nouvelles tables : BIBLIOTECAIRE, CATEGORIE, QR_CODE, CONSULTER
              Nouveaux modèles : OeuvreLiteraire, Categorie, Bibliotecaire, QrCode, Consulter
              Nouveaux contrôleurs : BiblioteController + OeuvreController/QrcodeController/DashboardController mis à jour
              Nouvelles vues : bibliote/liste.php, bibliote/form.php, oeuvre/form.php mis à jour
              Script DB : install.sql (remplace oeuvre.sql)

[RÉSOLU] 2. ✅ Upload image de couverture
              OeuvreController::handleUpload() → stockage dans public/assets/uploads/oeuvres/
              Colonne IMAGE_OEUVRE VARCHAR(500) dans OEUVRE_LITERAIRE

[RÉSOLU] 3. ✅ Traçabilité consultations (table CONSULTER)
              Enregistrement automatique dans OeuvreController::detail() si visiteur connecté

[RÉSOLU] 4. ✅ QR Code en DB
              Table QR_CODE avec historique, statut actif/inactif, date génération
              Génération automatique à la création/modification d'une œuvre

[À FAIRE] 5. ⚠️ Importer install.sql dans phpMyAdmin avant tout test
              → Supprimer tables existantes (oeuvre, visiteur) si présentes
              → Importer install.sql sur la base `oeuvre`

[À FAIRE] 6. Contrôleur ADMINISTRATEUR
              → Table créée dans install.sql mais pas de contrôleur/vue
              → Rôle admin pour gérer les bibliothécaires

[À FAIRE] 7. Tester le flux complet end-to-end
              → Inscription → Login → Ajout œuvre (avec catégorie + bibliothécaire) → QR auto-généré → Scan → Fiche publique

[OPTIONNEL] 8. Page 404 personnalisée
              → Actuellement : die() brut dans Router

[OPTIONNEL] 9. Pagination liste œuvres
              → LIMIT/OFFSET dans OeuvreLiteraire::getAll()
```

---

## 10. Glossaire métier

| Terme | Définition dans ce projet |
|---|---|
| **Visiteur** | Utilisateur inscrit de l'application. Terme issu du schéma SQL original. Équivalent de "User". |
| **Œuvre** | Entité centrale : un livre/texte littéraire avec ses métadonnées (titre, auteur, genre, résumé, thèmes). |
| **QR Code** | Code 2D généré à partir de l'URL de la fiche d'une œuvre. Permet l'accès mobile instantané. |
| **Fiche** | Page de détail d'une œuvre (`oeuvre/detail`). Destination finale après scan du QR. |
| **Dashboard** | Page d'accueil après connexion, affiche les statistiques globales. |
| **Genre littéraire** | Catégorie de l'œuvre. Valeurs possibles : roman, poesie, theatre, essai, nouvelle, discours, autre. |
| **`BASE_URL`** | Constante PHP pointant vers `public/`. Préfixe de toutes les URLs générées dans les vues. |
| **`$activeRoute`** | Variable PHP passée aux layouts pour surligner le lien actif dans la sidebar. |
| **`$pageTitle`** | Variable PHP passée au layout topbar pour afficher le titre de la page courante. |
| **Mode formulaire** | Variable `$mode` ('ajouter' ou 'modifier') passée à `oeuvre/form.php` pour réutiliser un seul formulaire pour les deux actions. |
