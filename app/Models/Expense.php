<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'condo_id', 'category', 'description', 'amount',
        'date', 'paid_to', 'notes', 'created_by',
    ];

    protected $casts = [
        'amount' => 'float',
        'date'   => 'date',
    ];

    public function condo(): BelongsTo   { return $this->belongsTo(Condo::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public static function categories(): array
    {
        return [
            'manutencao'    => 'Manutenção',
            'agua_gas'      => 'Água / Gás',
            'energia'       => 'Energia',
            'limpeza'       => 'Limpeza',
            'seguranca'     => 'Segurança',
            'administracao' => 'Administração',
            'obras'         => 'Obras',
            'funcionarios'  => 'Funcionários',
            'outros'        => 'Outros',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? $this->category;
    }

    public function categoryColor(): string
    {
        return match($this->category) {
            'manutencao'    => 'orange',
            'agua_gas'      => 'blue',
            'energia'       => 'yellow',
            'limpeza'       => 'teal',
            'seguranca'     => 'red',
            'administracao' => 'purple',
            'obras'         => 'stone',
            'funcionarios'  => 'indigo',
            default         => 'gray',
        };
    }
}
