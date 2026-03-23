Containerisation d'une application WAMPP (Windows, Apache, MySQL, PHP) multi-services.

Pour faciliter le déploiement de cette application, je l'ai segmenté en plusieurs services.
- La Base de Donnees MySQL
- Le serveur Web Apache
- PhpMyAdmin pour administrer l'application

J'ai défini tous ces services et leurs dependances dans le fichier YML Docker compose.
Résultat : Une application multi services operationnelle, idéale pour un environnemnt de tests et prete à etre deployée.

Ce projet permet de comprendre les bases de la conteneurisation et de l'orchestration à courte échelle avec Docker et Docker Compose.
