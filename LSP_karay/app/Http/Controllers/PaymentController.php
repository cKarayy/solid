<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\StudentApplication;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function showForm()
    {
        $student = auth()->user();

        $application = StudentApplication::with('major')
            ->where('calon_mahasiswa_id', $student->id)
            ->firstOrFail();

        // cek apakah sudah approved
        $isApproved = $application->status === 'approved';

        $payment = null;

        if ($isApproved) {
            // hanya generate payment kalau SUDAH approved
            $payment = Payment::firstOrCreate(
                ['student_application_id' => $application->id],
                [
                    'amount'                    => $application->major->tuition_fee,
                    'bank_name'                 => 'BCA',
                    'university_account_number' => '8555999999',
                    'university_account_holder' => 'Karay University',
                    'deadline'                  => now()->addDay()->toDateString(),
                ]
            );
        }

         // CEK DEADLINE
        // if (now()->greaterThan($payment->deadline)) {
        //     return redirect()->route('registration.status')
        //         ->withErrors('Your payment deadline has passed. Please contact the administration.');
        // }

        // TIDAK redirect lagi, cukup kirim flag ke view
        return view('mhs.payment', compact('application', 'payment', 'isApproved'));
    }

    public function submit(Request $request)
    {
        $student = auth()->user();

        $application = StudentApplication::where('calon_mahasiswa_id', $student->id)->firstOrFail();
        $payment = Payment::where('student_application_id', $application->id)->firstOrFail();

        // CEK DEADLINE LAGI
        if (now()->greaterThan($payment->deadline)) {
            return back()->withErrors('Payment failed. The payment deadline has passed.');
        }
        
        $request->validate([
            'payer_account_number' => 'required|string|max:50',
            'payer_account_name'   => 'required|string|max:100',
            'payment_date'         => 'required|date',
            'receipt'              => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $receiptPath = $request->file('receipt')->store('payments/receipts', 'public');

        $payment->update([
            'payer_account_number' => $request->payer_account_number,
            'payer_account_name'   => $request->payer_account_name,
            'payment_date'         => $request->payment_date,
            'receipt_path'         => $receiptPath,
            'status'               => 'pending',
        ]);

        return back()->with('success', 'Your payment confirmation has been submitted. Please wait for admin verification.');
    }
}
