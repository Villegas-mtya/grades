<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    public function subject()
{
    return $this->belongsTo(Subject::class);
}

protected $fillable = [
    'subject_id',
    'type',
    'grade',
    'date',
    'comments'
];
}
