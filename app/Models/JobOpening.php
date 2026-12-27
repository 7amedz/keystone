<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobOpening extends Model
{
    use HasFactory;

    public const STATUSES = ['open', 'closed'];

    protected $fillable = [
        'title',
        'description',
        'department_id',
        'openings',
        'closes_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'closes_at' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open' && ($this->closes_at === null || $this->closes_at->isToday() || $this->closes_at->isFuture());
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open')
            ->where(function (Builder $query) {
                $query->whereNull('closes_at')
                    ->orWhereDate('closes_at', '>=', now()->toDateString());
            });
    }
}
