<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'condo_id', 'unit_id', 'name', 'email', 'password',
        'role', 'phone', 'cpf', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function condo(): BelongsTo { return $this->belongsTo(Condo::class); }
    public function unit(): BelongsTo  { return $this->belongsTo(Unit::class); }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdmin(): bool    { return in_array($this->role, ['admin', 'manager']); }
    public function isManager(): bool  { return in_array($this->role, ['admin', 'manager']); }
    public function isSyndic(): bool   { return $this->role === 'admin'; }
    public function isResident(): bool { return $this->role === 'resident'; }
    public function isDoorman(): bool  { return $this->role === 'doorman'; }

    public function roleLabel(): string
    {
        return match($this->role) {
            'admin'    => 'Síndico',
            'manager'  => 'Zelador',
            'resident' => 'Morador',
            'doorman'  => 'Porteiro',
            default    => $this->role,
        };
    }

    public function initials(): string
    {
        $parts = explode(' ', trim($this->name));
        return strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
}
