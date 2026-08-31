<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Tenant;
use Stancl\Tenancy\Database\Models\Domain;

class DashboardController extends Controller
{
    public function index()
    {
        $hotelsCount = Tenant::count();
        $domainsCount = Domain::count();
        $recentHotels = Tenant::latest()->take(5)->get();

        return view('dashboard', compact('hotelsCount', 'domainsCount', 'recentHotels'));
    }
}
