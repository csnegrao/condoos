<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeCharge extends Model
{
    protected $fillable = [
        'condo_id', 'fee_id', 'unit_id', 'amount',
        'due_date', 'status', 'paid_at', 'payment_method', 'notes',
    ];

    protected $casts = [
        'amount'   => 'float',
        'due_date' => 'date',
        'paid_at'  => 'date',
    ];

    public function condo(): BelongsTo { return $this->belongsTo(Condo::class); }
    public function fee(): BelongsTo   { return $this->belongsTo(Fee::class); }
    public function unit(): BelongsTo  { return $this->belongsTo(Unit::class); }

    public function statusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Pendente',
            'paid'    => 'Pago',
            'overdue' => 'Atrasado',
            'exempt'  => 'Isento',
            default   => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending' => 'amber',
            'paid'    => 'green',
            'overdue' => 'red',
            'exempt'  => 'gray',
            default   => 'gray',
        };
    }

    public function isOverduable(): bool
    {
        return $this->status === 'pending'
            && $this->due_date
            && $this->due_date->isPast();
    }
}
