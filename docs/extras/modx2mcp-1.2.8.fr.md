# Paquet MODX 2 — MODX MCP 1.2.8

[English](modx2mcp-1.2.8.md) · [Русский](modx2mcp-1.2.8.ru.md) · [Español](modx2mcp-1.2.8.es.md) · [Deutsch](modx2mcp-1.2.8.de.md) · [Français](modx2mcp-1.2.8.fr.md) · [Українська](modx2mcp-1.2.8.uk.md) · [Қазақша](modx2mcp-1.2.8.kk.md) · [Nederlands](modx2mcp-1.2.8.nl.md) · [Polski](modx2mcp-1.2.8.pl.md)

[Installation](../INSTALL.fr.md) · [Sécurité](../SECURITY.fr.md) · [Paramètres](../SETTINGS.fr.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.8**

MODX MCP connecte les assistants IA aux sites MODX grâce au Model Context Protocol. Le composant PHP fournit une API HTTP authentifiée, tandis que le client Node.js local l’expose en tant que serveur MCP via stdio. Aucun serveur d’orchestration supplémentaire n’est nécessaire.

## Télécharger

> Version stable : [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8).

[`modx2mcp-1.2.8.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS).

## Démarrage rapide

1. Connectez-vous au gestionnaire MODX et installez le ZIP approprié via la gestion des paquets.
2. Ouvrez « Composants → MODX MCP ». Vérifiez HTTPS, les autorisations et le jeton API ; une nouvelle installation est désactivée par défaut.
3. Activez `modxmcp.enabled` uniquement lorsque l’accès est sécurisé. Placez le jeton dans la configuration privée du client.

Installez Node.js 18+ sur l’hôte MCP, fixez le client à `github:rumata-estor/modx3-mcp#v1.2.8`, renseignez `MODX_MCP_SITE_URL` avec l’URL HTTPS complète de l’API et `MODX_MCP_TOKEN` avec le jeton privé du site. Redémarrez le client et vérifiez une lecture authentifiée avant d’autoriser l’écriture.


## Mettre à jour une installation existante

Une mise à jour normale de `modx2mcp` ou `modx3mcp` conserve les paramètres et le jeton. Une ancienne installation MODX 2 utilisant le nom de paquet `modxmcp` doit être traitée comme une autre identité : sauvegardez d’abord la configuration et le jeton avant toute désinstallation.

## Sécurité et modèle de confiance

**Le jeton API est un secret administratif.** Les requêtes authentifiées utilisent un compte de service MODX doté des droits sudo. Un jeton valide peut permettre des modifications étendues, notamment du code PHP exécutable.

**Références techniques complètes :** [paramètres API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [sécurité (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [développement (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Les tables techniques détaillées restent en anglais.

Cette version privilégie la sécurité et la stabilité, sans ajouter de fonctionnalités.
## Modifications

- Correction de l’invalidation du cache ClientConfig, y compris les valeurs par contexte.
- Conservation des indicateurs richtext, searchable et cacheable lors des autres modifications.
- Actualisation du cache du contexte concerné.
- Validation préalable des valeurs contextuelles de ClientConfig.
- Meilleure protection des paramètres système confidentiels.
- Masquage des valeurs sensibles dans les contextes et ClientConfig.
- Validation des identifiants de liens entre produits miniShop2.
- Validation des chemins et noms de fichiers et dossiers des sources média.
- Validation des Property Sets sans modifier les définitions valides.

Les neuf corrections ont réussi les tests automatisés et d’intégration sur MODX 2 et 3. Le cycle complet des relations entre produits avec miniShop2 installé a été testé uniquement sur MODX 2.

Les changements de sécurité et de traitement des données peuvent entraîner des problèmes de compatibilité. [Signaler un bogue](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La version stable précédente 1.2.7 reste disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

[1.2.8](../RELEASE-1.2.8.fr.md)

En cas de suspicion de vulnérabilité, utilisez le [formulaire confidentiel GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), et non un signalement public.

[Donner un avis](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).
