@extends('layouts.main')

@section('main-section')

<div class="container mt-4 mb-5">
     <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Employee Registration Form</h2>
        <a href="{{ url('/login') }}" class="btn btn-primary">Login</a>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif



    <form action="{{ url('/register-submit') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Basic Details -->
        <div class="card p-4 mb-4 shadow-sm">
            <h4>Personal Details</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" value="{{old('name')}}" placeholder="Enter full name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" value="{{old('dob')}}" name="dob" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="profile_pic" class="form-label">Profile Picture</label>
                    <input type="file" class="form-control" name="profile_pic" value="{{old('profile_pic')}}"accept="image/*">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" value="{{old('email')}}"placeholder="Enter email" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password" required>
                </div>
            </div>
        </div>

        <!-- Qualification Section -->
        <div class="card p-4 mb-4 shadow-sm">
            <h4>Qualifications</h4>
            <div id="qualificationContainer">
                <div class="row mb-2 qualification">
                    <div class="col-md-6 mb-2">
                        <input type="text" class="form-control" name="qualifications[0][degree]" placeholder="Degree / Course" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="text" class="form-control" name="qualifications[0][institute]" placeholder="Institute / University" required>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-primary" id="addQualification">+ Add Qualification</button>
        </div>

        <!-- Experience Section -->
        <div class="card p-4 mb-4 shadow-sm">
            <h4>Work Experience</h4>
            <div id="experienceContainer">
                <div class="row mb-2 experience">
                    <div class="col-md-6 mb-2">
                        <input type="text" class="form-control" name="experience[0][company]" placeholder="Company Name" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="text" class="form-control" name="experience[0][role]" placeholder="Job Role / Designation" required>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-primary" id="addExperience">+ Add Experience</button>
        </div>

        <!-- Permanent Address -->
        <div class="card p-4 mb-4 shadow-sm">
            <h4>Permanent Address</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="permanent[line1]" placeholder="Address Line 1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="permanent[line2]" placeholder="Address Line 2">
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="permanent[city]" placeholder="City" required>
                </div>
                <div class="col-md-6 mb-3">
                    <select name="permanent[state]" class="form-select" required>
                        <option value="">Select State</option>
                        <option value="UP">Uttar Pradesh</option>
                        <option value="MP">Madhya Pradesh</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Karnataka">Karnataka</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Current Address -->
        <div class="card p-4 mb-4 shadow-sm">
            <h4>Current Address</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="current[line1]" placeholder="Address Line 1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="current[line2]" placeholder="Address Line 2">
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" name="current[city]" placeholder="City" required>
                </div>
                <div class="col-md-6 mb-3">
                    <select name="current[state]" class="form-select" required>
                        <option value="">Select State</option>
                        <option value="UP">Uttar Pradesh</option>
                        <option value="MP">Madhya Pradesh</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Karnataka">Karnataka</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success px-5">Submit</button>
        </div>
    </form>
</div>

<!-- JavaScript for Add Qualification & Experience -->
<script>
document.getElementById('addQualification').addEventListener('click', function() {
    const container = document.getElementById('qualificationContainer');
    const index = container.querySelectorAll('.qualification').length;
    const newField = document.createElement('div');
    newField.classList.add('row', 'mb-2', 'qualification');
    newField.innerHTML = `
        <div class="col-md-6 mb-2">
            <input type="text" class="form-control" name="qualifications[${index}][degree]" placeholder="Degree / Course" required>
        </div>
        <div class="col-md-6 mb-2">
            <input type="text" class="form-control" name="qualifications[${index}][institute]" placeholder="Institute / University" required>
        </div>
    `;
    container.appendChild(newField);
});

document.getElementById('addExperience').addEventListener('click', function() {
    const container = document.getElementById('experienceContainer');
    const index = container.querySelectorAll('.experience').length;
    const newField = document.createElement('div');
    newField.classList.add('row', 'mb-2', 'experience');
    newField.innerHTML = `
        <div class="col-md-6 mb-2">
            <input type="text" class="form-control" name="experience[${index}][company]" placeholder="Company Name" required>
        </div>
        <div class="col-md-6 mb-2">
            <input type="text" class="form-control" name="experience[${index}][role]" placeholder="Job Role / Designation" required>
        </div>
    `;
    container.appendChild(newField);
});
</script>

@endsection
