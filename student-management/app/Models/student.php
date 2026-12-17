<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $table = 'student';

    public $timestamps = false;

    protected $fillable = [
        'Name',
        'FatherName',
        'Email',
        'Phone',
        'job',
        'Address',
    ];
}
