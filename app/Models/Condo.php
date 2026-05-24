<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Condo extends Model
{
    protected $fillable = [
        'name', 'slug', 'address', 'city', 'state', 'zipcode',
        'cnpj', 'phone', 'email', 'primary_color', 'logo_url', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function users(): HasMany   { return $this->hasMany(User::class); }
    public function blocks(): HasMany  { return $this->hasMany(Block::class); }
    public function units(): HasMany   { return $this->hasMany(Unit::class); }

    public function totalUnits(): int      { return $this->units()->count(); }
    public function occupiedUnits(): int   { return $this->units()->where('status', 'occupied')->count(); }
    public function vacantUnits(): int     { return $this->units()->where('status', 'vacant')->count(); }
    public function occupancyRate(): float
    {
        $total = $this->totalUnits();
        return $total > 0 ? round($this->occupiedUnits() / $total * 100, 1) : 0;
    }

    public function displayAddress(): string
    {
        return implode(', ', array_filter([$this->address, $this->city, $this->state]));
    }
}
