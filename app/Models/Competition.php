<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['description', 'place_id', 'time'])]

class Competition extends Model
{
    /** @use HasFactory<\Database\Factories\CompetitionFactory> */
    use HasFactory;

    public function place(){
        return $this->belongsTo(Place::class);
    }

    public function results(){
        return $this->hasMany(Result::class);
    }

    public function shortInfo(): string
    {
        $city = $this->place?->city ?? 'N/A';
        return "{$this->description} [{$city}]";
    }
}
