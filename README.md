# Plateforme de Démonstration de Vulnérabilités Web (Demo Hack)

Bienvenue sur la plateforme **Demo Hack**, un environnement éducatif conçu pour comprendre, identifier et exploiter (de manière éthique et contrôlée) diverses vulnérabilités web courantes.

## Objectif

Cette plateforme a pour but de fournir des exemples concrets et isolés de failles de sécurité, permettant aux développeurs, étudiants et passionnés de cybersécurité de s'exercer dans un environnement sans risque. Elle aide à sensibiliser aux mauvaises pratiques de développement et montre concrètement comment elles peuvent être exploitées.

## Vulnérabilités Couvertes

La plateforme est organisée en plusieurs modules indépendants, chacun illustrant un concept de sécurité spécifique :

*   **XSS Reflected (Cross-Site Scripting Réfléchi) :**
    *   `xss_reflected_1` : Démonstration basique d'une faille XSS réfléchie.
    *   `xss_reflected_2` : Une autre variante de XSS réfléchi.
*   **XSS Stored (Cross-Site Scripting Stocké) :**
    *   `xss_stored_1` : Démonstration d'une faille XSS où le script malveillant est stocké sur le serveur (ex: dans une base de données ou un fichier) et exécuté par la suite chez d'autres utilisateurs.
*   **WAF (Web Application Firewall) :**
    *   `waf` : Un module lié à la protection par pare-feu applicatif web (et les méthodes de contournement possibles).
*   **Navigateur "Headless" :**
    *   `navigator` : Outil interne utilisé par les challenges pour simuler des actions d'un administrateur ou d'une victime, souvent utile pour valider l'exploitation des XSS stockées ou réfléchies.

## Prérequis

Pour exécuter cette plateforme localement, vous devez avoir installé :
*   [Docker](https://docs.docker.com/get-docker/)
*   [Docker Compose](https://docs.docker.com/compose/install/)

## Installation et Lancement

1.  Clonez ou téléchargez ce dépôt sur votre machine locale.
2.  Ouvrez un terminal et placez-vous dans le répertoire du projet (là où se trouve le fichier `docker-compose.yml`).
3.  Lancez la commande suivante pour construire l'image et démarrer le conteneur en arrière-plan :

    ```bash
    docker-compose up -d --build
    ```

4.  Une fois le conteneur démarré, accédez à l'index de la plateforme via votre navigateur web à l'adresse suivante :

    ```text
    http://localhost:666
    ```

*(Note : le code source local est monté dans le conteneur, ce qui signifie que toute modification de code localement sera directement reflétée en direct sans avoir besoin de reconstruire l'image).*

## Arrêter la plateforme

Pour arrêter le conteneur, utilisez la commande :

```bash
docker-compose down
```

## Avertissement de Sécurité ⚠️

**Ceci est un environnement délibérément vulnérable.** Ne le déployez **JAMAIS** sur un serveur public ou un environnement de production. Il est conçu uniquement pour un usage local, sur un réseau de confiance, et à des fins strictement éducatives. L'exploitation de vulnérabilités sur des systèmes sans autorisation explicite est illégale. Soyez responsables et n'utilisez ces connaissances que pour sécuriser vos propres applications.
