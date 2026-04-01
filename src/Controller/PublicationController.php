<?php

namespace App\Controller;

use App\Entity\Vote;
use App\Repository\VoteRepository;
use App\Entity\Publication;
use App\Form\PublicationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class PublicationController extends AbstractController
{
    /**
     * CRÉER UN NOUVEAU POST
     */
    #[Route('/publication/nouvelle', name: 'app_publication_new')]
    public function new(
        Request $request, 
        EntityManagerInterface $em, 
        SluggerInterface $slugger
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $publication = new Publication();
        $form = $this->createForm(PublicationType::class, $publication);
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $imageFiles = $form->get('images')->getData(); 
            $tabImages = [];

            if ($imageFiles) {
                foreach ($imageFiles as $imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                    try {
                        $imageFile->move(
                            $this->getParameter('publications_directory'),
                            $newFilename
                        );
                        $tabImages[] = $newFilename;
                    } catch (\Exception $e) {
                        $this->addFlash('error', "Erreur lors de l'upload d'une image 😿");
                    }
                }
            }

            $publication->setImageUrl($tabImages);
            $publication->setAuteur($this->getUser());
            $publication->setCreatedAt(new \DateTimeImmutable());

            $em->persist($publication);
            $em->flush();

            $this->addFlash('success', 'Ta publication est en ligne ! ✨');
            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('publication/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * MODIFIER UN POST EXISTANT
     */
    #[Route('/publication/modifier/{id}', name: 'app_publication_edit')]
    public function edit(
        Publication $publication, 
        Request $request, 
        EntityManagerInterface $em, 
        SluggerInterface $slugger
    ): Response {
        if ($this->getUser() !== $publication->getAuteur()) {
            $this->addFlash('error', "Ce n'est pas ton post ! 🎀");
            return $this->redirectToRoute('app_accueil');
        }

        $form = $this->createForm(PublicationType::class, $publication);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFiles = $form->get('images')->getData();
            if ($imageFiles) {
                // On récupère les images existantes ou un tableau vide
                $tabImages = $publication->getImageUrl() ?? [];
                
                foreach ($imageFiles as $imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $newFilename = $slugger->slug($originalFilename).'-'.uniqid().'.'.$imageFile->guessExtension();
                    
                    try {
                        $imageFile->move($this->getParameter('publications_directory'), $newFilename);
                        $tabImages[] = $newFilename;
                    } catch (\Exception $e) {
                        $this->addFlash('error', "Erreur lors de l'upload 😿");
                    }
                }
                $publication->setImageUrl($tabImages);
            }

            $em->flush();
            $this->addFlash('success', 'Post mis à jour avec succès ! ✨');
            return $this->redirectToRoute('app_accueil', ['id' => $publication->getId()]);
        }

        return $this->render('publication/edit.html.twig', [
            'form' => $form->createView(),
            'publication' => $publication,
        ]);
    }

    /**
     * SUPPRIMER UNE IMAGE SPÉCIFIQUE
     */
    #[Route('/publication/modifier/{id}/supprimer-image/{imageName}', name: 'app_publication_delete_image')]
    public function deleteImage(
        Publication $publication, 
        string $imageName, 
        EntityManagerInterface $em
    ): Response {
        // Sécurité : Seul l'auteur peut modifier sa publication
        if ($this->getUser() !== $publication->getAuteur()) {
            throw $this->createAccessDeniedException("Tu ne peux pas faire ça ! ❌");
        }

        $tabImages = $publication->getImageUrl();

        // On cherche le nom de l'image dans le tableau
        if (($key = array_search($imageName, $tabImages)) !== false) {
            // 1. Supprimer l'entrée du tableau
            unset($tabImages[$key]);

            // 2. Supprimer le fichier physique sur le serveur
            $filePath = $this->getParameter('publications_directory') . '/' . $imageName;
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 3. Réindexer le tableau et sauvegarder en BDD
            $publication->setImageUrl(array_values($tabImages));
            $em->flush();

            $this->addFlash('success', 'L\'image a été retirée ! 💨');
        }

        return $this->redirectToRoute('app_publication_edit', ['id' => $publication->getId()]);
    }

    /**
     * SUPPRIMER UN POST ENTIER
     */
    #[Route('/publication/supprimer/{id}', name: 'app_publication_delete', methods: ['POST'])]
    public function delete(
        Request $request, 
        Publication $publication, 
        EntityManagerInterface $em
    ): Response {
        if ($this->getUser() !== $publication->getAuteur()) {
            throw $this->createAccessDeniedException("Interdit ! ❌");
        }

        if ($this->isCsrfTokenValid('delete'.$publication->getId(), $request->request->get('_token'))) {
            // Optionnel : Supprimer tous les fichiers images associés du serveur avant de supprimer le post
            foreach ($publication->getImageUrl() as $image) {
                $path = $this->getParameter('publications_directory') . '/' . $image;
                if (file_exists($path)) { unlink($path); }
            }

            $em->remove($publication);
            $em->flush();
            $this->addFlash('success', 'Le post a été supprimé ! 💨');
        }

        return $this->redirectToRoute('app_accueil');
    }

   #[Route('/publication/{id}/vote/{direction}', name: 'app_publication_vote', methods: ['POST'])]
    public function vote(
        Publication $publication, 
        string $direction, 
        EntityManagerInterface $em,
        VoteRepository $voteRepo
    ): Response {
        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'redirect' => $this->generateUrl('app_login')
            ], 403);
        }

        if ($direction !== 'up' && $direction !== 'down') {
            return $this->json(['error' => 'Direction invalide'], 400);
        }

        // 💡 On détermine la valeur : 1 pour up, -1 pour down
        $valeur = $direction === 'up' ? 1 : -1;

        $vote = $voteRepo->findOneBy([
            'user' => $user,
            'publication' => $publication
        ]);

        if ($vote) {
            // S'il reclique sur le MÊME bouton -> On annule le vote
            if ($vote->getValeur() === $valeur) {
                $publication->setScore($publication->getScore() - $valeur);
                $em->remove($vote);
            } else {
                // S'il clique sur l'AUTRE bouton -> On inverse
                // Ex: S'il passe de -1 à +1, le score doit augmenter de +2
                $publication->setScore($publication->getScore() + (2 * $valeur));
                $vote->setValeur($valeur);
            }
        } else {
            // Nouveau vote
            $vote = new Vote();
            $vote->setUser($user)
                 ->setPublication($publication)
                 ->setValeur($valeur);
            $em->persist($vote);
            
            // On ajoute la valeur au score total de la publication
            $publication->setScore($publication->getScore() + $valeur);
        }

        $em->flush();

        // On recompte les votes séparément pour l'affichage
        $upvotes = 0;
        $downvotes = 0;
        foreach ($publication->getVotes() as $v) {
            if ($v->getValeur() === 1) $upvotes++;
            if ($v->getValeur() === -1) $downvotes++;
        }

        return $this->json([
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'userVote' => $vote ? $vote->getValeur() : null // Pour savoir quel bouton allumer
        ]);
    }

}