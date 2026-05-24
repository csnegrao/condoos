<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssemblyAgendaItem extends Model
{
    protected $fillable = ['assembly_id', 'sort_order', 'title', 'description', 'vote_enabled'];

    protected $casts = ['vote_enabled' => 'boolean'];

    public function assembly(): BelongsTo { return $this->belongsTo(Assembly::class); }
    public function votes(): HasMany      { return $this->hasMany(AssemblyVote::class, 'agenda_item_id'); }

    public function voteResults(): array
    {
        $counts = $this->votes()
            ->selectRaw("vote, count(*) as total")
            ->groupBy('vote')
            ->pluck('total', 'vote')
            ->toArray();

        $yes     = $counts['yes']     ?? 0;
        $no      = $counts['no']      ?? 0;
        $abstain = $counts['abstain'] ?? 0;

        return [
            'yes'     => $yes,
            'no'      => $no,
            'abstain' => $abstain,
            'total'   => $yes + $no + $abstain,
        ];
    }

    public function hasVoted(User $user): bool
    {
        return $this->votes()->where('user_id', $user->id)->exists();
    }

    public function userVote(User $user): ?string
    {
        return $this->votes()->where('user_id', $user->id)->value('vote');
    }

    public function winner(): ?string
    {
        if (!$this->vote_enabled) return null;
        $r = $this->voteResults();
        if ($r['total'] === 0) return null;
        if ($r['yes'] > $r['no']) return 'yes';
        if ($r['no'] > $r['yes']) return 'no';
        return 'tied';
    }

    public function winnerLabel(): string
    {
        return match($this->winner()) {
            'yes'  => 'APROVADO',
            'no'   => 'REJEITADO',
            'tied' => 'EMPATE',
            null   => 'Sem votos',
        };
    }
}
