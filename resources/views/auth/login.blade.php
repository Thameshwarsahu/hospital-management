@extends('auth.app')

@section('title', 'Login')

@section('content')

<main>
    <div class="container">

        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">

                    <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                        <!-- Logo + Messages -->
                        <div class="d-flex justify-content-center py-4 flex-column text-center">

                            <img src="{{ asset('assets/img/logo.png') }}" alt="logo" width="80">

                            {{-- Alerts --}}
                            @if (session('error'))
                                <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success mt-2">{{ session('success') }}</div>
                            @endif

                            @if (session('logout'))
                                <div class="alert alert-success mt-2">{{ session('logout') }}</div>
                            @endif

                        </div>

                        <!-- Card -->
                        <div class="card mb-3 w-100">

                            <div class="card-body">

                                <div class="pt-2 pb-2">
                                    <h5 class="card-title text-center pb-0 fs-4">Login</h5>
                                </div>

                                <!-- FORM -->
                                <form class="row g-3" method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email -->
                                    <div class="col-12">
                                        <label class="form-label">Email</label>

                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-at"></i></span>

                                            <input type="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" required>

                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Password -->
                                    <div class="col-12">
                                        <label class="form-label">Password</label>

                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-key"></i></span>

                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror" required>

                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100" type="submit">
                                            Login
                                        </button>
                                    </div>

                                    <!-- Register -->
                                    <div class="col-12 text-center">
                                        <p class="small mb-0">
                                            Don't have an account?
                                            <a href="{{ route('register') }}">Create an account</a>
                                        </p>
                                    </div>

                                </form>

                            </div>
                        </div>
                        <!-- End Card -->

                    </div>

                </div>
            </div>
        </section>

    </div>
</main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

@endsection