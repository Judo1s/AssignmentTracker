@extends('layouts.app')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Logo -->
            <div class="brand-logo">
                <i class="ph ph-book-open"></i>
            </div>

            <h2 class="auth-title">Assignment Tracker</h2>
            <p class="auth-subtitle">Welcome back! Sign in to access your private dashboard</p>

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
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Username or Email</label>
                        <div class="input-icon">
                            <i class="ph ph-user"></i>
                            <input type="text" name="email" class="form-control" placeholder="Enter your username" required>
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

                    <button type="submit" class="btn btn-primary">Sign In</button>
                </form>

                <div class="auth-footer">
                    Don't have an account? <a href="{{ route('register') }}">Sign up</a>
                </div>
            </div>
        </div>
    </div>
@endsection