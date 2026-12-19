<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AnimalController extends AbstractController
{

    #[Route('/accueil', name: 'app_accueil')]
    public function accueil():Response{
        return $this->render('accueil.html.twig');
    }

    #[Route('/footer', name: 'app_footer')]
    public function footer(): Response {
        return $this->render('footer.html.twig');
    }

    #[Route('/animal', name: 'app_animal')]
    public function index(): Response
    {
         return $this->render('animal/index.html.twig');
    }

    #[Route('/chiens', name: 'app_chiens')]
    public function chiens(): Response {
        return $this->render('animal/chiens.html.twig');
    }
}
