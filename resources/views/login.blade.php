@extends('layouts.main')

@section('main-section')
<div class="container mt-5">
    <h2 class="text-center mb-4">Employee Login</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="card p-4 shadow-sm mx-auto" style="max-width: 400px;">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>

             <p class="mb-0">
                Don't have an account?
                <a href="{{ url('/register') }}" class="text-decoration-none fw-bold text-primary">Sign up here</a>.
            </p>
        </div>
    </form>
</div>
@endsection
