<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $games = Game::latest()->get();
        $users = User::latest()->get();
        $userCount = $users->count();
        $gameCount = $games->count();

        // Calculate average satisfaction based on 100 scale converted to 5.0 scale
        $avgScore = $games->avg('rating') ?: 0;
        $avgSatisfaction = round($avgScore / 20, 1);

        $totalRevenue = 0; // Empty for now as requested

        return view('admin.dashboard', compact('games', 'users', 'userCount', 'gameCount', 'avgSatisfaction', 'totalRevenue'));
    }

    public function create()
    {
        $gameCount = Game::count();
        $userCount = User::count();
        return view('admin.create', compact('gameCount', 'userCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255|unique:games',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'desc' => 'required|string',
            'genre' => 'nullable|string',
            'platforms' => 'nullable|string',
            'developers' => 'nullable|string',
            'publishers' => 'nullable|string',
            'release' => 'nullable|string',
            'link' => 'nullable|url',
            'cover_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_url' => 'nullable|url',
            'footage_urls' => 'nullable|string',
            'footage_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle Cover Image
        if ($request->hasFile('cover_file')) {
            $path = $request->file('cover_file')->store('covers', 'public');
            $validated['cover'] = asset('storage/' . $path);
        } elseif ($request->filled('cover_url')) {
            $validated['cover'] = $request->cover_url;
        }

        // Handle Footage (Slider Images)
        $footage = [];
        if ($request->filled('footage_urls')) {
            $urls = preg_split('/\r\n|\r|\n/', $request->footage_urls);
            foreach ($urls as $url) {
                if (filter_var(trim($url), FILTER_VALIDATE_URL)) {
                    $footage[] = trim($url);
                }
            }
        }
        if ($request->hasFile('footage_files')) {
            foreach ($request->file('footage_files') as $file) {
                $path = $file->store('footage', 'public');
                $footage[] = asset('storage/' . $path);
            }
        }
        $validated['footage'] = $footage;

        Game::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $game = Game::findOrFail($id);
        $gameCount = Game::count();
        $userCount = User::count();
        return view('admin.edit', compact('game', 'gameCount', 'userCount'));
    }

    public function update(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255|unique:games,surname,' . $id,
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'desc' => 'required|string',
            'genre' => 'nullable|string',
            'platforms' => 'nullable|string',
            'developers' => 'nullable|string',
            'publishers' => 'nullable|string',
            'release' => 'nullable|string',
            'link' => 'nullable|url',
            'cover_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_url' => 'nullable|url',
            'footage_urls' => 'nullable|string',
            'footage_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle Cover Image
        if ($request->hasFile('cover_file')) {
            if (str_contains($game->cover, 'storage/')) {
                $oldPath = str_replace(asset('storage/'), '', $game->cover);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('cover_file')->store('covers', 'public');
            $validated['cover'] = asset('storage/' . $path);
        } elseif ($request->filled('cover_url')) {
            $validated['cover'] = $request->cover_url;
        }

        // Handle Footage (Slider Images)
        $footage = [];
        if ($request->filled('footage_urls')) {
            $urls = preg_split('/\r\n|\r|\n/', $request->footage_urls);
            foreach ($urls as $url) {
                if (filter_var(trim($url), FILTER_VALIDATE_URL)) {
                    $footage[] = trim($url);
                }
            }
        }
        if ($request->hasFile('footage_files')) {
            foreach ($request->file('footage_files') as $file) {
                $path = $file->store('footage', 'public');
                $footage[] = asset('storage/' . $path);
            }
        }

        // If no new footage provided, keep old ones (or implement removal logic)
        if (!empty($footage)) {
            $validated['footage'] = $footage;
        }

        $game->update($validated);

        // Handle Variants (Optional)
        if ($request->has('variants')) {
            $game->variants()->delete();
            foreach ($request->variants as $vData) {
                if (!empty($vData['name'])) {
                    $game->variants()->create([
                        'name' => $vData['name'],
                        'price' => $vData['price']
                    ]);
                }
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $game = Game::findOrFail($id);

        // Delete image if from storage
        if (str_contains($game->cover, 'storage/')) {
            $oldPath = str_replace(asset('storage/'), '', $game->cover);
            Storage::disk('public')->delete($oldPath);
        }

        $game->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Product deleted successfully!');
    }
}
