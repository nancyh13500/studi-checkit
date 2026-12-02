# CheckIt "To Do Lsit"

Application web de gestion de listes de tâches en ligne.

## Description

CheckIt est une plateforme permettant de créer et gérer des listes de tâches. Vous pouvez créer un nombre illimité de listes, les classer par catégories et les retrouver facilement.

## Comptes de test

### User 1

- **Email** : test@test.com
- **Mot de passe** : test

### User 2

- **Email** : nancy@nancy.com
- **Mot de passe** : nancy

## Lancer le projet en local (Docker)

```bash
docker compose up -d
```

- Site : http://localhost:8081
- phpMyAdmin : http://localhost:8082

La base est créée automatiquement à partir de `bdd/studi_checkit.sql`.

## Déploiement sur Alwaysdata (PHP + MySQL, offre gratuite)

1. **Créer un compte** sur https://www.alwaysdata.com (offre gratuite 100 Mo).
2. **Base de données** : *Bases de données > MySQL > Ajouter une base* (ex. `moncompte_checkit`).
   Notez l'hôte (`mysql-moncompte.alwaysdata.net`), l'utilisateur et le mot de passe.
3. **Importer les tables** : ouvrez phpMyAdmin depuis le tableau de bord Alwaysdata,
   sélectionnez la base puis *Importer* le fichier `bdd/studi_checkit.sql`.
4. **Envoyer les fichiers** dans `~/www/` par SFTP (`ssh-moncompte.alwaysdata.net`) ou par
   `git clone` en SSH. Inutile d'envoyer `Dockerfile`, `docker-compose.yml` et `projet.pdf`.
5. **Configurer la connexion** : sur le serveur, copiez `lib/config.local.example.php` en
   `lib/config.local.php` et renseignez les identifiants de l'étape 2.
   Ce fichier n'est pas versionné : les mots de passe ne doivent jamais être commités.
6. **Site** : dans *Web > Sites*, vérifiez que le site par défaut est de type **PHP**
   et pointe sur `/www/`. Le site est accessible sur `https://moncompte.alwaysdata.net`.

Le fichier `.htaccess` bloque l'accès direct à `lib/`, `templates/`, `bdd/` et aux fichiers `.sql`.
