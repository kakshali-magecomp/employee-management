<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Collections\EmployeeCollection;

class Employee extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'department_id',
        'name',
        'email',
        'password',
        'phone',
        'designation',
        'joining_date',
        'status',
    ];

    /**
     * Employee belongs to a Department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Employee has many Leave Requests
     */
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Scope: Active employees only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    //employee belong to an user
    public function user()
    {
        return $this->belongsTo(User::class);
    }   
    //return App\Collections\EmployeeCollection
    public function newCollection(array $models = [])
    {
        return new EmployeeCollection($models);
    }
}