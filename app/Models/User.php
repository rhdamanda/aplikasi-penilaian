<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        'name',
        'username',
        'email',
        'password',
        'role',
        'siswa_id',
        'foto',
    ];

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
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function fotoUrl(): string
    {
        $raw = trim((string) ($this->foto ?? ''));

        if ($raw === '') {
            return asset('images/bg-register.jpeg');
        }

        if (Str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }

        if (Str::startsWith($raw, '/')) {
            return asset(ltrim($raw, '/'));
        }

        if (Str::startsWith($raw, 'storage/')) {
            return asset($raw);
        }

        if (Str::startsWith($raw, 'public/')) {
            $cleaned = ltrim(Str::after($raw, 'public/'), '/');
            return Storage::disk('public')->exists($cleaned)
                ? Storage::url($cleaned)
                : asset('storage/' . $cleaned);
        }

        if (file_exists(public_path($raw))) {
            return asset($raw);
        }

        return Storage::disk('public')->exists($raw)
            ? Storage::url($raw)
            : asset('storage/' . $raw);
    }
}