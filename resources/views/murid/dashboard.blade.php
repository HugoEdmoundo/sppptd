@extends('layouts.app')

@section('title', 'Dashboard Murid')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Murid</h1>
        <p class="text-gray-600">Status pembayaran SPP Anda</p>
    </div>

    <!-- Status Bulan Ini -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Status Pembayaran Bulan Ini</h2>
        
        @if($currentSpp)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-medium text-gray-900">
                        {{ \Carbon\Carbon::create(now()->year, $currentSpp->bulan)->translatedFormat('F Y') }}
                    </p>
                    <p class="text-sm text-gray-600">
                        @if($currentSpp->status === 'verified')
                            <span class="text-green-600 font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Sudah Lunas
                            </span>
                        @elseif($currentSpp->status === 'pending')
                            <span class="text-yellow-600 font-medium">
                                <i class="fas fa-clock mr-1"></i>Menunggu Verifikasi
                            </span>
                        @else
                            <span class="text-red-600 font-medium">
                                <i class="fas fa-times-circle mr-1"></i>Belum Bayar
                            </span>
                        @endif
                    </p>
                </div>
                
                @if($currentSpp->status === 'unpaid')
                    <a href="{{ route('murid.payments.create') }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-upload mr-2"></i>Bayar Sekarang
                    </a>
                @endif
            </div>
        @else
            <p class="text-gray-500">Tidak ada tagihan untuk bulan ini.</p>
        @endif
    </div>

    <!-- Info Boxes -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Total Tunggakan -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-600">Total Tunggakan</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $tunggakan }} Bulan</p>
                </div>
            </div>
        </div>

        <!-- Riwayat Terakhir -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-history text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-600">Pembayaran Terakhir</h3>
                    <p class="text-lg font-bold text-gray-900">
                        @if($lastPayment)
                            Rp {{ number_format($lastPayment->jumlah_bayar, 0, ',', '.') }}
                        @else
                            Belum ada
                        @endif
                    </p>
                    @if($lastPayment)
                        <p class="text-xs text-gray-500">
                            {{ $lastPayment->created_at->translatedFormat('d F Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('murid.payments.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Riwayat Pembayaran</h3>
                    <p class="text-gray-600">Lihat semua transaksi pembayaran</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </div>
        </a>

        <a href="{{ route('murid.payments.create') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Bayar SPP</h3>
                    <p class="text-gray-600">Upload bukti pembayaran</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </div>
        </a>
    </div>
</div>
@endsection