@extends('auth.app')

@section('title', 'Admin Register')

@section('content')
<main>
    <div class="container">

        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">

            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                <!-- Success Message -->
                @if(session('admininserted'))
                    <p class="text-center text-success">{{ session('admininserted') }}</p>
                @endif

                <!-- Logo -->
                <div class="d-flex justify-content-center py-4">
                    <a href="{{ url('/') }}" class="logo d-flex align-items-center w-auto">
                        <img src="{{ asset('admin/assets/img/logo.png') }}" alt="">
                    </a>
                </div>

                <!-- Card -->
                <div class="card mb-3">
                    <div class="card-body">

                        <div class="pt-4 pb-2">
                            <h5 class="card-title text-center fs-4">Create an Account</h5>
                        </div>

                        <!-- FORM -->
                        <form action="{{ route('register') }}" method="POST" class="row g-3">
                            @csrf

                            <!-- First Name -->
                            <div class="col-12">
                                <label class="form-label">First Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="first_name" class="form-control"
                                           value="{{ old('first_name') }}" required>
                                </div>
                                @error('first_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div class="col-12">
                                <label class="form-label">Last Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="last_name" class="form-control"
                                           value="{{ old('last_name') }}" required>
                                </div>
                                @error('last_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-at"></i></span>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email') }}" required>
                                </div>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-12">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12">
                                <button class="btn btn-primary w-100" type="submit">
                                    Register
                                </button>
                            </div>

                            <!-- Login -->
                            <div class="col-12 text-center">
                                <p class="small mb-0">
                                    Already have an account?
                                    <a href="{{ route('login') }}">Login</a>
                                </p>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </section>

    </div>
</main>
@endsection