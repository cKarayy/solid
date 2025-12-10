<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    // HALAMAN LIST PEMBAYARAN
    public function index()
    {
        $payments = Payment::with(['application.calonMahasiswa'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.payments', compact('payments'));
    }

    // APPROVE PEMBAYARAN
    public function approve($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'verified'
        ]);

        return back()->with('success', 'Payment has been approved.');
    }

    // REJECT PEMBAYARAN
    public function reject($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'rejected'
        ]);

        return back()->with('error', 'Payment has been rejected.');
    }
}
