# 🔧 Application de Gestion de Garage

<p align="center">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

## 📋 Description du Projet

Cette application de gestion de garage est un projet développé dans le cadre de la formation **D-clic 2025** organisée par l'**Organisation Internationale de la Francophonie (OIF)** sur le thème "La formation aux métiers du numérique".

L'objectif de cette activité était de se familiariser avec le framework PHP **Laravel** et la manipulation de ses composants principaux (Models, Views, Controllers, Migrations, etc.).

## ⚡ Fonctionnalités

L'application permet de gérer :

- **🚗 Véhicules** : Gestion complète des véhicules (immatriculation, marque, modèle, couleur, année)
- **👨‍🔧 Techniciens** : Gestion des techniciens (nom, prénom, spécialité)
- **🔧 Réparations** : Gestion des réparations avec assignation aux techniciens
- **📊 Interface moderne** : Interface responsive avec Bootstrap 5 et Bootstrap Icons

## 🛠️ Technologies Utilisées

- **Framework** : Laravel 11.x
- **Base de données** : MySQL
- **Frontend** : Bootstrap 5.3.0 + Bootstrap Icons
- **PHP** : Version 8.3.14
- **Composer** : Gestionnaire de dépendances PHP

## 📦 Installation

### Prérequis

- PHP >= 8.1
- Composer
- MySQL ou XAMPP/WAMP

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <url-du-repo>
   cd garage
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configuration de la base de données**
   
   Le projet utilise MySQL. Créez une base de données nommée `garage_db`.
   
   Configurez dans le fichier `.env` :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=garage_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Exécuter les migrations**
   ```bash
   php artisan migrate
   ```

6. **Générer des données de test (optionnel)**
   ```bash
   php artisan db:seed
   ```

7. **Lancer le serveur de développement**
   ```bash
   php artisan serve
   ```

   L'application sera accessible sur `http://localhost:8000`

## 🗂️ Structure du Projet

```
garage/
├── app/
│   ├── Http/Controllers/     # Contrôleurs
│   └── Models/              # Modèles Eloquent
├── database/
│   ├── migrations/          # Migrations de base de données
│   ├── factories/           # Factories pour les tests
│   └── seeders/            # Seeders pour les données
├── resources/
│   └── views/              # Vues Blade
│       ├── vehicules/      # Vues pour les véhicules
│       ├── techniciens/    # Vues pour les techniciens
│       ├── reparations/    # Vues pour les réparations
│       └── partials/       # Composants réutilisables
└── routes/
    └── web.php             # Routes web
```

## 🚀 Utilisation

### Navigation

- **Accueil** : Page d'accueil avec navigation
- **Véhicules** : Liste, ajout, modification et suppression des véhicules
- **Techniciens** : Gestion complète des techniciens
- **Réparations** : Gestion des réparations et assignation aux techniciens

### Opérations CRUD

Chaque module (Véhicules, Techniciens, Réparations) propose :
- **Create** : Ajout de nouveaux éléments
- **Read** : Affichage de la liste et des détails
- **Update** : Modification des éléments existants
- **Delete** : Suppression avec confirmation

## 🎨 Interface

- Design moderne avec Bootstrap 5
- Icônes Bootstrap Icons
- Interface responsive
- Footer personnalisé avec informations de contact
- Navigation intuitive

## 👨‍💻 Développeur

**Schanice DINA**
- Email : schanice2christina@gmail.com
- LinkedIn : [www.linkedin.com/in/schanice-dina-884484341](https://www.linkedin.com/in/schanice-dina-884484341)

---

*Projet réalisé dans le cadre de la formation D-clic 2025 - OIF | La francophonie*

