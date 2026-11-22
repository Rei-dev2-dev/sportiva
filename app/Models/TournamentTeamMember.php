<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentTeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_team_id',
        'player_name',
        'jersey_number',
        'position_or_role',
        'id_card_number',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(TournamentTeam::class, 'tournament_team_id');
    }
}
