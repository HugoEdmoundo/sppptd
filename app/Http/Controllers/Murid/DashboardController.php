<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Spp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Status pembayaran bulan ini
        $currentSpp = Spp::where('student_id', $student->id)
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->first();

        // Total tunggakan
        $tunggakan = Spp::where('student_id', $student->id)
            ->where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->count();

        // Riwayat pembayaran terakhir
        $lastPayment = $student->payments()
            ->verified()
            ->latest()
            ->first();

        return view('murid.dashboard', compact(
            'currentSpp',
            'tunggakan',
            'lastPayment'
        ));
    }
}