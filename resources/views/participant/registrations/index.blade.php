@extends('layouts.participant')
@section('title', 'My Registrations')

@section('content')
<div class="p-gutter max-w-container-max mx-auto">

    {{-- Header --}}
    <div class="mb-stack-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">My Registrations</h2>
        <p class="font-body-lg text-body-lg text-secondary">Track all your competition registrations.</p>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-xl border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- List --}}
    <div class="space-y-4">
        @forelse($registrations as $registration)
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 flex items-center justify-between gap-4">

                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-label-md text-label-md text-secondary">
                            {{ $registration->competition_number }}
                        </span>

                        {{-- Registration Status --}}
                        @if($registration->status === 'confirmed')
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700 uppercase">Confirmed</span>
                        @elseif($registration->status === 'rejected')
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-error-container text-error uppercase">Rejected</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-yellow-100 text-yellow-700 uppercase">Pending</span>
                        @endif

                        {{-- Payment Status --}}
                        @if($registration->payment)
                            @if($registration->payment->status === 'confirmed')
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-primary/10 text-primary uppercase">Paid</span>
                            @elseif($registration->payment->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-secondary-container text-secondary uppercase">Payment Review</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-error-container text-error uppercase">Payment Rejected</span>
                            @endif
                        @else
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-surface-container-high text-secondary uppercase">Unpaid</span>
                        @endif
                    </div>

                    <h3 class="font-title-lg text-title-lg text-on-surface mb-1">
                        {{ $registration->competition->name }}
                    </h3>

                    <div class="flex items-center gap-4 text-secondary">
                        <span class="flex items-center gap-1 font-body-md text-body-md">
                            <span class="material-symbols-outlined text-[16px]">groups</span>
                            {{ $registration->team_name }}
                        </span>
                        <span class="flex items-center gap-1 font-body-md text-body-md">
                            <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                            {{ $registration->created_at->format('d M Y') }}
                        </span>
                        <span class="flex items-center gap-1 font-body-md text-body-md">
                            <span class="material-symbols-outlined text-[16px]">payments</span>
                            @if($registration->competition->registration_fee == 0)
                                Free
                            @else
                                Rp {{ number_format($registration->competition->registration_fee, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('participant.registrations.show', $registration->id) }}"
                        class="px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md text-secondary hover:bg-surface-container-low transition-colors">
                        Detail
                    </a>
                    @if(!$registration->payment && $registration->status !== 'rejected')
                        <a href="{{ route('participant.registrations.payment', $registration->id) }}"
                            class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-colors">
                            Upload Payment
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="text-center py-16 text-secondary bg-surface-container-lowest rounded-xl border border-outline-variant">
                <span class="material-symbols-outlined text-[64px] mb-4 block">assignment_ind</span>
                <p class="font-body-lg text-body-lg mb-4">Belum ada pendaftaran.</p>
                <a href="{{ route('participant.competitions.index') }}"
                    class="px-6 py-3 bg-primary text-on-primary rounded-xl font-label-md text-label-md hover:opacity-90 transition-all">
                    Lihat Kompetisi
                </a>
            </div>
        @endforelse
    </div>

</div>
@endsection