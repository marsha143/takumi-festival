@section('title', 'Dashboard Admin')

@extends('layouts.admin')

@section('content')

    <div class="space-y-8">

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-xl border border-outline-variant p-5">
                <p class="text-xs font-medium text-secondary uppercase tracking-wide mb-2">Total Registrasi</p>
                <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['total']) }}</p>
                <p class="text-xs text-secondary mt-1">Semua kompetisi aktif</p>
            </div>
            <div class="bg-white rounded-xl border border-outline-variant p-5">
                <p class="text-xs font-medium text-secondary uppercase tracking-wide mb-2">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-yellow-600">{{ number_format($stats['pending']) }}</p>
                <p class="text-xs text-secondary mt-1">Perlu ditinjau segera</p>
            </div>
            <div class="bg-white rounded-xl border border-outline-variant p-5">
                <p class="text-xs font-medium text-secondary uppercase tracking-wide mb-2">Sudah Verifikasi</p>
                <p class="text-3xl font-bold text-primary">{{ number_format($stats['verified']) }}</p>
                <p class="text-xs text-secondary mt-1">
                    {{ $stats['total'] > 0 ? round(($stats['verified'] / $stats['total']) * 100) : 0 }}% dari total
                </p>
            </div>
        </div>

<div class="col-span-2 bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-4">
        Grafik Registrasi Peserta
    </h2>

    <div class="h-80">
        <canvas id="registrationChart"></canvas>
    </div>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-4">
        Grafik verifikasi pembayaran
    </h2>

    <div class="h-80">
        <canvas id="paymentChart"></canvas>
    </div>

</div>


    </div>

@endsection
