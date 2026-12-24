<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Don't forget to import the trait!
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use \App\Models\Concerns\BelongsToSchool;

    use HasFactory; 

    protected $table = 'batches';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'course_id', 'start_date'];


    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
