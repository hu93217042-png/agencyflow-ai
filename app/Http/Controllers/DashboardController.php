<?php
namespace App\Http\Controllers;
use App\Services\DashboardService;
use Inertia\Inertia;
class DashboardController extends Controller {
    public function __construct(private DashboardService $dashboardService) {}
    public function index() {
        $agency = auth()->user()->agency;
        $stats  = $this->dashboardService->getAgencyStats($agency);
        return Inertia::render('Dashboard/Index', compact('stats'));
    }
}
