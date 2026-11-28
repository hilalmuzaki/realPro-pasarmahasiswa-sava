<?php

namespace App\Http\Controllers;

use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Models\Post;
use App\Models\Seller;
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

    public function cart(Request $request)
    {
        $user = $request->user();
        $entries = $user->getCartEntries();
        $postIds = array_column($entries, 'post_id');

        $postsById = $postIds === []
            ? collect()
            : Post::with('seller')
                ->whereIn('id', $postIds)
                ->get()
                ->keyBy('id');

        $cartItems = collect($entries)
            ->map(function (array $entry) use ($postsById) {
                $post = $postsById->get($entry['post_id']);

                if (!$post) {
                    return null;
                }

                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'price' => $post->price,
                    'thumbnail' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                    'category' => $post->category,
                    'sub_category' => $post->sub_category,
                    'quantity' => $entry['quantity'],
                    'subtotal' => $post->price * $entry['quantity'],
                    'seller' => [
                        'name' => $post->seller->name,
                        'username' => $post->seller->username,
                        'address' => $post->seller->address,
                    ],
                ];
            })
            ->filter()
            ->values()
            ->all();

        return Inertia::render('PublicAccess/Cart', [
            'cartItems' => $cartItems,
            'userAddress' => $user->address,
        ]);
    }

    public function favourites(Request $request)
    {
        $user = $request->user();
        $favouriteIds = $user->getFavouritePostIds();

        $postsById = $favouriteIds === []
            ? collect()
            : Post::with('seller')
                ->whereIn('id', $favouriteIds)
                ->get()
                ->keyBy('id');

        $posts = collect($favouriteIds)
            ->map(function (int $postId) use ($postsById, $user) {
                $post = $postsById->get($postId);

                if (!$post) {
                    return null;
                }

                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'price' => $post->price,
                    'thumbnail' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                    'category' => $post->category,
                    'sub_category' => $post->sub_category,
                    'in_cart' => $user->hasInCart($post->id),
                    'seller' => [
                        'name' => $post->seller->name,
                        'username' => $post->seller->username,
                        'address' => $post->seller->address,
                    ],
                ];
            })
            ->filter()
            ->values()
            ->all();

        return Inertia::render('PublicAccess/Favourites', [
            'posts' => $posts,
        ]);
    }

    public function search(Request $request)
    {
        $filters = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'sub_category' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:recent,price_desc,price_asc,price_range'],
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

        match ($sort) {
            'recent' => $postsQuery->orderByDesc('created_at')->orderByDesc('id'),
            'price_desc' => $postsQuery->orderByDesc('price'),
            default => $postsQuery->orderBy('price')->orderByDesc('created_at'),
        };

        $posts = $postsQuery->get();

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

    public function regionSuggestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'min:1', 'max:255'],
        ]);
        $query = trim($validated['query']);

        if ($query === '') {
            return response()->json([]);
        }

        $addresses = Seller::query()
            ->whereNotNull('address')
            ->where('address', 'like', '%' . $query . '%')
            ->pluck('address');

        $suggestions = $addresses
            ->flatMap(function (string $address): array {
                $decoded = json_decode($address, true);

                if (is_array($decoded)) {
                    return array_values(array_filter([
                        $decoded['city'] ?? null,
                        $decoded['province'] ?? null,
                        $decoded['district'] ?? null,
                        $decoded['village'] ?? null,
                    ], fn ($value) => is_string($value) && trim($value) !== ''));
                }

                $trimmed = trim($address);

                return $trimmed !== '' ? [$trimmed] : [];
            })
            ->map(fn (string $value) => trim($value))
            ->filter(fn (string $value) => mb_stripos($value, $query) !== false)
            ->unique()
            ->sortBy(function (string $value) use ($query): array {
                $startsWithQuery = mb_stripos($value, $query) === 0 ? 0 : 1;

                return [$startsWithQuery, mb_strtolower($value)];
            })
            ->take(6)
            ->values();

        return response()->json($suggestions);
    }
}
