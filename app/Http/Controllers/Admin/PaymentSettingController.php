<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $paymentSettings = PaymentSetting::latest()->paginate(10);

        return view('admin.payment.index', compact('paymentSettings'));
    }

    public function create()
    {
        return view('admin.payment.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'is_active' => 'required|boolean',
        ]);

        if ($request->boolean('is_active')) {
            PaymentSetting::query()->update([
                'is_active' => false,
            ]);
        }

        PaymentSetting::create([
            'bank_name'      => $request->bank_name,
            'account_name'   => $request->account_name,
            'account_number' => $request->account_number,
            'is_active'      => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.payment-settings.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function show(PaymentSetting $paymentSetting)
    {
        return view('admin.payment.show', compact('paymentSetting'));
    }

    public function edit(PaymentSetting $paymentSetting)
    {
        return view('admin.payment.edit', compact('paymentSetting'));
    }

    public function update(Request $request, PaymentSetting $paymentSetting)
    {
        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'is_active' => 'required|boolean',
        ]);

        if ($request->boolean('is_active')) {
            PaymentSetting::where('id', '!=', $paymentSetting->id)
                ->update([
                    'is_active' => false,
                ]);
        }

        $paymentSetting->update([
            'bank_name'      => $request->bank_name,
            'account_name'   => $request->account_name,
            'account_number' => $request->account_number,
            'is_active'      => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.payment-settings.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentSetting $paymentSetting)
    {
        $paymentSetting->delete();

        return redirect()
            ->route('admin.payment-settings.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}

