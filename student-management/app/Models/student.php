<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
  protected $fillable = [
        'Name',
        'FatherName',
        'Email',
        'Phone',
        'job',
        'Address',
  ];
}
