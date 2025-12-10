<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Registration - Karay University</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="{{ asset('asset/css/new-registration.css') }}">
</head>
<body>

<div class="page-wrapper">
    <main class="content-area">

        <div class="container">

            <div class="header-box d-flex align-items-center flex-wrap mb-4">
                <img src="{{ asset('asset/images/logo univ.png') }}" alt="Logo" class="logo me-3">
                <h1 class="header-title mb-0">NEW REGISTRATION</h1>
            </div>

            <div class="content-inner form-layout">

                @if ($errors->any())
                    <div class="alert error alert-danger mb-3">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @php
                    $isSubmitted = isset($application) && $application !== null;
                @endphp

                @if ($isSubmitted)
                    <div class="alert alert-info mb-3">
                        You have already submitted your registration. Submitting again is not allowed.
                    </div>
                @endif

                <form action="{{ $isSubmitted ? '#' : route('applications.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="new-reg-form">
                    @csrf

                    {{-- 🔒 Disable semua input kalau sudah submit --}}
                    <fieldset {{ $isSubmitted ? 'disabled' : '' }}>

                        <div class="row">

                            {{-- PERSONAL INFORMATION --}}
                            <section class="form-section col-md-6">
                                <h2>PERSONAL INFORMATION</h2>

                                <div class="field mb-2">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name"
                                           value="{{ old('full_name', $application->full_name ?? $user->nama_lengkap) }}"
                                           readonly class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>National ID (NIK)</label>
                                    <input type="text" name="national_id"
                                           value="{{ old('national_id', $application->national_id ?? '') }}"
                                           class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Place, Date of Birth</label>
                                    <div class="field-inline d-flex gap-2">
                                        <input type="text" name="place_of_birth" placeholder="Place"
                                               value="{{ old('place_of_birth', $application->place_of_birth ?? '') }}"
                                               class="form-control">
                                        <input type="date" name="date_of_birth"
                                               value="{{ old('date_of_birth', $application->date_of_birth ?? '') }}"
                                               class="form-control">
                                    </div>
                                </div>

                                <div class="field mb-2">
                                    <label>Address</label>
                                    <textarea name="address" rows="2" class="form-control">{{ old('address', $application->address ?? '') }}</textarea>
                                </div>

                                <div class="field mb-2">
                                    <label>Religion</label>
                                    <input type="text" name="religion"
                                           value="{{ old('religion', $application->religion ?? '') }}"
                                           class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Gender</label>
                                    <select name="gender" class="form-select">
                                        @php
                                            $genderValue = old('gender', $application->gender ?? '');
                                        @endphp
                                        <option value="" disabled {{ $genderValue === '' ? 'selected' : '' }}>Choose...</option>
                                        <option value="male"   {{ $genderValue === 'male'   ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ $genderValue === 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>

                                <div class="field mb-2">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone_number"
                                           value="{{ old('phone_number', $application->phone_number ?? '') }}"
                                           class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Email</label>
                                    <input type="email" name="email"
                                           value="{{ old('email', $application->email ?? $user->email) }}"
                                           readonly class="form-control">
                                </div>
                            </section>

                            {{-- RIGHT COLUMN --}}
                            <section class="form-section col-md-6">
                                <h2>PREVIOUS EDUCATION</h2>

                                <div class="field mb-2">
                                    <label>School Name</label>
                                    <input type="text" name="school_name"
                                           value="{{ old('school_name', $application->school_name ?? '') }}"
                                           class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Year of Graduation</label>
                                    <input type="text" name="graduation_year" placeholder="YYYY"
                                           value="{{ old('graduation_year', $application->graduation_year ?? '') }}"
                                           class="form-control">
                                </div>

                                <h2>FACULTY</h2>
                                <div class="field mb-2">
                                    <select name="faculty_id" required class="form-select">
                                        <option value="" disabled {{ old('faculty_id', $application->faculty_id ?? '') == '' ? 'selected' : '' }}>Choose...</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}"
                                                {{ old('faculty_id', $application->faculty_id ?? '') == $faculty->id ? 'selected' : '' }}>
                                                {{ $faculty->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <h2>MAJOR</h2>
                                <div class="field mb-2">
                                    <select name="major_id" required class="form-select">
                                        <option value="" disabled {{ old('major_id', $application->major_id ?? '') == '' ? 'selected' : '' }}>Choose...</option>
                                        @foreach($faculties as $faculty)
                                            @foreach($faculty->majors as $major)
                                                <option value="{{ $major->id }}"
                                                    {{ old('major_id', $application->major_id ?? '') == $major->id ? 'selected' : '' }}>
                                                    {{ $major->name }} ({{ $faculty->code }})
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>

                                <h2>DOCUMENT UPLOAD</h2>

                                <div class="field mb-2">
                                    <label>Ijazah</label>
                                    <input type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Family Card</label>
                                    <input type="file" name="kk" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
                                </div>

                                <div class="field mb-2">
                                    <label>Photo 3x4</label>
                                    <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control">
                                </div>
                            </section>

                        </div>

                        {{-- Tombol submit hanya muncul kalau BELUM submit --}}
                        @if (!$isSubmitted)
                            <div class="submit-wrapper mt-4 text-center">
                                <button type="submit" class="btn-submit btn btn-light px-4">
                                    SUBMIT
                                </button>
                            </div>
                        @endif

                    </fieldset>

                </form>
            </div>
        </div>
    </main>

</div>
</body>
</html>
