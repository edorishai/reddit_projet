<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Publication;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommentaireController extends AbstractController
{
    #[Route('/commentaire/ajout/{id}', name: 'app_commentaire_add', methods: ['POST'])]
    public function add(Publication $publication, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $contenu = $request->request->get('contenu');
        
        // 🛡️ Vérification CSRF pour l'ajout (si tu l'as ajouté dans ton Twig)
        $token = $request->request->get('_token');
        if ($token && !$this->isCsrfTokenValid('add-comment' . $publication->getId(), $token)) {
            $this->addFlash('error', 'Jeton de sécurité invalide 😿');
            return $this->redirect($request->headers->get('referer', $this->generateUrl('app_accueil')));
        }

        if ($contenu) {
            $commentaire = new Commentaire();
            $commentaire->setContenu($contenu);
            $commentaire->setAuteur($this->getUser());
            $commentaire->setPublication($publication);

            $em->persist($commentaire);
            $em->flush();
            $this->addFlash('success', 'Ton petit message est posté ! ✨');
        }

        // On redirige vers la page précédente (ou l'accueil par défaut)
        return $this->redirect($request->headers->get('referer', $this->generateUrl('app_accueil')));
    }

    #[Route('/commentaire/supprimer/{id}', name: 'app_commentaire_delete', methods: ['POST'])]
    public function delete(Commentaire $commentaire, Request $request, EntityManagerInterface $em): Response
    {
        // 🔒 Sécurité : On vérifie que l'utilisateur est connecté et est l'auteur
        if ($this->getUser() !== $commentaire->getAuteur()) {
            $this->addFlash('error', "Tu ne peux pas supprimer ce message ! 🎀");
            return $this->redirectToRoute('app_accueil');
        }

        // 🛡️ Vérification du jeton CSRF
        if ($this->isCsrfTokenValid('delete-comment' . $commentaire->getId(), $request->request->get('_token'))) {
            $em->remove($commentaire);
            $em->flush();
            $this->addFlash('success', 'Petit mot supprimé avec succès ! 💨');
        } else {
            $this->addFlash('error', 'Erreur de sécurité lors de la suppression 😿');
        }

        // Redirection vers la page d'où l'on vient
        return $this->redirect($request->headers->get('referer', $this->generateUrl('app_accueil')));
    }
}