# Instructions Copilot — LogiBloom

## Contexte du projet

LogiBloom est une plateforme pédagogique en français, construite comme un monolithe Laravel 13 + Inertia v3 + Svelte 5/TypeScript. Consultez `AGENTS.md` pour les règles détaillées du projet et `README.md` pour l'installation. Pour les règles fonctionnelles, les documents de référence sont `docs/AnalyseBesoins_v3_*.docx` et `docs/ConceptionTechniqueGenerale_v2_*.docx`. Pour une table déjà créée, sa migration fait foi sur le dictionnaire de données.

La V1 est réservée au professeur : les apprenants et responsables légaux sont des données, pas des comptes. Suivez l'ordre des sprints décrit dans `AGENTS.md` et n'ajoutez pas de fonctionnalités hors périmètre.

## Commandes

Toutes les commandes PHP, Composer et Node passent par Sail ; PHP n'est pas installé sur l'hôte. Démarrez les services avant les commandes :

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan test --compact
./vendor/bin/sail artisan test --compact tests/Feature/ProfesseurTest.php
./vendor/bin/sail artisan test --compact --filter=NomDuTest
./vendor/bin/sail bin pint --dirty --format agent
./vendor/bin/sail bin phpstan analyse --memory-limit=1G
./vendor/bin/sail npm run check
./vendor/bin/sail npm run types:check
./vendor/bin/sail npm run build
./vendor/bin/sail composer ci:check
```

`composer ci:check` exécute les contrôles front, le typage Svelte, Pint, PHPStan et les tests. Après une modification PHP, exécutez Pint ; avant de terminer un changement, vérifiez les tests concernés, Pint, PHPStan et `npm run check`.

## Architecture

- Les routes web déclarent les pages et endpoints dans `routes/`. Les contrôleurs appliquent les droits et orchestrent la validation ; les Form Requests valident les entrées, les Services portent les règles métier et calculs, et les modèles Eloquent représentent les données.
- Les pages sont des composants Svelte dans `resources/js/pages/`, rendus par Inertia. `resources/js/app.ts` résout les composants et leurs layouts ; les données partagées côté serveur sont définies dans `HandleInertiaRequests`.
- Wayfinder génère les fonctions TypeScript depuis les routes Laravel. Utilisez les imports `@/actions/` pour les contrôleurs et `@/routes/` pour les routes nommées ; ne modifiez pas les fichiers générés.
- Fortify gère l'authentification. Le modèle authentifiable est `App\Models\Professeur`, associé à `professeurs` ; ne créez pas de modèle `User` ni de table `users`. Les formulaires utilisent le nom `password`, tandis que le modèle persiste le mot de passe dans `mdp`.

## Conventions métier et données

- Employez le vocabulaire français du domaine (`Parcours`, `Matière`, `Notion`, `Métrique`, `Séance`, `Pilier`) dans le code et l'interface. L'interface est en français.
- Les tables et colonnes métier sont en français et `snake_case`. Les clés primaires et étrangères sont souvent non conventionnelles pour Laravel : déclarez explicitement `$primaryKey` et les clés des relations. Les relations vers le professeur utilisent `id_prof` ; les tables d'association ont une clé composée de leurs clés étrangères.
- Pour chaque nouvelle table, ajoutez migration, modèle, factory et seeder appelé depuis `DatabaseSeeder`. Pour une table existante, préservez le schéma de sa migration : n'inférez pas ses colonnes depuis les documents.
- Un professeur ne peut accéder qu'à ses propres données. Vérifiez cette isolation côté serveur avec une Policy et un test d'accès refusé ; ne vous reposez pas sur le filtrage de l'interface.
- Validez côté serveur avec un Form Request. Respectez les bornes métier de `AGENTS.md` ; les validations côté client ne sont qu'une aide.
- Gardez la logique métier et les calculs côté serveur, dans les Services. En particulier, un pilier sans score est « non évalué », jamais 0 % ; une saisie répétée pour le même apprenant, séance et notion met à jour la note existante. Les calculs doivent être couverts par des tests de valeurs connues.
- Les réponses de graphiques contiennent des points prêts à tracer, calculés côté serveur. Les longs traitements comme K-Means s'exécutent en Job ; n'effectuez pas ces calculs dans une requête HTTP.
- Les données concernent des mineurs : utilisez `#[Fillable]` explicite, le cast `hashed` pour les mots de passe, et ne journalisez aucune donnée personnelle. N'utilisez jamais `{@html}` dans Svelte.

## Frontend, dépendances et livraison

- Respectez le responsive, l'accessibilité et le thème définis dans `AGENTS.md`. Les composants et pages Svelte ne contiennent pas de règles métier.
- N'ajoutez aucune dépendance Composer ou npm sans accord de l'équipe. La production cible o2switch sans Docker ; les files de fond doivent rester compatibles avec le pilote base de données.
- Travaillez sur une branche `S50PP-XX-description-courte`. Les commits suivent `type: S50PP-XX Description` en français (`feat`, `fix`, `test`, `refactor`, `style`, `docs`, `chore`). Le workflow attendu est TDD ; toute nouvelle fonctionnalité doit également mettre à jour la page correspondante du guide utilisateur (`/guide`).
