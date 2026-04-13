<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        $user = auth()->user();

        if ($user->isCrewLead()) {
            return view('dashboard', $this->dashboardService->getCrewLeadData());
        }

        return view('dashboard', $this->dashboardService->getPassengerData($user));
    }
}
