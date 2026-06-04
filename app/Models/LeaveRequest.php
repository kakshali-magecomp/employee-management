<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LeaveRequest extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'employee_id',
        'from_date',
        'to_date',
        'reason',
        'status',
    ];

    /**
     * LeaveRequest belongs to an Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Scope: Pending leaves
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Approved leaves
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Rejected leaves
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    public function getDaysAttribute()
    {
        //Carbon is a PHP library used for working with dates and times easily.
        //parse() is used to convert a date string into a Carbon date object.
        return Carbon::parse($this->from_date)
            ->diffInDays(Carbon::parse($this->to_date)) + 1;

        
    }
}