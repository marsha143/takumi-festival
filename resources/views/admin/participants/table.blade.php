<div class="bg-white rounded-xl border border-outline-variant overflow-hidden mb-5">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">
                        No. Kompetisi
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">
                        Nama / NIM
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">
                        No. Telepon
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide">
                        Institusi
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                        Status Bayar
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-center">
                        Verifikasi
                    </th>
                    <th class="px-5 py-3.5 text-xs font-medium text-secondary uppercase tracking-wide text-right">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-outline-variant">
                @forelse ($registrations as $reg)

                    <tr class="hover:bg-primary/5 transition-colors">

                        <td class="px-5 py-3.5 font-mono text-xs text-on-surface">
                            {{ $reg->competition_number }}
                        </td>

                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">

                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                    {{ $reg->participant?->initials ?? '??' }}
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-on-surface">
                                        {{ $reg->participant?->full_name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-secondary">
                                        NIM: {{ $reg->participant?->nim ?? '-' }}
                                    </p>
                                </div>

                            </div>
                        </td>

                        <td class="px-5 py-3.5 text-sm text-on-surface">
                            {{ $reg->participant?->phone ?? '-' }}
                        </td>

                        <td class="px-5 py-3.5 text-sm text-on-surface">
                            {{ $reg->participant?->institution ?? '-' }}
                        </td>

                        @php
                            $payStatus = $reg->payment?->status ?? 'unpaid';

                            $payClass = match ($payStatus) {
                                'paid' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                'expired' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp

                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('admin.participants.show', $reg) }}"
                                class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $payClass }}">
                                {{ strtoupper($payStatus) }}
                            </a>
                        </td>

                        @php
                            $verClass = match ($reg->verification_status) {
                                'verified' => 'bg-blue-100 text-blue-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp

                        <td class="px-5 py-3.5 text-center">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $verClass }}">
                                {{ $reg->verification_status }}
                            </span>
                        </td>

                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1">

                                <a href="{{ route('admin.participants.show', $reg) }}"
                                    class="p-1.5 text-primary hover:bg-blue-50 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">
                                        visibility
                                    </span>
                                </a>

                                <form method="POST"
                                    action="{{ route('admin.participants.destroy', $reg) }}"
                                    onsubmit="return confirm('Hapus registrasi {{ addslashes($reg->participant?->full_name ?? '') }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="p-1.5 text-error hover:bg-red-50 rounded-lg transition-colors">

                                        <span class="material-symbols-outlined text-[18px]">
                                            delete
                                        </span>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-sm text-secondary">

                            <span class="material-symbols-outlined text-[40px] block mb-2 opacity-40">
                                manage_search
                            </span>

                            Tidak ada data peserta.

                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-3.5 bg-surface-container-low border-t border-outline-variant flex items-center justify-between">

        <p class="text-xs text-secondary">
            Menampilkan
            {{ $registrations->firstItem() ?? 0 }} –
            {{ $registrations->lastItem() ?? 0 }}
            dari
            {{ $registrations->total() }}
            peserta
        </p>

        {{ $registrations->links() }}

    </div>
</div>