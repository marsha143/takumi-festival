<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class MyRegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with('competition')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('participant.registrations.index', compact('registrations'));
    }

    public function show(Registration $registration)
    {
        // Pastikan hanya pemilik yang bisa lihat
        abort_if($registration->user_id !== Auth::id(), 403);

        $registration->load('competition');
        return view('participant.registrations.show', compact('registration'));
    }
}