# Portail de l’Ambassade du Sénégal au Maroc

Application Symfony 7.4 et Bootstrap 5.3, en français. Les textes livrés sont des contenus de démonstration : l’Ambassade doit les valider avant toute ouverture officielle.

## Lancer le site en local

```powershell
composer install
composer db-local
php -S 127.0.0.1:8765 -t public
```

Le site est alors disponible sur http://127.0.0.1:8765 et l’administration sur http://127.0.0.1:8765/admin/connexion. Sur cette machine, le port 8000 est refusé par Windows.

`composer db-local` crée/met à jour le schéma et charge des données de test (pages, actualités, blog, FAQ, diaporama, coordonnées). Pour une base vide (comptes + champs seulement) : `php bin/console doctrine:fixtures:load --no-interaction --group=base`.

Par défaut, `.env` utilise SQLite (`var/data.db`). Pour MySQL WAMP (root sans mot de passe), ajoutez dans `.env.local` :

```env
APP_ENV=dev
APP_DEBUG=1
DATABASE_URL="mysql://root@127.0.0.1:3306/ambassade?serverVersion=8.0&charset=utf8mb4"
```

Puis : `composer db-local`.

En production, gardez `APP_ENV=prod` / `APP_DEBUG=0` pour ne jamais afficher le code des erreurs.

## Comptes d’administration

À changer avant tout déploiement.

| Rôle | Courriel | Mot de passe |
| --- | --- | --- |
| Administrateur technique | admin@ambassade.local | Changez-Moi-Admin-2026 |
| Éditeur | editeur@ambassade.local | Changez-Moi-Editeur-2026 |
| Agent | agent@ambassade.local | Changez-Moi-Agent-2026 |

L’administrateur hérite des droits d’édition et de lecture des messages. L’éditeur gère les pages, actualités, FAQ, annonces, médias et coordonnées. L’agent lit les messages du formulaire.

## Anciennes adresses

Les adresses `/consulat`, `/services-consulaires` et `/rendez-vous` redirigent vers le site du Consulat général de Casablanca (https://consulsencasa.sn/). Ce portail ne publie pas de page consulaire.

## Courriel

Les courriels partent par Symfony Mailer. En local, `MAILER_DSN=null://null` les ignore. Renseigner un transport SMTP et `MAILER_FROM_ADDRESS` pour les envoyer. Le champ « Courriel de notification interne », dans les coordonnées, reçoit une copie si une adresse y est enregistrée.

## Avant une mise en production

- Remplacer le secret et les mots de passe des comptes.
- Renseigner les coordonnées, pages et actualités depuis `/admin`.
- Pour repartir d’un site vide : `php bin/console doctrine:fixtures:load --no-interaction`.
- Servir le site en HTTPS et planifier les sauvegardes.
- Le champ `locale` des contenus est prêt pour une langue supplémentaire, sans refonte des pages.
