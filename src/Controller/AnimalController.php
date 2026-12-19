<?php

namespace App\Controller;

use App\Repository\ChienRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AnimalController extends AbstractController
{
    // Page d'accueil
    #[Route('/accueil', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('accueil.html.twig');
    }

    // Pied de page
    #[Route('/footer', name: 'app_footer')]
    public function footer(): Response
    {
        return $this->render('footer.html.twig');
    }

    // Page de présentation des animaux
    #[Route('/animal', name: 'app_animal')]
    public function index(): Response
    {
        return $this->render('animal/index.html.twig');
    }

    // Page des chiens disponibles à l'adoption
    #[Route('/chiens', name: 'app_chiens')]
    public function chiens(ChienRepository $chienRepository): Response
    {
        // On récupère les chiens disponibles et publiés en BDD
        $chiens = $chienRepository->findBy([
            'disponible' => true,
            'publie' => true,
        ]);

        // On transmet les chiens au template Twig
        return $this->render('animal/chiens.html.twig', [
            'chiens' => $chiens,
        ]);
    }
}