# TP PHP MVC - Gestion des employés et véhicules

Ce projet est une application PHP MVC simple réalisée dans le cadre d'un TP.
Il permet de gérer les employés et les véhicules avec les opérations CRUD.

## Fonctionnalités

- Gestion des employés
- Gestion des véhicules
- Ajout
- Affichage
- Modification
- Suppression
- Middleware de contrôle des requêtes
- Connexion MySQL avec PDO

## Architecture

```text
Utilisateur
→ public/index.php
→ middleware
→ controller
→ model
→ database
→ view
→ affichage navigateur
```

## Technologies

- PHP
- MySQL
- WAMPServer
- HTML
- CSS
- VS Code

## Base de données

Le fichier SQL se trouve dans :

```text
database/database.sql
```

Base utilisée :

```text
gestion_employes
```

Tables :

- employes
- vehicules

## Installation

1. Placer le dossier dans :

```text
C:\wamp64\www\gestion_employes
```

2. Démarrer WAMPServer.

3. Importer le fichier SQL :

```text
database/database.sql
```

4. Ouvrir le projet dans le navigateur :

```text
http://localhost/gestion_employes/public/
```

## URLs principales

```text
http://localhost/gestion_employes/public/index.php?controller=employe&action=index

http://localhost/gestion_employes/public/index.php?controller=vehicule&action=index
```

## Auteur

Hisham Ait Hou
