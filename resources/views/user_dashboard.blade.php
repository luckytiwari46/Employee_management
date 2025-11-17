@extends('layouts.main')

@section('main-section')
<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>User Dashboard</h2>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 shadow-sm mb-4">
        <div class="text-center">
            <img src="{{ asset('storage/' . $user->profile_pic) }}" class="rounded-circle mb-3" width="120" height="120">
            <h4>{{ $user->name }}</h4>
            <p>{{ $user->email }}</p>
        </div>

        <h5>Personal Info</h5>
        <ul>
            <li><strong>Date of Birth:</strong> {{ $user->dob }}</li>
        </ul>
    </div>

    <!-- Qualifications Section -->
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>Qualifications</span>
            <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#addQualificationForm">+ Add Qualification</button>
        </h5>

        <ul class="mt-3">
            @forelse($user->qualifications as $q)
                <li>{{ $q->degree }} — {{ $q->institute }}</li>
            @empty
                <li>No qualifications added yet.</li>
            @endforelse
        </ul>

        <div class="collapse mt-3" id="addQualificationForm">
            <form action="{{ route('user.addQualification') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="degree" placeholder="Degree / Course" required>
                    </div>
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="institute" placeholder="Institute / University" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-success w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Experience Section -->
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>Experience</span>
            <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#addExperienceForm">+ Add Experience</button>
        </h5>

        <ul class="mt-3">
            @forelse($user->experiences as $e)
                <li>{{ $e->company }} — {{ $e->role }}</li>
            @empty
                <li>No experiences added yet.</li>
            @endforelse
        </ul>

        <div class="collapse mt-3" id="addExperienceForm">
            <form action="{{ route('user.addExperience') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="company" placeholder="Company Name" required>
                    </div>
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="role" placeholder="Job Role / Designation" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-success w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Address Section -->
    <div class="card p-4 shadow-sm">
        <h5>Addresses</h5>

        @php
            $perm = $user->addresses->where('type', 'permanent')->first();
            $curr = $user->addresses->where('type', 'current')->first();
        @endphp

        <p><strong>Permanent:</strong>
            {{ $perm ? $perm->line1 . ', ' . $perm->line2 . ', ' . $perm->city . ', ' . $perm->state : 'Not added' }}
        </p>

        <p><strong>Current:</strong>
                       {{ $perm ? $perm->line1 . ',' . $perm->line2 . ', ' . $perm->city . ', ' . $perm->state : 'Not added' }}

        </p>
    </div>
</div>
@endsection
