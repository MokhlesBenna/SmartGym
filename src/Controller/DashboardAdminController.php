<?php


namespace App\Controller;

use App\Repository\AbonneRepository;
use App\Repository\AbonnementRepository;
use App\Repository\ProduitRepository;
use App\Repository\ForfaitRepository;
use App\Repository\PaiementRepository;
use App\Repository\NotificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardAdminController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function index(
        AbonneRepository $abonneRepo,
        AbonnementRepository $abonnementRepo,
        ProduitRepository $produitRepo,
        ForfaitRepository $forfaitRepo,
        PaiementRepository $paiementRepo,
        NotificationRepository $notificationRepo // Ajouté
    ): Response {
        // Statistiques abonnés
        $totalAbonnes = $abonneRepo->count([]);
        $abonnesActifs = $abonneRepo->count(['status' => 'actif']);
        $abonnesInactifs = $abonneRepo->count(['status' => 'inactif']);

        // Statistiques abonnements
        $totalAbonnements = $abonnementRepo->count([]);
        // Pour les abonnements actifs/expirés, il faudrait une logique sur la date de fin

        // Statistiques produits
        $totalProduits = $produitRepo->count([]);
        // Exemple : total stock
        $totalStock = 0;
        foreach ($produitRepo->findAll() as $produit) {
            foreach ($produit->getStocks() as $stock) {
                $totalStock += $stock->getQuantite();
            }
        }

        // Statistiques forfaits
        $totalForfaits = $forfaitRepo->count([]);
        // Popularité : nombre d'abonnements par forfait
        $forfaitStats = [];
        foreach ($forfaitRepo->findAll() as $forfait) {
            $forfaitStats[$forfait->getNom()] = $forfait->getAbonnements()->count();
        }

        // Statistiques paiements
        $totalPaiements = $paiementRepo->count([]);
        $revenuTotal = 0;
        foreach ($paiementRepo->findAll() as $paiement) {
            $revenuTotal += $paiement->getMontant();
        }

        // Notifications non lues
        $notifications = $notificationRepo->findBy(['isRead' => false], ['createdAt' => 'DESC']);

        return $this->render('admin/dashboard.html.twig', [
            'totalAbonnes' => $totalAbonnes,
            'abonnesActifs' => $abonnesActifs,
            'abonnesInactifs' => $abonnesInactifs,
            'totalAbonnements' => $totalAbonnements,
            'totalProduits' => $totalProduits,
            'totalStock' => $totalStock,
            'totalForfaits' => $totalForfaits,
            'forfaitStats' => $forfaitStats,
            'totalPaiements' => $totalPaiements,
            'revenuTotal' => $revenuTotal,
            'notifications' => $notifications, // Ajouté
        ]);
    }
}