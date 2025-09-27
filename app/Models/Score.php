<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    public $timestamps = false;

    protected $fillable = ['attraction_id', 'subcriteria_id', 'score'];

    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }

    public function subcriteria()
    {
        return $this->belongsTo(Subcriteria::class);
    }
}
