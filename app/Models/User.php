<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'image'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function profilePhotoDirectory(): string
    {
        return 'profile-photos/'.$this->getKey();
    }

    public function managedProfilePhoto(): ?string
    {
        $prefix = $this->profilePhotoDirectory().'/';
        if (! str_starts_with($this->image ?? '', $prefix)) {
            return null;
        }

        $filename = substr($this->image, strlen($prefix));

        return preg_match('/\A[a-zA-Z0-9]+\.(?:jpe?g|png|gif|webp)\z/', $filename) ? $this->image : null;
    }

    public function profilePhotoUrl(): string
    {
        if ($this->managedProfilePhoto()) {
            return route('profile.photo');
        }

        return asset($this->image ?: 'assets/backend/assets/img/avatars/1.png');
    }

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
        ];
    }
}
