<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- ADD THIS LINE
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use \App\Models\Concerns\BelongsToSchool;

    use HasFactory;

    protected $table = 'enrollments';
    protected $primaryKey = 'id';
    protected $fillable = ['enroll_no', 'batch_id', 'student_id', 'join_date', 'fee', 'discount'];


    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
     public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
