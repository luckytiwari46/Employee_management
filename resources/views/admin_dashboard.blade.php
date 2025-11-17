@extends('layouts.main')

@section('main-section')
<div class="container mt-5">
    <h2 class="text-center mb-4">Admin Dashboard</h2>

    <div class="text-end mb-3">
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Sn</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Qualification(s)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $index => $emp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($emp->profile_pic)
                            <img src="{{ asset('storage/' . $emp->profile_pic) }}" width="50" height="50" class="rounded-circle">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>
                        @foreach($emp->qualifications as $q)
                            <span class="badge bg-primary">{{ $q->degree }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('admin.employee.show', $emp->id) }}" class="btn btn-sm btn-info">View Details</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
