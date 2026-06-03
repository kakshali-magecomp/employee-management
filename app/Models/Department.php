<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name'];

    //department has many employees
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
