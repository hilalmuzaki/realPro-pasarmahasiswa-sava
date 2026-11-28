<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'address',
        'carts',
        'favourites',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class, 'post');
    }

    public function hasCompleteAddress(): bool
    {
        return filled($this->address);
    }

    /**
     * Get normalized unique post IDs stored in the user's favourites list.
     *
     * @return list<int>
     */
    public function getFavouritePostIds(): array
    {
        $favourites = is_array($this->favourites) ? $this->favourites : [];

        return collect($favourites)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get normalized cart entries stored in the user's carts list.
     *
     * @return list<array{post_id: int, quantity: int}>
     */
    public function getCartEntries(): array
    {
        $carts = is_array($this->carts) ? $this->carts : [];
        $entries = [];

        foreach ($carts as $item) {
            if (!is_array($item)) {
                continue;
            }

            $postId = (int) ($item['post_id'] ?? 0);
            $quantity = max(1, (int) ($item['quantity'] ?? 1));

            if ($postId <= 0) {
                continue;
            }

            if (isset($entries[$postId])) {
                $entries[$postId]['quantity'] += $quantity;
            } else {
                $entries[$postId] = [
                    'post_id' => $postId,
                    'quantity' => $quantity,
                ];
            }
        }

        return array_values($entries);
    }

    /**
     * Check whether the given post ID is in the user's favourites.
     */
    public function hasFavourite(int $postId): bool
    {
        return in_array($postId, $this->getFavouritePostIds(), true);
    }

    /**
     * Check whether the given post ID is in the user's cart.
     */
    public function hasInCart(int $postId): bool
    {
        foreach ($this->getCartEntries() as $entry) {
            if ($entry['post_id'] === $postId) {
                return true;
            }
        }

        return false;
    }

    /**
     * Count existing non-deleted posts in the user's favourites.
     */
    public function activeFavouriteCount(): int
    {
        $ids = $this->getFavouritePostIds();

        if ($ids === []) {
            return 0;
        }

        return Post::query()->whereIn('id', $ids)->count();
    }

    /**
     * Sum quantities of existing non-deleted posts in the user's cart.
     */
    public function activeCartItemCount(): int
    {
        $entries = $this->getCartEntries();

        if ($entries === []) {
            return 0;
        }

        $activeIds = Post::query()
            ->whereIn('id', array_column($entries, 'post_id'))
            ->pluck('id')
            ->all();

        $total = 0;

        foreach ($entries as $entry) {
            if (in_array($entry['post_id'], $activeIds, true)) {
                $total += $entry['quantity'];
            }
        }

        return $total;
    }

    /**
     * Toggle a post in the user's favourites and return whether it is now favourited.
     */
    public function toggleFavourite(int $postId): bool
    {
        $ids = $this->getFavouritePostIds();

        if (in_array($postId, $ids, true)) {
            $this->favourites = array_values(array_filter(
                $ids,
                fn (int $id) => $id !== $postId,
            ));
            $this->save();

            return false;
        }

        $ids[] = $postId;
        $this->favourites = array_values($ids);
        $this->save();

        return true;
    }

    /**
     * Remove a post from the user's favourites.
     */
    public function removeFavourite(int $postId): void
    {
        $this->favourites = array_values(array_filter(
            $this->getFavouritePostIds(),
            fn (int $id) => $id !== $postId,
        ));
        $this->save();
    }

    /**
     * Toggle a post in the user's cart and return whether it is now in the cart.
     */
    public function toggleCart(int $postId): bool
    {
        if ($this->hasInCart($postId)) {
            $this->removeFromCart($postId);

            return false;
        }

        $entries = $this->getCartEntries();
        $entries[] = ['post_id' => $postId, 'quantity' => 1];
        $this->carts = $entries;
        $this->save();

        return true;
    }

    /**
     * Add a post to the user's cart or increment its quantity if already present.
     */
    public function addToCart(int $postId, int $quantity = 1): void
    {
        $increment = max(1, $quantity);
        $entries = $this->getCartEntries();
        $found = false;

        foreach ($entries as &$entry) {
            if ($entry['post_id'] === $postId) {
                $entry['quantity'] += $increment;
                $found = true;
                break;
            }
        }
        unset($entry);

        if (!$found) {
            $entries[] = ['post_id' => $postId, 'quantity' => $increment];
        }

        $this->carts = $entries;
        $this->save();
    }

    /**
     * Update the quantity of a post already in the user's cart.
     */
    public function updateCartQuantity(int $postId, int $quantity): void
    {
        $clampedQuantity = max(1, min(999, $quantity));
        $entries = $this->getCartEntries();

        foreach ($entries as &$entry) {
            if ($entry['post_id'] === $postId) {
                $entry['quantity'] = $clampedQuantity;
                break;
            }
        }
        unset($entry);

        $this->carts = $entries;
        $this->save();
    }

    /**
     * Remove a single post from the user's cart.
     */
    public function removeFromCart(int $postId): void
    {
        $this->removeCartItems([$postId]);
    }

    /**
     * Remove multiple posts from the user's cart.
     *
     * @param list<int> $postIds
     */
    public function removeCartItems(array $postIds): void
    {
        $idsToRemove = array_map('intval', $postIds);

        $this->carts = array_values(array_filter(
            $this->getCartEntries(),
            fn (array $entry) => !in_array($entry['post_id'], $idsToRemove, true),
        ));
        $this->save();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'carts' => 'array',
            'favourites' => 'array',
        ];
    }
}
