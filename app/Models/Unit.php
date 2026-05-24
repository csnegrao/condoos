<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unit extends Model
{
    protected $fillable = [
        'condo_id', 'block_id', 'number', 'floor', 'type', 'status',
        'fraction', 'area_sqm', 'notes', 'owner_id', 'tenant_id',
    ];

    protected $casts = ['fraction' => 'float', 'area_sqm' => 'float'];

    public function condo(): BelongsTo  { return $this->belongsTo(Condo::class); }
    public function block(): BelongsTo  { return $this->belongsTo(Block::class); }
    public function owner(): BelongsTo  { return $this->belongsTo(User::class, 'owner_id'); }
    public function tenant(): BelongsTo { return $this->belongsTo(User::class, 'tenant_id'); }

    public function resident(): ?User
    {
        return $this->tenant ?? $this->owner;
    }

    public function typeLabel(): string
    {
        return match($this->type) {
            'apartment'  => 'Apartamento',
            'house'      => 'Casa',
            'penthouse'  => 'Cobertura',
            'commercial' => 'Comercial',
            default      => $this->type,
        };
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'occupied' => 'Ocupada',
            'vacant'   => 'Vaga',
            default    => $this->status,
        };
    }

    public function statusColor(): string
    {
        return $this->status === 'occupied' ? 'green' : 'gray';
    }

    public function displayName(): string
    {
        $parts = [];
        if ($this->block) $parts[] = $this->block->name;
        $parts[] = 'Unidade ' . $this->number;
        return implode(' — ', $parts);
    }

    public function shortName(): string
    {
        return ($this->block ? $this->block->name . ' ' : '') . $this->number;
    }
}
