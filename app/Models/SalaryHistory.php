<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'old_salary',
        'new_salary',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
        'old_salary' => 'decimal:2',
        'new_salary' => 'decimal:2',
    ];

    // Which employee this history belongs to
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}