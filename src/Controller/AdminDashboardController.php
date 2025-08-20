<?php

namespace App\Controller;

use App\Entity\Admin;

use App\Entity\Notification;
use App\Entity\Panne;
use App\Entity\Receptionist;
use App\Form\MachineType;
use App\Repository\AdminRepository;

use App\Repository\PanneRepository;
use App\Repository\ReceptionistRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

class AdminDashboardController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    // === DASHBOARD ===
    #[Route('/admin', name: 'admin_dashboard')]


   
    // === ADMIN & Receptionist USER MANAGEMENT ===

    #[Route('/admin/utilisateurs/admins', name: 'admin_list')]
    public function listAdmins(AdminRepository $adminRepository): Response
    {
        return $this->render('admin/admin_list.html.twig', [
            'admins' => $adminRepository->findAll(),
        ]);
    }

    #[Route('/admin/utilisateurs/Receptionists', name: 'admin_Receptionist_list')]
    public function listReceptionists(ReceptionistRepository $ReceptionistRepository): Response
    {
        return $this->render('abonne/index.html.twig', [
            'Receptionists' => $ReceptionistRepository->findAll(),
        ]);
    }


    // === PROFILE ===

    #[Route('/admin/profile/upload-image', name: 'admin_update_profile_image', methods: ['POST'])]
    public function uploadProfileImage(Request $request): Response
    {
        /** @var Admin $admin */
        $admin = $this->getUser();
        $file = $request->files->get('profileImage');

        if ($file && $file->isValid()) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $extension = strtolower($file->guessExtension());

            if (!in_array($extension, $allowedExtensions)) {
                $this->addFlash('danger', 'Format d\'image non pris en charge.');
                return $this->redirectToRoute('user_profile');
            }

            $filename = uniqid('profile_', true) . '.' . $extension;
            $file->move($this->getParameter('profile_images_dir'), $filename);

            $admin->setProfileImage('uploads/profile/' . $filename);
            $this->entityManager->flush();

            $this->addFlash('success', 'Photo de profil mise à jour avec succès.');
        } else {
            $this->addFlash('danger', 'Erreur lors du téléchargement de l\'image.');
        }

        return $this->redirectToRoute('user_profile');
    }

    #[Route('/admin/change-password', name: 'admin_change_password')]
    public function changePassword(Request $request): Response
    {
        /** @var Admin $admin */
        $admin = $this->getUser();

        if ($request->isMethod('POST')) {
            $newPassword = $request->request->get('new_password');
            $confirmPassword = $request->request->get('confirm_password');

            if ($newPassword === $confirmPassword && !empty($newPassword)) {
                $admin->setPassword($newPassword); // ⚠️ Plaintext for test only
                $this->entityManager->flush();
                $this->addFlash('success', 'Mot de passe mis à jour avec succès.');
                return $this->redirectToRoute('user_profile');
            }

            $this->addFlash('danger', 'Les mots de passe ne correspondent pas ou sont vides.');
        }

        return $this->render('admin/change_password.html.twig');
    }

    // === NOTIFICATIONS ===

  
}
