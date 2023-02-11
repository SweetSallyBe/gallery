<?php

namespace App\DataFixtures;

use App\Entity\ApiToken;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ApiTokenFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
    }

    public static function factory(User $user): ApiToken
    {
        $faker = Factory::create();
        $apiToken = new ApiToken($user);
        unset($faker);
        return $apiToken;
    }
}
