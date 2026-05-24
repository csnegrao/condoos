<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'condo_id', 'area_id', 'unit_id', 'requested_by',
        'date', 'start_time', 'end_time',
        'status', 'reviewed_by', 'rejection_reason', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function condo(): BelongsTo      { return $this->belongsTo(Condo::class); }
    public function area(): BelongsTo       { return $this->belongsTo(CommonArea::class, 'area_id'); }
    public function unit(): BelongsTo       { return $this->belongsTo(Unit::class); }
    public function requester(): BelongsTo  { return $this->belongsTo(User::class, 'requested_by'); }
    public function reviewer(): BelongsTo   { return $this->belongsTo(User::class, 'reviewed_by'); }

    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'   => 'Pendente',
            'approved'  => 'Aprovada',
            'rejected'  => 'Recusada',
            'cancelled' => 'Cancelada',
            default     => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending'   => 'amber',
            'approved'  => 'green',
            'rejected'  => 'red',
            'cancelled' => 'gray',
            default     => 'gray',
        };
    }

    public function timeRange(): string
    {
        return $this->start_time . ' – ' . $this->end_time;
    }

    public function conflictsWith(string $start, string $end): bool
    {
        return $this->start_time < $end && $this->end_time > $start;
    }
}
