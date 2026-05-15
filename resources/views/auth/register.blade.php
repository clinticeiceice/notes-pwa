@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #eff0f3, #838385);
        min-height: 100vh;
    }

    .glass-card {
        width: 100%;
        max-width: 400px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.25);
        border: none;
        color: #17023e;
    }

    .glass-input::placeholder {
        color: rgba(20, 3, 70, 0.7);
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.35);
        color: #17023e;
        box-shadow: none;
    }

    .input-group-text {
        background: transparent;
        border: none;
        color: #121212;
    }

    label {
        color: #121111;
    }
</style>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="glass-card shadow-lg">
        <div class="card-body p-4">

            <h3 class="text-center mb-4 fw-bold text-black">
                <i class="fa-solid fa-user-plus me-2"></i>
                Create Account
            </h3>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text"
                               name="name"
                               class="form-control glass-input"
                               placeholder="Enter full name"
                               value="{{ old('name') }}">
                    </div>
                    @error('name')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email"
                               name="email"
                               class="form-control glass-input"
                               placeholder="Enter email"
                               value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password"
                               name="password"
                               class="form-control glass-input"
                               placeholder="Enter password">
                    </div>
                    @error('password')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                     <label class="form-label">Admin Key (optional)</label>
                        <input type="text" name="admin_key" class="form-control">
                </div>

                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <i class="fa-solid fa-user-check me-1"></i>
                    Register
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none text-white">
                    <i class="fa-solid fa-right-to-bracket me-1"></i>
                    Already have an account? Login
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
