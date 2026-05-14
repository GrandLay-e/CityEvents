<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour transporter les données du formulaire de modification de profil
 * Cet objet temporaire protège l'entité User des modifications incorrectes
 */

class ChangePasswordDto
{
    #[Assert\NotBlank(message: 'Veuillez saisir votre mot de passe actuel')]
    public ?string $currentPassword = null;

    #[Assert\NotBlank(message: 'Le mot de passe ne peut pas être vide')]
    #[Assert\Length(
        min: 6,
        minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères'
    )]
    public ?string $newPassword = null;


}