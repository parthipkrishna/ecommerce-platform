@extends('layouts.ecomm')

@section('content')
<div class="container" style="max-width: 500px;">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input name="name" value="{{ old('name') }}" class="form-control" required>
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" value="{{ old('email') }}" class="form-control" required>
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required>
            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Confirm Password</label>
            <input name="password_confirmation" type="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" id="">
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
        </div>

        <button class="btn btn-primary w-100">Register</button>
        <p class="mt-2 text-center">Login <a href="{{ route('login') }}">Login</a></p>
    </form>
</div>
@endsection
