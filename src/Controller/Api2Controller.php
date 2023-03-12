<?php

namespace App\Controller;

use ApiPlatform\Metadata\ApiResource;
use App\Service\UrlGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api2')]
#[ApiResource]
class Api2Controller extends AbstractController
{
    #[Route('/get-url/{path}/{id}', name: 'app_api2_get-url')]
    public function getUrl(string $path, string $id, UrlGenerator $urlGenerator): Response
    {
        $decodedPath = base64_decode($path);
        $decodedSlug = explode('/', base64_decode($id));
        return new JsonResponse(
            [
                'url' => $urlGenerator->generateUrl($decodedPath, $decodedSlug),
            ]
        );
    }
}
