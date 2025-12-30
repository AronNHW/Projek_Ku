@extends('layouts.app')

@section('title', $game->name)

@section('content')
    <div class="game-page-container">
        @include('partials.navbar')

        <a href="{{ route('browse') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Store
        </a>

        <div class="game-content-layout">
            <!-- Image Slider Section -->
            <div class="game-slider">
                @php
                    // Combine cover and footage into one array for the slider
                    $images = array_merge([$game->cover], $game->footage ?? []);
                @endphp

                @foreach($images as $index => $img)
                    <img src="{{ $img }}" class="current-slide" style="{{ $index === 0 ? 'display:block;' : 'display:none;' }}"
                        data-index="{{ $index }}">
                @endforeach

                <div class="slider-nav">
                    <button class="slider-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
                    <button class="slider-btn next-btn"><i class="fas fa-chevron-right"></i></button>
                </div>

                <div class="slider-dots">
                    @foreach($images as $index => $img)
                        <div class="dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"></div>
                    @endforeach
                </div>
            </div>

            <!-- Info Panel Section -->
            <div class="game-info-panel">
                <h1 class="game-header-title">{{ $game->name }}</h1>

                <div class="info-card">
                    <div class="about-section">
                        <h2>About</h2>
                        <div class="about-desc">{!! $game->desc !!}</div>
                    </div>

                    <div class="details-grid" id="detailsGrid">
                        <div class="detail-item">
                            <strong>{{ $game->name }} Website</strong>
                            <span>Released: {{ $game->release }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Platforms</strong>
                            <span>{{ $game->platforms }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Main Genre</strong>
                            <span>{{ $game->genre }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Developers</strong>
                            <span>{{ $game->developers }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Publishers</strong>
                            <span>{{ $game->publishers }}</span>
                        </div>
                    </div>

                    <div style="text-align: right; margin-top: 10px;">
                        <a href="#" id="toggleDetailsBtn" style="color: #888; text-decoration: none; font-size: 13px;">Hide
                            <i class="fas fa-chevron-up"></i></a>
                    </div>

                    <div class="stock-status" style="margin-top: 20px; display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 14px; font-weight: 600; color: #888;">Availability:</span>
                        @if($game->stock > 0)
                            <span style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid rgba(34, 197, 94, 0.2);">
                                <i class="fas fa-check-circle" style="margin-right: 5px;"></i> In Stock ({{ $game->stock }} units)
                            </span>
                        @else
                            <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid rgba(239, 68, 68, 0.2);">
                                <i class="fas fa-times-circle" style="margin-right: 5px;"></i> Out of Stock
                            </span>
                        @endif
                    </div>

                    <div class="purchase-section" style="margin-top: 25px;">
                        <form action="{{ route('cart.add', $game->id) }}" method="POST">
                            @csrf
                            
                            <!-- Variants Grid -->
                            @if($game->variants && $game->variants->count() > 0)
                                <div class="form-group" style="margin-bottom: 25px;">
                                    <label style="color:#fff; font-size:16px; margin-bottom:12px; display:flex; align-items:center; gap:8px; font-weight:700;">
                                        <i class="fas fa-layer-group"></i> Choose Package
                                    </label>
                                    
                                    <input type="hidden" name="variant_id" id="selectedVariantId" value="">

                                    <div class="variants-grid">
                                        <!-- Standard Option -->
                                        <div class="variant-card active" onclick="selectVariant(this, '', {{ $game->price }})">
                                            <div class="variant-name">Standard</div>
                                            <div class="variant-price">${{ $game->price }}</div>
                                        </div>

                                        <!-- Other Variants -->
                                        @foreach($game->variants as $variant)
                                            <div class="variant-card" onclick="selectVariant(this, '{{ $variant->id }}', {{ $variant->price ?? $game->price }})">
                                                <div class="variant-name">{{ $variant->name }}</div>
                                                <div class="variant-price">${{ $variant->price ?? $game->price }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="action-bar" style="margin-top:0;">
                                 <div class="price-quantity-box" style="display: flex; align-items: center; gap: 20px;">
                                    <span class="price-tag" id="mainPriceTag">${{ $game->price }}</span>
                                    
                                    <!-- Quantity -->
                                    <div class="quantity-selector">
                                        <button type="button" class="qty-btn" onclick="updateQty(-1)">-</button>
                                        <input type="number" name="quantity" id="qtyInput" value="1" min="1" class="qty-input" readonly>
                                        <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
                                    </div>
                                 </div>

                                 <div class="action-buttons">
                                     <button type="button" class="wishlist-btn" onclick="document.getElementById('wishlistForm').submit()" 
                                         style="color: {{ array_key_exists($game->id, session('wishlist', [])) ? '#ff4d4d' : '#888' }}">
                                         <i class="fas fa-heart"></i>
                                     </button>
                                     
                                     <button type="submit" class="add-cart-btn">
                                         Add to cart <i class="fas fa-plus"></i>
                                     </button>
                                 </div>
                            </div>
                        </form>
                        
                        <form id="wishlistForm" action="{{ route('wishlist.toggle', $game->id) }}" method="POST" style="display:none;">@csrf</form>
                    </div>

                    <div class="rating-section" style="margin-top: 40px; border-top: 1px solid #333; padding-top: 30px;">
                        
                        <!-- Review Form -->
                        @auth
                            <div class="write-review-card">
                                <h3>Write a Review</h3>
                                <form id="ratingForm" action="{{ route('game.rate', $game->id) }}" method="POST">
                                    @csrf
                                    
                                    <div class="review-form-group">
                                        <label class="review-label">Your Rating</label>
                                        <div class="stars-container">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star star-icon" data-value="{{ $i }}"></i>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="ratingInput" required>
                                        <div id="ratingError" class="rating-error">Please select a rating</div>
                                    </div>

                                    <input type="hidden" name="reviewer_name" value="{{ Auth::user()->name }}">

                                    <div class="review-form-group">
                                        <label class="review-label">Review</label>
                                        <textarea name="review" rows="4" class="review-input" placeholder="Tell us what you liked or didn't like about this game..." required></textarea>
                                    </div>

                                    <button type="submit" id="submitReviewBtn" class="btn-submit-review">
                                        Submit Review
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="write-review-card" style="text-align: center; border-style: dashed; background: rgba(0,0,0,0.2);">
                                <h3 style="margin-bottom: 15px;">Want to share your thoughts?</h3>
                                <p style="color: #888; margin-bottom: 25px;">You must be logged in to write a review for this product.</p>
                                <a href="{{ route('login') }}" class="btn-submit-review" style="text-decoration: none; display: inline-block;">
                                    Login to Review
                                </a>
                            </div>
                        @endauth

                        <!-- Reviews List -->
                        <h3 style="font-size: 20px; color: #fff; margin-bottom: 20px;">User Reviews</h3>
                        <div class="reviews-container" style="margin-bottom: 40px;">
                            @forelse($reviews as $review)
                                <div class="review-card" style="background: #1a1a1a; padding: 20px; border-radius: 12px; margin-bottom: 15px; border: 1px solid #333;">
                                    <div class="review-header" style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                        <div>
                                            <strong style="color: #fff; font-size: 15px; display: block;">{{ $review->reviewer_name }}</strong>
                                            <div class="review-stars" style="color: #ffd700; font-size: 13px; margin-top: 4px;">
                                                @php $ratingVal = $review->rating / 20; @endphp
                                                @for($i=1; $i<=5; $i++)
                                                    @if($i <= $ratingVal)
                                                        <i class="fas fa-star"></i>
                                                    @elseif($i == ceil($ratingVal) && ($ratingVal - floor($ratingVal) >= 0.1))
                                                         <i class="fas fa-star-half-alt"></i>
                                                    @else
                                                         <i class="far fa-star" style="color:#555;"></i>
                                                    @endif
                                                @endfor
                                                <span style="color: #666; margin-left: 8px; font-size: 12px;">{{ $ratingVal }}/5</span>
                                            </div>
                                        </div>
                                        <span style="color: #666; font-size: 12px;">{{ $review->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <p style="color: #ddd; font-size: 14px; margin: 0; line-height: 1.6;">{{ $review->review }}</p>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 30px; background: #1a1a1a; border-radius: 12px; border: 1px dashed #444;">
                                    <i class="far fa-comment-dots" style="font-size: 30px; color: #444; margin-bottom: 10px;"></i>
                                    <p style="color: #888; margin: 0;">No reviews yet. Be the first to share your thoughts!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <style>
                        .write-review-card {
                            background: #151515;
                            padding: 30px;
                            border-radius: 16px;
                            border: 1px solid #333;
                            margin-bottom: 40px;
                            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                        }

                        .write-review-card h3 {
                            font-size: 20px;
                            color: #fff;
                            margin: 0 0 25px 0;
                            font-weight: 700;
                        }

                        .review-form-group {
                            margin-bottom: 25px;
                        }

                        .review-label {
                            color: #ccc;
                            display: block;
                            margin-bottom: 10px;
                            font-size: 14px;
                            font-weight: 600;
                            letter-spacing: 0.5px;
                        }

                        .review-input {
                            width: 100%;
                            padding: 14px 16px;
                            background: #222;
                            border: 1px solid #444;
                            color: #fff;
                            border-radius: 10px;
                            outline: none;
                            transition: all 0.3s ease;
                            font-family: inherit;
                            font-size: 15px;
                            box-sizing: border-box;
                        }

                        .name-input {
                            width: 50%; /* Adjusted width as requested */
                        }

                        .review-input:focus {
                            border-color: #007bff;
                            background: #2a2a2a;
                            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
                        }

                        .review-input::placeholder {
                            color: #666;
                        }

                        .stars-container {
                            display: flex;
                            gap: 10px;
                            cursor: pointer;
                            padding: 5px 0;
                        }

                        .star-icon {
                            color: #333; 
                            font-size: 2rem; 
                            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                        }

                        .star-icon.hovered,
                        .star-icon.selected {
                            color: #ffd700 !important;
                            transform: scale(1.1);
                        }

                        .rating-error {
                            color: #ff4d4d;
                            font-size: 13px;
                            margin-top: 8px;
                            display: none;
                            font-weight: 500;
                        }

                        .btn-submit-review {
                            background: linear-gradient(135deg, #007bff, #0056b3);
                            color: white;
                            border: none;
                            padding: 12px 25px;
                            border-radius: 8px;
                            cursor: pointer;
                            font-weight: 600;
                            font-size: 15px;
                            transition: all 0.2s ease;
                            box-shadow: 0 4px 6px rgba(0, 123, 255, 0.2);
                        }

                        .btn-submit-review:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3);
                            filter: brightness(1.1);
                        }

                        .btn-submit-review:active {
                            transform: translateY(0);
                            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2);
                        }
                    </style>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const stars = document.querySelectorAll('.star-icon');
                            const form = document.getElementById('ratingForm');
                            const input = document.getElementById('ratingInput');
                            const ratingError = document.getElementById('ratingError');
                            let currentRating = 0;

                            stars.forEach(star => {
                                // Mouse move
                                star.addEventListener('mousemove', (e) => {
                                    const rect = star.getBoundingClientRect();
                                    const isLeftHalf = (e.clientX - rect.left) < (rect.width / 2);
                                    let index = parseInt(star.dataset.value);
                                    let value = isLeftHalf ? index - 0.5 : index;
                                    updateStars(value);
                                });

                                // Click
                                star.addEventListener('click', (e) => {
                                    const rect = star.getBoundingClientRect();
                                    const isLeftHalf = (e.clientX - rect.left) < (rect.width / 2);
                                    let index = parseInt(star.dataset.value);
                                    let finalValue = isLeftHalf ? index - 0.5 : index;

                                    input.value = finalValue;
                                    currentRating = finalValue;
                                    updateStars(currentRating);
                                    if(ratingError) ratingError.style.display = 'none';
                                });
                            });

                            const container = document.querySelector('.stars-container');
                            container.addEventListener('mouseleave', () => {
                                updateStars(currentRating);
                            });

                            form.addEventListener('submit', (e) => {
                                if (!input.value) {
                                    e.preventDefault();
                                    if(ratingError) ratingError.style.display = 'block';
                                }
                            });

                            function updateStars(value) {
                                stars.forEach(s => {
                                    let starVal = parseInt(s.dataset.value);
                                    s.classList.remove('fas', 'far', 'fa-star', 'fa-star-half-alt');
                                    s.style.color = '#333'; 
                                    
                                    if (starVal <= value) {
                                        s.classList.add('fas', 'fa-star');
                                        s.style.color = '#ffd700';
                                    } else if (starVal === Math.ceil(value) && !Number.isInteger(value)) {
                                        s.classList.add('fas', 'fa-star-half-alt');
                                        s.style.color = '#ffd700';
                                    } else {
                                        s.classList.add('fas', 'fa-star');
                                    }
                                });
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

    <style>
        .quantity-selector {
            display: flex;
            align-items: center;
            border: 1px solid #444;
            border-radius: 8px;
            overflow: hidden;
        }
        .qty-btn {
            background: #2b2b2b;
            color: white;
            border: none;
            width: 36px;
            height: 40px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qty-btn:hover {
            background: #3d3d3d;
        }
        .qty-input {
            width: 50px;
            height: 40px;
            background: #1a1a1a;
            border: none;
            color: white;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            -moz-appearance: textfield;
        }
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .game-input {
            padding: 12px 16px;
            background: #1a1a1a;
            border: 1px solid #444;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }
        .game-input:focus {
            border-color: #007bff;
            background: #222;
        }

        /* About Description Styling */
        .about-desc {
            color: #ccc;
            line-height: 1.6;
            font-size: 15px;
            margin-top: 15px;
        }
        
        .about-desc p {
            margin-bottom: 1.2em;
        }
        
        .about-desc ul, .about-desc ol {
            margin-bottom: 1.2em;
            padding-left: 20px;
        }
        
        .about-desc li {
            margin-bottom: 8px;
        }
        
        .about-desc strong {
            color: #fff;
            font-weight: 700;
        }

        /* Variant Card Styles */
        .variants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }

        .variant-card {
            border: 2px solid #333;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            background: #1a1a1a;
            transition: all 0.2s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }

        .variant-card:hover {
            border-color: #555;
            background: #222;
            transform: translateY(-2px);
        }

        .variant-card.active {
            border-color: #007bff;
            background: rgba(0, 123, 255, 0.1);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
        }

        .variant-name {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 6px;
            color: #fff;
        }

        .variant-price {
            color: #aaa;
            font-weight: 600;
            font-size: 13px;
        }

        .variant-card.active .variant-price {
            color: #007bff;
        }

        .variant-card.active .variant-name {
            color: #fff;
        }
    </style>

    <script>
        let currentUnitPrice = {{ $game->variants && $game->variants->count() > 0 ? ($game->variants->first()->price ?? $game->price) : $game->price }};
        let currentQuantity = 1;

        function updatePriceDisplay() {
            const priceTag = document.getElementById('mainPriceTag');
            const totalPrice = currentUnitPrice * currentQuantity;
            priceTag.innerText = '$' + totalPrice.toFixed(2);
            
            // Add slight animation
            priceTag.style.transform = 'scale(1.1)';
            setTimeout(() => priceTag.style.transform = 'scale(1)', 200);
        }

        function updateQty(change) {
            const qtyInput = document.getElementById('qtyInput');
            let newVal = parseInt(qtyInput.value) + change;
            if (newVal < 1) newVal = 1;
            qtyInput.value = newVal;
            currentQuantity = newVal;
            updatePriceDisplay();
        }

        function selectVariant(element, id, price) {
            // Update Hidden Input
            document.getElementById('selectedVariantId').value = id;

            // Update Active State
            document.querySelectorAll('.variant-card').forEach(card => card.classList.remove('active'));
            element.classList.add('active');

            // Update Unit Price and Recalculate Total
            currentUnitPrice = price;
            updatePriceDisplay();
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Slider Logic
            const slides = document.querySelectorAll('.current-slide');
            const dots = document.querySelectorAll('.dot');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            let currentIndex = 0;

            function showSlide(index) {
                slides.forEach(slide => slide.style.display = 'none');
                dots.forEach(dot => dot.classList.remove('active'));

                slides[index].style.display = 'block';
                dots[index].classList.add('active');
                currentIndex = index;
            }

            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', () => {
                    let newIndex = currentIndex - 1;
                    if (newIndex < 0) newIndex = slides.length - 1;
                    showSlide(newIndex);
                });

                nextBtn.addEventListener('click', () => {
                    let newIndex = currentIndex + 1;
                    if (newIndex >= slides.length) newIndex = 0;
                    showSlide(newIndex);
                });
            }

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    showSlide(parseInt(dot.dataset.index));
                });
            });

            // Details Toggle Logic
            const toggleBtn = document.getElementById('toggleDetailsBtn');
            const detailsGrid = document.getElementById('detailsGrid');

            if (toggleBtn && detailsGrid) {
                toggleBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (detailsGrid.style.display === 'none') {
                        detailsGrid.style.display = 'grid';
                        toggleBtn.innerHTML = 'Hide <i class="fas fa-chevron-up"></i>';
                    } else {
                        detailsGrid.style.display = 'none';
                        toggleBtn.innerHTML = 'More <i class="fas fa-chevron-down"></i>';
                    }
                });
            }
        });
    </script>
@endsection