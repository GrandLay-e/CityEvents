<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour transporter les données du formulaire de modification de profil
 * Cet objet temporaire protège l'entité User des modifications incorrectes
 */

class UpdateProfileDto
{
    #[Assert\NotBlank(message: 'Le prénom est obligatoire')]
    #[Assert\Length(
        min: 2,
        minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères'
    )]
    public ?string $firstName = null;

    #[Assert\NotBlank(message: 'Le nom est obligatoire')]
    #[Assert\Length(
        min: 2,
        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères'
    )]
    public ?string $lastName = null;

    #[Assert\NotBlank(message: 'L\'email est obligatoire')]
    #[Assert\Email(message: 'L\'email "{{ value }}" n\'est pas valide')]
    public ?string $email = null;

    public ?string $address = null;
}