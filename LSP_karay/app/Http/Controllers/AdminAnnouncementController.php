<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AdminAnnouncementController extends Controller
{
    // LIST + FORM TAMBAH DI SATU HALAMAN
    public function index()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->get();

        return view('admin.announcements', compact('announcements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:200',
            'content' => 'required|string',
            'status'  => 'required|in:draft,published',
        ]);

        Announcement::create([
            'title'        => $request->input('title'),
            'content'      => $request->input('content'),   // ⬅ ini
            'status'       => $request->input('status'),
            'published_at' => $request->input('status') === 'published' ? now() : null,
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement has been created.');
    }


    public function edit($id)
    {
        $announcement   = Announcement::findOrFail($id);
        $announcements  = Announcement::orderBy('created_at', 'desc')->get();

        // kita pakai view yang sama, tapi kirim $announcement untuk form edit
        return view('admin.announcements', compact('announcements', 'announcement'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|string|max:200',
            'content' => 'required|string',
            'status'  => 'required|in:draft,published',
        ]);

        $announcement = Announcement::findOrFail($id);

        $announcement->update([
            'title'        => $request->input('title'),
            'content'      => $request->input('content'),   // ⬅ ini juga
            'status'       => $request->input('status'),
            'published_at' => $request->input('status') === 'published'
                ? ($announcement->published_at ?? now())
                : null,
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement has been updated.');
    }


    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement has been deleted.');
    }
}
