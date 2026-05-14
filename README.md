 [![Open in Codespaces](https://classroom.github.com/assets/launch-codespace-2972f46106e565e64193e422d61a12cf1da4916b45550586e14ef0a7c637dd04.svg)](https://classroom.github.com/open-in-codespaces?assignment_repo_id=21986009)

# City Event - Application Symfony 5.4
Application web de gestion d'evenements (creation, consultation, inscription, administration) realisee avec Symfony 5.4.

Ce README explique surtout le code: comment il est organise, quelles sont les relations entre les classes, et quels sont les flux fonctionnels principaux.

## Interface 
- Page d'accueil avec liste des evenements a venir
![Accueuil City Events](image.png)

- Page des évenements avec possibilité de filtrer par catégorie et par ville
![Page événements](image-1.png)

- Page de détail d'un événement avec possibilité de s'inscrire ou de se désinscrire
![Détail évenement](image-3.png)

- Page profil utilisateur avec possibilité de modifier ses informations, changer son mot de passe ou supprimer son compte
![Page profil](image-2.png)

- Interface Admin
![Interface Admin](image-4.png)

![Interface admin user](image-5.png)


## Stack technique

- PHP 8.2+
- Symfony 5.4
- Doctrine ORM + Migrations
- Twig
- Symfony Security (authentification par formulaire)
- EasyAdmin (back-office admin)

## Demarrage rapide

### 1. Installer les dependances

```bash
composer install
```

### 2. Configurer l'acces base de donnees

Creer ou modifier le fichier `.env.local`:

```dotenv
DATABASE_URL="mysql://USER:PASSWORD@HOST:3306/DB_NAME?serverVersion=8.0"
```

### 3. Creer/mettre a jour le schema

```bash
php bin/console doctrine:migrations:migrate
```

### 4. Lancer l'application

```bash
symfony serve 
```

Alternative sans Symfony CLI:

```bash
php -S 127.0.0.1:8000 -t public
```

## Architecture du code

Le projet suit une structure Symfony classique:

- `src/Entity`: modele de donnees (Doctrine)
- `src/Repository`: requetes personnalisees
- `src/Controller`: logique HTTP et routes
- `src/Form`: formulaires Symfony
- `src/Dto`: objets de transfert pour les formulaires de profil
- `templates/`: vues Twig
- `config/`: configuration framework, routes, securite, services

## Modele de donnees (entites)

### User

Fichier: `src/Entity/User.php`

- identification: `email` (unique), `password`, `roles`
- profil: `firstname`, `lastname`, `address`, `createdAt`
- relations:
	- `OneToMany` vers `Event` via `creator` (evenements crees)
	- `ManyToMany` vers `Event` via `participe` (evenements auxquels l'utilisateur participe)

### Event

Fichier: `src/Entity/Event.php`

- champs principaux: `title`, `description`, `startAt`, `endAt`, `location`, `capacity`, `image`
- relations:
	- `ManyToOne` vers `User` via `creator`
	- `ManyToOne` vers `Category` via `category`
	- `ManyToMany` vers `User` via `users`

### Category

Fichier: `src/Entity/Category.php`

- champ principal: `label`
- relation: `OneToMany` vers `Event`

## Repositories importants

### EventRepository

Fichier: `src/Repository/EventRepository.php`

Methodes personnalisees:

- `findByCategory(Category $category)`: filtre les evenements par categorie
- `findIncomingEvents()`: retourne les evenements a venir tries par date de debut croissante

Cette derniere methode est utilisee sur la page d'accueil.

## Controleurs et flux fonctionnels

### HomeController

Fichier: `src/Controller/HomeController.php`

- route `/` (`app_home`)
- affiche les evenements a venir via `findIncomingEvents()`

### SecurityController

Fichier: `src/Controller/SecurityController.php`

- `/login` (`app_login`): formulaire de connexion
- `/logout` (`app_logout`): deconnexion geree par le firewall

### RegistrationController

Fichier: `src/Controller/RegistrationController.php`

- `/inscription` (`app_register`)
- cree un nouvel utilisateur:
	- role par defaut `ROLE_USER`
	- hash du mot de passe
	- `createdAt` initialise

### EventController

Fichier: `src/Controller/EventController.php`

Routes sous prefixe `/event`:

- `GET /` (`event_index`): liste des evenements
- `GET|POST /new` (`event_new`): creation (utilisateur connecte)
- `GET /{id}` (`event_show`): detail (utilisateur connecte)
- `GET|POST /{id}/edit` (`event_edit`): edition reservee au createur
- `POST /{id}` (`event_delete`): suppression reservee au createur
- `POST /{id}/participate` (`event_participate`): inscription a un evenement
- `POST /{id}/unparticipate` (`event_unparticipate`): annulation d'inscription

Points importants:

- upload image via champ `imageFile` (formulaire)
- nom de fichier securise puis deplacement vers `public/uploads/images/events/`
- chemin public stocke en base: `uploads/images/events/<fichier>`

Gestion de la participation aux evenements:

- la participation est possible tant que la date de debut (startAt) n'est pas atie
- les boutons "Participer" et "Ne plus participer" ne sont visibles que si l'evenement n'a pas commence
- une verification au niveau du controleur empeche toute inscription ou desincription une fois l'evenement commence
- le template affiche un message informatif a l'utilisateur quand l'evenement est commence

### CategoryController

Fichier: `src/Controller/CategoryController.php`

Routes sous prefixe `/category`:

- `GET /` (`app_category_index`): liste
- `GET|POST /new` (`app_category_new`): creation (`ROLE_ADMIN`)
- `GET /{id}` (`app_category_show`): detail (`ROLE_USER`)
- `GET|POST /{id}/edit` (`app_category_edit`): edition (`ROLE_ADMIN`)
- `POST /{id}` (`app_category_delete`): suppression (`ROLE_ADMIN`)

### UserController

Fichier: `src/Controller/UserController.php`

Routes profil:

- `/profile` (`app_user_profile`): consulter son profil
- `/profile/edit` (`app_user_edit`): modifier ses infos
- `/profile/change-password` (`app_user_change_password`): changer son mot de passe
- `/profile/delete` (`app_user_delete`): supprimer son compte

Le controleur s'appuie sur deux DTO:

- `src/Dto/UpdateProfileDto.php`
- `src/Dto/ChangePasswordDto.php`

## Formulaires

Les formulaires sont dans `src/Form`.

Exemple notable: `src/Form/EventType.php`

- champs metier de l'evenement
- validations (`NotBlank`, `Length`, contraintes de fichier)
- `imageFile` non mappe (gere manuellement dans le controleur)
- `category` non mappee (selection puis affectation explicite dans le controleur)

## Securite et roles

Configuration: `config/packages/security.yaml`

- provider utilisateur base sur l'entite `User` (email)
- authenticator: `App\Security\LoginFormAuthenticator`
- remember me actif
- regles d'acces:
	- `/admin` reserve a `ROLE_ADMIN`
	- `/profile` reserve a `ROLE_USER`

Les autres restrictions sont majoritairement gerees au niveau controleurs via les attributs `IsGranted`.

## Administration (EasyAdmin)

Fichiers:

- `src/Controller/Admin/AdminDashboardController.php`
- `src/Controller/Admin/UserCrudController.php`
- `src/Controller/Admin/EventCrudController.php`
- `src/Controller/Admin/CategoryCrudController.php`

Acces: `/admin` (admin uniquement).

Le dashboard donne acces a la gestion CRUD des utilisateurs, evenements et categories.

## Upload des images

Le repertoire cible est configure dans `config/services.yaml`:

```yaml
parameters:
		events_images_directory: '%kernel.project_dir%/public/uploads/images/events/'
```

Pensez a verifier les permissions d'ecriture du dossier en environnement de production.

## Commandes utiles

```bash
# Creer une migration
php bin/console make:migration

# Executer les migrations
php bin/console doctrine:migrations:migrate

# Voir les routes
php bin/console debug:router

# Vider le cache
php bin/console cache:clear

# Lancer les tests
php bin/phpunit
```

## Structure des templates

- `templates/base.html.twig`: layout global
- `templates/home/`: page d'accueil
- `templates/event/`: pages evenements
- `templates/category/`: pages categories
- `templates/security/`: connexion
- `templates/registration/`: inscription
- `templates/user/`: profil utilisateur

## Remarques de maintenance

- Les migrations versionnees sont dans `migrations/`.
- Le dossier `public/uploads/images/` contient les images envoyees.
- Le code est organise de facon a separer:
	- logique metier (entites/repositories)
	- logique HTTP (controleurs)
	- presentation (Twig)

## Cas d'utilisation et specifications

Les cas d'utilisation detailles du projet sont documentes dans le fichier [CasUtilisation.md](CasUtilisation.md).

Points cles:

1. **Creation d'evenements**: seuls les utilisateurs connectes peuvent creer des evenements
2. **Participation**: les utilisateurs peuvent s'inscrire et se desinscrire des evenements avant la date de debut
3. **Limite temporelle**: une fois qu'un evenement a commence (date/heure de debut passee), les inscriptions ne sont plus possibles
4. **Gestion des images**: support d'upload d'images pour les evenements avec stockage securise
5. **Filtrage et recherche**: les evenements peuvent etre filtres par categorie, ville, ou recherche textuelle
6. **Administration**: tableau de bord admin pour la gestion des utilisateurs, evenements et categories

## Connexion en tant qu'admin
- email: `admin@gmail.com`
- mot de passe: `Admin123!`
