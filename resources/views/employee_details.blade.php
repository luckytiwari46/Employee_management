@extends('layouts.main')

@section('main-section')
<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">Employee Details</h2>

    <div class="text-end mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card p-4 shadow-sm">
        <div class="text-center mb-4">
            @if($employee->profile_pic)
                <img src="{{ asset('storage/' . $employee->profile_pic) }}" width="120" height="120" class="rounded-circle mb-2">
            @endif
            <h4>{{ $employee->name }}</h4>
            <p>{{ $employee->email }}</p>
        </div>

        <h5>Personal Info</h5>
        <ul>
            <li><strong>DOB:</strong> {{ $employee->dob }}</li>
            <li><strong>Admin:</strong> {{ $employee->is_admin ? 'Yes' : 'No' }}</li>
        </ul>

        <h5>Qualifications</h5>
        <ul>
            @foreach($employee->qualifications as $q)
                <li>{{ $q->degree }} — {{ $q->institute }}</li>
            @endforeach
        </ul>

        <h5>Experiences</h5>
        <ul>
            @forelse($employee->experiences as $e)
                <li>{{ $e->company }} — {{ $e->role }}</li>
            @empty
                <li>No experience added.</li>
            @endforelse
        </ul>

        <h5>Permanent Address</h5>
        @php $perm = $employee->addresses->where('type', 'permanent')->first(); @endphp
        @if($perm)
            <p>{{ $perm->line1 }}, {{ $perm->line2 }}, {{ $perm->city }}, {{ $perm->state }}</p>
        @else
            <p>No permanent address provided.</p>
        @endif

        <h5>Current Address</h5>
        @php $curr = $employee->addresses->where('type', 'current')->first(); @endphp
        @if($curr)
            <p>{{ $curr->line1 }}, {{ $curr->line2 }}, {{ $curr->city }}, {{ $curr->state }}</p>
        @else
            <p>No current address provided.</p>
        @endif
    </div>
</div>
@endsection
