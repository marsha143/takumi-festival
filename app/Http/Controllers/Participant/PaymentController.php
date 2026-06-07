<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show(Registration $registration)
    {
        abort_if($registration->user_id !== Auth::id(), 403);

        $payment = Payment::where('registration_id', $registration->id)->first();

        return view('participant.payment.index', compact('registration', 'payment'));
    }

    public function store(Request $request, Registration $registration)
    {
        abort_if($registration->user_id !== Auth::id(), 403);

        $request->validate([
            'sender_name'   => 'required|string|max:255',
            'bank_name'     => 'required|string|max:100',
            'account_no'    => 'required|string|max:50',
            'transfer_date' => 'required|date',
            'transfer_time' => 'required',
            'proof'         => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
                'mimetypes:image/jpeg,image/png,application/pdf',
            ],
        ]);

        $file     = $request->file('proof');
        $filename = $file->hashName();
        $path     = $file->storeAs('payment-proofs', $filename, 'public');

Payment::create([
    'registration_id' => $registration->id,
    'amount'          => $registration->competition->registration_fee,
    'sender_name'     => $request->sender_name,
    'bank_name'       => $request->bank_name,
    'account_no'      => $request->account_no,
    'transfer_date'   => $request->transfer_date,
    'transfer_time'   => $request->transfer_time,
    'payment_proof'   => $path,
    'submitted_at'    => now(),
    'status'          => 'pending',
]);

        return redirect()
            ->route('participant.registrations.payment', $registration)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Kami akan verifikasi dalam 24 jam.');
    }
}