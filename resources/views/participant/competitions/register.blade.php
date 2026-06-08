@extends('layouts.participant')
@section('title', 'Registration Form')

@section('content')



        {{-- Competition Info Banner --}}
        <div class="mb-8 p-4 bg-primary/5 border border-primary/20 rounded-xl flex items-center justify-between">
            <div>
                <h2 class="font-headline-md text-headline-md text-primary">{{ $competition->name }}</h2>
                <p class="font-body-md text-body-md text-secondary mt-1">
                    Deadline: {{ \Carbon\Carbon::parse($competition->registration_deadline)->format('d M Y') }}
                    &nbsp;·&nbsp; Quota: {{ number_format($competition->quota) }} peserta
                    &nbsp;·&nbsp;
                    @if($competition->registration_fee == 0)
                        Free Entry
                    @else
                        Biaya Pendaftaran: Rp {{ number_format($competition->registration_fee, 0, ',', '.') }}
                    @endif
                </p>
            </div>
            <a href="{{ route('participant.competitions.index') }}"
                class="px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md text-secondary hover:bg-surface-container-low transition-colors">
                Kembali
            </a>
        </div>


        {{-- Errors --}}
        @if($errors->any())
            <div class="mb-6 px-4 py-3 bg-error-container text-error rounded-xl border border-error">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="font-body-md text-body-md">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
            action="{{ route('participant.competitions.register.store', $competition->id) }}"
            enctype="multipart/form-data"
            class="space-y-gutter">
            @csrf

            {{-- SECTION 1: Personal Info --}}
            <div class="form-card bg-surface-container-lowest rounded-xl p-8 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] border border-outline-variant">
                <div class="flex items-center gap-3 mb-8">
                    <div class="p-2 rounded-lg bg-primary-fixed text-on-primary-fixed-variant">
                        <span class="material-symbols-outlined">person</span>
                    </div>
                    <h3 class="font-title-lg text-title-lg">Informasi Pribadi</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-secondary">Nama Lengkap</label>
                        <input type="text" name="full_name"
                            value="{{ old('full_name', $participant->full_name ?? '') }}"
                            placeholder="e.g. John Doe"
                            class="px-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all @error('full_name') border-red-500 @enderror">
                        @error('full_name')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-secondary">NIM / NIS</label>
                        <input type="text" name="nim"
                            value="{{ old('nim', $participant->nim ?? '') }}"
                            placeholder="Nomor pendaftaran institusi"
                            class="px-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all @error('nim') border-red-500 @enderror">
                        @error('nim')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-secondary">Nomor Telepon</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-3 text-outline text-[20px]">phone</span>
                            <input type="tel" name="phone"
                                value="{{ old('phone', $participant->phone ?? '') }}"
                                placeholder="+62 8xx xxxx xxxx"
                                class="w-full pl-10 pr-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all @error('phone') border-red-500 @enderror">
                        </div>
                        @error('phone')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-secondary">Institusi</label>
                        <input type="text" name="institution"
                            value="{{ old('institution', $participant->institution ?? '') }}"
                            placeholder="Nama Sekolah / Universitas"
                            class="px-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all @error('institution') border-red-500 @enderror">
                        @error('institution')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2 md:col-span-2">
                        <label class="font-label-md text-label-md text-secondary">Alamat Lengkap</label>
                        <textarea name="address" rows="2"
                            placeholder="Nama jalan, nomor rumah, dll."
                            class="px-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all @error('address') border-red-500 @enderror">{{ old('address', $participant->address ?? '') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>


            {{-- Form Actions --}}
            <div class="flex items-center justify-between pt-6">
                <a href="{{ route('participant.competitions.index') }}"
                    class="px-8 py-3 rounded-xl border border-outline text-secondary font-label-md text-label-md hover:bg-surface-container-high transition-all active:scale-95">
                    Kembali
                </a>
                <button type="submit"
                    class="px-8 py-3 rounded-xl bg-primary text-white font-label-md text-label-md hover:bg-primary-container transition-all shadow-md active:scale-95 flex items-center gap-2">
                    <span>Daftar</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>

        </form>


@endsection