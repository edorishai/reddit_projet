<?php

namespace App\Controller;

use App\Repository\PublicationRepository;
use App\Repository\SalonRepository; // 1. On importe le SalonRepository ✨
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(
        PublicationRepository $publicationRepository, 
        SalonRepository $salonRepository // 2. On demande à Symfony de nous le donner ✨
    ): Response {
        // On récupère toutes les publications (triées par la plus récente)
        $publications = $publicationRepository->findBy([], ['createdAt' => 'DESC']);

        // 3. On récupère tous les salons disponibles ✨
        $salons = $salonRepository->findAll();

        return $this->render('accueil/index.html.twig', [
            'publications' => $publications,
            'salons' => $salons, // 4. On les envoie à notre page Twig ✨
        ]);
    }
}