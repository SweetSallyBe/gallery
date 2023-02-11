<?php

namespace App\Tests\Entity;

use App\DataFixtures\UserFixture;
use App\Entity\ApiToken;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;

class UserTest extends KernelTestCase
{
    private static UserPasswordHasher|null $passwordhasher;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$passwordhasher = self::getContainer()->get('security.user_password_hasher');
    }

    public function testCreation()
    {
        $user = UserFixture::factory(self::$passwordhasher);
        $this->assertIsString($user->getEmail());
        $this->assertIsArray($user->getRoles());
        $this->assertContains(User::ROLE_USER, $user->getRoles());
        $this->assertInstanceOf(\DateTime::class, $user->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $user->getUpdatedAt());
        $this->assertIsString($user->getEmail());
        $this->assertIsIterable($user->getApiTokens());
        $this->assertGreaterThanOrEqual(1, $user->getApiTokens()->count());
        foreach ($user->getApiTokens() as $apiToken) {
            $this->assertInstanceOf(ApiToken::class, $apiToken);
        }
        $this->expectException(\Exception::class);
        $user->addRole('Jibberish');
    }

    public function testCreateFrontUser()
    {
        $user = UserFixture::factoryFrontUser(self::$passwordhasher);
        $this->assertEquals('front@sweetsally.be', $user->getEmail());
        $this->assertContains(User::ROLE_FRONT, $user->getRoles());
    }
}
