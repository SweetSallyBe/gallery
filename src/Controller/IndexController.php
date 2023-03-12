<?php

namespace App\Controller;

use App\Repository\ArtistRepository;
use App\Repository\WorkRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class IndexController extends AbstractController
{
    //#[Route('/index', name: 'app_index')]
    //public function index(ArtistRepository $artistRepository): Response
    //{
    //    return $this->render('index/index.html.twig', [
    //        'artists' => $artistRepository->getAll(),
    //        'title'   => 'SweetSally\'s Gallery',
    //        'images'  => $this->getImages(),
    //    ]);
    //}

    #[Route('/', name: 'app_index')]
    public function index(ArtistRepository $artistRepository, WorkRepository $workRepository): Response
    {
        return $this->render('index/index.html.twig', [
            'title'     => 'Onze kunstenaars | Sally\'s Creative Makers',
            'pageTitle' => 'Sally\'s Creative Makers',
            'artists'   => $artistRepository->getAll(),
            'latest'    => $workRepository->getMostRecentWorks(3),
            'hottest'    => $artistRepository->getMostPopular()
        ]);
    }

    private function getImages()
    {
        return [
            ['src' => 'https://mdbcdn.b-cdn.net/img/new/slides/041.webp', 'alt' => 'Wild Landscape'],
            ['src' => 'https://mdbcdn.b-cdn.net/img/new/slides/042.webp', 'alt' => 'Camera'],
            ['src' => 'https://mdbcdn.b-cdn.net/img/new/slides/043.webp', 'alt' => 'Exotic Fruits'],
        ];
    }
}
