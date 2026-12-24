# Gestion RH Laravel

Application web de gestion des ressources humaines développée avec Laravel. Le projet propose un espace pour l’entreprise et un portail dédié aux employés afin de gérer les informations RH essentielles.

> Le code de l’application se trouve dans `GRH/GRH/Gestion_RH`.

## Fonctionnalités

### Espace entreprise

- Inscription, connexion et déconnexion
- Gestion des employés
- Gestion des services et départements
- Gestion des contrats
- Suivi des demandes, missions et primes
- Gestion des congés et des départs
- Consultation du profil de l’entreprise
- Modification du mot de passe

### Espace employé

- Connexion dédiée
- Consultation du profil
- Gestion des demandes
- Consultation des missions et primes
- Gestion des congés
- Consultation des informations liées aux enfants
- Modification du mot de passe
- Téléchargement de la fiche de paie au format PDF

## Technologies

- PHP 7.3 ou PHP 8.0
- Laravel 8
- Blade
- MySQL
- Bootstrap
- JavaScript, jQuery et Vue.js
- Laravel Mix
- Dompdf pour la génération de PDF

## Prérequis

Avant de commencer, assurez-vous d’avoir installé :

- PHP 7.3 ou PHP 8.0 avec les extensions requises par Laravel
- Composer
- MySQL
- Node.js et npm

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/AYoubaadd/Gestion-RH-Laravel.git
cd Gestion-RH-Laravel/GRH/GRH/Gestion_RH
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer l’environnement

```bash
cp .env.example .env
php artisan key:generate
```

Créez ensuite une base de données MySQL, puis adaptez les variables suivantes dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_rh
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Exécuter les migrations

```bash
php artisan migrate
```

### 5. Installer les dépendances front-end

```bash
npm install
npm run dev
```

### 6. Démarrer l’application

```bash
php artisan serve
```

L’application sera disponible par défaut à l’adresse :

```text
http://127.0.0.1:8000
```

## Configuration supplémentaire

Le fichier `.env.example` contient les paramètres par défaut pour la base de données, la session, la file d’attente, la messagerie et Redis. Adaptez-les à votre environnement avant de lancer l’application.

Pour un environnement de production, configurez notamment :

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` avec l’URL publique
- les identifiants de la base de données
- les paramètres SMTP

## Tests

La configuration PHPUnit est incluse. Pour exécuter les tests disponibles :

```bash
php artisan test
```

## Structure principale

```text
GRH/GRH/Gestion_RH/
├── app/
│   ├── Http/Controllers/       # Contrôleurs entreprise et employé
│   └── Models/                 # Modèles Eloquent
├── config/                     # Configuration Laravel
├── database/
│   ├── migrations/             # Schéma de la base de données
│   └── seeders/                # Données d’initialisation
├── resources/
│   ├── views/                  # Vues Blade
│   └── js/                     # Ressources JavaScript
├── routes/
│   └── web.php                 # Routes applicatives
└── tests/                      # Tests automatisés
```



## Contribution

Les contributions sont les bienvenues :

1. Créer une branche dédiée
2. Effectuer les modifications
3. Exécuter les tests
4. Ouvrir une pull request avec une description claire

## Auteur

Projet maintenu par [AYoubaadd](https://github.com/AYoubaadd).
