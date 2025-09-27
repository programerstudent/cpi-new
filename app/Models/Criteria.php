<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $fillable = ['code', 'name', 'weight'];

    public function subcriterias()
    {
        return $this->hasMany(Subcriteria::class);
    }
}
