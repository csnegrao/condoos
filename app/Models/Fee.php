<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fee extends Model
{
    protected $fillable = [
        'condo_id', 'year', 'month', 'description',
        'base_amount', 'distribution', 'due_date', 'status', 'created_by', 'notes',
    ];

    protected $casts = [
        'base_amount' => 'float',
        'due_date'    => 'date',
    ];

    public function condo(): BelongsTo    { return $this->belongsTo(Condo::class); }
    public function charges(): HasMany    { return $this->hasMany(FeeCharge::class); }
    public function creator(): BelongsTo  { return $this->belongsTo(User::class, 'created_by'); }

    public function monthLabel(): string
    {
        return \Carbon\Carbon::create($this->year, $this->month, 1)->translatedFormat('F/Y');
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'open'       => 'Aberta',
            'collecting' => 'Em cobrança',
            'closed'     => 'Encerrada',
            default      => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'open'       => 'blue',
            'collecting' => 'amber',
            'closed'     => 'green',
            default      => 'gray',
        };
    }

    public function totalBilled(): float   { return $this->charges()->whereNotIn('status', ['exempt'])->sum('amount'); }
    public function totalPaid(): float     { return $this->charges()->where('status', 'paid')->sum('amount'); }
    public function totalPending(): float  { return $this->charges()->whereIn('status', ['pending', 'overdue'])->sum('amount'); }
    public function paidCount(): int       { return $this->charges()->where('status', 'paid')->count(); }
    public function pendingCount(): int    { return $this->charges()->whereIn('status', ['pending', 'overdue'])->count(); }
    public function overdueCount(): int    { return $this->charges()->where('status', 'overdue')->count(); }
    public function totalUnits(): int      { return $this->charges()->count(); }
}
