# Paquet MODX 2 — MODX MCP 1.2.9

[English](modx2mcp-1.2.9.md) · [Русский](modx2mcp-1.2.9.ru.md) · [Español](modx2mcp-1.2.9.es.md) · [Deutsch](modx2mcp-1.2.9.de.md) · [Français](modx2mcp-1.2.9.fr.md) · [Українська](modx2mcp-1.2.9.uk.md) · [Қазақша](modx2mcp-1.2.9.kk.md) · [Nederlands](modx2mcp-1.2.9.nl.md) · [Polski](modx2mcp-1.2.9.pl.md)

[Installation](../INSTALL.fr.md) · [Sécurité](../SECURITY.fr.md) · [Paramètres](../SETTINGS.fr.md) · [GitHub source](https://github.com/rumata-estor/modx3-mcp/tree/main)

**MODX Revolution 2.8.x · 1.2.9**

MODX MCP connecte les assistants IA aux sites MODX grâce au Model Context Protocol. Le composant PHP fournit une API HTTP authentifiée, tandis que le client Node.js local l’expose en tant que serveur MCP via stdio. Aucun serveur d’orchestration supplémentaire n’est nécessaire.

## Télécharger

> Version stable : [1.2.9](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.9).

[`modx2mcp-1.2.9-pl.transport.zip`](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/modx2mcp-1.2.9-pl.transport.zip) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.9/SHA256SUMS).

## Démarrage rapide

1. Connectez-vous au gestionnaire MODX et installez le ZIP approprié via la gestion des paquets.
2. Ouvrez « Composants → MODX MCP ». Vérifiez HTTPS, les autorisations et le jeton API ; une nouvelle installation est désactivée par défaut.
3. Activez `modxmcp.enabled` uniquement lorsque l’accès est sécurisé. Placez le jeton dans la configuration privée du client.

Installez Node.js 18+ sur l’hôte MCP, fixez le client à `github:rumata-estor/modx3-mcp#v1.2.9`, renseignez `MODX_MCP_SITE_URL` avec l’URL HTTPS complète de l’API et `MODX_MCP_TOKEN` avec le jeton privé du site. Redémarrez le client et vérifiez une lecture authentifiée avant d’autoriser l’écriture.


## Mettre à jour une installation existante

Une mise à jour normale de `modx2mcp` ou `modx3mcp` conserve les paramètres et le jeton. Une ancienne installation MODX 2 utilisant le nom de paquet `modxmcp` doit être traitée comme une autre identité : sauvegardez d’abord la configuration et le jeton avant toute désinstallation.

## Sécurité et modèle de confiance

**Le jeton API est un secret administratif.** Les requêtes authentifiées utilisent un compte de service MODX doté des droits sudo. Un jeton valide peut permettre des modifications étendues, notamment du code PHP exécutable.

**Références techniques complètes :** [paramètres API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [sécurité (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [développement (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Les tables techniques détaillées restent en anglais.


## Modifications

- [#232](https://github.com/rumata-estor/modx3-mcp/issues/232) — Correction du traitement des réponses des processeurs MODX natifs, y compris les tableaux, sans changer le format de succès.
- [#233](https://github.com/rumata-estor/modx3-mcp/issues/233) — Extension des champs de ressources : URI, URI forcée, type de contenu, dates de publication et de retrait, attributs de lien et masquage des enfants dans l’arborescence. Les dates sont normalisées et celles omises restent intactes lors des mises à jour partielles. MODX 2 vérifie également la planification de la ressource d’accueil.
- [#234](https://github.com/rumata-estor/modx3-mcp/issues/234) — La conversion automatique en élément statique conserve le chemin de fichier existant ou explicite.
- [#236](https://github.com/rumata-estor/modx3-mcp/issues/236) — La création et la mise à jour de fichiers médias acceptent un encodage Base64 explicite avec validation ; le texte brut reste inchangé.
- [#238](https://github.com/rumata-estor/modx3-mcp/issues/238) — Les TV image et file utilisent la source média configurée par défaut si aucune source n’est indiquée. La source explicite prime ; une source invalide est rejetée avant la création.
- [#239](https://github.com/rumata-estor/modx3-mcp/issues/239) — La lecture et la liste des fichiers acceptent source en plus de id et name.
- [#240](https://github.com/rumata-estor/modx3-mcp/issues/240) — La lecture d’un paramètre système exige une clé textuelle non vide ; les diagnostics distinguent clé manquante et paramètre absent.
- [#241](https://github.com/rumata-estor/modx3-mcp/issues/241) — La liste des paramètres accepte query et la pagination limit/start, tout en conservant le format et le masquage des valeurs sensibles.
- [#242](https://github.com/rumata-estor/modx3-mcp/issues/242) — Correction de la classification de deux opérations de lecture ClientConfig dans la documentation en neuf langues.

La [matrice finale des paquets de transport](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) a réussi 7/7 tâches sur MODX 2.8.10 (PHP 7.4 et 8.2) et MODX 3.2.5 (PHP 8.2), notamment les installations neuves, les mises à jour, les Property Sets, le cycle de vie des catégories et la régression TV. Les environnements modulaire et de secours partagent désormais la suppression des catégories ; les tests finaux ont réussi. Les tests du candidat ont confirmé la conservation des 16 paramètres, dont le jeton API, dans cinq scénarios de mise à jour et 198 vérifications TV/sources médias. La recette manuelle, les mises à jour via les fournisseurs et le retour arrière natif n’ont pas été confirmés séparément. Les tests ne garantissent pas une sécurité absolue.

[Corrections et stabilité](../RELEASE-1.2.9.fr.md)
