# Timesheet Manager - Laravel 12

Application web responsive de gestion de feuilles de temps (timesheets), multi-organisations, avec workflow de validation hiérarchique, gestion des congés / permissions et saisie quotidienne des heures.

## Ce que contient ce zip

- projet Laravel 12 complet en code source
- structure compatible MySQL
- interface responsive Blade + Tailwind via CDN
- authentification email / mot de passe
- rôles métiers : `super_admin`, `org_admin`, `hr_director`, `project_manager`, `supervisor`, `staff`
- modules : organisations, utilisateurs, clients, types de projet, projets, affectations, timesheets, validations, demandes RH, déblocage de journées, journal d’activité

## Important

Le dossier `vendor` n’est pas inclus dans l’archive, car il doit être généré sur votre environnement via Composer.

## Installation rapide

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurer ensuite la base MySQL dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=timesheet_manager
DB_USERNAME=root
DB_PASSWORD=
```

Puis :

```bash
php artisan migrate --seed
php artisan serve
```

Ouvrir ensuite :

```text
http://127.0.0.1:8000
```

## Installation assistée

Le script suivant est fourni :

```bash
composer run setup
```

## Comptes de démonstration

Mot de passe pour tous les comptes :

```text
password
```

Comptes :
- superadmin@example.com
- admin@acme.test
- rh@acme.test
- pm@acme.test
- supervisor@acme.test
- staff1@acme.test
- staff2@acme.test

## Parcours de test conseillés

1. connecter `staff1@acme.test`
2. saisir des heures
3. soumettre le mois
4. connecter `supervisor@acme.test` pour approuver
5. connecter `rh@acme.test` pour finaliser
6. tester une demande de congé
7. tester un déblocage de journée puis une saisie rétroactive

## Limites de cette V1

Cette version est prévue pour les tests fonctionnels et l’affinage du besoin :
- pas d’export PDF / Excel
- pas de notifications email réelles
- interface volontairement simple
- multi-tenant logique, non isolé physiquement

## Stack

- Laravel 12
- MySQL
- Blade
- Tailwind CDN
- architecture compatible mobile, tablette et desktop
