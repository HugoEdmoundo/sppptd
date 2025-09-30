<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Spp;
use App\Models\Student;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['student', 'verifier'])->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by bulan
        if ($request->has('bulan') && $request->bulan !== '') {
            $query->whereHas('spp', function($q) use ($request) {
                $q->where('bulan', $request->bulan);
            });
        }

        $payments = $query->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        $payment->update([
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        // Update SPP status
        $payment->spp->update(['status' => 'verified']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        // Update SPP status kembali ke unpaid
        $payment->spp->update(['status' => 'unpaid']);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer',
            'jumlah_bayar' => 'required|numeric',
            'metode_bayar' => 'required|in:transfer,cash,e-wallet'
        ]);

        // Cari atau buat SPP record
        $spp = Spp::firstOrCreate([
            'student_id' => $request->student_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun
        ], [
            'nominal' => Setting::getSppNominal(), // PERBAIKAN DI SINI
            'status' => 'verified',
            'due_date' => now()->endOfMonth()
        ]);

        // Buat payment record
        Payment::create([
            'spp_id' => $spp->id,
            'student_id' => $request->student_id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode_bayar' => $request->metode_bayar,
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return back()->with('success', 'Pembayaran manual berhasil ditambahkan.');
    }
}