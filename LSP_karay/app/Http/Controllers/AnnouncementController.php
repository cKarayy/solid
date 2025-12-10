<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        // Ambil hanya pengumuman yang sudah dipublish, terbaru di atas
        $announcements = Announcement::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mhs.announcements', compact('announcements'));
    }
}
