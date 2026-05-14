# Cas d'utilisation détaillés

## 1. Créer un événement
**Acteur :** Profile (organisateur)  
**Objectif :** Permettre à un utilisateur de créer un nouvel événement.

### Scénario principal
1. L'utilisateur (Profile) s'authentifie.
2. Il accède au menu "Créer un événement".
3. L'application affiche un formulaire (titre, description, date/heure de début et fin, lieu, ville, prix, capacité, catégories, image).
4. L'utilisateur remplit le formulaire avec toutes les informations requises.
5. L'utilisateur valide la création.
6. Le système valide les données (date valide, prix non négatif, capacité positive, etc.).
7. Le système enregistre le nouvel événement en base de données.
8. Le système associe l'événement au profil via la relation "créer" (ManyToOne).

### Scénarios alternatifs
- A1 : Le formulaire est incomplet. Le système affiche un message d'erreur détaillant les champs manquants.
- A2 : Les données saisies sont invalides (date passée, prix négatif, capacité non positive).
- A3 : L'utilisateur n'est pas authentifié. Le système redirige vers la page de connexion.
- A4 : L'upload d'image échoue. Le système affiche un message d'erreur.

### Préconditions
- Le profil existe et est connecté.

### Postconditions
- Un événement est créé et rattaché à un seul créateur.
- L'événement est associé à une catégorie.
- L'événement est affichable dans la liste publique.


## 2. Participer à un événement
**Acteur :** Profile (utilisateur)  
**Objectif :** Permettre à un utilisateur de participer à un événement existant avant sa date de début.

### Scénario principal
1. L'utilisateur consulte la liste des événements.
2. Il sélectionne un événement.
3. Il affiche la page détail de l'événement.
4. Si l'événement n'a pas encore commencé, le bouton "Participer" est affiché.
5. L'utilisateur clique sur "Participer".
6. Le système vérifie que l'événement n'a pas commencé.
7. Le système vérifie que l'utilisateur n'est pas déjà inscrit.
8. Le système crée la relation "participer" entre le profil et l'événement.
9. Le système confirme la participation avec un message de succès.

### Scénarios alternatifs
- A1 : L'utilisateur est déjà inscrit à l'événement. Le système affiche un bouton "Ne plus participer" à la place.
- A2 : L'événement a déjà commencé (date/heure de début passée). Le système n'affiche pas les boutons de participation et affiche un message informatif.
- A3 : L'événement n'existe plus ou a été supprimé. Le système affiche une erreur 404.
- A4 : L'utilisateur n'est pas authentifié. Le système redirige vers la page de connexion.

### Préconditions
- L'utilisateur est connecté.
- L'événement existe et n'a pas commencé.

### Postconditions
- L'utilisateur est ajouté à la liste des participants de l'événement.
- L'événement et l'utilisateur sont liés via une relation ManyToMany.


## 3. Annuler sa participation à un événement
**Acteur :** Profile (utilisateur)  
**Objectif :** Permettre à un utilisateur déjà inscrit d'annuler sa participation avant la date de début de l'événement.

### Scénario principal
1. L'utilisateur consulte la liste des événements auxquels il participe.
2. Il sélectionne un événement auquel il est déjà inscrit.
3. Si l'événement n'a pas encore commencé, le bouton "Ne plus participer" est affiché.
4. L'utilisateur clique sur "Ne plus participer".
5. Le système vérifie que l'événement n'a pas commencé.
6. Le système valide que l'utilisateur est bien inscrit.
7. Le système supprime la relation "participer" entre le profil et l'événement.
8. Le système confirme l'annulation avec un message de succès.

### Scénarios alternatifs
- A1 : L'utilisateur n'est pas inscrit à l'événement. Le système affiche une erreur.
- A2 : L'événement a déjà commencé (date/heure de début passée). Le système n'affiche pas les boutons de participation et affiche un message informatif.
- A3 : L'événement n'existe plus ou a été supprimé. Le système affiche une erreur 404.
- A4 : L'utilisateur n'est pas authentifié. Le système redirige vers la page de connexion.

### Préconditions
- L'utilisateur est connecté.
- L'utilisateur est inscrit à l'événement.
- L'événement n'a pas commencé.

### Postconditions
- L'utilisateur est retiré de la liste des participants de l'événement.
- La relation ManyToMany entre l'utilisateur et l'événement est supprimée.


## 4. Consulter la liste des événements
**Acteur :** Profile (utilisateur ou visiteur)  
**Objectif :** Permettre aux utilisateurs de consulter tous les événements disponibles avec possibilité de filtrer et rechercher.

### Scénario principal
1. L'utilisateur accède à la page d'accueil ou à la page "Événements".
2. L'application affiche la liste de tous les événements.
3. L'utilisateur peut filtrer par :
   - Catégorie
   - Ville/Lieu
   - Recherche par titre, description ou localisation
4. Le système affiche les événements correspondant aux critères.

### Scénarios alternatifs
- A1 : Aucun événement ne correspond aux critères. Le système affiche un message informatif.
- A2 : L'utilisateur effectue une recherche textuelle vide. Le système affiche tous les événements.

### Préconditions
- Au moins un événement existe en base de données.

### Postconditions
- Une liste d'événements est affichée avec informations résumées.


## 5. Consulter les détails d'un événement
**Acteur :** Profile (utilisateur ou visiteur)  
**Objectif :** Afficher toutes les informations relatives à un événement.

### Scénario principal
1. L'utilisateur sélectionne un événement dans la liste.
2. Le système affiche la page détail avec :
   - Titre, description, image (si disponible)
   - Date/heure de début et fin
   - Lieu et ville
   - Capacité et nombre de participants
   - Prix (ou "Gratuit")
   - Catégorie
   - Créateur de l'événement
3. Si l'utilisateur est connecté et ce n'est pas le créateur :
   - Les boutons d'inscription sont affichés (selon la date de début)

### Postconditions
- Les informations de l'événement sont affichées.


## 6. Modifier un événement
**Acteur :** Profile (organisateur/créateur)  
**Objectif :** Permettre au créateur de modifier les informations d'un événement.

### Scénario principal
1. L'utilisateur (créateur) accède à la page détail de son événement.
2. Il clique sur le bouton "Modifier".
3. Le système affiche un formulaire pré-rempli avec les données actuelles.
4. L'utilisateur modifie les champs souhaités.
5. L'utilisateur valide les modifications.
6. Le système valide les données.
7. Le système enregistre les modifications en base de données.

### Scénarios alternatifs
- A1 : Un utilisateur non-créateur tente d'accéder à la modification. Le système redirige vers la liste.
- A2 : Les données modifiées sont invalides. Le système affiche les erreurs.

### Préconditions
- L'utilisateur est connecté.
- L'utilisateur est le créateur de l'événement.

### Postconditions
- L'événement est mis à jour en base de données.
- La liste des événements affiche les nouvelles informations.


## 7. Supprimer un événement
**Acteur :** Profile (organisateur/créateur ou admin)  
**Objectif :** Permettre au créateur ou à un administrateur de supprimer un événement.

### Scénario principal
1. L'utilisateur (créateur ou admin) accède à la page détail de l'événement.
2. Il clique sur le bouton "Supprimer".
3. Le système demande une confirmation.
4. L'utilisateur confirme la suppression.
5. Le système supprime l'événement et toutes ses relations.
6. Le système redirige vers la liste des événements.

### Scénarios alternatifs
- A1 : Un utilisateur non-créateur tente de supprimer. Le système redirige vers la liste.
- A2 : L'utilisateur annule la suppression. Le système reste sur la page détail.

### Préconditions
- L'utilisateur est connecté.
- L'utilisateur est le créateur de l'événement ou administrateur.

### Postconditions
- L'événement est complètement supprimé de la base de données.
- Tous les participants sont dissociés de l'événement.
- La liste des événements ne contient plus cet événement.
