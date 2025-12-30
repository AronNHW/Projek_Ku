<div class="game-card" onclick="window.location='{{ route('game.show', $game->surname) }}'">
    <img src="{{ $game->cover }}" alt="{{ $game->name }}" class="game-cover">
    <div class="game-info">
        <!-- Top Row: Title and Wishlist -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
            <h3 class="game-title" style="margin: 0; white-space: normal; line-height: 1.2; font-size: 16px;">
                {{ $game->name }}
            </h3>
            <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" onclick="event.stopPropagation();"
                    style="background:none; border:none; color: {{ array_key_exists($game->id, session('wishlist', [])) ? '#ff4d4d' : '#888' }}; cursor: pointer; padding: 0;">
                    <i class="fas fa-heart"></i>
                </button>
            </form>
        </div>

        <!-- Bottom Row: Add to Cart, Rating, Price -->
        <div style="display: flex; justify-content: space-between; align-items: start;">
            @if($game->variants && $game->variants->count() > 0)
                <button type="button"
                    onclick="event.stopPropagation(); window.location='{{ route('game.show', $game->surname) }}'"
                    class="browse-add-cart-btn"
                    style="background: linear-gradient(135deg, #007bff, #0056b3); padding: 8px 16px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);">
                    Select Option
                </button>
            @else
                <form action="{{ route('cart.add', $game->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" onclick="event.stopPropagation();" class="browse-add-cart-btn"
                        style="background: linear-gradient(135deg, #22c55e, #16a34a); padding: 8px 16px; border-radius: 8px; color: white; font-weight: 600; box-shadow: 0 4px 10px rgba(34, 197, 94, 0.3);">
                        Add <i class="fas fa-cart-plus" style="margin-left: 5px;"></i>
                    </button>
                </form>
            @endif
            <div style="display: flex; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: center; color: #888; font-size: 0.9rem;">
                    <i class="fas fa-star" style="color: #ffd700; font-size: 0.8rem; margin-right: 3px;"></i>
                    <span>{{ round($game->rating) }}</span>
                </div>
                <span class="game-price" style="font-weight: 600; color: #fff;">${{ $game->price }}</span>
            </div>
        </div>
    </div>
</div>