<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Promotion;

class PublicController extends Controller
{

    public function index()
    {
        $model = new Promotion();
        $promotions = $model->getActivePublicPromotions();

        // Pass user session data if available
        $client = isset($_SESSION['client_id']) ? [
            'name' => $_SESSION['client_name'],
            'avatar' => $_SESSION['client_avatar']
        ] : null;

        $this->view('public.landing', [
            'promotions' => $promotions,
            'client' => $client
        ]);
    }

    public function showPromo($slug)
    {
        $model = new Promotion();
        $promotion = $model->findBySlug($slug);

        if (!$promotion) {
            http_response_code(404);
            echo "Branding Studio Chinara Gomes - Promoção não encontrada.";
            return;
        }

        // Check if visible
        if (!$promotion['is_public'] && (!isset($_SESSION['user_role']))) {
            http_response_code(404);
            return;
        }

        // Status checks
        if ($promotion['status'] !== 'active') {
            // Promotion is not active, but still showing (for preview purposes)
        }

        // Track view
        $clientId = $_SESSION['client_id'] ?? null;
        $model->incrementViews($promotion['id'], $clientId);

        $this->view('public.promotion', ['promotion' => $promotion]);
    }

    public function privacy()
    {
        $this->view('public.privacy');
    }

    public function terms()
    {
        $this->view('public.terms');
    }
}
