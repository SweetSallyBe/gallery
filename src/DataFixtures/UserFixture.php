<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixture extends Fixture
{
    private UserRepository $repository;
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher, UserRepository $repository)
    {
        $this->repository = $repository;
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        for ($i = 0; $i <= 10; $i++) {
            $user = self::factory($this->passwordHasher, $i % 2);
            $this->repository->save($user);
        }
    }

    public static function factory(UserPasswordHasher $hasher, bool $addAdminRole = false): User
    {
        $faker = Factory::create();
        $user = new User();
        $user->setEmail($faker->email());
        $user->setCreatedAt($faker->dateTime());
        $user->setUpdatedAt($faker->dateTime());
        $user->addRole(User::ROLE_USER);
        if ($addAdminRole) {
            $user->addRole(User::ROLE_ADMIN);
        }
        $password = 'SECRET_PASSWORD';
        $encryptedPassword = $hasher->hashPassword($user, $password);
        $user->setPassword($encryptedPassword);

        return $user;
    }
}
