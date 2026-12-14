# Campus activités

Application web de gestion et d'inscription aux activités du campus, réalisée dans le cadre du projet BTS SIO SLAM.

**Binôme :** Kaouane Reda & Semery Dionys

## Présentation

Présentation des ateliers et rencontre des étudiants : la plateforme permet de consulter le catalogue des activités du campus, de filtrer par catégorie ou période, de proposer de nouvelles idées d'activités, de modifier ou supprimer ses propres propositions et de s'inscrire aux événements.

## Installation et lancement

1. Clonez ou extrayez le dépôt dans le répertoire web de votre serveur local (par exemple `wamp64/www/kaouane/CampusKaouaneRedaGit`).
2. Démarrez Apache et MySQL / MariaDB (via WampServer).
3. Ouvrez **phpMyAdmin**, créez la base de données (ex. `rke_campus_git`) et importez le script SQL complet situé dans `sql/rke_campus_git.sql`.
4. Vérifiez ou adaptez les identifiants de connexion à la base de données dans `src/bdd/connexion.php` (ou `config/connexion.local.php` selon votre configuration locale).
5. Accédez au site depuis votre navigateur à l'adresse : `http://localhost/kaouane/CampusKaouaneRedaGit/public/` (ou lancez `php -S 127.0.0.1:8000 -t public` pour un test local).

La feuille de style Bootstrap 5.3 est chargée via CDN (jsDelivr) et nécessite un accès réseau.

## Fonctionnalités principales

* **Authentification :** Inscription, connexion et déconnexion des étudiants avec gestion des sessions (`$_SESSION`).
* **Catalogue des activités :** Affichage dynamique depuis la base de données avec filtres par catégorie et par période (à venir, passées, toutes).
* **Détail et inscription :** Consultation de la fiche complète d'une activité, inscription et désinscription en un clic.
* **Gestion des idées (CRUD) :** Ajout d'une nouvelle activité, modification et suppression réservées uniquement au créateur de l'activité (`ref_compte`).

## Architecture du projet

| Dossier | Rôle |
|---|---|
| `public/` | Pages accessibles au navigateur (`index.php`, `activites.php`, `rencontre.php`, `ajouteridee.php`, `modifieruneidee.php`, `login.php`, `inscription.php`) et ressources CSS |
| `src/bdd/` | Connexion PDO à la base de données (`connexion.php`) |
| `src/inclusions/` | En-tête et pied de page communs (`entete.php`, `pied.php`) |
| `src/traitement/` | Scripts de traitement des formulaires (ajout, modification, suppression, inscription, connexion, déconnexion) |
| `sql/` | Script SQL de création et de peuplement de la base (`rke_campus_git.sql`) |
| `docs/` | Cahier des charges et suivi du projet |