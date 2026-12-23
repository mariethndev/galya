<?php

namespace App\Controller;

use App\Entity\DemandeAdoption;
use App\Form\DemandeAdoptionType;
use App\Repository\ChienRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DemandeAdoptionController extends AbstractController
{
    // ==========================
    // Formulaire de demande d'adoption
    // ==========================

    #[Route(
        '/form-contact/{id}',
        name: 'app_demande_adoption',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function contact(
        int $id,
        Request $request,
        ChienRepository $chienRepository,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Récupération du chien sélectionné
        // uniquement s'il est publié et disponible

        $chien = $chienRepository->findOneBy([
            'id' => $id,
            'publie' => true,
            'disponible' => true,
        ]);

        // Vérification de l'existence et de la disponibilité du chien

        if (!$chien) {
            throw $this->createNotFoundException(
                'Ce chien est introuvable ou indisponible à l’adoption.'
            );
        }

        // Création d'une nouvelle demande d'adoption

        $demandeAdoption = new DemandeAdoption();

        // Association automatique du chien à la demande

        $demandeAdoption->setChien($chien);

        // Création du formulaire Symfony

        $form = $this->createForm(
            DemandeAdoptionType::class,
            $demandeAdoption,
            [
                'csrf_token_id' => 'demande_adoption_' . $chien->getId(),
            ]
        );

        // Récupération des données envoyées par le visiteur

        $form->handleRequest($request);

        // Vérification de la soumission et de la validité

        if ($form->isSubmitted() && $form->isValid()) {

            // Définition du statut initial

            $demandeAdoption->setStatut('EN_ATTENTE');

            // Préparation de l'enregistrement

            $entityManager->persist($demandeAdoption);

            // Enregistrement en base de données

            $entityManager->flush();

            // Conservation temporaire du nom du chien
            // pour la page de confirmation

            $this->addFlash(
                'adoption_confirmation',
                $chien->getNom()
            );

            // Redirection vers la page de confirmation

            return $this->redirectToRoute(
                'app_adoption_confirmation',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        // Affichage du formulaire de contact

        return $this->render('demande_adoption/index.html.twig', [
            'chien' => $chien,
            'form' => $form,
        ]);
    }

    // ==========================
    // Confirmation de la demande
    // ==========================

    #[Route(
        '/adoption/confirmation',
        name: 'app_adoption_confirmation',
        methods: ['GET']
    )]
    public function confirmation(Request $request): Response
    {
        // Récupération du nom du chien après validation
        // de la demande d'adoption

        $messages = $request->getSession()
            ->getFlashBag()
            ->get('adoption_confirmation');

        // Empêcher l'accès direct à la confirmation
        // sans avoir effectué de demande

        if (empty($messages)) {
            return $this->redirectToRoute('app_chiens');
        }

        // Récupération du nom du chien

        $nomChien = end($messages);

        // Affichage de la page de confirmation

        return $this->render(
            'demande_adoption/confirmation.html.twig',
            [
                'nomChien' => $nomChien,
            ]
        );
    }
}