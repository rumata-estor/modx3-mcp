# MODX MCP 1.2.9 — Corrections et stabilité

Cette version et les prochaines seront consacrées aux corrections de bogues, à la sécurité et à la stabilité. Les fonctionnalités ne seront étendues qu’en cas de besoin pratique, en tenant compte des demandes de la communauté MODX.

Neuf corrections concernent les ressources, les TV, les éléments statiques, les fichiers médias, les paramètres système et la documentation ClientConfig. Aucun nouvel outil ; des paramètres supplémentaires étendent les opérations existantes.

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

## Validation

La [matrice finale des paquets de transport](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) a réussi 7/7 tâches sur MODX 2.8.10 (PHP 7.4 et 8.2) et MODX 3.2.5 (PHP 8.2), notamment les installations neuves, les mises à jour, les Property Sets, le cycle de vie des catégories et la régression TV. Les environnements modulaire et de secours partagent désormais la suppression des catégories ; les tests finaux ont réussi. Les tests du candidat ont confirmé la conservation des 16 paramètres, dont le jeton API, dans cinq scénarios de mise à jour et 198 vérifications TV/sources médias. La recette manuelle, les mises à jour via les fournisseurs et le retour arrière natif n’ont pas été confirmés séparément. Les tests ne garantissent pas une sécurité absolue.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## Installation et mise à jour

- MODX 2: `modx2mcp-1.2.9-pl.transport.zip`
- MODX 3: `modx3mcp-1.2.9-pl.transport.zip`

[MODX 2](extras/modx2mcp-1.2.9.fr.md) · [MODX 3](extras/modx3mcp-1.2.9.fr.md) · [API](API.fr.md)

## Remerciements

- **[Evgeny Borisov (@AgelxNash)](https://github.com/AgelxNash)** — pour les audits de sécurité et les solutions intégrées aux versions précédentes.
- **[Nikolay (@dampilov94)](https://github.com/dampilov94)** — auteur de modxMCP original, pour ses solutions techniques, notamment la validation des Property Sets.
- **[Alexander (@scorpsatex)](https://github.com/scorpsatex)** — pour ses rapports de bogues détaillés et ses propositions prises en compte dans la version 1.2.9.

## Invitation aux tests

Merci pour tous les retours et suggestions, pris en compte dans nos projets. Les améliorations seront introduites progressivement. Nous invitons la communauté à tester le composant et à partager les problèmes rencontrés comme les expériences positives.

Les changements de sécurité et de traitement des données peuvent entraîner des problèmes de compatibilité. [Signaler un bogue](https://github.com/rumata-estor/modx3-mcp/issues/new?template=bug_report.yml). [La version stable précédente 1.2.8 reste disponible.](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8)

En cas de suspicion de vulnérabilité, utilisez le [formulaire confidentiel GitHub](https://github.com/rumata-estor/modx3-mcp/security/advisories/new), et non un signalement public.

[Donner un avis](https://github.com/rumata-estor/modx3-mcp/issues/new?template=feedback.yml).

Nous ne promettons pas une sécurité absolue : notre objectif est de réduire les risques et de garantir un comportement prévisible.
