<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    protected $table = 'matches';
    
    protected $fillable = [
        'tournament_id',
        'room_id',
        'room_password',
        'scheduled_time',
        'status',
    ];

    protected $casts = [
        'scheduled_time' => 'datetime',
    ];

    // Relationships
    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function players()
    {
        return $this->belongsToMany(User::class, 'match_players');
    }

    public function result()
    {
        return $this->hasOne(MatchResult::class, 'match_id');
    }
}
