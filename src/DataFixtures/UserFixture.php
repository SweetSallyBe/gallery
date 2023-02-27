<?php

namespace App\DataFixtures;

use App\Entity\ApiToken;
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
        $admin = self::factoryAdminUser($this->passwordHasher);
        $this->repository->save($admin);
        $front = self::factoryFrontUser($this->passwordHasher);
        $this->repository->save($front);
        for ($i = 0; $i <= 10; $i++) {
            $user = self::factory($this->passwordHasher);
            $this->repository->save($user);
        }
    }

    public static function factory(UserPasswordHasher $hasher, bool $addAdminRole = false): User
    {
        return self::createUser($hasher, $addAdminRole, false);
    }

    public static function factoryAdminUser(UserPasswordHasher $hasher): User
    {
        return self::createUser($hasher, true, false);
    }

    public static function factoryFrontUser(UserPasswordHasher $hasher): User
    {
        return self::createUser($hasher, false, true);
    }

    private static function createUser(UserPasswordHasher $hasher, bool $addAdminRole, bool $createFrontUser): User
    {
        $faker = Factory::create();
        $user = new User();
        $user->setEmail(
            ($createFrontUser) ? 'front@sweetsally.be' : (($addAdminRole) ? 'tim.brouckaert@gmail.com' : $faker->email())
        );
        $user->setCreatedAt(new \DateTime());
        $user->setUpdatedAt($faker->dateTime());
        $user->addRole(User::ROLE_USER);
        if ($addAdminRole) {
            $user->addRole(User::ROLE_ADMIN);
        }
        if ($createFrontUser) {
            $user->addRole(User::ROLE_FRONT);
        }
        $password = ($createFrontUser) ? 'FRONT_PASSWORD' : 'SECRET_PASSWORD';
        $encryptedPassword = $hasher->hashPassword($user, $password);
        $user->setPassword($encryptedPassword);
        $apiToken = new ApiToken($user);
        $token = ($createFrontUser)
            ? 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa'
            : 'MY_SECRET_TOKEN';
        $apiToken->setToken($token);
        $user->addApiToken($apiToken);

        return $user;
    }
}
