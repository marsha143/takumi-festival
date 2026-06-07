    @extends('layouts.admin')

    @section('title', 'Verifikasi Peserta')

    @section('content')
    
    

    <div class="mb-6 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-on-surface">
                Verifikasi Peserta
            </h2>
        <p class="text-sm text-secondary mt-1">
            Tinjau dan kelola registrasi kompetisi mahasiswa.
        </p>
    </div>

<div class="flex items-center gap-2">

    {{-- Export Excel --}}
    <a href="{{ route('admin.participants.exportExcel', request()->query()) }}"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition-opacity">

        <span class="material-symbols-outlined text-[18px]">
            table_view
        </span>

        Export Excel

    </a>

    {{-- Export PDF --}}
    <a href="{{ route('admin.participants.exportPdf', request()->query()) }}"
        class="flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-red-700 transition-all">

        <span class="material-symbols-outlined text-[18px]">
            picture_as_pdf
        </span>

        Export PDF

    </a>

</div>



    </div>

    @if(session('success'))

    <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-xl">

    <span class="material-symbols-outlined text-green-600 text-[18px]">
        check_circle
    </span>

    {{ session('success') }}

    </div>

    @endif

    <div class="bg-white rounded-xl border border-outline-variant p-5 mb-5">

    <form id="filterForm">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <div>

                <label class="block text-xs font-medium text-secondary uppercase tracking-wide mb-1.5">

                    Kompetisi

                </label>

                <select
                    name="competition_id"
                    id="competition_id"
                    class="w-full border-outline-variant rounded-lg py-2 text-sm">

                    <option value="">

                        Semua Kompetisi

                    </option>

                    @foreach($competitions as $comp)

                        <option
                            value="{{ $comp->id }}"
                            {{ request('competition_id')==$comp->id?'selected':'' }}>

                            {{ $comp->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="block text-xs font-medium text-secondary uppercase tracking-wide mb-1.5">

                    Status Pembayaran

                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full border-outline-variant rounded-lg py-2 text-sm">

                    <option value="">Semua Status</option>

                    <option value="paid">
                        Paid
                    </option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="rejected">
                        Rejected
                    </option>

                    <option value="expired">
                        Expired
                    </option>

                </select>

            </div>

            <div>

                <label class="block text-xs font-medium text-secondary uppercase tracking-wide mb-1.5">

                    Institusi

                </label>

                <input
                    id="institution"
                    type="text"
                    name="institution"
                    value="{{ request('institution') }}"
                    class="w-full border-outline-variant rounded-lg py-2 text-sm"
                    placeholder="Cari sekolah/kampus...">

            </div>

            <div>

                <a href="{{ route('admin.participants.index') }}"
                    class="w-full block text-center py-2 bg-secondary-container rounded-lg">

                    Reset

                </a>

            </div>

        </div>

    </form>


    </div>

    <div id="table-container">


    @include('admin.participants.table')


    </div>


    @endsection
