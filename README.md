# TP DevOps n°3 : application PHP/Apache conteneurisée

## Prérequis
Windows 10/11 64 bits, Docker Desktop (backend WSL 2), PowerShell.

## Lancement
    Copy-Item .env.example .env
    docker compose up -d --build
    docker compose ps

## Pages
- http://localhost:8080/ : accueil
- http://localhost:8080/info.php : informations non sensibles
- http://localhost:8080/health.php : état du service (JSON)

## Versions
| Tag | Contenu |
|-----|---------|
| 1.0.0 | Version initiale |
| 1.1.0 | Message d'accueil modifié |

## Documentation
- docs/procedure-deploiement.md : déploiement, diagnostic, mise à jour, rollback, nettoyage
- docs/retour-experience.md

## Sécurité
Aucun secret dans le dépôt. Le fichier .env est ignoré par Git et par le build.
