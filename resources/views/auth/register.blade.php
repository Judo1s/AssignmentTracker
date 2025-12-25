@extends('layouts.app')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Logo -->
            <div class="brand-logo">
                <i class="ph ph-book-open"></i>
            </div>

            <h2 class="auth-title">Assignment Tracker</h2>
            <p class="auth-subtitle">Create your account to get started</p>

            <!-- Secure Banner -->
            <div class="alert-info-custom">
                <i class="ph ph-shield-check"></i>
                <div>
                    <strong>Secure & Private</strong><br>
                    <span>Your assignment data is stored privately. Each student can only access their own
                        assignments.</span>
                </div>
            </div>

            <div class="card" style="text-align: left;">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-icon">
                            <i class="ph ph-user"></i>
                            <input type="text" name="name" class="form-control" placeholder="Enter your username" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-icon">
                            <i class="ph ph-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="ph ph-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-icon">
                            <i class="ph ph-lock"></i>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>

                <div class="auth-footer">
                    Already have an account? <a href="{{ route('login') }}">Sign in</a>
                </div>
            </div>
        </div>
    </div>
@endsection