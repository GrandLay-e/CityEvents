<?php

namespace App\Controller;

use App\Dto\ChangePasswordDto;
use App\Dto\UpdateProfileDto;
use App\Entity\User;
use App\Form\ChangePasswordType;
use App\Form\EditUserType;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
class UserController extends AbstractController
{
    // Afficher le profil utilisateur
    #[Route('/profile', name: 'app_user_profile')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        $user = $this->getUser();
        return $this->render('user/index.html.twig', [
            'user' => $user,
        ]);
    }

    // Modifier le profil utilisateur
    #[Route('/profile/edit', name: 'app_user_edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(
        Request $request,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response
    {
        // Récupérer l'utilisateur actuellement connecté
        /** @var User $user */
        $user = $this->getUser();

        // Créer le DtO et pré-remplir avec les données de l'utilisateur
        $dto = new UpdateProfileDto();
        $dto->firstName = $user->getFirstName();
        $dto->lastName = $user->getLastName();
        $dto->email = $user->getEmail();
        $dto->address = $user->getAddress();

        // Créer le formulaire avec le DtO
        $form = $this->createForm(EditUserType::class, $dto);
        $form->handleRequest($request);

        // Traiter le formulaire en cas de soumission
        if ($form->isSubmitted() && $form->isValid()) {
            if ($dto->email !== $user->getEmail()) {  // Seulement si l'email a changé
                $existingUser = $userRepository->findOneBy(['email' => $dto->email]);

                if ($existingUser !== null) {
                    $this->addFlash('error', 'Cette adresse email est déjà utilisée.');
                    return $this->render('user/edit.html.twig', [
                        'editUserForm' => $form->createView(),
                    ]);
                }
            }
            // Mettre à jour les données de l'utilisateur avec les données du DtO
            $user->setFirstName($dto->firstName);
            $user->setLastName($dto->lastName);
            $user->setEmail($dto->email);
            $user->setAddress($dto->address);

            // Sauvegarder les modifications dans la base de données
            $entityManager->flush();

            // Ajouter un message flash de succès et rediriger
            $this->addFlash('success', 'Profil mis à jour avec succès.');
            return $this->redirectToRoute('app_user_profile');
        }
        // Logic to edit user profile goes here
        return $this->render('user/edit.html.twig', [
            'editUserForm' => $form->createView(),
            // Pass necessary data to the template
        ]);
    }

    // Changer le mot de passe utilisateur
    #[Route('/profile/change-password', name: 'app_user_change_password')]
    #[IsGranted('ROLE_USER')]
    public function changePassword(
        Request $request,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response
    {
        // Récupérer l'utilisateur actuellement connecté
        /** @var User $user */
        $user = $this->getUser();

        // Créer le DtO pour le changement de mot de passe
        $dto = new ChangePasswordDto();

        // Créer le formulaire avec le DtO
        $form = $this->createForm(ChangePasswordType::class, $dto);
        $form->handleRequest($request);

        // Traiter le formulaire en cas de soumission
        if($form->isSubmitted() && $form->isValid()) {

            // Vérifier que le mot de passe actuel est correct
            if(!password_verify($dto->currentPassword, $user->getPassword())) {
                $this->addFlash('error', 'Le mot de passe actuel est incorrect.');
                return $this->render('user/change_password.html.twig', [
                    'changePasswordForm' => $form->createView(),
                ]);
            }

            // Mettre à jour le mot de passe de l'utilisateur
            $user->setPassword(password_hash($dto->newPassword, PASSWORD_BCRYPT));
            $entityManager->flush();

            // Ajouter un message flash de succès et rediriger
            $this->addFlash('success', 'Mot de passe mis à jour avec succès.');
            return $this->redirectToRoute('app_user_profile');
        }
        return $this->render('user/change_password.html.twig', [
            'changePasswordForm' => $form->createView(),
        ]);
    }

    // Supprimer le compte utilisateur
    #[Route('/profile/delete', name: 'app_user_delete', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(
        Request $request,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        if($request->isMethod('POST')) {
            $entityManager->remove($user);
            $entityManager->flush();
             if($this->getUser() === $user) {
                $this->container->get('security.token_storage')->setToken(null);
                $request->getSession()->invalidate();
            }

            // Ajouter un message flash de succès et rediriger
            $this->addFlash('success', 'Compte supprimé avec succès.');
            return $this->redirectToRoute('app_home');
        }
        return $this->render('user/delete.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/profile/mes-evenement', name:'users_events', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function showUsersEvents(UserRepository $userRepository, CategoryRepository $categoryRepository): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        $events = $userRepository->findUsersEvents($user);
        $categories = $categoryRepository->findAll();
        usort($categories, static function ($left, $right) {
            return $right->getEvents()->count() <=> $left->getEvents()->count();
        });

        return $this->render('user/events.html.twig', [
            'events' => $events,
            'categories' => $categories,
        ]);
    }


}
