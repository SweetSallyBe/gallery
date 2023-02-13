<?php

namespace App\Tests\Repository;

use App\DataFixtures\UserFixture;
use App\Entity\ApiToken;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Tests\AbstractCustomTest;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;

class UserRepositoryTest extends AbstractCustomTest
{
    private static UserRepository|null $repository;
    private static UserPasswordHasher|null $passwordhasher;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$repository = self::getContainer()->get(UserRepository::class);
        self::$passwordhasher = self::getContainer()->get('security.user_password_hasher');
        self::loadFixtures([UserFixture::class]);
    }

    public static function tearDownAfterClass(): void
    {
        self::truncateEntities([User::class, ApiToken::class]);
    }

    public function testGetAll()
    {
        $results = self::$repository->getAll();
        $this->assertIsArray($results);
        foreach ($results as $result) {
            $this->assertInstanceOf(User::class, $result);
        }
    }

    public function testSave()
    {
        $user = UserFixture::factory(self::$passwordhasher);
        self::$repository->save($user);
        $this->assertGreaterThan(0, $user->getId());
        $this->assertIsString($user->getEmail());
        $this->assertIsArray($user->getRoles());
        $this->assertContains(User::ROLE_USER, $user->getRoles());
    }

    public function testFind()
    {
        $user = self::$repository->find(1);
        $this->assertInstanceOf(User::class, $user);
    }

    public function testUpdate()
    {
        $user = self::$repository->find(2);
        $user->setEmail('New.email@domain.com');
        $getDate = $user->getUpdatedAt();
        self::$repository->save($user);
        $getDateAfter = $user->getUpdatedAt();
        $this->assertGreaterThanOrEqual($getDate, $getDateAfter);
    }

    public function testDelete()
    {
        $user = self::$repository->find(2);
        self::$repository->delete($user);
        $userNew = self::$repository->find(2);
        $this->assertNull($userNew);
    }

    /**
     * @dataProvider dataProviderEmailAndApiToken
     */
    public function testFindByEmailAndApiToken(string $email, string $apiToken, bool $userFound)
    {
        $user = self::$repository->findByEmailAndApiToken($email, $apiToken);
        if ($userFound) {
            $this->assertInstanceOf(User::class, $user);
        } else {
            $this->assertNull($user);
        }
    }

    private function dataProviderEmailAndApiToken(): array
    {
        return [
            ['front@sweetsally.be',
             'MY_SECRET_TOKEN',
             true],
            ['mailadres@sweetsally.be',
             '48917b430e5a41bda52cfdb3271d7bfc7719424ea8bffea75bcde66bda8f31d4100c3146cfb1f395bab6e35d2d342b70bbdffe717bf116f168615f329a143358-1676230107',
             false],
            ['front@sweetsally.be',
             'invalidtoken',
             false],
        ];
    }

}
