# Système de Génération de Factures

Application web de génération et de gestion de factures. Ce projet permet de remplacer la gestion manuelle des factures par une application web automatisée, sécurisée et conviviale.

## Fonctionnalités

Authentification
- Connexion administrateur sécurisée
- Gestion des utilisateurs
- Réinitialisation du mot de passe

Gestion des clients
- Ajout, modification, suppression de clients
- Recherche de clients

Gestion des produits
- Ajout, modification, suppression de produits
- Désignation, prix unitaire, quantité

Génération de factures
- Création de factures avec plusieurs lignes de produits
- Calcul automatique du montant total
- Génération de PDF instantanée
- Impression de factures

Suivi et rapports
- Tableau de bord des factures
- Suivi des paiements
- Rapports de vente
- Historique des transactions

## Technologies utilisées

- PHP
- MySQL
- HTML5 / CSS3
- JavaScript
- XAMPP (environnement de développement local)
- FPDF (génération de PDF)

## Architecture

Le système est composé de :

- Un frontend en HTML / CSS / JavaScript
- Un backend en PHP
- Une base de données MySQL nommée invoice_system

## Base de données

La base de données invoice_system contient 4 tables principales :

- utilisateur : comptes administrateurs (id, username, password)
- customer : clients (id, nom, contact)
- facture : factures (id, dateS, ID_CLIENT, OBJET)
- produit : produits par facture (ID_FACTURE, designation, PU, Quantité)

## Structure du projet

internship/
- index.php
- login.php
- login_process.php
- disconnect.php
- create-invoice.php
- invoices.php
- fact.php
- print_invoices.php
- products.php
- reports.php
- settings.php
- sidebar.php
- user.php
- updatepassword.php
- search_clients.php
- search_designation.php
- traitement.php
- transform.php
- delete.php
- formulaire.php
- table.php
- accueil.php
- affich.php
- originalinvoices.php
- index.js
- javatable.js
- ntee.js
- script.js
- table.js
- ntee.jpg
- localisation NTEE.jpg
- bar de recherche/
  - fpdf.php
  - research.php

## Installation

Prérequis
- XAMPP (ou WAMP / MAMP) avec PHP 7.4+ et MySQL
- Un navigateur web

1. Cloner le dépôt
   git clone https://github.com/jennyprincesse/systeme-generation-factures.git

2. Placer le dossier dans htdocs
   Copier le dossier internship dans le répertoire htdocs de XAMPP.

3. Créer la base de données
   Ouvrir phpMyAdmin : http://localhost/phpmyadmin
   Créer une base nommée invoice_system
   Importer le fichier SQL (fourni séparément).

4. Configurer la connexion
   Modifier le fichier database.php avec vos identifiants MySQL.

5. Lancer l'application
   Démarrer Apache et MySQL dans XAMPP
   Ouvrir : http://localhost/internship/

## Auteur

Nom : Jenny Princesse Tsegui
GitHub : https://github.com/jennyprincesse
