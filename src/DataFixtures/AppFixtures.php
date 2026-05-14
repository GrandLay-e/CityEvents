<?php

namespace App\DataFixtures;

use Faker\Factory;
use App\Entity\User;
use App\Entity\Event;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ){}

    public function load(ObjectManager $manager): void
    {

        $faker = Factory::create("fr_FR");
        $categories = [
            'Musique' => '#590941',
            'Art' => '#091859',
            'Technologie' =>'#093d59',
            'Science' =>'#095951',
            'Sport' => '#095914',
            'Culture' =>'#594909',
            'Gastronomie' =>'#592509'
        ];
        $categoryEntities = [];
        foreach ($categories as $catName => $catColor) {
            $category = new Category();
            $category->setLabel($catName);
            $category->setColor($catColor);
            $manager->persist($category);
            $categoryEntities[] = $category;
        }

        $users = [];
        for($i = 1; $i <= 15; $i++){
            $user = new User();
            $user->setFirstName($faker->firstName());
            $user->setLastName($faker->lastName());
            $user->setAddress($faker->address());
            $user->setEmail(strtolower($user->getFirstname()) . '.' . strtolower($user->getLastname()) . '@cityevents.fr');
            $user->setPassword($this->passwordHasher->hashPassword($user, $user->getFirstname().'123!'));
            $user->setRoles(['ROLE_USER']);
            $user->setCreatedAt(new \DateTimeImmutable());

            $users[] = $user;
            $manager->persist($user);
        }

        $admin = new User();
        $admin->setFirstName('Admin');
        $admin->setLastName('Admin');
        $admin->setAddress('Plaisir');
        $admin->setEmail('admin@gmail.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin123!'));
        $admin->setRoles(['ROLE_USER','ROLE_ADMIN']);
        $admin->setCreatedAt(new \DateTimeImmutable());

        $users[] = $admin;
        $manager->persist($admin);

        for($i = 1; $i <= 30; $i++){
            $title = $faker->sentence(5);
            $description = $faker->paragraph(5);
            $city = $faker->city();
            $location = $faker->numberBetween(1,50) . ', ' . $faker->streetName() . ', ' . $city;
            $start_date = $faker->dateTimeBetween('+1 day', '+3 months');
            $end_date = $faker->dateTimeBetween($start_date, '+3 months');
            $category = $categoryEntities[array_rand($categoryEntities)];
            $capacity = rand(5, 100);
            $creator = $users[array_rand($users)];

            $event = new Event();
            $event = $event->createEvent($title, $description, $location, $city, $start_date, $end_date, $capacity, $creator, $category);
            $manager->persist($event);
        }
        
        $manager->flush();
    }
}
