<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Occurrence extends Model
{
    protected $fillable = [
        'condo_id', 'reported_by', 'unit_id', 'title', 'description',
        'category', 'status', 'priority', 'assigned_to', 'resolution', 'resolved_at',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    public function condo(): BelongsTo    { return $this->belongsTo(Condo::class); }
    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'reported_by'); }
    public function unit(): BelongsTo     { return $this->belongsTo(Unit::class); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }

    public static function categories(): array
    {
        return [
            'noise'       => 'Barulho',
            'damage'      => 'Dano / Avaria',
            'security'    => 'Segurança',
            'cleanliness' => 'Limpeza',
            'other'       => 'Outro',
        ];
    }

    public static function statuses(): array
    {
        return ['open' => 'Aberta', 'in_progress' => 'Em andamento', 'resolved' => 'Resolvida', 'closed' => 'Encerrada'];
    }

    public function categoryLabel(): string { return self::categories()[$this->category] ?? $this->category; }
    public function statusLabel(): string    { return self::statuses()[$this->status] ?? $this->status; }
    public function priorityLabel(): string  { return Announcement::priorities()[$this->priority] ?? $this->priority; }

    public function categoryIcon(): string
    {
        return match($this->category) {
            'noise'       => '🔊',
            'damage'      => '🔧',
            'security'    => '🔒',
            'cleanliness' => '🧹',
            default       => '📋',
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'open'        => 'red',
            'in_progress' => 'amber',
            'resolved'    => 'green',
            'closed'      => 'gray',
            default       => 'gray',
        };
    }

    public function priorityColor(): string
    {
        return match($this->priority) {
            'urgent' => 'red',
            'high'   => 'orange',
            'low'    => 'gray',
            default  => 'blue',
        };
    }
}
