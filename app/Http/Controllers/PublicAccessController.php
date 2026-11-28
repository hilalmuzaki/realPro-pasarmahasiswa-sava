<?php

namespace App\Http\Controllers;

use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PublicAccessController extends Controller
{
    public function home()
    {
        $posts = Post::with('seller')
            ->orderBy('price', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($post) => [
                'id'           => $post->id,
                'title'        => $post->title,
                'slug'         => $post->slug,
                'price'        => $post->price,
                'thumbnail'    => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                'category'     => $post->category,
                'sub_category' => $post->sub_category,
                'seller'       => [
                    'name'     => $post->seller->name,
                    'address'  => $post->seller->address,
                ],
            ]);

        return Inertia::render('PublicAccess/Home/Home', [
            'posts' => $posts,
        ]);
    }

    public function cart()
    {
        return Inertia::render('PublicAccess/Cart', []);
    }

    public function favourites()
    {
        return Inertia::render('PublicAccess/Favourites', []);
    }

    public function search(Request $request)
    {
        $filters = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'sub_category' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:recent,price_desc,price_asc,nearby,price_range'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (
            isset($filters['min_price'], $filters['max_price'])
            && $filters['max_price'] < $filters['min_price']
        ) {
            throw ValidationException::withMessages([
                'max_price' => 'The maximum price must be greater than or equal to the minimum price.',
            ]);
        }

        $searchTerm = trim($filters['query'] ?? '');
        $region = trim($filters['region'] ?? '');
        $sort = $filters['sort'] ?? 'price_asc';

        $postsQuery = Post::query()->with('seller');

        if ($searchTerm !== '') {
            $likeTerm = '%' . $searchTerm . '%';
            $postsQuery->where(function ($query) use ($likeTerm) {
                $query->where('title', 'like', $likeTerm)
                    ->orWhere('category', 'like', $likeTerm)
                    ->orWhere('sub_category', 'like', $likeTerm)
                    ->orWhereHas('seller', function ($sellerQuery) use ($likeTerm) {
                        $sellerQuery->where('name', 'like', $likeTerm)
                            ->orWhere('username', 'like', $likeTerm);
                    });
            });
        }

        if ($region !== '') {
            $postsQuery->whereHas('seller', function ($sellerQuery) use ($region) {
                $sellerQuery->where('address', 'like', '%' . $region . '%');
            });
        }

        if (!empty($filters['category'])) {
            $postsQuery->where('category', $filters['category']);
        }

        if (!empty($filters['sub_category'])) {
            $postsQuery->where('sub_category', $filters['sub_category']);
        }

        if ($sort === 'price_range') {
            if (isset($filters['min_price'])) {
                $postsQuery->where('price', '>=', $filters['min_price']);
            }

            if (isset($filters['max_price'])) {
                $postsQuery->where('price', '<=', $filters['max_price']);
            }
        }

        if ($sort === 'nearby') {
            $user = $request->user();

            if (!$user->hasCompleteLocation()) {
                $message = filled($user->address)
                    ? 'You must enter your location coordinates first.'
                    : 'You must enter your address first.';

                return redirect()->route('profile.edit')->with('notification', $message);
            }

            $posts = $postsQuery
                ->orderBy('price')
                ->orderByDesc('created_at')
                ->get()
                ->sortBy(fn (Post $post) => $this->distanceFromUser($post, $user))
                ->values();
        } else {
            match ($sort) {
                'recent' => $postsQuery->orderByDesc('created_at')->orderByDesc('id'),
                'price_desc' => $postsQuery->orderByDesc('price'),
                default => $postsQuery->orderBy('price')->orderByDesc('created_at'),
            };

            $posts = $postsQuery->get();
        }

        return Inertia::render('PublicAccess/Results', [
            'posts' => $posts->map(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'price' => $post->price,
                'thumbnail' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                'category' => $post->category,
                'sub_category' => $post->sub_category,
                'seller' => [
                    'name' => $post->seller->name,
                    'username' => $post->seller->username,
                    'address' => $post->seller->address,
                ],
            ])->all(),
            'filters' => [
                'query' => $searchTerm,
                'region' => $region,
                'category' => $filters['category'] ?? '',
                'sub_category' => $filters['sub_category'] ?? '',
                'sort' => $sort,
                'min_price' => $filters['min_price'] ?? '',
                'max_price' => $filters['max_price'] ?? '',
            ],
            'categories' => PostForm::CATEGORIES,
        ]);
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'min:1', 'max:255'],
        ]);
        $query = trim($validated['query']);

        if ($query === '') {
            return response()->json([]);
        }

        $suggestions = Post::query()
            ->where('title', 'like', $query . '%')
            ->select('title')
            ->distinct()
            ->orderBy('title')
            ->limit(6)
            ->pluck('title');

        return response()->json($suggestions);
    }

    private function distanceFromUser(Post $post, User $user): float
    {
        $seller = $post->seller;

        if (!$seller || !is_numeric($seller->latitude) || !is_numeric($seller->longitude)) {
            return INF;
        }

        $latitudeDelta = deg2rad((float) $seller->latitude - (float) $user->latitude);
        $longitudeDelta = deg2rad((float) $seller->longitude - (float) $user->longitude);
        $userLatitude = deg2rad((float) $user->latitude);
        $sellerLatitude = deg2rad((float) $seller->latitude);

        $haversine = sin($latitudeDelta / 2) ** 2
            + cos($userLatitude) * cos($sellerLatitude) * sin($longitudeDelta / 2) ** 2;

        return 6371 * 2 * asin(min(1, sqrt($haversine)));
    }
}
