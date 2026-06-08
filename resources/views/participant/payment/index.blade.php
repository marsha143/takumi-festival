@extends('layouts.participant')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="max-w-5xl mx-auto space-y-gutter">

    {{-- Page Header --}}
    <div class="flex flex-col space-y-2">
        <h2 class="font-headline-lg text-headline-lg text-on-background">Konfirmasi Pembayaran</h2>
        <p class="font-body-lg text-body-lg text-secondary">
            Silakan lengkapi pendaftaran Anda dengan mengirimkan bukti pembayaran di bawah ini.
        </p>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 rounded-xl flex items-start space-x-3">
            <span class="material-symbols-outlined text-green-600 mt-0.5">check_circle</span>
            <p class="font-body-md text-body-md text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">

        {{-- LEFT: Transaction Summary --}}
        <div class="lg:col-span-5 space-y-gutter">

            {{-- Summary Card --}}
            <div class="bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-outline-variant/30 overflow-hidden">
                <div class="p-stack-md border-b border-outline-variant/30 bg-primary/5">
                    <h3 class="font-title-lg text-title-lg text-primary flex items-center">
                        <span class="material-symbols-outlined mr-2">receipt_long</span>
                        Ringkasan Transaksi
                    </h3>
                </div>
                <div class="p-stack-lg space-y-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-label-md text-label-md text-secondary uppercase tracking-wider">Nomor Kompetisi</p>
<p class="font-title-lg text-title-lg text-on-surface">#{{ $registration->competition_number }}</p>
                        </div>
                        <span class="
                            px-3 py-1 rounded-full font-label-md text-label-md
                            @if(!$payment) bg-primary/10 text-primary
                            @elseif($payment->status === 'pending') bg-amber-100 text-amber-700
                            @elseif($payment->status === 'confirmed') bg-green-100 text-green-700
                            @elseif($payment->status === 'rejected') bg-error/10 text-error
                            @endif
                        ">
                            @if(!$payment) Belum Bayar
                            @elseif($payment->status === 'pending') Menunggu Verifikasi
                            @elseif($payment->status === 'confirmed') Terverifikasi
                            @elseif($payment->status === 'rejected') Ditolak
                            @endif
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <p class="font-label-md text-label-md text-secondary">Nama</p>
                            <p class="font-body-lg text-body-lg font-medium">{{ $registration->user->name }}</p>
                        </div>
                        <div>
                            <p class="font-label-md text-label-md text-secondary">Nama Kompetisi</p>
                            <p class="font-body-lg text-body-lg font-medium">{{ $registration->competition->name }}</p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-dashed border-outline-variant">
                        <div class="flex justify-between items-center">
                            <p class="font-title-lg text-title-lg text-on-surface">Total Pembayaran</p>
                            <p class="text-3xl font-bold text-primary tracking-tight">
Rp {{ number_format($registration->competition->registration_fee, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Transfer Destination --}}
            <div class="bg-surface-container-low p-stack-lg rounded-xl border border-outline-variant/30">
                <h4 class="font-label-md text-label-md text-on-surface font-bold mb-4 flex items-center">
                    <span class="material-symbols-outlined mr-2 text-primary">account_balance</span>
                    Tujuan Transfer
                </h4>
                <div class="space-y-2">
                    <p class="font-body-md text-body-md text-secondary">Bank Central Asia (BCA)</p>
                    <p class="font-title-lg text-title-lg font-bold text-on-surface select-all">8830 1928 33</p>
                    <p class="font-body-md text-body-md text-secondary">A/N Politeknik Takumi Indonesia</p>
                </div>
            </div>

        </div>

        {{-- RIGHT: Form atau Status --}}
        <div class="lg:col-span-7">
            <div class="bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-outline-variant/30 p-stack-lg">

                @if ($payment && in_array($payment->status, ['pending', 'confirmed']))
                    {{-- Sudah submit, tampilkan info --}}
                    <div class="text-center py-8 space-y-4">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                            <span class="material-symbols-outlined text-green-600 text-4xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <h4 class="font-title-lg text-title-lg text-on-surface">Bukti Sudah Dikirim</h4>
                        <p class="font-body-md text-body-md text-secondary">
                            Tim admin sedang memverifikasi pembayaran kamu. Proses ini biasanya memakan waktu hingga 24 jam.
                        </p>
                        @if ($payment->submitted_at)
                            <p class="font-label-md text-label-md text-secondary">
                                Dikirim pada: {{ $payment->submitted_at->translatedFormat('d F Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                @else
                    {{-- Form pembayaran --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-error/10 border border-error/30 rounded-xl">
                            <ul class="list-disc list-inside text-error font-body-md space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('participant.registrations.payment.store', $registration) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Nama Pengirim</label>
                                <input
                                    type="text"
                                    name="sender_name"
                                    value="{{ old('sender_name') }}"
                                    placeholder="e.g. Alex Rivera"
                                    class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('sender_name') border-error @enderror"
                                />
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Nama Bank</label>
                                <input
                                    type="text"
                                    name="bank_name"
                                    value="{{ old('bank_name') }}"
                                    placeholder="e.g. Bank Mandiri"
                                    class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('bank_name') border-error @enderror"
                                />
                            </div>
                        </div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
    {{-- Account No --}}
    <div class="space-y-2">
        <label class="font-label-md text-label-md text-on-surface-variant">
            Nomor Rekening
        </label>
        <input
            type="text"
            name="account_no"
            value="{{ old('account_no') }}"
            placeholder="0000 0000 0000"
            class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('account_no') border-error @enderror"
        />
        @error('account_no')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    {{-- Amount --}}
    <div class="space-y-2">
        <label class="font-label-md text-label-md text-on-surface-variant">
            Jumlah Transfer
        </label>
        <input
            type="number"
            name="amount"
            value="{{ old('amount', $registration->competition->registration_fee) }}"
            placeholder="Nominal Transfer"
            class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('amount') border-error @enderror"
        />
        @error('amount')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>
</div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Tanggal Transfer</label>
                                <input
                                    type="date"
                                    name="transfer_date"
                                    value="{{ old('transfer_date') }}"
                                    class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('transfer_date') border-error @enderror"
                                />
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Waktu Transfer</label>
                                <input
                                    type="time"
                                    name="transfer_time"
                                    value="{{ old('transfer_time') }}"
                                    class="w-full rounded-lg border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary font-body-md px-4 py-2.5 @error('transfer_time') border-error @enderror"
                                />
                            </div>
                        </div>

                        {{-- Upload Proof --}}
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Upload Bukti Transfer</label>
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-stack-lg flex flex-col items-center justify-center space-y-4 hover:border-primary/50 transition-colors cursor-pointer group @error('proof') border-error @enderror"
                                id="drop-zone"
                            >
                                <div class="w-16 h-16 bg-surface-container rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <span class="material-symbols-outlined text-primary text-3xl">cloud_upload</span>
                                </div>
                                <div class="text-center">
                                    <p class="font-body-md text-body-md font-semibold" id="upload-label">
                                        Klik atau seret file ke sini untuk mengunggah
                                    </p>
                                    <p class="font-label-md text-label-md text-secondary">SVG, PNG, JPG or PDF (max. 5MB)</p>
                                </div>
                                <input class="hidden" id="file-upload" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf,.svg"/>
                            </div>
                            @error('proof')
                                <p class="text-error font-label-md text-label-md">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4">
                            <button
                                type="submit"
                                class="w-full bg-primary text-on-primary py-4 rounded-[12px] font-title-lg text-title-lg font-bold shadow-lg shadow-primary/20 hover:bg-primary-container active:scale-[0.98] transition-all flex items-center justify-center group"
                            >
                                Kirim Konfirmasi
                                <span class="material-symbols-outlined ml-2 group-hover:translate-x-1 transition-transform">send</span>
                            </button>
                        </div>
                    </form>
                @endif

            </div>
        </div>

    </div>

    {{-- Tips --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-stack-md pt-8">
        <div class="bg-surface-container-lowest p-stack-md rounded-xl border border-outline-variant/20 flex items-start space-x-4">
            <div class="p-2 bg-error/5 rounded-lg">
                <span class="material-symbols-outlined text-error">verified</span>
            </div>
            <div>
                <h5 class="font-label-md text-label-md font-bold">Verifikasi Aman</h5>
                <p class="text-[11px] text-secondary">Semua pembayaran diproses melalui gateway terenkripsi untuk keamanan Anda.</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-stack-md rounded-xl border border-outline-variant/20 flex items-start space-x-4">
            <div class="p-2 bg-primary/5 rounded-lg">
                <span class="material-symbols-outlined text-primary">schedule</span>
            </div>
            <div>
                <h5 class="font-label-md text-label-md font-bold">Verifikasi Cepat</h5>
                <p class="text-[11px] text-secondary">Tim admin kami biasanya memverifikasi bukti transfer dalam 24 jam setelah pengiriman.</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-stack-md rounded-xl border border-outline-variant/20 flex items-start space-x-4">
            <div class="p-2 bg-tertiary-container/5 rounded-lg">
                <span class="material-symbols-outlined text-tertiary-container">contact_support</span>
            </div>
            <div>
                <h5 class="font-label-md text-label-md font-bold">Butuh Bantuan?</h5>
                <p class="text-[11px] text-secondary">Hubungi layanan dukungan kami jika Anda mengalami masalah selama proses pembayaran.</p>
            </div>
        </div>
    </div>

</div>


@endsection