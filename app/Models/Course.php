<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Import the trait
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use \App\Models\Concerns\BelongsToSchool;

    use HasFactory;

    protected $table = 'courses';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'syllabus', 'duration', 'fee', 'teacher_id'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }


    public function duration()
    {
        return $this->duration. " Month(s)";
    }
}
