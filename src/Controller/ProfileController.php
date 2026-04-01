<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class ProfileController extends AbstractController
{
    #[Route('/mon-compte', name: 'app_profile')]
    public function index(
        Request $request, 
        EntityManagerInterface $em, 
        SluggerInterface $slugger,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) return $this->redirectToRoute('app_login');

        if ($request->isMethod('POST')) {
            // --- 1. GESTION DES INFOS TEXTUELLES ---
            $newPseudo = $request->request->get('pseudo');
            $newEmail = $request->request->get('email');
            $newPassword = $request->request->get('new_password');

            if ($newPseudo) $user->setPseudo($newPseudo);
            if ($newEmail) $user->setEmail($newEmail);
            
            // Si un mot de passe est saisi, on le hache
            if (!empty($newPassword)) {
                $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);
            }

            // --- 2. GESTION DE L'AVATAR (Ton code existant amélioré) ---
            $avatarFile = $request->files->get('avatar');

            if ($avatarFile) {
                $validMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (in_array($avatarFile->getMimeType(), $validMimeTypes)) {
                    
                    $safeFilename = $slugger->slug(pathinfo($avatarFile->getClientOriginalName(), PATHINFO_FILENAME));
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$avatarFile->guessExtension();

                    try {
                        $avatarFile->move(
                            $this->getParameter('kernel.project_dir') . '/public/uploads/avatars',
                            $newFilename
                        );

                        // Nettoyage de l'ancien avatar
                        if ($user->getAvatarUrl()) {
                            $oldPath = $this->getParameter('kernel.project_dir') . '/public/uploads/avatars/' . $user->getAvatarUrl();
                            if (file_exists($oldPath)) @unlink($oldPath);
                        }

                        $user->setAvatarUrl($newFilename);
                    } catch (\Exception $e) {
                        $this->addFlash('error', 'Petit souci avec l\'image... 😿');
                    }
                } else {
                    $this->addFlash('error', 'Format d\'image invalide 😿');
                }
            }

            // Sauvegarde globale
            $em->flush();
            $this->addFlash('success', 'Profil mis à jour avec succès ! ✨');
            
            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profile/index.html.twig');
    }
}