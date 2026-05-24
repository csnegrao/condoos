<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommonArea extends Model
{
    protected $table = 'common_areas';

    protected $fillable = [
        'condo_id', 'name', 'icon', 'description', 'capacity',
        'max_hours', 'open_time', 'close_time', 'available_days',
        'fee', 'requires_approval', 'is_active', 'rules',
    ];

    protected $casts = [
        'available_days'   => 'array',
        'fee'              => 'float',
        'requires_approval'=> 'boolean',
        'is_active'        => 'boolean',
    ];

    public function condo(): BelongsTo      { return $this->belongsTo(Condo::class); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class, 'area_id'); }

    public function availableDaysLabel(): string
    {
        $days = $this->available_days ?? [0,1,2,3,4,5,6];
        $names = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
        return implode(', ', array_map(fn($d) => $names[$d] ?? $d, $days));
    }

    public function isAvailableOn(\Carbon\Carbon $date): bool
    {
        $days = $this->available_days ?? [0,1,2,3,4,5,6];
        return in_array($date->dayOfWeek, $days);
    }

    public static function icons(): array
    {
        return ['🎉','🏊','💪','🎮','🏓','🌳','🚗','🔥','🎱','🎸','📚','🍽️','☕','🏠'];
    }
}
