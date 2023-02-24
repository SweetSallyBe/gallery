<?php

namespace App\DataFixtures;

use App\Entity\Photo;
use App\Repository\PhotoRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PhotoFixture extends Fixture
{
    private PhotoRepository $repository;

    public function __construct(PhotoRepository $repository)
    {
        $this->repository = $repository;
    }

    public static function getPhotoPath(): string|false
    {
        $dir = ($_ENV['APP_ENV'] === 'test')
            ? realpath(__DIR__ . '/../../public/uploads/works-test')
            : realpath(__DIR__ . '/../../public/uploads/works');
        if ($dir) {
            return $dir . '/';
        }
        return false;
    }

    public function load(ObjectManager $manager): void
    {
        //for ($i = 0; $i <= 10; $i++) {
        //    $artist = self::factory();
        //    $this->repository->save($artist);
        //}
    }

    public static function factory(): Photo
    {
        $faker = Factory::create();
        $photo = new Photo($faker->realText());
        $photo->setDescription($faker->realText(500));
        $photo->setImage($faker->image(self::getPhotoPath(), 800, 600, 'art', false));
        $photo->setUpdatedAt(new \DateTime());
        unset($faker);
        return $photo;
    }
}
