<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Spp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $payments = $student->payments()
            ->with('spp')
            ->latest()
            ->paginate(10);

        return view('murid.payments.index', compact('payments'));
    }

    public function create()
    {
        $student = Auth::user()->student;
        
        // Daftar SPP yang belum dibayar
        $unpaidSpp = Spp::where('student_id', $student->id)
            ->where('status', 'unpaid')
            ->get();

        return view('murid.payments.create', compact('unpaidSpp'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'spp_id' => 'required|exists:spp,id',
            'jumlah_bayar' => 'required|numeric',
            'metode_bayar' => 'required|in:transfer,cash,e-wallet',
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|string'
        ]);

        $student = Auth::user()->student;

        // Upload bukti bayar
        $buktiPath = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        // Create payment record
        Payment::create([
            'spp_id' => $request->spp_id,
            'student_id' => $student->id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode_bayar' => $request->metode_bayar,
            'bukti_bayar' => $buktiPath,
            'keterangan' => $request->keterangan,
            'status' => 'pending'
        ]);

        // Update SPP status to pending
        Spp::find($request->spp_id)->update(['status' => 'pending']);

        return redirect()->route('murid.payments.index')
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}