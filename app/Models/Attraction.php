<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    protected $fillable = ['code', 'name', 'phone', 'email', 'address'];

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
