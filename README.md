# 🎬 Reviweo – plateforme de critiques de films

Projet BTC (IPSSI) : application web de critiques et notations.
Stack imposée : HTML / CSS / Bootstrap 5, JavaScript (fetch/AJAX), PHP orienté objet (PDO), MariaDB/MySQL, Git.

## Installation

**Prérequis** : PHP ≥ 8.1 avec les extensions `pdo_mysql` et `mbstring` (activées par défaut dans XAMPP/WAMP/MAMP), MariaDB ou MySQL.

1. Importer la base :
   ```bash
   mysql -u root -p < database.sql
   ```
   (ou via phpMyAdmin : onglet *Importer* → `database.sql`)
2. Adapter `config/config.php` (utilisateur / mot de passe MySQL, et `BASE_URL`).
3. Lancer le site :
   ```bash
   php -S localhost:8000 -t public
   ```
   puis ouvrir http://localhost:8000
   (avec XAMPP : copier le dossier dans `htdocs/` et mettre `BASE_URL = '/reviweo/public'`).

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@reviweo.test | `Admin123!` |
| Critique | marie@reviweo.test | `Critique123!` |
| Utilisateur | lucas@reviweo.test | `Utilisateur123!` |

> Une inscription crée un **utilisateur**. Seul un administrateur peut le promouvoir *critique* (Administration → Utilisateurs).

## Fonctionnalités par rôle

- **Utilisateur** : listing des critiques (recherche + filtre par catégorie en JS), lecture complète, like en AJAX, inscription / connexion.
- **Critique** : tout ce qui précède + écrire, modifier, supprimer *ses* critiques, tableau de bord (nombre de critiques, likes reçus, note moyenne).
- **Administrateur** : tout ce qui précède + gérer toutes les critiques (modifier, supprimer, **épingler**), gérer les utilisateurs (rôles, suppression), gérer les catégories.

## Architecture

```
config/config.php     paramètres BDD
database.sql          schéma + données de démo
src/                  classes PHP (POO) : Database, Auth, User, Critique, Categorie, Like
public/               pages accessibles (index, critique, login, register, dashboard, critique_form…)
public/admin/         pages réservées à l'administrateur
public/ajax/          endpoints appelés par JavaScript (like, filtrage)
public/partials/      morceaux HTML réutilisés (header, footer, cartes)
public/assets/        CSS et JS
```

## Sécurité mise en œuvre (à citer en soutenance)

- Requêtes **préparées PDO** partout → pas d'injection SQL
- Mots de passe hachés avec `password_hash` / `password_verify`
- Échappement systématique des sorties (`e()` = `htmlspecialchars`) → pas de XSS
- Jeton **CSRF** sur tous les formulaires et sur l'appel AJAX de like
- Contrôle des rôles côté serveur (`Auth::requireRole`), rôle relu en base à chaque requête
- `session_regenerate_id` à la connexion
- Un seul like par utilisateur et par critique (clé primaire composite)

## Choix par rapport au schéma du sujet

Le schéma du sujet est respecté. Un seul ajout : la colonne `Critique.epingle` (booléen), nécessaire pour que l'administrateur puisse **épingler** des critiques.

## Correspondance avec la grille « partie code »

- **Partie I (0-6)** : interface HTML/CSS/Bootstrap, responsive
- **Partie II (6-14)** : PHP + JavaScript, sessions, authentification, rôles
- **Partie III (14-20)** : base complète MariaDB/MySQL, CRUD en PHP POO

## Git (travail en équipe)

```bash
git init && git add . && git commit -m "Version initiale"
git branch -M main
git remote add origin <url-du-depot-github>
git push -u origin main
```
Une branche par fonctionnalité (`git checkout -b feature/likes`), puis Pull Request.
