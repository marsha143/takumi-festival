<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParticipantsExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return Registration::with([
                'participant',
                'competition',
                'payment'
            ])
            ->when($this->request->filled('competition_id'), function ($q) {
                $q->where('competition_id', $this->request->competition_id);
            })
            ->when($this->request->filled('status'), function ($q) {
                $q->whereHas('payment', function ($pq) {
                    $pq->where('status', $this->request->status);
                });
            })
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($reg) {
                return [
                    $reg->competition_number,
                    $reg->participant->full_name ?? '-',
                    $reg->participant->nim ?? '-',
                    $reg->participant->phone ?? '-',
                    $reg->participant->institution ?? '-',
                    $reg->competition->name ?? '-',
                    $reg->payment->status ?? 'unpaid',
                    $reg->verification_status,
                    $reg->created_at->format('d/m/Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No. Kompetisi',
            'Nama',
            'NIM',
            'No. Telepon',
            'Institusi',
            'Kompetisi',
            'Status Bayar',
            'Status Verifikasi',
            'Tanggal Daftar',
        ];
    }
}