<form
    action="{{ isset($paymentSetting)
        ? route('admin.payment-settings.update', $paymentSetting->id)
        : route('admin.payment-settings.store') }}"
    method="POST">

    @csrf

    @isset($paymentSetting)
        @method('PUT')
    @endisset

    <div class="min-h-screen">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary">
                        {{ isset($paymentSetting) ? 'Edit Payment Setting' : 'Create Payment Setting' }}
                    </h1>
                    <p class="text-gray-500">
                        Configure bank account information
                    </p>
                </div>

                <div class="flex gap-3">

                    <a href="{{ route('admin.payment-settings.index') }}"
                        class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:opacity-90">

                        {{ isset($paymentSetting) ? 'Update Payment' : 'Save Payment' }}

                    </button>

                </div>
            </div>

            <div class="grid grid-cols-12 gap-6">

                {{-- Left --}}
                <div class="col-span-12 lg:col-span-8">

                    <div class="bg-white rounded-xl shadow p-6">

                        <h3 class="font-semibold text-lg mb-5">
                            Bank Information
                        </h3>

                        <div class="space-y-5">

                            <div>
                                <label class="block mb-2">Bank Name</label>

                                <input
                                    type="text"
                                    name="bank_name"
                                    value="{{ old('bank_name', $paymentSetting->bank_name ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('bank_name') border-red-500 @enderror">

                                @error('bank_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2">Account Name</label>

                                <input
                                    type="text"
                                    name="account_name"
                                    value="{{ old('account_name', $paymentSetting->account_name ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('account_name') border-red-500 @enderror">

                                @error('account_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2">Account Number</label>

                                <input
                                    type="text"
                                    name="account_number"
                                    value="{{ old('account_number', $paymentSetting->account_number ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('account_number') border-red-500 @enderror">

                                @error('account_number')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Right --}}
                <div class="col-span-12 lg:col-span-4">

                    <div class="bg-white rounded-xl shadow p-6">

                        <h3 class="font-semibold text-lg mb-5">
                            Publish
                        </h3>

                        <div class="space-y-4">

                            <div>

                                <label class="block mb-2">
                                    Status
                                </label>

                                <select
                                    name="is_active"
                                    class="w-full border rounded-lg p-3 @error('is_active') border-red-500 @enderror">

                                    <option value="1"
                                        {{ old('is_active', $paymentSetting->is_active ?? 1) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ old('is_active', $paymentSetting->is_active ?? 1) == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                @error('is_active')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</form>