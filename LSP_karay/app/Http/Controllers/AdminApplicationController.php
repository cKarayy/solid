<?php

namespace App\Http\Controllers;

use App\Models\StudentApplication;
use App\Models\Faculty;
use App\Models\Major;
use Illuminate\Http\Request;

class AdminApplicationController extends Controller
{
    public function index()
    {
        $applications = StudentApplication::with('calonMahasiswa', 'faculty', 'major')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.studentApplication', compact('applications'));
    }

    public function approve($id)
    {
        $app = StudentApplication::findOrFail($id);
        $app->status = 'approved';
        $app->save();

        return back()->with('success', 'Application has been approved.');
    }

    public function reject($id)
    {
        $app = StudentApplication::findOrFail($id);
        $app->status = 'rejected';
        $app->save();

        return back()->with('error', 'Application has been rejected.');
    }
}
