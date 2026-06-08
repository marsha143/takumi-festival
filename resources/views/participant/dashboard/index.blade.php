
@extends('layouts.participant')
@section('title', 'Dashboard participant')

@section('content')


    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-1">
            <div>
                <h2 class="text-4xl font-bold">
                    Dasbor Peserta
                </h2>
            </div>

        </div>

        <!-- Content -->
        <div class="grid lg:grid-cols-3 gap-8">

            <!-- LEFT -->
            <div class="lg:col-span-2">

                <!-- Cards -->
                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Payment -->
                    <div class="glass-card rounded-2xl p-6 shadow-sm">

                        <div class="flex justify-between">

                            <div class="bg-gray-100 p-3 rounded-lg">
                                <p>
                                    Pembayaran
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">

                            <p class="uppercase tracking-widest text-gray-400 text-sm">
                                Status Pembayaran
                            </p>

                            <h2 class="text-5xl font-light mt-2">
                                Pending
                            </h2>

                        </div>

                    </div>

                    <!-- Member -->

                    <div class="glass-card rounded-2xl p-6 shadow-sm">

                        <div class="bg-gray-100 w-fit p-3 rounded-lg">

                            <span class="material-symbols-outlined">
                                badge
                            </span>

                        </div>

                        <div class="mt-6">

                            <p class="uppercase tracking-widest text-gray-400 text-sm">
                                ID Member
                            </p>

                            <h2 class="text-4xl font-medium mt-2">
                                #TAK-2024
                            </h2>

                        </div>

                    </div>

                </div>

                <!-- Schedule -->

                <div class="glass-card rounded-2xl shadow-sm p-8 mt-8">

                    <div class="flex justify-between mb-6">

                        <h3 class="text-3xl font-semibold">
                            Jadwal Kompetisi
                        </h3>

                        <button class="text-blue-600">
                            Lihat Jadwal
                        </button>

                    </div>

                    <div class="space-y-5">

                        <div class="border rounded-xl p-5 flex items-center">

                            <div class="w-20 text-center">

                                <p class="text-sm font-bold text-gray-500">
                                    JUNI
                                </p>

                                <p class="text-3xl text-blue-600">
                                    10
                                </p>

                            </div>

                            <div class="w-px h-12 bg-gray-300 mx-5"></div>

                            <div class="flex-1">

                                <h4 class="font-bold text-xl">
                                    Coswalk
                                </h4>

                                <p class="text-gray-500">
                                    Living • 09:00 AM
                                </p>

                            </div>

                        </div>

                        <div class="border rounded-xl p-5 flex items-center">

                            <div class="w-20 text-center">

                                <p class="text-sm font-bold text-gray-500">
                                    JUNI
                                </p>

                                <p class="text-3xl">
                                    10
                                </p>

                            </div>

                            <div class="w-px h-12 bg-gray-300 mx-5"></div>

                            <div class="flex-1">

                                <h4 class="font-bold text-xl">
                                    Nihonggo Shiken
                                </h4>

                                <p class="text-gray-500">
                                    Gedung Takumi • 09:00 AM
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div>

                <div class="glass-card rounded-2xl shadow-sm p-8 sticky top-24">

                    <h3 class="text-3xl font-semibold mb-6">
                        Registrasi progres
                    </h3>

                    <div class="flex justify-between mb-3">

                        <span>Pendaftaran profile</span>

                        <span class="font-bold text-blue-600">
                            85%
                        </span>

                    </div>

                    <div class="w-full h-2 bg-gray-200 rounded-full mb-8">

                        <div class="bg-blue-600 h-2 rounded-full w-[85%]">

                        </div>

                    </div>

                    <div class="space-y-5">

                        <div class="flex gap-3 text-green-600">

                            <span class="material-symbols-outlined">
                                check_circle
                            </span>

                            <span>
                                Indentitas Terverifikasi
                            </span>

                        </div>

                        <div class="flex gap-3 text-green-600">

                            <span class="material-symbols-outlined">
                                check_circle
                            </span>

                            <span>
                                Status Terverifikasi
                            </span>

                        </div>

                        <div class="flex gap-3 text-gray-500">

                            <span class="material-symbols-outlined">
                                radio_button_unchecked
                            </span>

                            <span>
                                data diri belum lengkap
                            </span>

                        </div>

                    </div>

                    <button
                        class="w-full mt-8 border border-blue-600 text-blue-600 py-3 rounded-xl hover:bg-blue-50">

                        Isi Profilmu Sekarang

                    </button>

                </div>

            </div>

        </div>

    </div>


@endsection