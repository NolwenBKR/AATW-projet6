# QR Studio V2.1 — contribution frontend et intégration

Branche : `feature/frontend-integration` sur le fork `NolwenBKR/AATW-projet6`, base collective `develop` au commit `d908cbf`. L'archive n'est plus nécessaire : le code se trouve dans Git.

## Installation locale

Prérequis : PHP compatible avec composer.lock (8.3+ ; extensions GD, mbstring, PDO MySQL, XML, curl, zip), Composer, MySQL 8, Git. Node compatible Vite 8 et npm pour les ressources Vite originales. Les pages QR Studio utilisent directement public/css et public/js.

```bash
git clone --branch feature/frontend-integration https://github.com/NolwenBKR/AATW-projet6.git
cd AATW-projet6
composer install
composer check-platform-reqs
test -f .env || cp .env.example .env
```

Créer une base MySQL de développement et configurer DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME et DB_PASSWORD dans .env. Ne pas utiliser SQLite. Définir APP_URL=http://127.0.0.1:8000 et conserver une APP_KEY existante. Si APP_KEY est vide, exécuter `php artisan key:generate`.

```bash
php artisan config:clear
php artisan migrate
php artisan serve
```

Ouvrir http://127.0.0.1:8000 et créer un compte utilisateur. Pour un compte administrateur, configurer ADMIN_EMAIL, ADMIN_NAME, ADMIN_PASSWORD dans .env puis `php artisan db:seed --class=AdminSeeder`. Le mail de développement est enregistré dans les logs si MAIL_MAILER=log. Pour scanner depuis un téléphone, configurer APP_URL avec l'adresse LAN de l'ordinateur et servir sur 0.0.0.0 uniquement sur un réseau de confiance. Ne jamais versionner .env.

## Fonctionnalités

- Accueil, authentification et navigation responsive avec vues Blade.
- Bibliothèque de QR codes, création et modification (URL, texte, vCard, Wi-Fi, e-mail).
- Personnalisation de couleurs, modules carrés/arrondis/circulaires, marges et logo ; aperçu de design et téléchargement SVG, PNG, PDF.
- Quotas, activation/désactivation, expiration, historique, filtres, graphiques et exports.
- Vérification des propriétaires et des types de contenus, protection des téléchargements et du contenu Wi-Fi.

## Vérification de l'adresse e-mail

L'inscription donne accès directement au tableau de bord par défaut (`QR_REQUIRE_EMAIL_VERIFICATION=false`). Aucun lien de confirmation n'est alors envoyé et aucune adresse n'est marquée vérifiée artificiellement. Le système de vérification existant reste disponible : pour l'activer, configurer un transport mail opérationnel, définir `QR_REQUIRE_EMAIL_VERIFICATION=true` dans `.env`, puis exécuter `php artisan optimize:clear`. L'espace utilisateur, les téléchargements et l'administration exigent alors une adresse confirmée ; les liens publics de scan restent accessibles. Pour une mise en ligne publique, il est recommandé d'activer la vérification après avoir configuré l'envoi de mails. La réinitialisation du mot de passe reste indépendante et nécessite un service mail pour une utilisation réelle.

## Géolocalisation facultative

Le contrôleur ScanController utilise ScanLocation, service HTTPS opt-in. Le service GeoIp de l'équipe est conservé mais n'est pas appelé par cette branche. Le choix du fournisseur reste à valider avant fusion.

Par défaut, aucune IP n'est envoyée à un tiers. Si l'équipe approuve ce traitement et dispose d'un compte IPinfo compatible, renseigner QR_IPINFO_TOKEN dans .env. QR_TRUST_CF_COUNTRY=false par défaut ; ne l'activer que si le serveur est exclusivement derrière un proxy Cloudflare de confiance. Pays et ville approximatifs, IP privées non géolocalisées. Ne jamais publier le token.

## Tests

QrStudioTest comporte six scénarios (création/édition/isolation, quotas, expiration, Wi-Fi, validation/formats, géolocalisation simulée et statistiques). Ils nécessitent une base MySQL dédiée dont le nom se termine par _test, préalablement migrée. Le test refuse une autre base. Configurer des identifiants dédiés et vérifier la base avant migration :

```bash
APP_ENV=testing DB_CONNECTION=mysql DB_DATABASE=qr_platform_test php artisan migrate --env=testing
DB_CONNECTION=mysql DB_DATABASE=qr_platform_test php artisan test --filter=QrStudioTest
```

Les 16 points de recette manuelle ont été déclarés réussis par le contributeur sur son poste ; les six tests automatisés Laravel/MySQL n'ont pas été exécutés, à sa demande. La nouvelle option de vérification e-mail reste à valider. Vérifier la création de chaque type, la lecture des différents formats et styles avec et sans logo, la limite exacte des scans, la réactivation après augmentation du quota, la modification du contenu, les filtres, les exports et l'isolation entre utilisateurs. Vérifier également le responsive et les mails.

## Limites et décisions

- Le Wi-Fi est statique et ne peut pas être comptabilisé ni modifié après impression ; le lien court est bloqué pour ne pas exposer le mot de passe.
- L'aperçu avant sauvegarde représente un exemple de design et non le lien final. Tester le QR enregistré avant diffusion.
- Le PDF est raster, le SVG est vectoriel. Le motif carré est recommandé.
- La suppression définitive n'est pas incluse pour préserver l'historique. La désactivation est disponible.
- Les statistiques administrateur reprennent le périmètre global du backend d'origine ; la bibliothèque reste personnelle.
- La vérification e-mail est facultative par configuration ; elle est désactivée par défaut. Valider le choix en équipe avant mise en production.
- Les modifications au suivi des scans, aux statistiques et au trigger MySQL nécessitent la relecture des responsables avant la PR vers develop.

## Mise à jour

Sur le fork, récupérer les corrections avec `git pull --ff-only` depuis la branche feature/frontend-integration. Ne pas fusionner dans main ni dans develop sans validation collective.
