<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'condo_id', 'created_by', 'title', 'body',
        'category', 'priority', 'pinned',
    ];

    protected $casts = ['pinned' => 'boolean'];

    public function condo(): BelongsTo   { return $this->belongsTo(Condo::class); }
    public function author(): BelongsTo  { return $this->belongsTo(User::class, 'created_by'); }

    public static function categories(): array
    {
        return [
            'general'     => 'Geral',
            'maintenance' => 'Manutenção',
            'security'    => 'Segurança',
            'finance'     => 'Financeiro',
            'event'       => 'Evento',
        ];
    }

    public static function priorities(): array
    {
        return ['low' => 'Baixa', 'normal' => 'Normal', 'high' => 'Alta', 'urgent' => 'Urgente'];
    }

    public function categoryLabel(): string { return self::categories()[$this->category] ?? $this->category; }
    public function priorityLabel(): string  { return self::priorities()[$this->priority] ?? $this->priority; }

    public function categoryColor(): string
    {
        return match($this->category) {
            'maintenance' => 'orange',
            'security'    => 'red',
            'finance'     => 'indigo',
            'event'       => 'purple',
            default       => 'blue',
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
