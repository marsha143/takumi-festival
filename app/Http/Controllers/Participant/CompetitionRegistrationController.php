<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetitionRegistrationController extends Controller
{
    public function create(Competition $competition)
    {
        $participant = Participant::where('user_id', Auth::id())->first();

        return view('participant.competitions.register', compact('competition', 'participant'));
    }

    public function store(Request $request, Competition $competition)
    {
        $request->validate([
            'full_name'   => 'required|string|max:255',
            'nim'         => 'nullable|string|max:255',
            'phone'       => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'address'     => 'nullable|string',
        ]);

        Participant::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'user_id'     => Auth::id(),
                'full_name'   => $request->full_name,
                'nim'         => $request->nim,
                'phone'       => $request->phone,
                'institution' => $request->institution,
                'address'     => $request->address,
            ]
        );

        // Cek apakah sudah mendaftar kompetisi ini
        if (Registration::where('user_id', Auth::id())
            ->where('competition_id', $competition->id)
            ->exists()) {
            return back()->with('error', 'Anda sudah terdaftar pada kompetisi ini.');
        }

        // Generate nomor peserta
        $count = Registration::where('competition_id', $competition->id)->count() + 1;

        $competition_number = $competition->id_competition . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $registration = Registration::create([
            'user_id'            => Auth::id(),
            'competition_id'     => $competition->id,
            'competition_number' => $competition_number,
            'status'             => 'pending',
        ]);

        return redirect()
            ->route('participant.registrations.payment', $registration)
            ->with('success', 'Pendaftaran berhasil! Silakan selesaikan pembayaran.');
    }
}