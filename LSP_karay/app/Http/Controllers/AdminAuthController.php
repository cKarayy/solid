<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\CalonMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function pendingAccounts()
    {
        // Pending (belum diproses)
        $pending = CalonMahasiswa::where('status_verifikasi', 'pending')->get();

        // History (sudah diverifikasi atau ditolak)
        $history = CalonMahasiswa::whereIn('status_verifikasi', ['verified', 'rejected'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.pendingAkun', compact('pending', 'history'));
    }

    public function verifyAccount($id)
    {
        $mhs = CalonMahasiswa::findOrFail($id);
        $mhs->status_verifikasi = 'verified';
        $mhs->save();

        return back()->with('success', 'Account verified successfully!');
    }

    public function rejectAccount($id)
    {
        $mhs = CalonMahasiswa::findOrFail($id);
        $mhs->status_verifikasi = 'rejected';
        $mhs->save();

        return back()->with('error', 'Account rejected.');
    }

    public function dashboard()
    {
        // Pending accounts (belum diverifikasi)
        $pending_accounts = CalonMahasiswa::where('status_verifikasi', 'pending')->count();

        // Pending payments (menunggu verifikasi pembayaran)
        $pending_payments = \App\Models\Payment::where('status', 'pending')->count();
        
        // Pending student applications
        $pending_applications = \App\Models\StudentApplication::where('status', 'pending')->count();

        // Draft announcements
        $total_announcements = \App\Models\Announcement::where('status', 'draft')->count();

        return view('admin.dashboardAdm', compact(
            'pending_accounts',
            'pending_payments',
            'pending_applications',
            'total_announcements'
        ));
    }
}
