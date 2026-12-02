<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillMark extends Model
{
    protected $table = 'skill_marks';

    protected $fillable = ['skill', 'level', 'practiced_on', 'next_drill'];

    protected $casts = ['practiced_on' => 'date'];
}
