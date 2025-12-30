@extends('layouts.app')

@section('title', 'Browse')

@section('content')
    <div class="browse-section">
        @include('partials.navbar')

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

        <div class="browse-layout" style="margin-top: 40px;">
            <div class="filters-sidebar">
                <div class="filter-group">
                    <h3>Filters</h3>
                    @php
                        // Using FontAwesome icons to match the requested style
                        $icons = [
                            'Wishlist' => '<i class="fas fa-gift" style="font-size: 1.2rem;"></i>',
                            'Ratings' => '<i class="fas fa-star" style="font-size: 1.2rem;"></i>',
                            'Reviews' => '<i class="fas fa-comment-dots" style="font-size: 1.2rem;"></i>',

                            'Action' => '<i class="fas fa-user-ninja" style="font-size: 1.2rem;"></i>',
                            'Strategy' => '<i class="fas fa-chess-knight" style="font-size: 1.2rem;"></i>',
                            'RPG' => '<i class="fas fa-dragon" style="font-size: 1.2rem;"></i>',
                            'Shooter' => '<i class="fas fa-crosshairs" style="font-size: 1.2rem;"></i>',
                            'Adventure' => '<i class="fas fa-mountain" style="font-size: 1.2rem;"></i>',
                            'Puzzle' => '<i class="fas fa-puzzle-piece" style="font-size: 1.2rem;"></i>',
                            'Racing' => '<i class="fas fa-flag-checkered" style="font-size: 1.2rem;"></i>',
                            'Sports' => '<i class="fas fa-football-ball" style="font-size: 1.2rem;"></i>',
                            'Subscription' => '<i class="fas fa-receipt" style="font-size: 1.2rem;"></i>',

                            'default' => '<i class="fas fa-gamepad" style="font-size: 1.2rem;"></i>'
                        ];
                    @endphp

                    <a href="{{ route('browse', ['filter' => 'Wishlist']) }}"
                        class="filter-option {{ request('filter') == 'Wishlist' ? 'active' : '' }}"
                        style="text-decoration:none;">
                        <span class="icon-box filter-icon">{!! $icons['Wishlist'] !!}</span> Wishlist
                    </a>
                    <a href="{{ route('browse', ['filter' => 'Ratings']) }}"
                        class="filter-option {{ request('filter') == 'Ratings' ? 'active' : '' }}">
                        <span class="icon-box filter-icon">{!! $icons['Ratings'] !!}</span> Ratings
                    </a>
                    <a href="{{ route('browse', ['filter' => 'Reviews']) }}"
                        class="filter-option {{ request('filter') == 'Reviews' ? 'active' : '' }}"
                        style="text-decoration:none;">
                        <span class="icon-box filter-icon">{!! $icons['Reviews'] !!}</span> Reviews
                    </a>
                </div>

                <div class="filter-group" style="margin-top: 30px;">
                    <h3>Produk</h3>
                    @php
                        $displayGenres = ['Subscription', 'Action', 'Strategy', 'RPG', 'Shooter', 'Adventure', 'Puzzle', 'Racing', 'Sports'];
                    @endphp
                    @foreach($displayGenres as $genre)
                        @php
                            $icon = $icons[$genre] ?? $icons['default'];
                        @endphp
                        <a href="{{ route('browse', array_merge(request()->all(), ['filter' => $genre])) }}"
                            class="filter-option {{ request('filter') == $genre ? 'active' : '' }}">
                            <span class="icon-box filter-icon">{!! $icon !!}</span> {{ $genre }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div style="flex-grow: 1;">
                <div style="flex-grow: 1;">

                    @if($isFiltering)
                                <h1>
                                    {{ request('filter') === 'Wishlist' ? 'Your Wishlist' :
                        (request('filter') === 'Ratings' ? 'Top Rated Games' :
                            (request('filter') === 'Reviews' ? 'Most Reviewed' :
                                'Browsing: ' . (request('filter') ?: 'All'))) }}
                                </h1>

                                <div class="active-filters">
                                    <div class="active-filter-btn">
                                        Filter by: &nbsp;<strong>{{ request('filter') ?: 'Search' }}</strong>
                                    </div>
                                    <a href="{{ route('browse') }}" class="active-filter-btn clear-filter">
                                        Clear Filter
                                    </a>
                                </div>

                                <div class="games-grid">
                                    @foreach($games as $game)
                                        @include('partials.game-card', ['game' => $game])
                                    @endforeach
                                </div>

                                <div class="pagination">
                                    {{ $games->withQueryString()->links('pagination::bootstrap-4') }}
                                </div>
                    @else
                        <!-- 3 Main Sections View -->

                        <!-- Section 1: Top Rated -->
                        <div class="browse-section-block" style="margin-bottom: 50px;">
                            <h2
                                style="font-size: 24px; margin-bottom: 20px; border-left: 4px solid #ffd700; padding-left: 15px;">
                                Rating Tertinggi</h2>
                            <div class="games-grid">
                                @foreach($topRated as $game)
                                    @include('partials.game-card', ['game' => $game])
                                @endforeach
                            </div>
                        </div>

                        <!-- Section 2: Most Reviewed -->
                        <div class="browse-section-block" style="margin-bottom: 50px;">
                            <h2
                                style="font-size: 24px; margin-bottom: 20px; border-left: 4px solid #007bff; padding-left: 15px;">
                                Review Terbanyak</h2>
                            <div class="games-grid">
                                @foreach($mostReviewed as $game)
                                    @include('partials.game-card', ['game' => $game])
                                @endforeach
                            </div>
                        </div>

                        <!-- Section 3: Wishlist -->
                        @if(count($wishlistGames) > 0)
                            <div class="browse-section-block" style="margin-bottom: 50px;">
                                <h2
                                    style="font-size: 24px; margin-bottom: 20px; border-left: 4px solid #ff4d4d; padding-left: 15px;">
                                    Wishlist Anda</h2>
                                <div class="games-grid">
                                    @foreach($wishlistGames as $game)
                                        @include('partials.game-card', ['game' => $game])
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="browse-section-block" style="margin-bottom: 50px;">
                                <h2
                                    style="font-size: 24px; margin-bottom: 20px; border-left: 4px solid #ff4d4d; padding-left: 15px;">
                                    Wishlist Anda</h2>
                                <p style="color: #666; font-style: italic;">Anda belum memiliki game di wishlist.</p>
                            </div>
                        @endif

                    @endif

                </div>
            </div>
        </div>
@endsection

    @push('styles')
        <style>
            body {
                background-color: transparent !important;
            }

            .browse-section {
                background: transparent !important;
                /* Ensure this container is also transparent */
            }
        </style>
    @endpush