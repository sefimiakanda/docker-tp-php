# Procédure de déploiement

## 1. Construire les versions
La version 1.0.0 se construit à partir du code initial :

    docker build --pull --build-arg IMAGE_VERSION=1.0.0 -t mon-app-php:1.0.0 .

Après modification du message dans index.php :

    docker build --build-arg IMAGE_VERSION=1.1.0 -t mon-app-php:1.1.0 .

## 2. Déployer la version 1.1.0
    Copy-Item .env.example .env
    $env:APP_VERSION="1.1.0"
    docker compose up -d --no-build
    docker compose ps
    Invoke-RestMethod http://localhost:8080/health.php

Image réellement exécutée :

    docker inspect $(docker compose ps -q web) --format "{{.Config.Image}} | {{.Image}}"

## 3. Diagnostic
    docker compose ps
    docker compose logs --tail 30 web
    docker inspect $(docker compose ps -q web) --format "{{json .State.Health}}"
    docker compose config

## 4. Mise à jour
Modifier le code, construire un nouveau tag, changer APP_VERSION, puis relancer
`docker compose up -d --no-build`. Ne jamais réutiliser un tag déjà publié.

## 5. Rollback vers 1.0.0
    $env:APP_VERSION="1.0.0"
    docker compose up -d --no-build
    docker compose ps
    Invoke-RestMethod http://localhost:8080/health.php

L'option --no-build évite de reconstruire l'ancien tag avec le code actuel.
Si l'image 1.0.0 n'existe plus en local, la récupérer depuis le registre :

    docker pull <utilisateur>/mon-app-php:1.0.0
    docker tag <utilisateur>/mon-app-php:1.0.0 mon-app-php:1.0.0

## 6. Nettoyage
    docker compose down
    docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
    docker image prune -f
