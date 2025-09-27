<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcriteria extends Model
{
    protected $fillable = ['criteria_id', 'code', 'name', 'weight', 'unit', 'max', 'min', 'trend'];

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
