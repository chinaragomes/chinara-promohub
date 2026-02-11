<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Promotion;
use App\Models\Customer;

class DashboardController extends Controller
{

    public function index()
    {
        $this->authorize('staff');

        $promoModel = new Promotion();
        $customerModel = new Customer();

        $promotions = $promoModel->all();
        $customers = $customerModel->all();

        $stats = [
            'total_promotions' => count($promotions),
            'active_promotions' => count(array_filter($promotions, fn($p) => $p['status'] === 'active')),
            'total_customers' => count($customers),
            // Add more metrics as needed
        ];

        $this->view('admin.dashboard', compact('promotions', 'customers', 'stats'));
    }
}
