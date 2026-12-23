<?php

namespace App\Controller;

use App\Entity\Chien;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class FavorisController extends AbstractController
{
    #[Route('/favoris', name: 'app_favoris')]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('favoris/index.html.twig', [
            'chiens' => $user->getFavoris(),
        ]);
    }

    #[Route('/favoris/toggle/{id}', name: 'app_favoris_toggle', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function toggle(Chien $chien, Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($this->isCsrfTokenValid('favori_' . $chien->getId(), $request->request->get('_token'))) {
            if ($user->getFavoris()->contains($chien)) {
                $user->removeFavori($chien);
            } else {
                $user->addFavori($chien);
            }

            $em->flush();
        }

        // Redirige vers la page précédente (catalogue, fiche chien ou favoris)
        $referer = $request->headers->get('referer');

        return $this->redirect($referer ?: $this->generateUrl('app_favoris'));
    }
}