<form
    action="{{ isset($competition) ? route('admin.competitions.update', $competition->id) : route('admin.competitions.store') }}"
    method="POST" enctype="multipart/form-data">

    @csrf

    @isset($competition)
        @method('PUT')
    @endisset

    <div class="min-h-screen">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary">
                        {{ isset($competition) ? 'Edit Competition' : 'Create Competition' }}
                    </h1>
                    <p class="text-gray-500">Configure competition information</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.competitions.index') }}"
                        class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:opacity-90">
                        {{ isset($competition) ? 'Update Competition' : 'Save Competition' }}
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6">

                {{-- Left --}}
                <div class="col-span-12 lg:col-span-8 space-y-6">

                    {{-- General Information --}}
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-semibold text-lg mb-5">General Information</h3>
                        <div class="space-y-5">

                            <div>
                                <label class="block mb-2">Competition Name</label>
                                <input type="text" name="name" value="{{ old('name', $competition->name ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block mb-2">Competition ID</label>
                                    <input type="text" name="id_competition"
                                        value="{{ old('id_competition', $competition->id_competition ?? '') }}"
                                        placeholder="e.g. T261"
                                        class="w-full border rounded-lg p-3 @error('id_competition') border-red-500 @enderror">
                                    @error('id_competition')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-2">Location</label>
                                    <input type="text" name="location"
                                        value="{{ old('location', $competition->location ?? '') }}"
                                        class="w-full border rounded-lg p-3 @error('location') border-red-500 @enderror">
                                    @error('location')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2">Description</label>
                                <textarea name="description" rows="6"
                                    class="w-full border rounded-lg p-3 @error('description') border-red-500 @enderror">{{ old('description', $competition->description ?? '') }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Logistics & Quota --}}
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-semibold text-lg mb-5">Logistics & Quota</h3>
                        <div class="grid md:grid-cols-2 gap-5">

                            <div>
                                <label class="block mb-2">Registration Fee (Rp)</label>
                                <input type="number" name="registration_fee" min="0" step="0.01"
                                    value="{{ old('registration_fee', $competition->registration_fee ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('registration_fee') border-red-500 @enderror">
                                @error('registration_fee')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2">Participant Quota</label>
                                <input type="number" name="quota" min="1"
                                    value="{{ old('quota', $competition->quota ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('quota') border-red-500 @enderror">
                                @error('quota')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                </div>

                {{-- Right --}}
                <div class="col-span-12 lg:col-span-4 space-y-6">

                    {{-- Publish --}}
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-semibold text-lg mb-5">Publish</h3>
                        <div class="space-y-4">

                            <div>
                                <label class="block mb-2">Start Date</label>
                                <input type="date" name="start_date"
                                    value="{{ old('start_date', $competition->start_date ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('start_date') border-red-500 @enderror">
                                @error('start_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2">Registration Deadline</label>
                                <input type="date" name="registration_deadline"
                                    value="{{ old('registration_deadline', $competition->registration_deadline ?? '') }}"
                                    class="w-full border rounded-lg p-3 @error('registration_deadline') border-red-500 @enderror">
                                @error('registration_deadline')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2">Status</label>
                                <select name="status"
                                    class="w-full border rounded-lg p-3 @error('status') border-red-500 @enderror">
                                    <option value="active"
                                        {{ old('status', $competition->status ?? 'active') == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive"
                                        {{ old('status', $competition->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                                @error('status')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Competition Image --}}

                </div>

            </div>
        </div>
    </div>

</form>
