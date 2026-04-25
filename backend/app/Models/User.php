<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'national_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['admin', 'consultant']);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isConsultant(): bool { return $this->role === 'consultant'; }

    public function serviceFees(): HasMany { return $this->hasMany(ServiceFee::class, 'received_by'); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class, 'handled_by'); }
    public function properties(): HasMany { return $this->hasMany(Property::class, 'created_by'); }
}
