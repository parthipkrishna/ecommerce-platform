@extends('layouts.ecomm')

@section('content')
<div class="container" style="max-width: 500px;">
    <h2>Login</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" required value="{{ old('email') }}">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required>
            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button class="btn btn-primary w-100">Login</button>
        <p class="mt-2 text-center">Register <a href="{{ route('register') }}">Register</a></p>
    </form>
</div>
@endsection
