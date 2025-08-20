<?php

namespace App\Controller;

use App\Entity\Abonne;
use App\Entity\Produit;
use App\Entity\Paiement;
use App\Entity\Abonnement;
use App\Entity\Receptionist;
use App\Form\AbonneType;
use App\Form\ProduitType;
use App\Form\PaiementType;
use App\Form\AbonnementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\String\Slugger\SluggerInterface;
use App\Repository\AbonneRepository;
use App\Repository\AbonnementRepository;
use App\Repository\PaiementRepository;
use App\Entity\Notification;
use DateTime;
use DateInterval;
#[Route('/receptionist')]
class ReceptionistController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

   #[Route('/', name: 'receptionist_home')]
public function index(
    AbonneRepository $abonneRepo,
    AbonnementRepository $abonnementRepo,
    PaiementRepository $paiementRepo
): Response {
    // Statistiques abonnés
    $totalAbonnes = $abonneRepo->count([]);
    $abonnesActifs = $abonneRepo->count(['status' => 'actif']);
    $abonnesInactifs = $abonneRepo->count(['status' => 'inactif']);

    // Statistiques abonnements
    $totalAbonnements = $abonnementRepo->count([]);

    // Statistiques paiements
    $totalPaiements = $paiementRepo->count([]);
    $revenuTotal = 0;
    foreach ($paiementRepo->findAll() as $paiement) {
        $revenuTotal += $paiement->getMontant();
    }

    // Alertes abonnements proches de l'expiration (< 5 jours)
    $alertAbonnements = [];
    $today = new DateTime();
    foreach ($abonnementRepo->findAll() as $abonnement) {
        // Vérifie que la méthode getCreatedAt existe dans Abonnement
        if (method_exists($abonnement, 'getCreatedAt') && $abonnement->getCreatedAt()) {
            $dateFin = (clone $abonnement->getCreatedAt())->add(new DateInterval('P' . $abonnement->getDureeJours() . 'D'));
            $diff = $today->diff($dateFin);
            if ($dateFin > $today && $diff->days <= 5) {
                $alertAbonnements[] = [
                    'nom' => $abonnement->getAbonne()->getNom(),
                    'prenom' => $abonnement->getAbonne()->getPrenom(),
                    'joursRestants' => $diff->days
                ];
            }
        }
    }

    return $this->render('receptionist/index.html.twig', [
        'totalAbonnes' => $totalAbonnes,
        'abonnesActifs' => $abonnesActifs,
        'abonnesInactifs' => $abonnesInactifs,
        'totalAbonnements' => $totalAbonnements,
        'totalPaiements' => $totalPaiements,
        'revenuTotal' => $revenuTotal,
        'alertAbonnements' => $alertAbonnements,
    ]);
}

    // -------------------------
    // CRUD Abonne
    // -------------------------

    #[Route('/abonne', name: 'receptionist_abonne_index')]
    public function abonneIndex(): Response
    {
        $abonnes = $this->entityManager->getRepository(Abonne::class)->findAll();
        return $this->render('abonne/receptionist/index.html.twig', [
            'abonnes' => $abonnes
        ]);
    }

    #[Route('/abonne/new', name: 'receptionist_abonne_new')]
    public function abonneNew(Request $request): Response
    {
        $abonne = new Abonne();
        $form = $this->createForm(AbonneType::class, $abonne);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($abonne);
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonné ajouté avec succès.');

            return $this->redirectToRoute('receptionist_abonne_index');
        }

        return $this->render('abonne/receptionist/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/abonne/{id}', name: 'receptionist_abonne_show')]
    public function abonneShow(Abonne $abonne): Response
    {
        return $this->render('abonne/receptionist/show.html.twig', [
            'abonne' => $abonne
        ]);
    }

    #[Route('/abonne/{id}/edit', name: 'receptionist_abonne_edit')]
    public function abonneEdit(Request $request, Abonne $abonne): Response
    {
        $form = $this->createForm(AbonneType::class, $abonne);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonné mis à jour avec succès.');

            return $this->redirectToRoute('receptionist_abonne_index');
        }

        return $this->render('abonne/receptionist/edit.html.twig', [
            'form' => $form->createView(),
            'abonne' => $abonne
        ]);
    }

    #[Route('/abonne/{id}/delete', name: 'receptionist_abonne_delete', methods: ['POST'])]
    public function abonneDelete(Request $request, Abonne $abonne): Response
    {
        if ($this->isCsrfTokenValid('delete'.$abonne->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($abonne);
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonné supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. Suppression annulée.');
        }

        return $this->redirectToRoute('receptionist_abonne_index');
    }

    // -------------------------
    // CRUD Produit
    // -------------------------

    #[Route('/produit', name: 'receptionist_produit_index')]
    public function produitIndex(): Response
    {
        $produits = $this->entityManager->getRepository(Produit::class)->findAll();
        return $this->render('produit/receptionist/index.html.twig', [
            'produits' => $produits
        ]);
    }

 
    
    // -------------------------
    // CRUD Paiement
    // -------------------------

    #[Route('/paiement', name: 'receptionist_paiement_index')]
    public function paiementIndex(): Response
    {
        $paiements = $this->entityManager->getRepository(Paiement::class)->findAll();
        return $this->render('paiement/receptionist/index.html.twig', [
            'paiements' => $paiements
        ]);
    }

    #[Route('/paiement/new', name: 'receptionist_paiement_new')]
public function paiementNew(Request $request): Response
{
    $paiement = new Paiement();
    $form = $this->createForm(PaiementType::class, $paiement);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $this->entityManager->persist($paiement);
        $this->entityManager->flush();

        // Création de la notification pour l'admin
        $notification = new Notification();
        $notification->setMessage(
            'Nouveau paiement ajouté par le réceptionniste : ' .
            $paiement->getMontant() . ' DT pour ' .
            $paiement->getAbonne()->getNom() . ' ' . $paiement->getAbonne()->getPrenom()
        );
        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        $this->addFlash('success', 'Paiement ajouté avec succès.');

        return $this->redirectToRoute('receptionist_paiement_index');
    }

    return $this->render('paiement/receptionist/new.html.twig', [
        'form' => $form->createView()
    ]);
}

#[Route('/paiement/{id}/edit', name: 'receptionist_paiement_edit')]
public function paiementEdit(Request $request, Paiement $paiement): Response
{
    $form = $this->createForm(PaiementType::class, $paiement);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $this->entityManager->flush();

        // Création de la notification pour l'admin
        $notification = new Notification();
        $notification->setMessage(
            'Paiement modifié par le réceptionniste : ' .
            $paiement->getMontant() . ' DT pour ' .
            $paiement->getAbonne()->getNom() . ' ' . $paiement->getAbonne()->getPrenom()
        );
        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        $this->addFlash('success', 'Paiement mis à jour avec succès.');

        return $this->redirectToRoute('receptionist_paiement_index');
    }

    return $this->render('paiement/receptionist/edit.html.twig', [
        'form' => $form->createView(),
        'paiement' => $paiement
    ]);
}

    #[Route('/paiement/{id}', name: 'receptionist_paiement_show')]
    public function paiementShow(Paiement $paiement): Response
    {
        return $this->render('paiement/receptionist/show.html.twig', [
            'paiement' => $paiement
        ]);
    }

  
    #[Route('/paiement/{id}/delete', name: 'receptionist_paiement_delete', methods: ['POST'])]
    public function paiementDelete(Request $request, Paiement $paiement): Response
    {
        if ($this->isCsrfTokenValid('delete'.$paiement->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($paiement);
            $this->entityManager->flush();

            $this->addFlash('success', 'Paiement supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. Suppression annulée.');
        }

        return $this->redirectToRoute('receptionist_paiement_index');
    }

    // -------------------------
    // CRUD Abonnement
    // -------------------------

    #[Route('/abonnement', name: 'receptionist_abonnement_index')]
    public function abonnementIndex(): Response
    {
        $abonnements = $this->entityManager->getRepository(Abonnement::class)->findAll();
        return $this->render('abonnement/receptionist/index.html.twig', [
            'abonnements' => $abonnements
        ]);
    }

    #[Route('/abonnement/new', name: 'receptionist_abonnement_new')]
    public function abonnementNew(Request $request): Response
    {
        $abonnement = new Abonnement();
        $form = $this->createForm(AbonnementType::class, $abonnement);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($abonnement);
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonnement ajouté avec succès.');

            return $this->redirectToRoute('receptionist_abonnement_index');
        }

        return $this->render('abonnement/receptionist/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/abonnement/{id}', name: 'receptionist_abonnement_show')]
    public function abonnementShow(Abonnement $abonnement): Response
    {
        return $this->render('abonnement/receptionist/show.html.twig', [
            'abonnement' => $abonnement
        ]);
    }

    #[Route('/abonnement/{id}/edit', name: 'receptionist_abonnement_edit')]
    public function abonnementEdit(Request $request, Abonnement $abonnement): Response
    {
        $form = $this->createForm(AbonnementType::class, $abonnement);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonnement mis à jour avec succès.');

            return $this->redirectToRoute('receptionist_abonnement_index');
        }

        return $this->render('abonnement/receptionist/edit.html.twig', [
            'form' => $form->createView(),
            'abonnement' => $abonnement
        ]);
    }

    #[Route('/abonnement/{id}/delete', name: 'receptionist_abonnement_delete', methods: ['POST'])]
    public function abonnementDelete(Request $request, Abonnement $abonnement): Response
    {
        if ($this->isCsrfTokenValid('delete'.$abonnement->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($abonnement);
            $this->entityManager->flush();

            $this->addFlash('success', 'Abonnement supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. Suppression annulée.');
        }

        return $this->redirectToRoute('receptionist_abonnement_index');
    }

    #[Route('/receptionist/profile/update-image', name: 'receptionist_update_profile_image', methods: ['POST'])]
    public function updateProfileImage(Request $request, SluggerInterface $slugger): Response
    {
        /** @var Receptionist|null $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $uploadedFile = $request->files->get('profileImage');

        if ($uploadedFile) {
            $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$uploadedFile->guessExtension();

            $targetDirectory = $this->getParameter('profile_images_dir');

            try {
                $uploadedFile->move(
                    $targetDirectory,
                    $newFilename
                );
            } catch (FileException $e) {
                $this->addFlash('error', 'Erreur lors du téléchargement de l\'image.');
                return $this->redirectToRoute('user_profile');
            }

            // Update profile image path relative to 'public' directory
            $user->setProfileImage('uploads/profile/'.$newFilename);

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $this->addFlash('success', 'Image de profil mise à jour avec succès.');
        } else {
            $this->addFlash('error', 'Aucun fichier sélectionné.');
        }

        return $this->redirectToRoute('user_profile');
    }

    #[Route('/receptionist/change-password', name: 'receptionist_change_password')]
    public function changePassword(Request $request): Response
    {
        /** @var Receptionist $receptionist */
        $receptionist = $this->getUser();

        if ($request->isMethod('POST')) {
            $newPassword = $request->request->get('new_password');
            $confirmPassword = $request->request->get('confirm_password');

            if ($newPassword === $confirmPassword && !empty($newPassword)) {
                // WARNING: In production, hash the password before setting it!
                $receptionist->setPassword($newPassword);

                $this->entityManager->flush();

                $this->addFlash('success', 'Mot de passe mis à jour avec succès.');
                return $this->redirectToRoute('user_profile');
            }

            $this->addFlash('danger', 'Les mots de passe ne correspondent pas ou sont vides.');
        }

        return $this->render('receptionist/change_password.html.twig');
    }
}
