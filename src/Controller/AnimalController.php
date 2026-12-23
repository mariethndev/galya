<?php

namespace App\Controller;

use App\Repository\ChienRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
    public function index(ChienRepository $chienRepository): Response
    {
        // On compte les chiens disponibles et publiés en BDD
        $nombreChiens = $chienRepository->count([
            'disponible' => true,
            'publie' => true,
        ]);

        // On transmet le nombre de chiens au template Twig
        return $this->render('animal/index.html.twig', [
            'nombreChiens' => $nombreChiens,
        ]);
    }

    // Page des chiens disponibles à l'adoption
    #[Route('/animal/chiens', name: 'app_chiens')]
    public function chiens(Request $request, ChienRepository $chienRepository): Response
    {
        $sexe = $request->query->get('sexe') ?: null;
        $taille = $request->query->get('taille') ?: null;
        $urgence = $request->query->getBoolean('urgence');
        $compatibleChats = $request->query->getBoolean('chats');
        $compatibleEnfants = $request->query->getBoolean('enfants');

        // On récupère les chiens disponibles selon les filtres sélectionnés
        $chiens = $chienRepository->findByFilters(
            $sexe,
            $taille,
            $urgence,
            $compatibleChats,
            $compatibleEnfants
        );

        // On transmet les chiens et les filtres au template Twig
        return $this->render('animal/chiens.html.twig', [
            'chiens' => $chiens,
            'filtres' => [
                'sexe' => $sexe,
                'taille' => $taille,
                'urgence' => $urgence,
                'chats' => $compatibleChats,
                'enfants' => $compatibleEnfants,
            ],
        ]);
    }

    // Page de présentation individuelle d'un chien
    #[Route('/animal/chiens/{id}', name: 'app_chien_detail', requirements: ['id' => '\d+'])]
    public function ficheChien(int $id, ChienRepository $chienRepository): Response
    {
        // On récupère le chien correspondant à l'identifiant de l'URL
        $chien = $chienRepository->findOneBy([
            'id' => $id,
            'disponible' => true,
            'publie' => true,
        ]);

        // Si le chien n'existe pas, n'est pas publié
        // ou n'est plus disponible, on retourne une erreur 404
        if (!$chien) {
            throw $this->createNotFoundException(
                'Ce chien est introuvable.'
            );
        }

        // On transmet les informations du chien au template Twig
        return $this->render('animal/ficheChien.html.twig', [
            'chien' => $chien,
        ]);
    }
}