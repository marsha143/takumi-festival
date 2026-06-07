```blade
@extends('layouts.admin')
@section('title', 'Payment Settings')

@section('content')
<div class="p-gutter flex-1">

    {{-- Header --}}
    <form method="GET" action="{{ route('admin.payment-settings.index') }}">
        <div class="mb-stack-lg flex items-center gap-4">

            <div class="relative flex-1">
                <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-outline">
                    <span class="material-symbols-outlined">search</span>
                </button>

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search bank..."
                    class="w-full bg-surface-container-low border border-outline-variant rounded-xl pl-10 pr-4 py-3 text-body-md focus:ring-2 focus:ring-primary focus:outline-none">
            </div>

            <a href="{{ route('admin.payment-settings.create') }}"
                class="shrink-0 flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl font-label-md hover:bg-green-700">
                <span class="material-symbols-outlined">add</span>
                <span>Tambah Rekening</span>
            </a>

        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-xl border border-green-200">
                {{ session('success') }}
            </div>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant">
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Bank</th>
                        <th class="px-6 py-4">Nama Pemilik</th>
                        <th class="px-6 py-4">No Rekening</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-outline-variant">

                    @forelse($paymentSettings as $payment)

                        <tr class="hover:bg-primary/5">

                            <td class="px-6 py-4">
                                {{ $loop->iteration + ($paymentSettings->firstItem() - 1) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->bank_name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->account_name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->account_number }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                @if($payment->is_active)

                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                        ACTIVE
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                        INACTIVE
                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-end gap-2">
<a href="{{ route('admin.payment-settings.show', $payment->id) }}"
    class="p-2 text-primary hover:bg-primary-container/20 rounded-lg transition-colors"
    title="Detail">
    <span class="material-symbols-outlined">
        visibility
    </span>
</a>
                                    <a href="{{ route('admin.payment-settings.edit',$payment->id) }}"
                                        class="p-2 text-secondary hover:bg-secondary-container rounded-lg">

                                        <span class="material-symbols-outlined">
                                            edit
                                        </span>

                                    </a>

                                    <form action="{{ route('admin.payment-settings.destroy',$payment->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus rekening ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="p-2 text-error hover:bg-error-container rounded-lg">

                                            <span class="material-symbols-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-10 text-secondary">

                                Belum ada data rekening.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-6 py-4 flex justify-between border-t">

            <p>

                Showing {{ $paymentSettings->firstItem() ?? 0 }}
                -
                {{ $paymentSettings->lastItem() ?? 0 }}

                of

                {{ $paymentSettings->total() }} data

            </p>

            {{ $paymentSettings->links() }}

        </div>

    </div>

</div>
@endsection
```
