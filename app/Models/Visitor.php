<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Model
{
    protected $fillable = [
        'condo_id', 'unit_id', 'registered_by',
        'name', 'document', 'vehicle_plate', 'reason',
        'entered_at', 'left_at', 'notes',
    ];

    protected $casts = [
        'entered_at' => 'datetime',
        'left_at'    => 'datetime',
    ];

    public function condo(): BelongsTo      { return $this->belongsTo(Condo::class); }
    public function unit(): BelongsTo       { return $this->belongsTo(Unit::class); }
    public function registrar(): BelongsTo  { return $this->belongsTo(User::class, 'registered_by'); }

    public function isInside(): bool { return $this->left_at === null; }

    public function duration(): string
    {
        $end = $this->left_at ?? now();
        $mins = $this->entered_at->diffInMinutes($end);
        if ($mins < 60) return "{$mins}min";
        $h = intdiv($mins, 60); $m = $mins % 60;
        return $m > 0 ? "{$h}h{$m}min" : "{$h}h";
    }
}
