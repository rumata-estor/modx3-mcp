# MODX MCP 1.2.8 — Sécurité et stabilité

Cette version et les prochaines seront consacrées aux corrections de bogues, à la sécurité et à la stabilité. Les fonctionnalités ne seront étendues qu’en cas de besoin pratique, en tenant compte des demandes de la communauté MODX.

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
