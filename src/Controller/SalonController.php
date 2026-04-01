<?php
// src/Controller/SalonController.php

namespace App\Controller;

use App\Entity\Salon;
use App\Form\SalonType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity; // 💡 IMPORT IMPORTANT
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use App\Repository\SalonRepository;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SalonController extends AbstractController
{
    /**
     * Route pour créer un nouveau salon
     */
    #[Route('/salon/nouveau', name: 'app_salon_new')]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $salon = new Salon();
        $form = $this->createForm(SalonType::class, $salon);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            // 1. Le slug classique
            $slug = $slugger->slug($salon->getNom())->lower();
            $salon->setSlug($slug);

            // ✨ 2. GESTION DE L'AVATAR
            /** @var UploadedFile $avatarFile */
            $avatarFile = $form->get('avatarUpload')->getData();
            if ($avatarFile) {
                $originalFilename = pathinfo($avatarFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$avatarFile->guessExtension();

                try {
                    // On déplace le fichier dans le dossier public/uploads/salons
                    $avatarFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/salons',
                        $newFilename
                    );
                    $salon->setAvatar($newFilename); // On sauvegarde le nom en BDD
                } catch (FileException $e) {
                    // Gérer l'erreur si besoin
                }
            }

            // ✨ 3. GESTION DE LA BANNIÈRE
            /** @var UploadedFile $bannerFile */
            $bannerFile = $form->get('bannerUpload')->getData();
            if ($bannerFile) {
                $originalFilename = pathinfo($bannerFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-banner-'.uniqid().'.'.$bannerFile->guessExtension();

                try {
                    $bannerFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/salons',
                        $newFilename
                    );
                    $salon->setBanner($newFilename);
                } catch (FileException $e) {
                    // Gérer l'erreur si besoin
                }
            }

            $em->persist($salon);
            $em->flush(); 

            return $this->redirectToRoute('app_salon_show', ['slug' => $salon->getSlug()]); 
        }

        return $this->render('salon/newsalon.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * Route pour afficher un salon spécifique
     */
    #[Route('/salon/{slug}', name: 'app_salon_show')]
        public function show(
            #[MapEntity(mapping: ['slug' => 'slug'])] Salon $salon,
            SalonRepository $salonRepository // 👈 1. On demande à Symfony le "chercheur" de salons
        ): Response {
            // On garde tes publications
            $publications = $salon->getPublications();

            // 👈 2. On récupère TOUS les salons pour remplir la sidebar
            $tousLesSalons = $salonRepository->findAll();

            return $this->render('salon/show.html.twig', [
                'salon' => $salon,
                'publications' => $publications,
                'salons' => $tousLesSalons, // 👈 3. On les envoie à Twig sous le nom "salons" !
            ]);
    }
}