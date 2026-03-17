<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'entity',
        'entity_id',
        'changes',
        'performed_by',
    ];

    protected $casts = [
        'changes' => 'array',
    ];
}