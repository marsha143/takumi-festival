@extends('layouts.admin')

@section('title', 'Detail Kompetisi')

@section('content')
<div class="p-gutter flex-1">

    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-8">

            <div>
                <h1 class="text-3xl font-bold text-primary">
                    Detail Kompetisi
                </h1>

                <p class="text-gray-500">
                    Informasi lengkap kompetisi
                </p>
            </div>

            <a href="{{ route('admin.competitions.index') }}"
                class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                Kembali
            </a>

        </div>

        <div class="grid grid-cols-12 gap-6">

            {{-- Informasi Kompetisi --}}
            <div class="col-span-12 lg:col-span-8">

                <div class="bg-white rounded-xl shadow p-6">

                    <h3 class="font-semibold text-lg mb-6">
                        Informasi Kompetisi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                ID Kompetisi
                            </label>

                            <div class="font-semibold text-lg">
                                {{ $competition->id_competition }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Nama Kompetisi
                            </label>

                            <div class="font-semibold text-lg">
                                {{ $competition->name }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Lokasi
                            </label>

                            <div class="font-semibold">
                                {{ $competition->location }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Kuota Peserta
                            </label>

                            <div class="font-semibold">
                                {{ number_format($competition->quota) }} Peserta
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-500 mb-1">
                                Batas Pendaftaran
                            </label>

                            <div class="font-semibold">
                                {{ \Carbon\Carbon::parse($competition->registration_deadline)->format('d F Y') }}
                            </div>
                        </div>

                    </div>

                    @if(!empty($competition->description))
                        <div class="mt-8">

                            <label class="block text-sm text-gray-500 mb-2">
                                Deskripsi Kompetisi
                            </label>

                            <div class="border rounded-lg p-4 bg-gray-50 leading-relaxed">
                                {{ $competition->description }}
                            </div>

                        </div>
                    @endif

                </div>

            </div>

            {{-- Status --}}
            <div class="col-span-12 lg:col-span-4">

                <div class="bg-white rounded-xl shadow p-6">

                    <h3 class="font-semibold text-lg mb-5">
                        Informasi Status
                    </h3>

                    <div class="space-y-5">

                        <div>

                            <label class="block text-sm text-gray-500 mb-2">
                                Status
                            </label>

                            @if($competition->status == 'active')
                                <span class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                                    Tidak Aktif
                                </span>
                            @endif

                        </div>

                        <div>

                            <label class="block text-sm text-gray-500 mb-1">
                                Dibuat Pada
                            </label>

                            <div>
                                {{ $competition->created_at->format('d M Y H:i') }}
                            </div>

                        </div>

                        <div>

                            <label class="block text-sm text-gray-500 mb-1">
                                Terakhir Diubah
                            </label>

                            <div>
                                {{ $competition->updated_at->format('d M Y H:i') }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-8 flex gap-3">

            <a href="{{ route('admin.competitions.edit', $competition->id) }}"
                class="px-6 py-2 bg-primary text-white rounded-lg hover:opacity-90">
                Edit
            </a>

            <a href="{{ route('admin.competitions.index') }}"
                class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                Kembali
            </a>

        </div>

    </div>

</div>
@endsection
