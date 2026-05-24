<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assembly extends Model
{
    protected $fillable = [
        'condo_id', 'created_by', 'title', 'description',
        'date', 'time', 'type', 'location', 'status',
        'quorum_percent', 'opened_at', 'closed_at', 'minutes',
    ];

    protected $casts = [
        'date'       => 'date',
        'opened_at'  => 'datetime',
        'closed_at'  => 'datetime',
        'quorum_percent' => 'float',
    ];

    public function condo(): BelongsTo        { return $this->belongsTo(Condo::class); }
    public function creator(): BelongsTo      { return $this->belongsTo(User::class, 'created_by'); }
    public function agendaItems(): HasMany    { return $this->hasMany(AssemblyAgendaItem::class)->orderBy('sort_order'); }
    public function votes(): HasMany          { return $this->hasMany(AssemblyVote::class); }

    public function isDraft(): bool  { return $this->status === 'draft'; }
    public function isOpen(): bool   { return $this->status === 'open'; }
    public function isClosed(): bool { return $this->status === 'closed'; }

    public function statusLabel(): string
    {
        return match($this->status) {
            'draft'  => 'Rascunho',
            'open'   => 'Aberta',
            'closed' => 'Encerrada',
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'draft'  => 'gray',
            'open'   => 'green',
            'closed' => 'indigo',
        };
    }

    public function typeLabel(): string
    {
        return match($this->type) {
            'presencial' => 'Presencial',
            'online'     => 'Online',
            'hibrida'    => 'Híbrida',
        };
    }

    public function typeIcon(): string
    {
        return match($this->type) {
            'presencial' => '🏛️',
            'online'     => '💻',
            'hibrida'    => '🔀',
        };
    }

    public function totalVoters(): int
    {
        return $this->votes()->distinct('user_id')->count('user_id');
    }

    public function generateMinutes(): string
    {
        $lines = [];
        $condo  = $this->condo;
        $sep60  = str_repeat('─', 60);

        $lines[] = strtoupper($condo->name);
        $lines[] = "ATA DE ASSEMBLEIA";
        $lines[] = $sep60;
        $lines[] = "";
        $lines[] = "Título : {$this->title}";
        $lines[] = "Data   : " . $this->date->format('d/m/Y') . " às " . substr($this->time, 0, 5);
        $lines[] = "Tipo   : " . $this->typeLabel();
        if ($this->location) {
            $lines[] = "Local  : {$this->location}";
        }
        if ($this->quorum_percent) {
            $lines[] = "Quórum : {$this->quorum_percent}%";
        }
        $lines[] = "Status : Encerrada em " . $this->closed_at->format('d/m/Y H:i');
        $lines[] = "";
        $lines[] = "PAUTA E RESULTADOS";
        $lines[] = $sep60;

        foreach ($this->agendaItems()->with('votes')->get() as $i => $item) {
            $lines[] = "";
            $num = $i + 1;
            $lines[] = "{$num}. {$item->title}";
            if ($item->description) {
                $lines[] = "   {$item->description}";
            }
            if ($item->vote_enabled) {
                $r = $item->voteResults();
                $lines[] = "";
                $lines[] = "   Resultado da votação:";
                $lines[] = "   • Sim       : {$r['yes']} " . ($r['total'] > 0 ? '(' . round($r['yes'] / $r['total'] * 100) . '%)' : '');
                $lines[] = "   • Não       : {$r['no']} " . ($r['total'] > 0 ? '(' . round($r['no'] / $r['total'] * 100) . '%)' : '');
                $lines[] = "   • Abstenção : {$r['abstain']}";
                $lines[] = "   • Total     : {$r['total']} votos";
                $lines[] = "   ➤ Decisão   : " . $item->winnerLabel();
            } else {
                $lines[] = "   (Item informativo — sem votação)";
            }
        }

        $lines[] = "";
        $lines[] = $sep60;
        $lines[] = "Ata gerada automaticamente pelo CondoOS em " . now()->format('d/m/Y H:i:s');

        return implode("\n", $lines);
    }
}
