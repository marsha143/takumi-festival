@extends('layouts.participant') @section('title', 'Daftar Kompetisi') @section('content') <div
    class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-2xl font-bold text-on-surface">Daftar Kompetisi</h2>
        <p class="text-sm text-secondary mt-1">Pilih dan daftarkan diri ke kompetisi yang tersedia.</p>
    </div>
</div> {{-- Flash Message --}} @if (session('success'))
    <div
        class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-xl">
        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span> {{ session('success') }}
    </div>
    @endif {{-- Filters --}} <div class="bg-white rounded-xl border border-outline-variant p-5 mb-5">
        <form method="GET" action="{{ route('participant.competitions.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="md:col-span-3"> <label
                        class="block text-xs font-medium text-secondary uppercase tracking-wide mb-1.5">Cari
                        Kompetisi</label> <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full border border-outline-variant rounded-lg py-2 px-3 text-sm focus:ring-primary focus:border-primary outline-none"
                        placeholder="Cari nama kompetisi atau lokasi..." /> </div>
                <div class="flex gap-2"> <a href="{{ route('participant.competitions.index') }}"
                        class="flex-1 text-center py-2 bg-secondary-container text-on-secondary-container rounded-lg text-sm hover:bg-outline-variant transition-colors">
                        Reset </a> <button type="submit"
                        class="flex-1 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:opacity-90">
                        Terapkan </button> </div>
            </div>
        </form>
    </div> {{-- Table --}} <div class="bg-white rounded-xl border border-outline-variant overflow-hidden mb-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">ID</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">Nama
                            Kompetisi</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">Lokasi</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                            Kuota</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                            Deadline</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                            Biaya</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                            Status</th>
                        <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-right">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($competitions as $comp)
                        <tr class="hover:bg-primary/5 transition-colors">
                            <td class="px-5 py-3.5 font-mono text-xs text-on-surface"> {{ $comp->id_competition }} </td>
                            <td class="px-5 py-3.5">
                                <p class="text-sm font-medium text-on-surface">{{ $comp->name }}</p>
                                <p class="text-xs text-secondary mt-0.5">{{ Str::limit($comp->description, 50) }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-on-surface">{{ $comp->location }}</td>
                            <td class="px-5 py-3.5 text-sm text-on-surface text-center">{{ $comp->quota }} peserta</td>
                            <td class="px-5 py-3.5 text-sm text-on-surface text-center">
                                {{ \Carbon\Carbon::parse($comp->registration_deadline)->format('d M Y') }} </td>
                            <td class="px-5 py-3.5 text-sm text-on-surface text-center"> Rp
                                {{ number_format($comp->registration_fee, 0, ',', '.') }} </td>
                            <td class="px-5 py-3.5 text-center"> @php $statusClass = $comp->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; @endphp <span
                                    class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $statusClass }}">
                                    {{ $comp->status }} </span> </td>
                            <td class="px-5 py-3.5 text-right"> <a
                                    href="{{ route('participant.competitions.register', $comp) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-primary text-white rounded-lg text-xs font-medium hover:opacity-90 transition-opacity">
                                    <span class="material-symbols-outlined text-[14px]">app_registration</span> Daftar
                                </a> </td>
                    </tr> @empty <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-sm text-secondary"> <span
                                    class="material-symbols-outlined text-[40px] block mb-2 opacity-40">search_off</span>
                                Tidak ada kompetisi yang tersedia. </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 bg-surface-container-low border-t border-outline-variant">
            <p class="text-xs text-secondary"> Menampilkan {{ $competitions->count() }} kompetisi </p>
        </div>
</div> @endsection
