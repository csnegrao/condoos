<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssemblyVote extends Model
{
    public $timestamps = false;

    protected $fillable = ['assembly_id', 'agenda_item_id', 'user_id', 'unit_id', 'vote', 'voted_at'];

    protected $casts = ['voted_at' => 'datetime'];

    public function assembly(): BelongsTo    { return $this->belongsTo(Assembly::class); }
    public function agendaItem(): BelongsTo  { return $this->belongsTo(AssemblyAgendaItem::class, 'agenda_item_id'); }
    public function user(): BelongsTo        { return $this->belongsTo(User::class); }
    public function unit(): BelongsTo        { return $this->belongsTo(Unit::class); }

    public function voteLabel(): string
    {
        return match($this->vote) {
            'yes'     => 'Sim',
            'no'      => 'Não',
            'abstain' => 'Abstenção',
        };
    }
}
