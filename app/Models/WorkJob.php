<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkJob extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'location',
        'salary',
        'description',
        'experience',
        'category'
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }


    public static array $experience = ['entry', 'intermediate', 'senior'];
    public static array $category = ['IT', 'Finance', 'Sales', 'Marketing'];

    public function hasUserApplied(Authenticatable | User | int $user): bool
    {
        $userId = is_int($user) ? $user : $user->id;
        return $this->jobApplications()
            ->where('user_id', $userId)
            ->exists();
    }

    public function scopeFilter(Builder|QueryBuilder $query, array $filters)
    {
        return $query->when($filters['search'] ?? null, function ($query) use ($filters) {
            $query->where(function ($query) use ($filters) {
                $query->where('title', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                    ->orWhereHas('employer', function ($query) use ($filters) {
                        $query->where('company_name', 'like', '%' . $filters['search'] . '%');
                    });
            });
        })->when($filters['min_salary'] ?? null, function ($query) use ($filters) {
            $query->where('salary', '>=', $filters['min_salary']);
        })->when($filters['max_salary'] ?? null, function ($query) use ($filters) {
            $query->where('salary', '<=', $filters['max_salary']);
        })->when($filters['experience'] ?? null, function ($query) use ($filters) {
            $query->where('experience', $filters['experience']);
        })->when($filters['category'] ?? null, function ($query) use ($filters) {
            $query->where('category', $filters['category']);
        });
    }
}
