@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="home-container">
        <video autoPlay muted loop playsinline controlsList="nodownload" disablePictureInPicture class="video-background"
            style="object-fit: cover; width: 100%; height: 100vh; position: fixed; top: 0; left: 0; z-index: -1;">
            <source src="{{ asset('images/pyke_background.mp4') }}" type="video/mp4" />
        </video>
        <div class="video-overlay"
            style="background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.5)); position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
        </div>

        @include('partials.navbar')

        <div class="home-content">
            <div class="left-section">
                <div class="splash">
                    <h1>Game Store</h1>
                    <p>The best destination to buy new games to competitive prices. 24 hour support, "best price" guarantee
                        and a flawless UX. Wish for more? Tell us below — or check out our careers.</p>
                </div>

                <div class="cta-buttons">
                    <a href="{{ route('browse') }}" class="cta-btn browse-btn">
                        <i class="fas fa-door-open"></i>
                        Browse
                    </a>
                    <a href="https://wa.me/6282124737732" target="_blank" class="cta-btn">
                        <i class="fab fa-whatsapp"></i>
                        WhatsApp
                    </a>
                    <a href="https://www.facebook.com/profile.php?id=100086320256643" target="_blank" class="cta-btn">
                        <i class="fab fa-facebook"></i>
                        Facebook
                    </a>
                    <a href="https://instagram.com" target="_blank" class="cta-btn">
                        <i class="fab fa-instagram"></i>
                        Instagram
                    </a>
                </div>
            </div>

            <div class="right-section">
                <div class="quick-nav">
                    <h2>Quick Navigation</h2>
                    <a href="{{ route('game.show', 'riseofthetombraider') }}" class="cta-btn">
                        <i class="fas fa-gamepad"></i>
                        Game Page
                    </a>
                    <button class="cta-btn">
                        <i class="fas fa-exclamation-circle"></i>
                        404 Page
                    </button>
                    <button class="cta-btn">
                        <i class="fas fa-question-circle"></i>
                        404 Query
                    </button>
                    <button class="cta-btn">
                        <i class="fas fa-code-branch"></i>
                        Commit Log
                    </button>
                    <button class="cta-btn">
                        <i class="fas fa-tachometer-alt"></i>
                        Performance
                    </button>
                    <button class="cta-btn">
                        <i class="fas fa-cogs"></i>
                        Technologies
                    </button>
                    <button class="cta-btn">
                        <i class="fas fa-book"></i>
                        Our Sources
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection