<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

     public function teams(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

     public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
