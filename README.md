# Charitize - Plateforme des ONG de Cotonou

Plateforme web pour recenser et gérer les Organisations Non Gouvernementales (ONG) présentes dans la ville de Cotonou.

## Installation

1. **Prérequis** :
   - XAMPP (Apache, MySQL, PHP)
   - Navigateur web

2. **Configuration de la base de données** :
   - Démarrer XAMPP (Apache et MySQL)
   - Ouvrir phpMyAdmin (http://localhost/phpmyadmin)
   - Créer une base de données nommée `charitize_v2`
   - Importer le fichier `database_schema_v2.sql`

3. **Configuration du mot de passe administrateur** :
   - Au premier démarrage, rendez-vous sur : http://localhost/charitize/admin/admin_register.php
   - Créez votre compte administrateur (email + mot de passe)

4. **Accès à l'application** :
   - Site public : http://localhost/charitize/
   - Administration : http://localhost/charitize/admin/login.php (après création du compte)

## Fonctionnalités

### Site Public
- **Inscription des ONG** : Formulaire d'inscription avec validation (statut "En attente")
- Recherche d'ONG par nom, domaine ou localisation avec filtrage par domaine
- Affichage des détails des ONG validées
- Consultation des projets
- **Espace ONG** : Connexion et gestion des projets pour les ONG validées

### Espace ONG
- Inscription avec mot de passe (connexion automatique après inscription)
- Connexion sécurisée (email + mot de passe)
- Tableau de bord avec statistiques des projets
- Gestion du profil ONG
- Ajout, modification et visualisation des projets
- Interface dédiée avec AdminLTE

### Administration
- Première connexion : création d'un compte administrateur
- Connexion sécurisée (email + mot de passe)
- Validation des inscriptions ONG
- Gestion des projets
- Gestion des administrateurs

## Technologies utilisées
- PHP 7+
- MySQL
- AdminLTE (template Bootstrap)
- Font Awesome
- Couleurs : Noir, Rouge, Blanc

## Structure des fichiers
```
charitize/
├── config.php              # Configuration DB
├── ong_functions.php       # Fonctions utilitaires ONG
├── index.php               # Page d'accueil
├── ong_register.php        # Inscription ONG
├── ong_login.php           # Connexion ONG
├── ong_dashboard.php       # Dashboard ONG
├── ong_projet_add.php      # Ajouter projet ONG
├── ong_logout.php          # Déconnexion ONG
├── search.php              # Recherche ONG
├── ong_detail.php          # Détails ONG
├── database_schema.sql     # Schéma DB
├── .htaccess               # Sécurité
├── README.md               # Documentation
├── admin/
│   ├── login.php           # Connexion admin
│   ├── dashboard.php       # Tableau de bord admin
│   ├── ong_list.php        # Gestion ONG admin
│   └── logout.php          # Déconnexion admin
```

## Sécurité
- Mots de passe hashés avec password_hash()
- Protection XSS avec htmlspecialchars()
- Sessions PHP pour l'authentification

## Développement futur
- Système d'inscription pour les ONG
- Upload d'images
- API REST
- Notifications par email