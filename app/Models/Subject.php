<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    public function activities()
{
    return $this->hasMany(Activity::class);
}

protected $fillable = ['name'];
}
