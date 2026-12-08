# Application de Gestions des Livraisons (Gestions-Livraisons)

Bienvenue sur le dépôt officiel de l'application de gestion de livraisons et de colis. 
Ce projet a été développé dans le cadre de [Laravel / Info3].

## Fonctionnalités Principales
*   **Gestion des Clients** : Ajout, modification et suppression des clients.
*   **Gestion des Livreurs** : Suivi des livreurs et de leurs véhicules.
*   **Gestion des Commandes** : Création de commandes avec description des colis et destinataires.
*   **Suivi de Statut** : Modification du statut des colis (En attente, En cours, Livré).
*   **Sécurité** : Protection des comptes administrateurs et des rôles.

## Prérequis
Avant de lancer le projet, assurez-vous d'avoir installé :
*   PHP (version 8.1 ou supérieure)
*   Composer
*   MySQL (ou XAMPP/WAMP)


## Installation

1. **Cloner le dépôt :**
   ```bash
   git clone https://github.com/andriantsoafredino58-commits/gestions-livraisons.git
   cd gestions-livraisons
   ## 🔑 Identifiants de test

Pour tester l'application, voici les identifiants créés automatiquement par la base de données (via `php artisan migrate --seed`) :

**Compte Administrateur (accès total) :**
*   **Email** : `admin@gmail.com`
*   **Mot de passe** : `password`

**Compte Agent :**
*   **Email** : `agent@test.com`
*   **Mot de passe** : `password`
