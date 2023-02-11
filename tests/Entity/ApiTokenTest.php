<?php

namespace App\Tests\Entity;

use App\DataFixtures\ApiTokenFixtures;
use App\DataFixtures\UserFixture;
use App\Entity\ApiToken;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;

class ApiTokenTest extends KernelTestCase
{
    private static UserPasswordHasher|null $passwordhasher;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$passwordhasher = self::getContainer()->get('security.user_password_hasher');
    }

    public function testCreation()
    {
        $user = UserFixture::factoryFrontUser(self::$passwordhasher);
        $apiToken = ApiTokenFixtures::factory($user);
        $this->assertInstanceOf(ApiToken::class, $apiToken);
        $this->assertIsString($apiToken->getToken());
        $this->assertInstanceOf(\DateTime::class, $apiToken->getExpiresAt());
        $this->assertGreaterThan($apiToken->getCreatedAt(), $apiToken->getExpiresAt());
        $this->assertInstanceOf(User::class, $apiToken->getUser());
    }
}
