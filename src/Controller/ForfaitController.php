<?php

namespace App\Controller;

use App\Entity\Forfait;
use App\Form\ForfaitType;
use App\Repository\ForfaitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForfaitController extends AbstractController
{
    // ======================
    // ADMIN ROUTES (Full CRUD)
    // ======================

    #[Route('/admin/forfait', name: 'admin_forfait_index', methods: ['GET'])]
    public function adminIndex(ForfaitRepository $forfaitRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('forfait/admin/index.html.twig', [
            'forfaits' => $forfaitRepository->findAll(),
        ]);
    }

    #[Route('/admin/forfait/new', name: 'admin_forfait_new', methods: ['GET', 'POST'])]
    public function adminNew(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $forfait = new Forfait();
        $form = $this->createForm(ForfaitType::class, $forfait);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($forfait);
            $entityManager->flush();

            return $this->redirectToRoute('admin_forfait_index');
        }

        return $this->render('forfait/admin/new.html.twig', [
            'forfait' => $forfait,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/forfait/{id}', name: 'admin_forfait_show', methods: ['GET'])]
    public function adminShow(Forfait $forfait): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('forfait/admin/show.html.twig', [
            'forfait' => $forfait,
        ]);
    }

    #[Route('/admin/forfait/{id}/edit', name: 'admin_forfait_edit', methods: ['GET', 'POST'])]
    public function adminEdit(Request $request, Forfait $forfait, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $form = $this->createForm(ForfaitType::class, $forfait);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('admin_forfait_index');
        }

        return $this->render('forfait/admin/edit.html.twig', [
            'forfait' => $forfait,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/forfait/{id}', name: 'admin_forfait_delete', methods: ['POST'])]
    public function adminDelete(Request $request, Forfait $forfait, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($this->isCsrfTokenValid('delete' . $forfait->getId(), $request->request->get('_token'))) {
            $entityManager->remove($forfait);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_forfait_index');
    }

    // ==========================
    // RECEPTIONIST ROUTES (READ-ONLY)
    // ==========================

    #[Route('/receptionist/forfait', name: 'receptionist_forfait_index', methods: ['GET'])]
    public function receptionistIndex(ForfaitRepository $forfaitRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_Receptionist');

        return $this->render('forfait/receptionist/index.html.twig', [
            'forfaits' => $forfaitRepository->findAll(),
        ]);
    }

    #[Route('/receptionist/forfait/{id}', name: 'receptionist_forfait_show', methods: ['GET'])]
    public function receptionistShow(Forfait $forfait): Response
    {
        $this->denyAccessUnlessGranted('ROLE_Receptionist');

        return $this->render('forfait/receptionist/show.html.twig', [
            'forfait' => $forfait,
        ]);
    }
}
