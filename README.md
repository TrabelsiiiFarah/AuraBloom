# AuraBloom - E-commerce de Cosmétiques et Parfums

AuraBloom est une application web de commerce électronique spécialisée dans la vente de produits cosmétiques et de parfums, développée avec Symfony 8. Les prix sont affichés en Dinar Tunisien (TND).

## 🚀 Fonctionnalités

### Front-Office (Client)
- **F01 - Authentification** : Inscription, connexion et déconnexion des utilisateurs
- **F02 - Gestion du Compte** : Consultation et modification des informations de profil et adresses
- **F03 - Catalogue** : Affichage des produits avec filtrage par catégorie, marque et recherche
- **F04 - Détail Produit** : Fiche détaillée d'un produit (description, prix, images, stock)
- **F05 - Panier** : Ajout/suppression de produits, modification des quantités
- **F06 - Commande** : Validation du panier, choix d'adresse de livraison, confirmation de commande
- **F07 - Historique** : Consultation de la liste des commandes passées et leur statut

### Back-Office (Administration)
- **F08 - Gestion des Produits** : CRUD complet des produits avec upload d'images
- **F09 - Gestion des Catégories** : Gestion des catégories de produits (implicite via entités)
- **F10 - Gestion des Marques** : Gestion des marques de cosmétiques et parfums (implicite via entités)
- **F11 - Gestion des Commandes** : Consultation, modification du statut et annulation des commandes
- **F12 - Gestion des Clients** : Consultation de la liste des utilisateurs/clients
- **F13 - Statistiques** : Tableau de bord avec statistiques clés (nombre de commandes, chiffre d'affaires, produits les plus vendus)

## 🏗️ Architecture

### Entités (Modèle de Données)
1. **User** - Gestion de l'authentification (email de base pour l'authentification)
2. **Product** - Cosmétiques ou parfums vendus (nom, description, prix, stock, image, catégorie, marque)
3. **Category** - Classification des produits (Maquillage, Soins, Parfums)
4. **Brand** - Fabricant du produit (Chanel, Dior, L'Oréal)
5. **Order** - Représente une transaction (date, statut, montant total, référence au client)
6. **OrderLine** - Détail d'une commande, liant un produit à une commande avec la quantité et le prix unitaire
7. **Address** - Adresse de livraison et/ou de facturation, liée au client

### Technologies Utilisées
- **Framework** : Symfony 8.0
- **Langage** : PHP 8.4
- **Base de Données** : MySQL/MariaDB
- **ORM** : Doctrine
- **Template Engine** : Twig
- **CSS Framework** : Bootstrap 5.3
- **Icons** : Bootstrap Icons
- **Versioning** : Git

## 📦 Installation

### Prérequis
- PHP 8.4 ou supérieur
- Composer
- MySQL/MariaDB
- Git

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone <repository-url>
cd AuraBloom
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configuration de la base de données**
Copier le fichier `.env` et configurer la connexion à la base de données :
```bash
cp .env .env.local
```
Modifier la ligne `DATABASE_URL` dans `.env.local`

4. **Créer la base de données**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
```

5. **Charger les données de test**
```bash
php bin/console doctrine:fixtures:load
```

6. **Démarrer le serveur de développement**
```bash
php -S localhost:8000 -t public
```

L'application sera accessible à l'adresse : http://localhost:8000

## 👥 Comptes de test

### Administrateur
- **Email** : admin@aurabloom.com
- **Mot de passe** : admin123

### Utilisateur test
- **Email** : user@test.com
- **Mot de passe** : user123

## 🛡️ Sécurité

L'application implémente les mesures de sécurité suivantes :
- **Cross-Site Scripting (XSS)** : Protection via le système de templating Symfony/Twig
- **SQL Injection** : Utilisation de l'ORM Doctrine pour la gestion des requêtes
- **Cross-Site Request Forgery (CSRF)** : Utilisation des jetons CSRF de Symfony pour les formulaires sensibles

## 📱 Responsive Design

L'application est entièrement responsive et s'adapte aux :
- Ordinateurs de bureau
- Tablettes
- Smartphones

Utilisation de Bootstrap 5.3 pour une interface utilisateur moderne et cohérente.

## 🚀 Déploiement

Pour le déploiement en production :

1. Configurer les variables d'environnement de production
2. Optimiser l'autoloader Composer : `composer install --no-dev --optimize-autoloader`
3. Vider le cache : `php bin/console cache:clear --env=prod`
4. Configurer un serveur web (Apache/Nginx)
5. Configurer HTTPS et les certificats SSL

## 📁 Structure du Projet

```
AuraBloom/
├── config/                 # Configuration Symfony
├── migrations/             # Migrations de base de données
├── public/                 # Point d'entrée web
│   └── uploads/           # Images uploadées
├── src/
│   ├── Controller/        # Contrôleurs
│   ├── Entity/           # Entités Doctrine
│   ├── Form/             # Formulaires Symfony
│   ├── Repository/       # Repositories Doctrine
│   ├── Service/          # Services métier
│   └── DataFixtures/     # Données de test
├── templates/             # Templates Twig
│   ├── admin/            # Templates d'administration
│   ├── catalog/          # Templates du catalogue
│   ├── cart/             # Templates du panier
│   ├── order/            # Templates des commandes
│   └── profile/          # Templates du profil utilisateur
└── var/                   # Cache et logs
```

## 🤝 Contribution

Ce projet a été développé dans le cadre d'un module de développement d'applications sécurisées.

## 📄 Licence

Ce projet est développé à des fins éducatives.