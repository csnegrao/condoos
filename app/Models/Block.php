<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Block extends Model
{
    protected $fillable = ['condo_id', 'name', 'description', 'floors'];

    public function condo(): BelongsTo { return $this->belongsTo(Condo::class); }
    public function units(): HasMany   { return $this->hasMany(Unit::class); }

    public function occupiedCount(): int { return $this->units()->where('status', 'occupied')->count(); }
    public function totalCount(): int    { return $this->units()->count(); }
}
