@extends('layouts.app')
@section('content')
<div class="container">
    <div class="m-auto">
        <div class="card mt-4 mx-auto" style="width: 50%;">
            <div class="card-body">
                <div class="text-center">
                    <h3>Halaman Register</h3>
                </div>
                <div class="form mt-4">
                    <form action="{{ route('auth.registerStore') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="" class="form-label">Nama</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" placeholder="Masukkan nama">
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" placeholder="Masukkan username">
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Masukkan password">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <a href="{{ route('auth.loginView') }}" class="btn btn-success">Back to Login</a>
                            <button type="submit" class="btn btn-primary">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection