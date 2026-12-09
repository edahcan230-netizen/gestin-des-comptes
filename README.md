# RC BANK — gestion des comptes

Application universitaire de gestion bancaire construite avec Laravel 12, PHP et MySQL.

## Pré-requis

- PHP 8.2 ou supérieur avec `pdo_mysql`
- Composer
- MySQL (par exemple celui de XAMPP)

## Installation locale

1. Démarrer Apache et MySQL depuis le panneau XAMPP.
2. Créer la base `rc_bank` dans phpMyAdmin, avec l’interclassement `utf8mb4_unicode_ci`.
3. Configurer `.env` :

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rc_bank
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Installer les dépendances et créer les tables :

   ```bash
   composer install
   php artisan key:generate
   php artisan config:clear
   php artisan migrate
   ```

5. Lancer l’application :

   ```bash
   php artisan serve
   ```

   Ouvrir ensuite `http://127.0.0.1:8000`.

## Fonctionnalités

- CRUD des agences, des clients et des comptes.
- Désactivation du client et clôture d’une agence ou d’un compte.
- Comptes courants et comptes épargne, conservés dans `comptes` avec un type discriminant.
- Un compte est créé dans une agence ouverte avec un titulaire principal actif.
- Ajout d’autres titulaires et changement de titulaire principal. Une colonne générée et un index unique garantissent qu’un compte n’a jamais deux titulaires principaux.
- Les clients sont toujours créés actifs. Un client associé à un compte ne peut pas être supprimé.
- Les prêts du compte courant ne sont enregistrés que si l’option « prêts autorisés » est activée. Les opérations d’épargne et les prêts alimentent le solde et sont historisés.
- Chaque prêt courant possède un montant initial et un reste à rembourser distincts. Les remboursements partiels ou complets diminuent le solde, mettent à jour le prêt ciblé et sont reliés à celui-ci dans l’historique. La migration reprend les anciens prêts enregistrés comme restant intégralement dus.

Le diagramme ne définissait ni solde ni journal financier. `solde` et la table `operations` ont donc été ajoutés pour permettre à `preter()` et `epargner()` de produire un résultat traçable. `lieu_naissance` est un texte. Les spécialisations Eloquent utilisent la stratégie « table unique » : les colonnes `autorise_pret` et `taux` sont présentes dans `comptes`, mais chaque modèle spécialisé filtre son propre type.

## Vérifications

```bash
php artisan test
vendor/bin/pint --test
```

Cette version est destinée à un projet pédagogique local ; elle ne comporte pas encore d’authentification ni d’autorisations d’accès.
