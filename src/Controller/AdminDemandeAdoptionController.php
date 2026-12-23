<?php

namespace App\Controller;

use App\Entity\DemandeAdoption;
use App\Repository\DemandeAdoptionRepository;
use App\Service\CompatibiliteAdoptionService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Toutes les routes commencent par /admin/demandes

#[Route('/admin/demandes')]

// Accès réservé aux administrateurs

#[IsGranted('ROLE_ADMIN')]
final class AdminDemandeAdoptionController extends AbstractController
{
    // ==========================
    // Liste des statuts autorisés
    // ==========================

    private const STATUTS = [
        'EN_ATTENTE' => 'En attente',
        'EN_COURS' => 'En cours d’étude',
        'ACCEPTEE' => 'Acceptée',
        'REFUSEE' => 'Refusée',
    ];

    // ==========================
    // Liste des demandes d'adoption
    // ==========================

    #[Route(
        name: 'app_admin_demande_adoption',
        methods: ['GET']
    )]
    public function index(
        DemandeAdoptionRepository $demandeAdoptionRepository
    ): Response
    {
        // Récupération des demandes
        // de la plus récente à la plus ancienne

        $demandes = $demandeAdoptionRepository->findBy(
            [],
            [
                'createdAt' => 'DESC',
                'id' => 'DESC',
            ]
        );

        // Nombre total de demandes

        $totalDemandes = count($demandes);

        // Nombre de demandes en attente

        $demandesEnAttente = $demandeAdoptionRepository->count([
            'statut' => 'EN_ATTENTE',
        ]);

        // Nombre de demandes en cours d'étude

        $demandesEnCours = $demandeAdoptionRepository->count([
            'statut' => 'EN_COURS',
        ]);

        // Nombre de demandes acceptées

        $demandesAcceptees = $demandeAdoptionRepository->count([
            'statut' => 'ACCEPTEE',
        ]);

        // Nombre de demandes refusées

        $demandesRefusees = $demandeAdoptionRepository->count([
            'statut' => 'REFUSEE',
        ]);

        // Affichage du tableau de bord

        return $this->render(
            'admin_demande_adoption/index.html.twig',
            [
                'demandes' => $demandes,
                'totalDemandes' => $totalDemandes,
                'demandesEnAttente' => $demandesEnAttente,
                'demandesEnCours' => $demandesEnCours,
                'demandesAcceptees' => $demandesAcceptees,
                'demandesRefusees' => $demandesRefusees,
                'statuts' => self::STATUTS,
            ]
        );
    }

    // ==========================
    // Consultation d'une demande
    // ==========================

    #[Route(
        '/{id}',
        name: 'app_admin_demande_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function show(
        DemandeAdoption $demande,
        CompatibiliteAdoptionService $compatibiliteService
    ): Response
    {
        // Récupération du chien concerné

        $chien = $demande->getChien();

        // Analyse automatique de la compatibilité
        // entre les besoins du chien et le demandeur

        $analyse = $compatibiliteService->analyser($demande);

        // Transmission des données à Twig

        return $this->render(
            'admin_demande_adoption/show.html.twig',
            [
                'demande' => $demande,
                'chien' => $chien,
                'statuts' => self::STATUTS,
                'analyse' => $analyse,
            ]
        );
    }

    // ==========================
    // Modification du statut
    // ==========================

    #[Route(
        '/{id}/statut',
        name: 'app_admin_demande_statut',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function modifierStatut(
        Request $request,
        DemandeAdoption $demande,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Vérification du jeton CSRF

        if (!$this->isCsrfTokenValid(
            'statut_demande_' . $demande->getId(),
            $request->request->getString('_token')
        )) {
            $this->addFlash(
                'error',
                'Jeton de sécurité invalide. Veuillez réessayer.'
            );

            return $this->redirectToRoute(
                'app_admin_demande_show',
                ['id' => $demande->getId()],
                Response::HTTP_SEE_OTHER
            );
        }

        // Récupération du statut sélectionné

        $nouveauStatut = $request->request->getString('statut');

        // Vérification du statut envoyé

        if (!array_key_exists($nouveauStatut, self::STATUTS)) {

            $this->addFlash(
                'error',
                'Le statut sélectionné est invalide.'
            );

            return $this->redirectToRoute(
                'app_admin_demande_show',
                ['id' => $demande->getId()],
                Response::HTTP_SEE_OTHER
            );
        }

        // Vérification si le statut est déjà appliqué

        if ($demande->getStatut() === $nouveauStatut) {

            $this->addFlash(
                'warning',
                'Cette demande possède déjà ce statut.'
            );

            return $this->redirectToRoute(
                'app_admin_demande_show',
                ['id' => $demande->getId()],
                Response::HTTP_SEE_OTHER
            );
        }

        // Modification du statut

        $demande->setStatut($nouveauStatut);

        // Mise à jour de la date de modification

        $demande->setUpdatedAt(new \DateTimeImmutable());

        // Enregistrement en base de données

        $entityManager->flush();

        // Message de confirmation

        $this->addFlash(
            'success',
            sprintf(
                'La demande d’adoption concernant %s est désormais au statut « %s ».',
                $demande->getChien()->getNom(),
                self::STATUTS[$nouveauStatut]
            )
        );

        // Redirection vers le dossier du demandeur

        return $this->redirectToRoute(
            'app_admin_demande_show',
            ['id' => $demande->getId()],
            Response::HTTP_SEE_OTHER
        );
    }
}