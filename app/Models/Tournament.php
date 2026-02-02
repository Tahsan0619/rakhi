<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'name',
        'game',
        'entry_fee',
        'prize_pool',
        'max_slots',
        'start_date',
        'status',
        'rules',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
    ];

    // Relationships
    public function players()
    {
        return $this->belongsToMany(User::class, 'tournament_players');
    }

    public function matches()
    {
        return $this->hasMany(GameMatch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessors
    public function getAvailableSlotsAttribute()
    {
        return $this->max_slots - $this->players()->count();
    }

    public function getRegisteredCountAttribute()
    {
        return $this->players()->count();
    }
}
