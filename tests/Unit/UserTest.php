<?php

namespace App\Tests\Unit;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Entity\User;

class UserTest extends KernelTestCase
{
    public function getUser(): User
    {
        $email = sprintf('abdallah.sow+%s@gmail.com', uniqid());

        return (new User())
            ->setFirstname("Grand")
            ->setLastname("laye")
            ->setEmail($email)
            ->setPassword("laye12345")
            ->setAddress("Paris")
            ->setRoles(["ROLE_ADMIN", "ROLE_USER"])
            ->setCreatedAt(new \DateTimeImmutable("now"));
    }

    public function testEntityIsValid(): void
    {
        self::bootKernel();
        $container =static::getContainer();
       
        $user = $this->getUser();
        $errors = $container->get('validator')->validate($user);
        $this->assertCount(0, $errors, "L'entité User doit être valide.");
    }

    public function testInvalidFirstname(): void
    {
        self::bootKernel();
        $container =static::getContainer();
   
        $user = $this->getUser();
        $user->setFirstname("");
        $errors = $container->get('validator')->validate($user);
        $this->assertCount(1, $errors, "Le prénom ne doit pas être vide et doit comporter au moins 2 caractères.");
    }
}