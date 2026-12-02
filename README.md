# GESTOCK — Spatie Permission Lab
Laravel 13 / Blade / PostgreSQL ou SQLite. Sans Node, Livewire ni Fortify.
## Installation
PHP compatible Laravel 13, Composer, extensions PDO. Internet requis.
Windows: `./install.ps1 -Target gestock-spatie` ; Linux: `bash install.sh gestock-spatie`.
Composer sélectionne une version compatible de Spatie; conserver composer.lock après installation.
Dans le nouveau projet, configurer `.env` (SQLite par défaut ou PostgreSQL avec DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD). Créer la base au préalable. APP_ENV=local uniquement pour le TP.
`php artisan migrate --seed`, `php artisan permission:show`, `php artisan serve`.
Ouvrir http://127.0.0.1:8000/login.
## Comptes locaux uniquement
admin@gestock.test, gestionnaire@gestock.test, lecteur@gestock.test : Lab2026!Demo. Ne jamais exposer ces comptes sur Internet. Inscription publique: rôle lecteur uniquement.
## Matrice
| Permission | admin | gestionnaire | lecteur |
|---|---|---|---|
| products.view | oui | oui | oui |
| products.create/update | oui | oui | non |
| products.delete | oui | non | non |
| users.manage | oui | non | non |
## Comprendre / فهم
Auth = qui êtes-vous ? من أنت؟ Permission = que pouvez-vous faire ? ماذا يسمح لك؟ Role = ensemble de permissions. Le trait HasRoles relie User aux tables Spatie: roles, permissions, model_has_roles, model_has_permissions, role_has_permissions. Le guard web est commun.
Lire User.php, RolePermissionSeeder.php, routes/web.php, RoleController.php, puis les vues. @can masque le bouton; middleware can et Gate::authorize protègent réellement le serveur.
## Tinker (base locale)
```php
$u = App\Models\User::where('email','lecteur@gestock.test')->firstOrFail();
$u->getRoleNames();
$u->getAllPermissions()->pluck('name');
$u->can('products.create'); // false
$u->givePermissionTo('products.create');
$u->can('products.create'); // true
$u->revokePermissionTo('products.create');
$u->syncRoles(['gestionnaire']);
$u->can('products.create'); // true
$u->syncRoles(['lecteur']);
```
## TP
1. Connecter chaque compte et comparer le dashboard. 2. Tester /users avec lecteur (403). 3. Avec admin, changer le rôle du lecteur, reconnecter ce dernier et observer les permissions. 4. Vérifier qu'une requête POST interdite est refusée même sans bouton. 5. Tester une permission directe dans Tinker, puis la révoquer.
## Tests
`php artisan test --filter=AuthLabTest` et `php artisan test --filter=RbacTest`. Utiliser une base de test isolée (SQLite mémoire dans phpunit.xml si disponible), jamais la base réelle: RefreshDatabase modifie le schéma.
## Limites
Opérations articles simulées, pas de CRUD réel. Administration des rôles limitée aux rôles non-admin; pas de gestion dynamique des permissions, pas de périmètre dépôt. Inscription publique réservée au TP. Pas de récupération de mot de passe. Installation et tests Laravel non exécutés dans l'environnement de génération.
