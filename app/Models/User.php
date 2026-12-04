<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_BENDAHARA = 'bendahara';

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

    /**
     * Resolve the application role for this user without requiring a DB role column.
     */
    public function role(): string
    {
        $bendaharaEmail = strtolower(trim((string) config('auth.bendahara.email', 'bendahara@pwiba.or.id')));

        if ($bendaharaEmail !== '' && strtolower(trim((string) $this->email)) === $bendaharaEmail) {
            return self::ROLE_BENDAHARA;
        }

        return self::ROLE_ADMIN;
    }

    /**
     * Determine whether this user is the treasurer (bendahara).
     */
    public function isBendahara(): bool
    {
        return $this->role() === self::ROLE_BENDAHARA;
    }

    /**
     * Determine whether this user is a full administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role() === self::ROLE_ADMIN;
    }

    /**
     * Resolve the default landing URL after login based on user role.
     */
    public function homeRoute(): string
    {
        return $this->isBendahara()
            ? route('admin.financial-reports.index')
            : route('admin.dashboard');
    }
}
