<?php

namespace App\Http\Controllers;

use App\Repositories\DashboardRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view()->file(resource_path('views/dashboard.html'));
    }

    public function dashboard(DashboardRepository $dashboardRepository): JsonResponse
    {
        return response()->json([
            'orders' => [
                'unprocessed' => $dashboardRepository->unprocessedOrders(),
            ],
            'products' => [
                'bestSelling' => $dashboardRepository->bestSellingProduct(),
            ],
            'warehouse' => [
                'totalItems' => $dashboardRepository->stockTotalItems(),
            ],
        ]);
    }

}
