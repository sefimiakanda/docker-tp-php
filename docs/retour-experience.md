# Retour d'expérience

Ce TP porte sur le passage d'une application PHP qui dépend d'un poste à une image que l'on peut construire, versionner et redéployer. La première étape est l'installation de Docker Desktop avec WSL 2.

La manipulation des conteneurs aide à distinguer l'image, qui est un modèle immuable, du conteneur, qui possède une couche modifiable et un état. Le bind mount est pratique pour développer, car une modification apparaît sans reconstruire l'image. Il ne convient cependant pas à la livraison, puisque le résultat dépendrait des fichiers présents sur la machine.

Le Dockerfile et Docker Compose rendent le lancement reproductible et évitent de retaper de longues commandes. Le healthcheck apporte une information plus utile que le simple fait qu'un conteneur soit démarré : il vérifie que l'application répond.

Enfin, le passage de la version 1.1.0 à la version 1.0.0 montre l'intérêt des tags explicites. Un retour en arrière devient rapide, à condition de conserver les anciennes images et de ne pas les reconstruire avec un code différent. Pour aller plus loin, j'aimerais automatiser la construction, les tests et la publication dans un pipeline.
