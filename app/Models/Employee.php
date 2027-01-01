<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'position',
        'contract_type',
        'hire_date',
        'contract_end_date',
        'exit_date',
        'status',
        'salary',
        'phone',
        'address',
        'bank_details',
        'birth_date',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'contract_end_date' => 'date',
            'exit_date' => 'date',
            'birth_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    public const CONTRACT_TYPES = [
        'full_time',
        'part_time',
        'fixed_term',
    ];

    public const STATUSES = [
        'active',
        'on_leave',
        'left',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
