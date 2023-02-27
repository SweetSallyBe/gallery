<?php

namespace App\DataFixtures;

use App\Entity\Work;
use App\Repository\WorkRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class WorkFixture extends Fixture
{
    private WorkRepository $repository;

    public function __construct(WorkRepository $repository)
    {
        $this->repository = $repository;
    }

    public function load(ObjectManager $manager): void
    {
        //for ($i = 0; $i <= 10; $i++) {
        //    $artist = self::factory();
        //    $this->repository->save($artist);
        //}
    }

    public static function factory(): Work
    {
        $faker = Factory::create();
        $work = new Work($faker->text());
        $work->setDescription($faker->realText());
        $work->setPrice($faker->randomFloat(2, 0, 9999999));
        $work->setUpdatedAt($faker->dateTime());
        $numberOfPhotos = rand(1, 10);
        for ($i = 0; $i <= $numberOfPhotos; $i++) {
            $work->addPhoto(PhotoFixture::factory());
        }
        unset($faker);
        return $work;
    }
}
