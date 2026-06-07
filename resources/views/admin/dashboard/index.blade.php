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
                <p class="text-xs font-medium text-secondary uppercase tracking-wide mb-2">Sudah Verified</p>
                <p class="text-3xl font-bold text-primary">{{ number_format($stats['verified']) }}</p>
                <p class="text-xs text-secondary mt-1">
                    {{ $stats['total'] > 0 ? round(($stats['verified'] / $stats['total']) * 100) : 0 }}% dari total
                </p>
            </div>
        </div>

<div class="col-span-2 bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-4">
        Monthly Registration Growth
    </h2>

    <div class="h-80">
        <canvas id="registrationChart"></canvas>
    </div>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-4">
        Payment Distribution
    </h2>

    <div class="h-80">
        <canvas id="paymentChart"></canvas>
    </div>

</div>

        {{-- Top Competition --}}

        <div class="bg-white rounded-xl shadow p-6">

            <div class="flex justify-between mb-6">

                <div>

                    <h2 class="text-xl font-semibold">
                        Top Competitions
                    </h2>

                    <p class="text-gray-500">
                        Kompetisi dengan peserta terbanyak
                    </p>

                </div>

            </div>

            <div class="space-y-6">

                <div>

                    <div class="flex justify-between mb-2">
                        <span>Web Development</span>
                        <span>842 Peserta</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2">

                        <div class="bg-blue-600 h-2 rounded-full w-[85%]"></div>

                    </div>

                </div>

                <div>

                    <div class="flex justify-between mb-2">
                        <span>Robotics</span>
                        <span>612 Peserta</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2">

                        <div class="bg-blue-600 h-2 rounded-full w-[65%]"></div>

                    </div>

                </div>

                <div>

                    <div class="flex justify-between mb-2">
                        <span>Cyber Security</span>
                        <span>490 Peserta</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2">

                        <div class="bg-blue-600 h-2 rounded-full w-[52%]"></div>

                    </div>

                </div>

                <div>

                    <div class="flex justify-between mb-2">
                        <span>UI/UX Design</span>
                        <span>312 Peserta</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2">

                        <div class="bg-blue-600 h-2 rounded-full w-[38%]"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
