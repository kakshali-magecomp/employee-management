<?php

namespace App\Collections;

use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class EmployeeCollection extends Collection
{
    /**
     * Get active employees
     */
    public function active()
    {
        return $this->where('status', 'active');
    }

    /**
     * Count active employees
     */
    public function activeCount()
    {
        return $this->active()->count();
    }

    /**
     * Department-wise employee count
     * Returns:
     * IT => 5
     * HR => 3
     * Finance => 2
     */
    public function departmentWise()
    {
        return $this->groupBy(function ($employee) {
            return $employee->department->name ?? 'No Department';
        })->map(function ($employees) {
            return $employees->count();
        });
    }

    /**
     * Employees joined this month
     */
    public function joinedThisMonth()
    {
        return $this->filter(function ($employee) {
            return Carbon::parse($employee->joining_date)
                ->isSameMonth(now());
        });
    }

    /**
     * Count employees joined this month
     */
    public function joinedThisMonthCount()
    {
        return $this->joinedThisMonth()->count();
    }
}