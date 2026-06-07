@extends('layouts.admin')

@section('title', 'Detail Peserta')

@section('content')

{{-- Breadcrumb --}}
<div class="mb-6 flex items-center gap-2 text-sm text-secondary">
    <a href="{{ route('admin.participants.index') }}" class="hover:text-primary transition-colors">Verifikasi Peserta</a>
    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    <span class="text-on-surface font-medium">{{ $registration->competition_number }}</span>
</div>

{{-- Flash Message --}}
@if (session('success'))
    <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-xl">
        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-xl">
        <span class="material-symbols-outlined text-red-600 text-[18px]">error</span>
        {{ session('error') }}
    </div>
@endif

<div class="grid grid-cols-12 gap-6">

    {{-- ── LEFT COLUMN ── --}}
    <div class="col-span-12 lg:col-span-7 space-y-6">

        {{-- Info Peserta --}}
        <div class="bg-white rounded-xl border border-outline-variant p-6">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-outline-variant">
                <span class="material-symbols-outlined text-primary">person</span>
                <h2 class="text-lg font-semibold text-on-surface">Informasi Peserta</h2>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Nama Lengkap</p>
                    <p class="text-sm font-semibold text-on-surface">{{ $registration->participant?->full_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">NIM</p>
                    <p class="text-sm font-semibold text-on-surface">{{ $registration->participant?->nim ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">No. Telepon</p>
                    <p class="text-sm text-on-surface">{{ $registration->participant?->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Institusi</p>
                    <p class="text-sm text-on-surface">{{ $registration->participant?->institution ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">No. Kompetisi</p>
                    <p class="text-sm font-mono text-on-surface">{{ $registration->competition_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Kompetisi</p>
                    <p class="text-sm text-on-surface">{{ $registration->competition?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Tanggal Daftar</p>
                    <p class="text-sm text-on-surface">{{ $registration->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary uppercase tracking-wide mb-1">Status Verifikasi</p>
                    @php
                        $verClass = match($registration->verification_status) {
                            'verified' => 'bg-blue-100 text-blue-700',
                            'rejected' => 'bg-red-100 text-red-700',
                            default    => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded-full text-[11px] font-bold uppercase {{ $verClass }}">
                        {{ $registration->verification_status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Info Pembayaran --}}
        <div class="bg-white rounded-xl border border-outline-variant p-6">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-outline-variant">
                <span class="material-symbols-outlined text-primary">payments</span>
                <h2 class="text-lg font-semibold text-on-surface">Informasi Pembayaran</h2>
            </div>

            @if ($registration->payment)
                <div class="grid grid-cols-2 gap-5 mb-6">
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Nama Pengirim</p>
                        <p class="text-sm font-semibold text-on-surface">{{ $registration->payment->sender_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Bank</p>
                        <p class="text-sm text-on-surface">{{ $registration->payment->bank_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">No. Rekening</p>
                        <p class="text-sm font-mono text-on-surface">{{ $registration->payment->account_no }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Tanggal Transfer</p>
                        <p class="text-sm text-on-surface">
                            {{ \Carbon\Carbon::parse($registration->payment->transfer_date)->format('d M Y') }}
                            {{ $registration->payment->transfer_time }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Dikirim Pada</p>
                        <p class="text-sm text-on-surface">{{ $registration->payment->submitted_at?->format('d M Y, H:i') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Status Pembayaran</p>
                        @php
                            $payStatus = $registration->payment->status;
                            $payClass  = match($payStatus) {
                                'confirmed' => 'bg-green-100 text-green-700',
                                'pending'   => 'bg-yellow-100 text-yellow-700',
                                'rejected'  => 'bg-red-100 text-red-700',
                                default     => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="px-2 py-1 rounded-full text-[11px] font-bold uppercase {{ $payClass }}">
                            {{ $payStatus }}
                        </span>
                    </div>
                </div>

                {{-- Catatan admin sebelumnya --}}
                @if ($registration->payment->notes)
                    <div class="mb-6 p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                        <p class="text-xs text-secondary uppercase tracking-wide mb-1">Catatan Admin</p>
                        <p class="text-sm text-on-surface">{{ $registration->payment->notes }}</p>
                    </div>
                @endif

                {{-- Form Konfirmasi / Tolak Pembayaran (hanya jika masih pending) --}}
                @if ($registration->payment->status === 'pending')
                    <form method="POST" action="{{ route('admin.participants.payment', $registration) }}">
                        @csrf @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-xs text-secondary uppercase tracking-wide mb-1.5">
                                Catatan untuk Peserta (opsional)
                            </label>
                            <textarea name="notes" rows="3"
                                class="w-full border border-outline-variant rounded-lg p-3 text-sm focus:ring-primary focus:border-primary outline-none"
                                placeholder="Catatan mengenai pembayaran ini...">{{ old('notes') }}</textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" name="status" value="confirmed"
                                class="flex-1 flex items-center justify-center gap-2 py-3 bg-green-700 hover:bg-green-800 text-white rounded-xl text-sm font-semibold transition-colors"
                                onclick="return confirm('Konfirmasi pembayaran ini?')">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                Konfirmasi Pembayaran
                            </button>
                            <button type="submit" name="status" value="rejected"
                                class="flex-1 flex items-center justify-center gap-2 py-3 bg-error hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition-colors"
                                onclick="return confirm('Tolak pembayaran ini?')">
                                <span class="material-symbols-outlined text-[18px]">cancel</span>
                                Tolak Pembayaran
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-3 rounded-lg border text-sm
                        {{ $registration->payment->status === 'confirmed'
                            ? 'bg-green-50 border-green-200 text-green-800'
                            : 'bg-red-50 border-red-200 text-red-800' }}">
                        <span class="material-symbols-outlined text-[16px] align-middle mr-1">
                            {{ $registration->payment->status === 'confirmed' ? 'check_circle' : 'cancel' }}
                        </span>
                        Pembayaran sudah
                        {{ $registration->payment->status === 'confirmed' ? 'dikonfirmasi' : 'ditolak' }}
                        @if ($registration->payment->confirmed_at)
                            pada {{ $registration->payment->confirmed_at->format('d M Y, H:i') }}
                        @endif
                    </div>
                @endif

            @else
                <div class="py-8 text-center text-sm text-secondary">
                    <span class="material-symbols-outlined text-[40px] block mb-2 opacity-40">receipt_long</span>
                    Peserta belum mengirimkan bukti pembayaran.
                </div>
            @endif
        </div>

        {{-- Verifikasi Registrasi --}}
        <div class="bg-white rounded-xl border border-outline-variant p-6">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-outline-variant">
                <span class="material-symbols-outlined text-primary">verified_user</span>
                <h2 class="text-lg font-semibold text-on-surface">Verifikasi Registrasi</h2>
            </div>
            <form method="POST" action="{{ route('admin.participants.verification', $registration) }}">
                @csrf @method('PATCH')
                <div class="mb-4">
                    <label class="block text-xs text-secondary uppercase tracking-wide mb-1.5">Status Verifikasi</label>
                    <select name="verification_status"
                        class="w-full border border-outline-variant rounded-lg py-2 px-3 text-sm focus:ring-primary focus:border-primary">
                        <option value="waiting"  {{ $registration->verification_status === 'waiting'  ? 'selected' : '' }}>Waiting</option>
                        <option value="verified" {{ $registration->verification_status === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ $registration->verification_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="mb-4" id="rejection-reason-wrapper"
                    style="{{ $registration->verification_status === 'rejected' ? '' : 'display:none' }}">
                    <label class="block text-xs text-secondary uppercase tracking-wide mb-1.5">Alasan Penolakan</label>
                    <textarea name="rejection_reason" rows="3"
                        class="w-full border border-outline-variant rounded-lg p-3 text-sm focus:ring-primary focus:border-primary outline-none"
                        placeholder="Jelaskan alasan penolakan...">{{ $registration->rejection_reason }}</textarea>
                </div>
                <button type="submit"
                    class="w-full py-3 bg-primary hover:opacity-90 text-white rounded-xl text-sm font-semibold transition-opacity">
                    Simpan Verifikasi
                </button>
            </form>
        </div>

    </div>

    {{-- ── RIGHT COLUMN: Bukti Transfer ── --}}
    <div class="col-span-12 lg:col-span-5">
        <div class="sticky top-24 bg-white rounded-xl border border-outline-variant p-6">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">image</span>
                    <h2 class="text-lg font-semibold text-on-surface">Bukti Transfer</h2>
                </div>
                @if ($registration->payment?->payment_proof)
                    <a href="{{ Storage::url($registration->payment->payment_proof) }}"
                        target="_blank"
                        class="p-2 hover:bg-surface-container rounded-full transition-colors text-primary"
                        title="Buka di tab baru">
                        <span class="material-symbols-outlined">open_in_new</span>
                    </a>
                @endif
            </div>

            @if ($registration->payment?->payment_proof)
                @php
                    $proofUrl = Storage::url($registration->payment->payment_proof);
                    $isPdf    = str_ends_with(strtolower($registration->payment->payment_proof), '.pdf');
                @endphp

                @if ($isPdf)
                    <div class="rounded-lg border border-outline-variant overflow-hidden bg-surface-container-high">
                        <iframe src="{{ $proofUrl }}" class="w-full h-[500px]"></iframe>
                    </div>
                @else
                    <div class="relative group rounded-lg overflow-hidden bg-surface-container-high border border-outline-variant cursor-zoom-in"
                        onclick="document.getElementById('proof-modal').classList.remove('hidden')">
                        <img src="{{ $proofUrl }}"
                            alt="Bukti Transfer"
                            class="w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        <div class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/20 transition-colors">
                            <span class="material-symbols-outlined text-white opacity-0 group-hover:opacity-100 text-[40px] transition-opacity">zoom_in</span>
                        </div>
                    </div>
                @endif

                {{-- Checklist --}}
                <div class="mt-5 p-4 bg-surface-container-low rounded-lg border border-dashed border-outline-variant">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <div>
                            <p class="text-xs font-bold text-on-surface mb-2">Checklist Verifikasi</p>
                            <ul class="text-[11px] text-on-surface-variant space-y-1">
                                <li class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px] text-green-600">check</span>
                                    Nama pengirim: {{ $registration->payment->sender_name }}
                                </li>
                                <li class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px] text-green-600">check</span>
                                    Bank: {{ $registration->payment->bank_name }}
                                </li>
                                <li class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px] text-green-600">check</span>
                                    Tanggal: {{ \Carbon\Carbon::parse($registration->payment->transfer_date)->format('d M Y') }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            @else
                <div class="py-16 text-center text-sm text-secondary">
                    <span class="material-symbols-outlined text-[48px] block mb-3 opacity-30">image_not_supported</span>
                    Belum ada bukti transfer.
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Modal Zoom Bukti Transfer --}}
@if ($registration->payment?->payment_proof && !str_ends_with(strtolower($registration->payment->payment_proof), '.pdf'))
    <div id="proof-modal"
        class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
        onclick="this.classList.add('hidden')">
        <img src="{{ Storage::url($registration->payment->payment_proof) }}"
            alt="Bukti Transfer"
            class="max-w-full max-h-full rounded-lg shadow-2xl" />
    </div>
@endif

<script>
    document.querySelector('select[name="verification_status"]')
        ?.addEventListener('change', function () {
            const wrapper = document.getElementById('rejection-reason-wrapper');
            wrapper.style.display = this.value === 'rejected' ? '' : 'none';
        });
</script>

@endsection