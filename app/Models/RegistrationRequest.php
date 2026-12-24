<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationRequest extends Model
{
    use \App\Models\Concerns\BelongsToSchool;

    protected $fillable = ['name', 'email', 'phone', 'school', 'role', 'password'];

    protected $hidden = ['password'];
}
