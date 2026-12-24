<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use \App\Models\Concerns\BelongsToSchool;

    use HasFactory;

    protected $table = 'teachers';
    protected $primaryKey = 'id';

    // Add this line to allow these fields to be saved!
    protected $fillable = ['name', 'address', 'mobile'];
}
