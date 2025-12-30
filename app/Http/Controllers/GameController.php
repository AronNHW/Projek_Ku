<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Game;
use App\Models\Rating;

class GameController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function browse(Request $request)
    {
        $query = Game::with('variants');
        $isFiltering = false;

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
            $isFiltering = true;
        }

        if ($request->filled('filter') && $request->filter !== 'none') {
            $isFiltering = true;
            // Basic filtering logic matching React app
            if ($request->filter === 'Ratings') {
                $query->orderBy('rating', 'desc');
            } elseif ($request->filter === 'Wishlist') {
                $wishlistIds = array_keys(session('wishlist', []));
                $query->whereIn('id', $wishlistIds);
            } elseif ($request->filter === 'Reviews') {
                $query->withCount('ratings')->orderBy('ratings_count', 'desc');
            } else {
                $query->where('genre', $request->filter);
            }
        }

        $games = $query->paginate(12);

        // Data for default view (3 Sections)
        $topRated = [];
        $mostReviewed = [];
        $wishlistGames = [];

        if (!$isFiltering) {
            $topRated = Game::with('variants')->orderBy('rating', 'desc')->take(12)->get();
            $mostReviewed = Game::withCount('ratings')->with('variants')->orderBy('ratings_count', 'desc')->take(12)->get();
            $wishlistIds = array_keys(session('wishlist', []));
            $wishlistGames = Game::with('variants')->whereIn('id', $wishlistIds)->take(12)->get(); // Limit wishlist display too
        }

        $genres = Game::select('genre')->distinct()->pluck('genre');

        //$games = $query->paginate(12); // This line in original code was before the if block, need to be careful with replacement.
        // Actually, let's just make sure the main $games query also has it if used.
        // Re-reading the file content from memory/previous turns is safer.

        // Wait, I need to see the file again to be sure where $games is defined.
        // I'll just look at the file content I saw in Step 143.
        // Line 43: $games = $query->paginate(12);
        // I should update line 19 as well: $query = Game::query(); -> $query = Game::with('variants');

        return view('browse', compact('games', 'genres', 'isFiltering', 'topRated', 'mostReviewed', 'wishlistGames'));
    }

    public function show($surname)
    {
        $game = Game::with('variants')->where('surname', $surname)->firstOrFail();
        $reviews = Rating::where('game_id', $game->id)
            ->whereNotNull('review')
            ->where('review', '!=', '')
            ->latest()
            ->get();
        return view('game', compact('game', 'reviews'));
    }

    public function playDice()
    {
        $game = Game::inRandomOrder()->first();
        return redirect()->route('game.show', $game->surname);
    }

    public function addToCart(Request $request, $id)
    {
        $game = Game::with('variants')->findOrFail($id);
        $cart = session()->get('cart', []);

        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1)
            $quantity = 1;

        $variantId = $request->input('variant_id');
        $cartKey = $id;
        $price = $game->price;
        $name = $game->name;

        // Handle Variant Logic
        if ($variantId) {
            $variant = $game->variants->where('id', $variantId)->first();
            if ($variant) {
                $cartKey = $id . '_' . $variantId; // Unique key for this variant
                if ($variant->price !== null) {
                    $price = $variant->price;
                }
                $name = $game->name . ' - ' . $variant->name;
            }
        }

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                "name" => $name,
                "quantity" => $quantity,
                "price" => $price,
                "cover" => $game->cover
            ];
        }

        session()->put('cart', $cart);
        $msg = 'Added ' . $quantity . ' x ' . $name . ' to cart!';
        return redirect()->back()->with('success', $msg);
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        session()->flash('open_cart', true);
        return redirect()->back()->with('success', 'Item removed successfully!');
    }

    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart cleared completely!');
    }

    public function checkoutPage()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('browse')->with('error', 'Your cart is empty.');
        }
        return view('checkout', compact('cart'));
    }

    public function processCheckout(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
        ]);

        // Here we would create an Order record in DB
        // And initiate Midtrans payment

        // For now, simulate success
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Order placed successfully! We will contact you shortly.');
    }

    public function toggleWishlist($id)
    {
        $game = Game::findOrFail($id);
        $wishlist = session()->get('wishlist', []);

        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
            $msg = 'Removed from wishlist';
        } else {
            $wishlist[$id] = [
                "name" => $game->name,
                "price" => $game->price,
                "cover" => $game->cover
            ];
            $msg = 'Added to wishlist';
        }

        session()->put('wishlist', $wishlist);
        return redirect()->back()->with('success', $msg);
    }

    public function storeRating(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        $request->validate([
            'rating' => 'required|numeric|min:0.5|max:5',
            'reviewer_name' => 'nullable|string|max:50',
            'review' => 'nullable|string|max:1000'
        ]);

        $sessionId = session()->getId();

        // Check if user already rated
        $existing = Rating::where('game_id', $id)
            ->where('session_id', $sessionId)
            ->first();

        $score = $request->rating * 20; // Scale 1-5 to 20-100
        $name = $request->input('reviewer_name', 'Anonymous') ?: 'Anonymous';
        $reviewText = $request->input('review');

        if ($existing) {
            // Update existing rating
            $existing->rating = $score;
            $existing->reviewer_name = $name;
            $existing->review = $reviewText;
            $existing->save();
            $msg = 'Your review has been updated!';
        } else {
            // Create new rating
            Rating::create([
                'game_id' => $id,
                'rating' => $score,
                'session_id' => $sessionId,
                'reviewer_name' => $name,
                'review' => $reviewText
            ]);
            $msg = 'Review submitted!';
        }

        // Recalculate average
        $avgRating = Rating::where('game_id', $id)->avg('rating');

        // Update game table
        $game->rating = $avgRating;
        $game->save();

        return redirect()->back()->with('success', $msg);
    }
}

