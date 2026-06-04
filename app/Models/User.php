<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'is_admin', 'profile_image', 'profile_avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'is_admin' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function customerNotifications(): HasMany
    {
        return $this->hasMany(CustomerNotification::class);
    }

    public function accountActivities(): HasMany
    {
        return $this->hasMany(AccountActivity::class);
    }

    public function profilePictureUrl(): ?string
    {
        if ($this->profile_image && ! Str::startsWith($this->profile_image, ['http://', 'https://'])) {
            return asset('storage/'.$this->profile_image);
        }

        if ($this->profile_avatar && in_array($this->profile_avatar, self::availableAvatars(), true)) {
            return asset('assets/images/avatars/'.$this->profile_avatar);
        }

        return null;
    }

    public static function availableAvatars(): array
    {
        return collect(range(1, 10))
            ->map(fn (int $number) => 'avatar-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT).'.png')
            ->all();
    }
}
