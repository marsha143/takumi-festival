
@extends('layouts.admin')

@section('title', 'Detail Payment Setting')

@section('content')
<div class="p-gutter flex-1">

    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-8">

            <div>
                <h1 class="text-3xl font-bold text-primary">
                    Detail Payment Setting
                </h1>
                <p class="text-gray-500">
                    Informasi rekening pembayaran
                </p>
            </div>

            <a href="{{ route('admin.payment-settings.index') }}"
                class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                Kembali
            </a>

        </div>

        {{-- Card --}}
        <div class="bg-white rounded-xl shadow p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Bank Name
                    </label>

                    <div class="font-semibold text-lg">
                        {{ $paymentSetting->bank_name }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Account Name
                    </label>

                    <div class="font-semibold text-lg">
                        {{ $paymentSetting->account_name }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Account Number
                    </label>

                    <div class="font-semibold text-lg">
                        {{ $paymentSetting->account_number }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Status
                    </label>

                    @if($paymentSetting->is_active)
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                            Active
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                            Inactive
                        </span>
                    @endif
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Created At
                    </label>

                    <div>
                        {{ $paymentSetting->created_at->format('d M Y H:i') }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">
                        Updated At
                    </label>

                    <div>
                        {{ $paymentSetting->updated_at->format('d M Y H:i') }}
                    </div>
                </div>

            </div>

            <div class="mt-8 flex gap-3">

                <a href="{{ route('admin.payment-settings.edit', $paymentSetting->id) }}"
                    class="px-5 py-2 bg-primary text-white rounded-lg hover:opacity-90">
                    Edit
                </a>

                <a href="{{ route('admin.payment-settings.index') }}"
                    class="px-5 py-2 border rounded-lg hover:bg-gray-100">
                    Kembali
                </a>

            </div>

        </div>

    </div>

</div>
@endsection
