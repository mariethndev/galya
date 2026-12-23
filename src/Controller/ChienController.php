<?php

namespace App\Controller;

use App\Entity\Chien;
use App\Form\ChienType;
use App\Repository\ChienRepository;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Toutes les routes commencent par /admin/chien
#[Route('/admin/chien')]

// Seuls les administrateurs peuvent accéder au CRUD
#[IsGranted('ROLE_ADMIN')]
final class ChienController extends AbstractController
{
    // ==========================
    // READ - Liste des chiens
    // ==========================

    #[Route(name: 'app_chien_index', methods: ['GET'])]
    public function index(ChienRepository $chienRepository): Response
    {
        // On récupère tous les chiens de la BDD,
        // même ceux qui ne sont pas publiés
        return $this->render('chien/index.html.twig', [
            'chiens' => $chienRepository->findAll(),
        ]);
    }

    // ==========================
    // CREATE - Ajouter un chien
    // ==========================

    #[Route('/new', name: 'app_chien_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Création d'un nouvel objet Chien
        $chien = new Chien();

        // Création du formulaire
        $form = $this->createForm(ChienType::class, $chien);

        // Récupération des données envoyées par le formulaire
        $form->handleRequest($request);

        // Vérification de la soumission et de la validité
        if ($form->isSubmitted() && $form->isValid()) {

            // Gestion de la photographie
            if ($this->uploadImage($form, $chien)) {

                // Préparation de l'enregistrement
                $entityManager->persist($chien);

                // Enregistrement en BDD
                $entityManager->flush();

                // Message de confirmation
                $this->addFlash(
                    'success',
                    $chien->getNom() . ' a été ajouté avec succès.'
                );

                // Redirection vers la liste des chiens
                return $this->redirectToRoute(
                    'app_chien_index',
                    [],
                    Response::HTTP_SEE_OTHER
                );
            }
        }

        return $this->render('chien/new.html.twig', [
            'chien' => $chien,
            'form' => $form,
        ]);
    }

    // ==========================
    // READ - Consulter un chien
    // ==========================

    #[Route('/{id}', name: 'app_chien_show', methods: ['GET'])]
    public function show(Chien $chien): Response
    {
        // Symfony récupère automatiquement le chien
        // correspondant à l'identifiant de l'URL
        return $this->render('chien/show.html.twig', [
            'chien' => $chien,
        ]);
    }

    // ==========================
    // UPDATE - Modifier un chien
    // ==========================

    #[Route('/{id}/edit', name: 'app_chien_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Chien $chien,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Création du formulaire prérempli
        $form = $this->createForm(ChienType::class, $chien);

        // Récupération des données modifiées
        $form->handleRequest($request);

        // Vérification du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Gestion de la nouvelle photographie
            if ($this->uploadImage($form, $chien)) {

                // Mise à jour automatique de la date de modification
                $chien->setUpdatedAt(new \DateTimeImmutable());

                // Enregistrement des modifications en BDD
                $entityManager->flush();

                // Message de confirmation
                $this->addFlash(
                    'success',
                    'La fiche de ' . $chien->getNom()
                    . ' a été modifiée avec succès.'
                );

                return $this->redirectToRoute(
                    'app_chien_index',
                    [],
                    Response::HTTP_SEE_OTHER
                );
            }
        }

        return $this->render('chien/edit.html.twig', [
            'chien' => $chien,
            'form' => $form,
        ]);
    }

    // ==========================
    // DELETE - Supprimer un chien
    // ==========================

    #[Route('/{id}', name: 'app_chien_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Chien $chien,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Vérification du jeton CSRF avant suppression
        if ($this->isCsrfTokenValid(
            'delete' . $chien->getId(),
            $request->getPayload()->getString('_token')
        )) {
            // Récupération du nom avant suppression
            $nomChien = $chien->getNom();

            // Préparation de la suppression
            $entityManager->remove($chien);

            // Exécution de la suppression en BDD
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash(
                'success',
                $nomChien . ' a été supprimé avec succès.'
            );

        } else {

            // Message d'erreur si le jeton CSRF est invalide
            $this->addFlash(
                'error',
                'La suppression a échoué. Jeton de sécurité invalide.'
            );
        }

        return $this->redirectToRoute(
            'app_chien_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }

    // ==========================
    // UPLOAD - Gestion des images
    // ==========================

    private function uploadImage(
        FormInterface $form,
        Chien $chien
    ): bool
    {
        // Récupération du fichier envoyé depuis le formulaire
        /** @var UploadedFile|null $imageFile */
        $imageFile = $form->get('image')->getData();

        // Si aucune nouvelle image n'est sélectionnée,
        // on conserve l'image existante
        if ($imageFile === null) {
            return true;
        }

        // Détermination de l'extension selon le contenu du fichier
        $extension = $imageFile->guessExtension();

        // Vérification des extensions autorisées
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {

            $form->get('image')->addError(
                new FormError('Le format de cette image est invalide.')
            );

            return false;
        }

        // Génération d'un nom de fichier unique
        $nouveauNomImage = bin2hex(random_bytes(16))
            . '.'
            . $extension;

        // Chemin vers le dossier des photographies
        $dossierImages = $this->getParameter('kernel.project_dir')
            . '/public/images/chiens';

        try {

            // Déplacement du fichier dans le dossier du projet
            $imageFile->move(
                $dossierImages,
                $nouveauNomImage
            );

            // Enregistrement du nom de l'image dans l'objet Chien
            $chien->setImage($nouveauNomImage);

            return true;

        } catch (FileException $exception) {

            // Affichage d'une erreur dans le formulaire
            $form->get('image')->addError(
                new FormError(
                    'Une erreur est survenue pendant le téléchargement de la photographie.'
                )
            );

            return false;
        }
    }
}