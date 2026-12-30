# MODX MCP 1.2.9 — Validation

La [matrice finale des paquets de transport](https://github.com/rumata-estor/modx3-mcp/actions/runs/52793964219) a réussi 7/7 tâches sur MODX 2.8.10 (PHP 7.4 et 8.2) et MODX 3.2.5 (PHP 8.2), notamment les installations neuves, les mises à jour, les Property Sets, le cycle de vie des catégories et la régression TV. Les environnements modulaire et de secours partagent désormais la suppression des catégories ; les tests finaux ont réussi. Les tests du candidat ont confirmé la conservation des 16 paramètres, dont le jeton API, dans cinq scénarios de mise à jour et 198 vérifications TV/sources médias. La recette manuelle, les mises à jour via les fournisseurs et le retour arrière natif n’ont pas été confirmés séparément. Les tests ne garantissent pas une sécurité absolue.

[CI 52780864518](https://github.com/rumata-estor/modx3-mcp/actions/runs/52780864518) · [CI 52785489540](https://github.com/rumata-estor/modx3-mcp/actions/runs/52785489540) · [CI 52784181114](https://github.com/rumata-estor/modx3-mcp/actions/runs/52784181114) · [CI 52782163109](https://github.com/rumata-estor/modx3-mcp/actions/runs/52782163109)

## 1.2.8

Version stable : [1.2.8](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.8). [Property Sets CI 4/4](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952693) · [Regression CI 6/6](https://github.com/rumata-estor/modx3-mcp/actions/runs/47627952778). Sécurité et stabilité, sans nouvelles fonctionnalités.


[Matrice finale des paquets](https://github.com/rumata-estor/modx3-mcp/actions/runs/47635833802) : 7/7 tâches réussies sur MODX 2.8.9 (PHP 7.4/8.2) et 3.2.4 (PHP 8.2). Installation neuve, mises à jour depuis 1.2.7 et 1.2.7-pl, conservation du jeton et détection native vérifiées. Les anciens paquets ont été construits depuis le tag, et non à partir des archives originales des fournisseurs. La recette manuelle et le retour arrière natif n’ont pas été vérifiés séparément. Le masquage dépend des noms reconnus ; les sources média personnalisées et les conditions de concurrence du système de fichiers restent non vérifiées. Ces tests ne garantissent pas une sécurité absolue.


Le cycle complet des relations entre produits avec miniShop2 installé a été testé uniquement sur MODX 2. [CI](https://github.com/rumata-estor/modx3-mcp/actions/runs/47620217407).


## Version stable 1.2.7 (20 novembre 2026)

[Publication](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.7) · [Matrice CI isolée réussie](https://github.com/rumata-estor/modx3-mcp/actions/runs/44759645674). Les deux paquets ont été vérifiés sur MODX 2.8.9 (PHP 7.4/8.2) et MODX 3.2.4 (PHP 8.2), y compris la mise à niveau depuis 1.2.3, la conservation du jeton et la cohérence des métadonnées CAS. La mise à niveau depuis 1.2.4 n'a pas été vérifiée séparément. 199 actions serveur (83 en lecture, 116 en écriture), 198 outils MCP publics ; la couverture du registre ne prouve pas des tests exhaustifs par opération ou en concurrence.

## Validation historique

### 1.2.5 — Validation du code source

Les vérifications du code 1.2.5 couvrent PHP, MODX 2/3 et six outils modCategory. Les ZIP de transport 1.2.5 ne sont pas encore validés par une installation réelle.

[English](VALIDATION.md) · [Русский](VALIDATION.ru.md) · [Español](VALIDATION.es.md) · [Deutsch](VALIDATION.de.md) · [Français](VALIDATION.fr.md) · [Українська](VALIDATION.uk.md) · [Қазақша](VALIDATION.kk.md) · [Nederlands](VALIDATION.nl.md) · [Polski](VALIDATION.pl.md)

Les neuf lexiques ont été chargés via l’API de MODX sur les installations 2.8.9-pl et 3.2.4-pl. Les 16 paramètres, jeton compris, ont été conservés. Sur MODX 3, le cycle complet d’installation, réinstallation et désinstallation a été validé.

- [CI — version 1.2.4](https://github.com/rumata-estor/modx3-mcp/actions/runs/39596932405)
- [GitHub v1.2.4](https://github.com/rumata-estor/modx3-mcp/releases/tag/v1.2.4)
- [Complete historical test report (English)](VALIDATION.md)

**Références techniques complètes :** [paramètres API (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/API.md) · [sécurité (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/docs/SECURITY.md) · [développement (English)](https://github.com/rumata-estor/modx3-mcp/blob/main/DEVELOPMENT.md). Les tables techniques détaillées restent en anglais.
