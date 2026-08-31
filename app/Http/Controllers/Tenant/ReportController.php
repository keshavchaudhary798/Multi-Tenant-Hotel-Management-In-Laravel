<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Models\Booking;
use App\Models\Room;
use App\Exports\RevenueExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Invoice::sum('amount_paid');
        $totalInvoiced = Invoice::sum('total_amount');
        $occupancyRate = (Booking::where('check_in', '<=', now())
                                ->where('check_out', '>=', now())
                                ->count() / max(Room::count(), 1)) * 100;

        $monthlyRevenue = Invoice::selectRaw('MONTH(created_at) as month, SUM(amount_paid) as revenue')
                                ->groupBy('month')
                                ->get();

        return view('tenant.reports.index', compact('totalRevenue', 'totalInvoiced', 'occupancyRate', 'monthlyRevenue'));
    }

    public function exportExcel()
    {
        return Excel::download(new RevenueExport, 'revenue-report-'.now()->format('Y-m-d').'.xlsx');
    }
}
