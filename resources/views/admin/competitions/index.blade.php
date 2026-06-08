@extends('layouts.admin')
@section('title', 'Competitions')

@section('content')
    <div class="p-gutter flex-1">

        {{-- Header: Search, Tambah, Export --}}
        <form method="GET" action="{{ route('admin.competitions.index') }}">
            <div class="mb-stack-lg flex items-center gap-4">

                <div class="relative flex-1">
                    <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-outline">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kompetisi..."
                        class="w-full bg-surface-container-low border border-outline-variant rounded-xl pl-10 pr-4 py-3 text-body-md focus:ring-2 focus:ring-primary focus:outline-none" />
                </div>

                <a href="{{ route('admin.competitions.create') }}"
                    class="shrink-0 flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl font-label-md hover:bg-green-700 transition-all">
                    <span class="material-symbols-outlined">add</span>
                    <span>Tambah Kompetisi</span>
                </a>

                <button type="button"
                    class="shrink-0 flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-xl font-label-md hover:opacity-90 transition-all">
                    <span class="material-symbols-outlined">download</span>
                    <span>Export Data</span>
                </button>

            </div>

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-xl border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 mb-gutter border border-outline-variant">
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-gutter items-end">

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-secondary">Status</label>
                        <select name="status"
                            class="w-full bg-surface border-outline-variant rounded-lg py-2.5 text-body-md focus:ring-primary focus:border-primary">
                            <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="flex gap-2 lg:col-start-4">
                        <a href="{{ route('admin.competitions.index') }}"
                            class="flex-1 text-center bg-secondary-container text-on-secondary-container py-2.5 rounded-lg font-label-md hover:bg-outline-variant transition-colors">
                            Reset
                        </a>
                        <button type="submit"
                            class="flex-1 bg-primary text-on-primary py-1 rounded-lg font-label-md hover:shadow-md transition-all">
                            Terapkan Filter
                        </button>
                    </div>

                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider">Kuota</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider text-center">Batas Pendaftaran</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider text-center">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-secondary uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">

                        @forelse ($competitions as $competition)
                            <tr class="hover:bg-primary/5 transition-colors group">

                                <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                                    {{ $competition->id_competition }}
                                </td>

                                <td class="px-6 py-4 font-body-md text-body-md font-medium text-on-surface">
                                    {{ $competition->name }}
                                </td>

                                <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                                    {{ $competition->location }}
                                </td>

                                <td class="px-6 py-4 font-body-md text-body-md text-on-surface">
                                    {{ number_format($competition->quota) }} peserta
                                </td>

                                <td class="px-6 py-4 text-center font-body-md text-body-md text-on-surface">
                                    {{ \Carbon\Carbon::parse($competition->registration_deadline)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if($competition->status === 'active')
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700 uppercase">Active</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-error-container text-error uppercase">Inactive</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.competitions.show', $competition->id) }}"
                                            class="p-2 text-primary hover:bg-primary-container/20 rounded-lg transition-colors" title="Detail">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.competitions.edit', $competition->id) }}"
                                            class="p-2 text-secondary hover:bg-secondary-container rounded-lg transition-colors" title="Edit">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <form action="{{ route('admin.competitions.destroy', $competition->id) }}"
                                            method="POST" onsubmit="return confirm('Hapus kompetisi ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-error hover:bg-error-container/30 rounded-lg transition-colors" title="Delete">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-secondary">
                                    Belum ada kompetisi.
                                    <a href="{{ route('admin.competitions.create') }}" class="text-primary underline">Tambah sekarang</a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex items-center justify-between">
                <p class="text-label-md text-secondary">
                    Menampilkan {{ $competitions->firstItem() ?? 0 }}–{{ $competitions->lastItem() ?? 0 }}
                    dari {{ $competitions->total() }} kompetisi
                </p>
                <div>
                    {{ $competitions->links() }}
                </div>
            </div>

        </div>

    </div>
@endsection