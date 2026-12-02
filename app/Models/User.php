<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'person_id',
        'name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Memeriksa role berdasarkan slug
    public function hasRole(string $slug): bool
    {
        return $this->roles()
            ->where('slug', $slug)
            ->exists();
    }

    // Memeriksa permission berdasarkan slug
    public function hasPermission(string $slug): bool
    {
        return $this->roles()
            ->whereHas('permissions', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->exists();
    }

    // Memeriksa Administrator khusus aplikasi PUSAKA
    public function isPusakaAdministrator(): bool
    {
        return $this->roles()
            ->where('slug', 'administrator')
            ->whereHas('application', function ($query) {
                $query->where('code', 'PUSAKA');
            })
            ->exists();
    }

    // Memeriksa permission khusus aplikasi PUSAKA
    public function hasPusakaPermission(string $slug): bool
    {
        return $this->roles()
            ->whereHas('application', function ($query) {
                $query->where('code', 'PUSAKA');
            })
            ->whereHas('permissions', function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->whereHas('application', function ($applicationQuery) {
                        $applicationQuery->where('code', 'PUSAKA');
                    });
            })
            ->exists();
    }

    // Relasi identitas pengguna
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    // Relasi aplikasi yang dapat diakses pengguna
    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class)
            ->withTimestamps();
    }

    // Relasi role pengguna
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withTimestamps();
    }
}
