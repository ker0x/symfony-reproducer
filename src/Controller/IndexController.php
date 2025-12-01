<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route('/', name: 'app_index')]
class IndexController extends AbstractController
{
    public function __invoke(HttpClientInterface $exampleClient,): Response
    {
        $response = $exampleClient->request('GET', '/posts');

        return new JsonResponse($response->getContent());
    }
}
