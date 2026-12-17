# ESUProgress

Application web de gestion et de réservation de cours de soutien scolaire, développée dans le cadre du BTS SIO à l'ESUPEC de Cholet.

![Technologies](https://skillicons.dev/icons?i=html,css,bootstrap,php,mysql&theme=light)

## Présentation

ESUProgress est une application web permettant de faciliter l'organisation du soutien scolaire.

Elle permet aux étudiants de transmettre leurs demandes de cours et de suivre leur progression depuis un espace personnel.

Les gestionnaires disposent d'une interface dédiée au traitement des demandes.

## Aperçu du projet

### Page d'accueil

![Accueil](docs/accueil.png)

### Demande de soutien scolaire

![Formulaire](docs/formulaire.png)

### Planning personnel

![Planning](docs/planning.png)

### Tableau de bord gestionnaire

![Dashboard](docs/dashboard.png)

## Fonctionnalités

### Espace public

- Présentation de la plateforme
- Création d'un compte
- Connexion et déconnexion
- Consultation des mentions légales

### Espace client

- Demande de soutien scolaire
- Sélection d'une matière et d'un créneau
- Consultation du planning personnel
- Suivi du statut des demandes
- Annulation des demandes
- Modification des informations du profil

### Espace gestionnaire

- Consultation des demandes de soutien
- Identification des étudiants
- Validation ou refus des demandes
- Suivi des réservations

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des interfaces |
| CSS3 | Personnalisation graphique |
| Bootstrap 5 | Mise en page responsive |
| PHP | Développement back-end |
| MySQL | Gestion des données |
| PDO | Communication avec MySQL |
| Font Awesome | Iconographie |

## Architecture du projet

| Dossier | Contenu |
|---|---|
| docs/ | Aperçus de l'application |
| site/ | Code source |
| site/bdd/ | Structure de la base de données |
| site/client/ | Espace personnel |
| site/gestionnaire/ | Administration des demandes |
| site/login/ | Authentification et inscription |
| site/includes/ | Composants communs |
| site/img/ | Ressources graphiques |

## Base de données

La base de données repose sur trois tables principales.

| Table | Fonction |
|---|---|
| utilisateurs | Comptes et rôles |
| demandes | Demandes de soutien scolaire |
| parametres | Paramètres généraux |

## Installation

### Prérequis

- PHP 8.4
- MySQL
- Apache
- Extension PDO MySQL
- Laragon ou environnement équivalent

### 1. Récupérer le projet

```bash
git clone https://github.com/Gabin-Gns/esuprogress.git
```

Placer le projet dans le répertoire web du serveur local.

### 2. Initialiser la base de données

Démarrer Apache et MySQL.

Importer le fichier `site/bdd/esuprogress.sql` depuis phpMyAdmin sur une installation vierge.

Le script crée la base de données et ses tables.

### 3. Configurer l'application

Dupliquer `site/config.example.php` et renommer la copie en `site/config.php`.

Renseigner les identifiants MySQL et adapter la constante URL au chemin local du projet.

### 4. Lancer l'application

Accéder à l'adresse suivante :

http://localhost/esuprogress/site/

### 5. Créer un gestionnaire

Créer un compte depuis le formulaire d'inscription.

Dans phpMyAdmin, modifier le rôle du compte concerné dans la table `utilisateurs` en sélectionnant la valeur `gestionnaire`.

Se reconnecter pour accéder au tableau de bord.

## Sécurité

- Hachage des mots de passe
- Utilisation de requêtes préparées avec PDO
- Gestion des sessions
- Distinction des rôles client et gestionnaire
- Exclusion des sauvegardes et des identifiants locaux

## Contexte

Projet pédagogique réalisé dans le cadre de la première année de BTS SIO à l'ESUPEC de Cholet.

## Auteur

**Gabin Genais** — Développeur web

BTS SIO · Option SLAM

[GitHub](https://github.com/Gabin-Gns) · [LinkedIn](https://www.linkedin.com/in/gabin-genais/)