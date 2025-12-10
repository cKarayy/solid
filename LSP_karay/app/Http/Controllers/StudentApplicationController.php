<?php

namespace App\Http\Controllers;

use App\Models\StudentApplication;
use App\Models\Faculty;
use Illuminate\Http\Request;

class StudentApplicationController extends Controller
{
    public function create()
    {
        $user        = auth()->user();
        $faculties   = Faculty::with('majors')->get();
        $application = $user->application; // if already exists

        return view('mhs.pendaftaran', compact('user', 'faculties', 'application'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        // 🔒 Cegah submit ulang
        if ($user->application) {
            return redirect()
                ->back()
                ->withErrors(['You have already submitted your application and cannot submit again.']);
        }

        $request->validate([
            // personal info
            'full_name'      => 'required|string|max:150',
            'national_id'    => 'nullable|string|max:50',
            'place_of_birth' => 'nullable|string|max:100',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'nullable|in:male,female',
            'religion'       => 'nullable|string|max:50',
            'phone_number'   => 'nullable|string|max:30',
            'address'        => 'nullable|string',
            'email'          => 'required|email',

            // education
            'school_name'     => 'nullable|string|max:150',
            'graduation_year' => 'nullable|digits:4',

            // faculty & major
            'faculty_id' => 'required|exists:faculties,id',
            'major_id'   => 'required|exists:majors,id',

            // documents
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kk'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // file uploads
        $ijazahPath = $request->file('ijazah')?->store('documents/ijazah', 'public');
        $kkPath     = $request->file('kk')?->store('documents/kk', 'public');
        $photoPath  = $request->file('photo')?->store('documents/photo', 'public');

        // 🔐 Hanya create sekali (tanpa updateOrCreate)
        StudentApplication::create([
            'calon_mahasiswa_id' => $user->id,
            'full_name'          => $request->full_name,
            'national_id'        => $request->national_id,
            'place_of_birth'     => $request->place_of_birth,
            'date_of_birth'      => $request->date_of_birth,
            'gender'             => $request->gender,
            'religion'           => $request->religion,
            'phone_number'       => $request->phone_number,
            'address'            => $request->address,
            'email'              => $request->email,
            'school_name'        => $request->school_name,
            'graduation_year'    => $request->graduation_year,
            'faculty_id'         => $request->faculty_id,
            'major_id'           => $request->major_id,
            'ijazah_path'        => $ijazahPath,
            'kk_path'            => $kkPath,
            'photo_path'         => $photoPath,
        ]);

        return redirect()
            ->route('student.registration.status')
            ->with('success', 'New student registration has been submitted successfully.');
    }

    public function showStatus()
    {
        $student = auth()->user();

        $application = StudentApplication::where('calon_mahasiswa_id', $student->id)->first();

        if (!$application) {
            return redirect('/new-registration')->withErrors('You have not submitted a registration yet.');
        }

        return view('mhs.registrationStatus', [
            'student'     => $student,
            'application' => $application,
        ]);
    }
}
