@extends('layouts.admin')

@section('title', 'Detail — ' . $registration->participant?->full_name)

@section('content')

<div class="mb-5 flex items-center gap-3">
    <a href="{{ route('admin.participants.index') }}"
       class="flex items-center gap-1 text-sm text-secondary hover:text-primary transition-colors">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
    </a>
    <span class="text-outline-variant">/</span>
    <span class="text-sm font-medium text-on-surface">Detail Peserta</span>
</div>

@if (session('success'))
    <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-xl">
        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Info Peserta + Registrasi --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Biodata --}}
        <div class="bg-white rounded-xl border border-outline-variant p-6">
            <div class="flex items-center gap-4 mb-5 pb-5 border-b border-outline-variant">
                <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xl font-bold">
                    {{ $registration->participant?->initials ?? '??' }}
                </div>
                <div>
                    <h3 class="text-lg font-bold text-on-surface">{{ $registration->participant?->full_name ?? '-' }}</h3>
                    <p class="text-sm text-secondary">NIM: {{ $registration->participant?->nim ?? '-' }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">No. Telepon</p>
                    <p class="font-medium text-on-surface">{{ $registration->participant?->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Institusi</p>
                    <p class="font-medium text-on-surface">{{ $registration->participant?->institution ?? '-' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Alamat / Email</p>
                    <p class="font-medium text-on-surface">{{ $registration->participant?->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Info Registrasi --}}
        <div class="bg-white rounded-xl border border-outline-variant p-6">
            <h4 class="text-xs font-bold text-secondary uppercase tracking-wide mb-4">Info Registrasi</h4>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">No. Kompetisi</p>
                    <p class="font-mono font-medium text-on-surface">{{ $registration->competition_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Kompetisi</p>
                    <p class="font-medium text-on-surface">{{ $registration->competition?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Tanggal Daftar</p>
                    <p class="font-medium text-on-surface">{{ $registration->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Diperbarui</p>
                    <p class="font-medium text-on-surface">{{ $registration->updated_at->format('d M Y, H:i') }}</p>
                </div>
                @if ($registration->verified_at)
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Diverifikasi Pada</p>
                    <p class="font-medium text-on-surface">{{ $registration->verified_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Diverifikasi Oleh</p>
                    <p class="font-medium text-on-surface">{{ $registration->verifiedBy?->name ?? '-' }}</p>
                </div>
                @endif
                @if ($registration->rejection_reason)
                <div class="col-span-2">
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Alasan Penolakan</p>
                    <p class="text-sm text-red-700 bg-red-50 border border-red-100 p-3 rounded-lg">
                        {{ $registration->rejection_reason }}
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Panel Aksi --}}
    <div class="space-y-5">

        {{-- Status Saat Ini --}}
        <div class="bg-white rounded-xl border border-outline-variant p-5">
            <h4 class="text-xs font-bold text-secondary uppercase tracking-wide mb-4">Status Saat Ini</h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-secondary">Pembayaran</span>
                    @php
                        $payClass = match($registration->status) {
                            'paid'    => 'bg-green-100 text-green-700',
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'expired' => 'bg-red-100 text-red-700',
                            default   => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $payClass }}">
                        {{ $registration->status }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-secondary">Verifikasi</span>
                    @php
                        $verClass = match($registration->verification_status) {
                            'verified' => 'bg-blue-100 text-blue-700',
                            'rejected' => 'bg-red-100 text-red-700',
                            default    => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $verClass }}">
                        {{ $registration->verification_status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Form Update Verifikasi --}}
        <div class="bg-white rounded-xl border border-outline-variant p-5">
            <h4 class="text-xs font-bold text-secondary uppercase tracking-wide mb-4">Update Verifikasi</h4>
            <form method="POST" action="{{ route('admin.participants.verification', $registration) }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="block text-xs text-secondary mb-1.5">Status Verifikasi</label>
                    <select name="verification_status" id="ver_status"
                            onchange="document.getElementById('reject-wrap').classList.toggle('hidden', this.value !== 'rejected')"
                            class="w-full border-outline-variant rounded-lg py-2 text-sm focus:ring-primary focus:border-primary">
                        <option value="waiting"  {{ $registration->verification_status === 'waiting'  ? 'selected' : '' }}>Waiting</option>
                        <option value="verified" {{ $registration->verification_status === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ $registration->verification_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div id="reject-wrap" class="{{ $registration->verification_status !== 'rejected' ? 'hidden' : '' }} mb-3">
                    <label class="block text-xs text-secondary mb-1.5">Alasan Penolakan</label>
                    <textarea name="rejection_reason" rows="3"
                              class="w-full border-outline-variant rounded-lg py-2 px-3 text-sm focus:ring-primary focus:border-primary"
                              placeholder="Tuliskan alasan...">{{ old('rejection_reason', $registration->rejection_reason) }}</textarea>
                    @error('rejection_reason')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                        class="w-full py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:opacity-90">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-white rounded-xl border border-red-200 p-5">
            <h4 class="text-xs font-bold text-red-600 uppercase tracking-wide mb-3">Danger Zone</h4>
            <form method="POST" action="{{ route('admin.participants.destroy', $registration) }}"
                  onsubmit="return confirm('Yakin ingin menghapus registrasi ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="w-full py-2.5 border border-red-400 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50 transition-colors">
                    Hapus Registrasi
                </button>
            </form>
        </div>
    </div>
</div>

@endsection