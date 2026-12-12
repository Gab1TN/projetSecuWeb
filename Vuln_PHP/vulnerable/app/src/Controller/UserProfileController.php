<?php

namespace App\Controller;

use App\Repository\AtelierRepository;
use App\Repository\InscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\ImageType;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class UserProfileController extends AbstractController
{
    #[Route('/student/user-profile/{id}', name: 'user-profile')]

    public function index(
        InscriptionRepository $inscriptionRepository, 
        $id, 
        Request $request, 
        #[Autowire('%kernel.project_dir%/public/uploads/images')] string $imagesDirectory,
        EntityManagerInterface $em
    ): Response
    {
        $inscription = $inscriptionRepository->find($id);

        // Correction IDOR : l'inscription consultee doit appartenir a l'utilisateur connecte
        if (!$inscription || $inscription->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException("Accès refusé.");
        }

        $form = $this->createForm(ImageType::class);
        $form->handleRequest($request);
        
        $originalFilename = $request->cookies->get('image');

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            // Correction upload : nom de fichier aleatoire + extension derivee du type reel (jamais du nom fourni par le client)
            $newFilename = bin2hex(random_bytes(8)) . '.' . ($imageFile->guessExtension() ?: 'img');

            $this->getUser()->setImageFilename($newFilename);

            try {
                $imageFile->move($imagesDirectory, $newFilename);
            } catch (FileException $e) {
                // ... handle exception if something happens during file upload
            }

            $em->flush();

            return $this->redirectToRoute('user-profile', ['id' => $inscription->getId()]);
        }

        return $this->render('user-profile/index.html.twig', [
            'inscription' => $inscription,
            'form' => $form,
        ]);
    }

}
