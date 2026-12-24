<?php

namespace App\Models;

use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    /** @use HasFactory<DepartmentFactory> */
    use HasFactory;

    // for mass assignment(can fill from array)
    protected $fillable = ['name', 'description', 'branch_id', 'manager_id'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function manager()
    {
        // explicit for clarity
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
