<?php

namespace App\DataFixtures;

use App\Entity\Artist;
use App\Repository\ArtistRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ArtistFixture extends Fixture
{
    private ArtistRepository $repository;

    public function __construct(ArtistRepository $repository)
    {
        $this->repository = $repository;
    }

    public function load(ObjectManager $manager): void
    {
        for ($i = 0; $i <= 10; $i++) {
            $artist = self::factory($i % 2);
            $this->repository->save($artist);
        }
    }

    public static function factory(bool $setDisplayName = true): Artist
    {
        $faker = Factory::create();
        $artist = new Artist($faker->firstName(), $faker->lastName());
        $artist->setUpdatedAt($faker->dateTime());
        if ($setDisplayName) {
            $artist->setDisplayName($faker->company());
        }
        $artist->setAbout($faker->realText(1000));
        $artist->setContactAddressStreet($faker->streetName());
        $artist->setContactAddressNumber($faker->buildingNumber());
        $artist->setContactAddressZip($faker->numberBetween(1000, 9999));
        $artist->setContactAddressCity($faker->city());
        $artist->setContactAddressCountry($faker->countryCode());
        $artist->setContactPhoneHome($faker->phoneNumber());
        $artist->setContactPhoneMobile($faker->phoneNumber());
        $artist->setMail($faker->email());
        $numberOfWorks = rand(1, 15);
        for ($i = 0; $i <= $numberOfWorks; $i++) {
            $artist->addWork(WorkFixture::factory());
        }
        $numberOfPhotos = rand(1, 5);
        for ($i = 0; $i <= $numberOfPhotos; $i++) {
            $artist->addPhoto(PhotoFixture::factory());
        }
        unset($faker);
        return $artist;
    }
}
