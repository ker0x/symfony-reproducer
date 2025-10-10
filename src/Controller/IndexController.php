<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\CredentialsType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'app_index')]
class IndexController extends AbstractController
{

    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CredentialsType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            dd($form->getData());
        }

        return $this->render('index.html.twig', [
            'form' => $form,
        ]);
    }
}
