<?php

namespace App\Tests\Entity;

use App\Entity\Artist;
use Faker\Factory;
use PHPUnit\Framework\TestCase;

class ArtistTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
    }

    public function testCreation()
    {
        $faker = Factory::create();
        $artist = new Artist();
        $firstName = $faker->firstName();
        $lastName = $faker->lastName();
        $artist->setStartValues(['firstName' => $firstName, 'lastName' => $lastName]);
        $this->assertEquals($firstName, $artist->getFirstName());
        $this->assertEquals($lastName, $artist->getLastName());
        $this->assertEquals($lastName . ', ' . $firstName, $artist->getFullName());
        $displayName = $faker->company();
        $artist->setDisplayName($displayName);
        $this->assertEquals($displayName . ' - ' . $lastName . ', ' . $firstName, $artist->getFullName());
    }
}
