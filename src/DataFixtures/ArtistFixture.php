<?php

namespace App\DataFixtures;

use App\Entity\Artist;
use App\Repository\ArtistRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ArtistFixture extends Fixture
{
    const ARTIST_DEFAULT_LASTNAME = 'Brouckaert';
    const ARTIST_DEFAULT_FIRST_NAME = 'Tim';
    const ARTIST_DEFAULT_DISPLAYNAME = 'SweetSally';
    private ArtistRepository $repository;

    public function __construct(ArtistRepository $repository)
    {
        $this->repository = $repository;
    }

    public function load(ObjectManager $manager): void
    {
        $artist = self::factory(1, true);
        $this->repository->save($artist);
        for ($i = 0; $i <= 5; $i++) {
            $artist = self::factory($i % 2);
            $this->repository->save($artist);
        }
    }

    public static function factory(bool $setDisplayName = true, bool $createDefault = false): Artist
    {
        $faker = Factory::create();
        $artist = new Artist(
            ($createDefault) ? self::ARTIST_DEFAULT_FIRST_NAME : $faker->firstName(),
            ($createDefault) ? self::ARTIST_DEFAULT_LASTNAME : $faker->lastName()
        );
        $artist->setUpdatedAt($faker->dateTime());
        if ($setDisplayName) {
            $artist->setDisplayName(($createDefault) ? self::ARTIST_DEFAULT_DISPLAYNAME : $faker->company());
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
        $numberOfWorks = rand(1, 4);
        for ($i = 0; $i <= $numberOfWorks; $i++) {
            $artist->addWork(WorkFixture::factory());
        }
        $numberOfPhotos = rand(1, 2);
        for ($i = 0; $i <= $numberOfPhotos; $i++) {
            $artist->addPhoto(PhotoFixture::factory());
        }
        unset($faker);
        return $artist;
    }
}
