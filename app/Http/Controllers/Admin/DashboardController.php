<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Spp;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Stats untuk dashboard
        $totalStudents = Student::active()->count();
        $totalPaymentsThisMonth = Payment::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->verified()
            ->sum('jumlah_bayar');
        
        $pendingPayments = Payment::pending()->count();
        $overdueSpp = Spp::where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->count();

        // Data untuk grafik (12 bulan terakhir)
        $monthlyIncome = Payment::verified()
            ->whereYear('created_at', '>=', now()->subYear()->year)
            ->selectRaw('YEAR(created_at) year, MONTH(created_at) month, SUM(jumlah_bayar) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalPaymentsThisMonth',
            'pendingPayments',
            'overdueSpp',
            'monthlyIncome'
        ));
    }
}