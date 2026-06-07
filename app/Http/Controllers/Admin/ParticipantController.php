<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Competition;
use App\Exports\ParticipantsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with([
            'participant',
            'competition',
            'payment'
        ])->orderByDesc('created_at');

        // Filter Competition
        if ($request->filled('competition_id')) {
            $query->where('competition_id', $request->competition_id);
        }

        // Filter Payment Status
        if ($request->filled('status')) {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Filter Institution
        if ($request->filled('institution')) {
            $query->whereHas('participant', function ($q) use ($request) {
                $q->where('institution', 'like', '%' . $request->institution . '%');
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('competition_number', 'like', "%{$search}%")
                    ->orWhereHas('participant', function ($pq) use ($search) {
                        $pq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    });
            });
        }

        $registrations = $query->paginate(15)->withQueryString();

        $competitions = Competition::orderBy('name')->get();

        $stats = [
            'total' => Registration::count(),
            'pending' => Registration::where('verification_status', 'waiting')->count(),
            'verified' => Registration::where('verification_status', 'verified')->count(),
        ];

        if ($request->ajax()) {
            return view('admin.participants.table', compact('registrations'))->render();
        }

        return view('admin.participants.index', compact(
            'registrations',
            'competitions',
            'stats'
        ));
    }

    public function show(Registration $registration)
    {
        $registration->load([
            'participant',
            'competition',
            'payment',
            'verifiedBy'
        ]);

        return view('admin.participants.show_payment', compact('registration'));
    }

    public function updateVerification(Request $request, Registration $registration)
    {
        $request->validate([
            'verification_status' => [
                'required',
                'in:verified,rejected,waiting'
            ],
            'rejection_reason' => [
                'required_if:verification_status,rejected',
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $registration->update([
            'verification_status' => $request->verification_status,
            'rejection_reason' => $request->verification_status === 'rejected'
                ? $request->rejection_reason
                : null,
            'verified_at' => $request->verification_status === 'verified'
                ? now()
                : null,
            'verified_by' => $request->verification_status === 'verified'
                ? Auth::id()
                : null,
        ]);

        return back()->with(
            'success',
            "Status peserta {$registration->participant->full_name} berhasil diperbarui."
        );
    }

    public function updatePayment(Request $request, Registration $registration)
    {
        $request->validate([
            'status' => [
                'required',
                'in:confirmed,rejected'
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        abort_if(
            !$registration->payment,
            404,
            'Data pembayaran tidak ditemukan.'
        );

        $registration->payment->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'confirmed_at' => $request->status === 'confirmed'
                ? now()
                : null,
        ]);

        $label = $request->status === 'confirmed'
            ? 'dikonfirmasi'
            : 'ditolak';

        return back()->with(
            'success',
            "Pembayaran {$registration->participant->full_name} berhasil {$label}."
        );
    }

    public function destroy(Registration $registration)
    {
        $name = $registration->participant->full_name ?? 'Peserta';

        $registration->delete();

        return redirect()
            ->route('admin.participants.index')
            ->with(
                'success',
                "Registrasi {$name} berhasil dihapus."
            );
    }

    public function export(Request $request)
    {
        $registrations = Registration::with([
            'participant',
            'competition',
            'payment'
        ])
            ->when($request->filled('competition_id'), function ($q) use ($request) {
                $q->where('competition_id', $request->competition_id);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->whereHas('payment', function ($pq) use ($request) {
                    $pq->where('status', $request->status);
                });
            })
            ->orderByDesc('created_at')
            ->get();

        $filename = 'peserta_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($registrations) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No. Kompetisi',
                'Nama',
                'NIM',
                'No. Telepon',
                'Institusi',
                'Kompetisi',
                'Status Bayar',
                'Status Verifikasi',
                'Tanggal Daftar'
            ]);

            foreach ($registrations as $reg) {

                fputcsv($handle, [
                    $reg->competition_number,
                    $reg->participant->full_name ?? '-',
                    $reg->participant->nim ?? '-',
                    $reg->participant->phone ?? '-',
                    $reg->participant->institution ?? '-',
                    $reg->competition->name ?? '-',
                    $reg->payment->status ?? 'unpaid',
                    $reg->verification_status,
                    $reg->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new ParticipantsExport($request),
            'peserta_' . now()->format('Ymd_His') . '.xlsx'
        );
    }
    public function exportPdf(Request $request)
    {
        $registrations = Registration::with(['participant', 'competition', 'payment'])->when($request->filled('competition_id'), function ($q) use ($request) {
            $q->where('competition_id', $request->competition_id);
        })->when($request->filled('status'), function ($q) use ($request) {
            $q->whereHas('payment', function ($pq) use ($request) {
                $pq->where('status', $request->status);
            });
        })->orderByDesc('created_at')->get();
        $pdf = Pdf::loadView('admin.participants.pdf', compact('registrations'));
        return $pdf->download('peserta_' . now()->format('Ymd_His') . '.pdf');
    }
}
