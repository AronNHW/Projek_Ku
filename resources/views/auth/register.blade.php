@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="auth-container">
        <!-- Background Video -->
        <div class="video-background-container"
            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2; overflow: hidden;">
            <video autoplay muted loop id="bgVideo"
                style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
                <source src="{{ asset('images/pyke_background.mp4') }}" type="video/mp4">
            </video>
            <div class="video-overlay"
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.45); backdrop-filter: blur(5px); z-index: 1;">
            </div>
        </div>

        @include('partials.navbar')

        <div class="auth-box">
            <h2>Create Account</h2>
            <p>Join us to get started</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label><i class="fas fa-user" style="margin-right: 8px; color: #22c55e;"></i>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                    @error('name')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope" style="margin-right: 8px; color: #22c55e;"></i>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com">
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock" style="margin-right: 8px; color: #22c55e;"></i>Password</label>
                    <input type="password" name="password" required placeholder="Create a password">
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock" style="margin-right: 8px; color: #22c55e;"></i>Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Repeat password">
                </div>

                <button type="submit" class="auth-btn">Register <i class="fas fa-user-plus"
                        style="margin-left:5px"></i></button>

                <div style="margin: 20px 0; display: flex; align-items: center; gap: 10px;">
                    <span style="flex: 1; height: 1px; background: rgba(255,255,255,0.2);"></span>
                    <span style="color: #888; font-size: 0.9rem;">OR</span>
                    <span style="flex: 1; height: 1px; background: rgba(255,255,255,0.2);"></span>
                </div>

                <a href="{{ route('auth.google') }}" class="google-btn"
                    style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; padding: 12px; background: white; color: #333; border-radius: 8px; font-weight: 600; transition: 0.2s;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google"
                        style="width: 20px; height: 20px;">
                    Register with Google
                </a>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </p>
        </div>
    </div>

    <style>
        .auth-container {
            min-height: 100vh;
            /* background: radial-gradient(circle at center, #1b2838 0%, #0f1011 100%); */
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 2;
        }

        .auth-box {
            background: rgba(30, 30, 30, 0.6);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 400px;
            margin: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .auth-box h2 {
            color: white;
            margin-bottom: 10px;
        }

        .auth-box p {
            color: #aaa;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            color: #ccc;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid #444;
            border-radius: 8px;
            color: white;
            outline: none;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #22c55e;
        }

        .auth-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.2s;
        }

        .auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
        }

        .auth-switch {
            margin-top: 20px !important;
            font-size: 0.9rem;
        }

        .auth-switch a {
            color: #22c55e;
            text-decoration: none;
        }

        .error-msg {
            color: #ff4d4d;
            font-size: 0.8rem;
            display: block;
            margin-top: 5px;
        }
    </style>
@endsection