<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'salary',
        'position_id',
        'manager_id',
        'is_founder',
    ];

    protected $casts = [
        'is_founder' => 'boolean',
        'salary'     => 'decimal:2',
    ];

    // This employee's position
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    // This employee's direct manager
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    // This employee's direct subordinates
    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    // All salary changes for this employee
    public function salaryHistories()
    {
        return $this->hasMany(SalaryHistory::class);
    }

    /**
     * FIX: Prevents N+1 by eager-loading the entire manager chain in one pass.
     * Loads all employees once and traverses in memory.
     *
     * @return Employee[]
     */
    public function getManagerChain(): array
    {
        // Load all employees with their manager_id into a flat map (one query)
        $all = Employee::all()->keyBy('id');

        $chain   = [];
        $current = $this->manager_id ? ($all[$this->manager_id] ?? null) : null;

        while ($current) {
            array_unshift($chain, $current);
            $current = $current->manager_id ? ($all[$current->manager_id] ?? null) : null;
        }

        return $chain;
    }
}