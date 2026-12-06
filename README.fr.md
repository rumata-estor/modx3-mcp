# MODX MCP — gérer MODX avec un assistant IA

[![rumata-estor/modx3-mcp MCP server](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp/badges/score.svg)](https://glama.ai/mcp/servers/rumata-estor/modx3-mcp)

[Registre MCP officiel](https://registry.modelcontextprotocol.io/v0.1/servers/io.github.rumata-estor%2Fmodx3-mcp/versions/latest) · [Client MCPB 1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3-mcp-1.2.8.mcpb)

MCPB 1.2.8 est disponible dans le registre officiel. Si vous utilisez un proxy HTTP(S), indiquez les noms d’hôtes ou les adresses IP exacts dans `NO_PROXY` ; la version d’Axios incluse ne gère pas de façon fiable les exclusions CIDR. Les résultats de l’audit des dépendances ont été examinés pour cette version ; des alertes subsistent.

**[Signaler un bogue](docs/COMMUNITY.md#bug-reports) · [Signaler une vulnérabilité](SECURITY.md) · [Tests bêta](docs/BETA-TESTING.md)**

[English](README.md) · [Русский](README.ru.md) · [Español](README.es.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Українська](README.uk.md) · [Қазақша](README.kk.md) · [Nederlands](README.nl.md) · [Polski](README.pl.md)

**MODX MCP 1.2.8 · MODX Revolution 2.8.x / 3.x · 199 / 198**

> Version stable : [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). Sécurité et stabilité, sans nouvelles fonctionnalités. [1.2.8](docs/RELEASE-1.2.8.fr.md). [Bug Report](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml) · [Feedback](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

## MODX MCP 1.2.8 — Sécurité et stabilité

Cette version et les prochaines seront consacrées aux corrections de bogues, à la sécurité et à la stabilité. Les fonctionnalités ne seront étendues qu’en cas de besoin pratique, en tenant compte des demandes de la communauté MODX.

Cette version privilégie la sécurité et la stabilité, sans ajouter de fonctionnalités.

## Remerciements

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — pour son audit de sécurité, ses constats et ses solutions dont une partie figure dans cette version.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — auteur de modxMCP original, pour ses solutions techniques, notamment la validation des Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — pour ses propositions d’architecture et de développement du projet.

## Invitation aux tests

Merci pour tous les retours et suggestions, pris en compte dans nos projets. Les améliorations seront introduites progressivement. Nous invitons la communauté à tester le composant et à partager les problèmes rencontrés comme les expériences positives.

Les changements de sécurité et de traitement des données peuvent entraîner des problèmes de compatibilité. [Signaler un bogue](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La version stable précédente 1.2.7 reste disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7)

En cas de suspicion de vulnérabilité, utilisez le [formulaire confidentiel GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), et non un signalement public.

[Donner un avis](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Nous ne promettons pas une sécurité absolue : notre objectif est de réduire les risques et de garantir un comportement prévisible.

MODX MCP connecte les assistants IA aux sites MODX grâce au Model Context Protocol. Le composant PHP fournit une API HTTP authentifiée, tandis que le client Node.js local l’expose en tant que serveur MCP via stdio. Aucun serveur d’orchestration supplémentaire n’est nécessaire.


## À qui s’adresse ce projet ?

Aux développeurs, agences et administrateurs souhaitant gérer des sites MODX avec des outils IA contrôlés.


## Fonctions et outils

- Rechercher, consulter et modifier des ressources, modèles, chunks, snippets, plugins et TV.
- Gérer les catégories des éléments MODX : créer, renommer, déplacer, supprimer en sécurité et affecter aux éléments.
- Analyser les dépendances, les références rompues et le code potentiellement inutilisé grâce au graphe.
- Gérer les paramètres système, sources de médias, paquets et extensions compatibles.
- Protéger les modifications avec des préconditions, des simulations et des sauvegardes.

## Démarrage rapide

Choisissez l’archive adaptée à la version principale de MODX. Le client MCP nécessite Node.js 18 ou une version supérieure.

- **MODX 2.8.x:** [Paquet MODX 2](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx2mcp-1.2.8.transport.zip)
- **MODX 3.x:** [Paquet MODX 3](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/modx3mcp-1.2.8.transport.zip)
- [GitHub v1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8) · [SHA256SUMS](https://github.com/rumata-estor/modx3-mcp/releases/download/v1.2.8/SHA256SUMS)


Connectez-vous au gestionnaire MODX et installez le ZIP approprié via la gestion des paquets.

Ouvrez « Composants → MODX MCP ». Vérifiez HTTPS, les autorisations et le jeton API ; une nouvelle installation est désactivée par défaut.

```json
{
  "mcpServers": {
    "modx": {
      "command": "npx",
      "args": ["-y", "github:rumata-estor/modx3-mcp#v1.2.8"],
      "env": {
        "MODX_MCP_SITE_URL": "https://example.com/assets/components/modxmcp/api.php",
        "MODX_MCP_TOKEN": "YOUR_SITE_PRIVATE_TOKEN"
      }
    }
  }
}
```

Activez `modxmcp.enabled` uniquement lorsque l’accès est sécurisé. Placez le jeton dans la configuration privée du client.

## Sécurité et modèle de confiance

**Le jeton API est un secret administratif.** Les requêtes authentifiées utilisent un compte de service MODX doté des droits sudo. Un jeton valide peut permettre des modifications étendues, notamment du code PHP exécutable.

**Important :** désactiver des groupes ne remplace pas l’autorisation côté serveur. Les clients HTTP directs ne bénéficient pas automatiquement des protections du client Node.js officiel.

## Documentation

[Installation](docs/INSTALL.fr.md) · [Sécurité](docs/SECURITY.fr.md) · [Paramètres](docs/SETTINGS.fr.md) · [Fonctions](docs/CAPABILITIES.fr.md) · [API](docs/API.fr.md)

**Références techniques complètes :** [paramètres API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [sécurité (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [développement (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Les tables techniques détaillées restent en anglais.
