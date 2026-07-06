<?php

namespace App\Http\Controllers;

use App\Application\Dashboard\BuildOperationalDashboardAction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, BuildOperationalDashboardAction $action): Response
    {
        return Inertia::render('Dashboard', [
            'dashboard' => $action->execute($request->user()),
        ]);
    }
}
