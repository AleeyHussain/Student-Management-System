<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use Concerns\BelongsToSchool;

    protected $fillable = ['student_id', 'month', 'amount', 'due_date', 'late_fine', 'status'];

    protected $casts = ['due_date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
