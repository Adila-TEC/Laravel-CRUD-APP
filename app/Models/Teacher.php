<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
  use HasFactory; 
  use SoftDeletes;

  protected $hidden = [
    'name'
  ];

  public function scopeMale($query){
    return $query->where('gender','male')->where('age',25);
  }

  public function scopeFemale($query,$age=25){
    return $query->where('gender','female')->where('age',$age);
  }
}
