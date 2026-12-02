<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * The two places categories are used: portfolio projects and skills.
     *
     * @var list<string>
     */
    public const TYPES = ['project', 'skill'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'name',
        'key',
        'sort_order',
    ];

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * @return HasMany<Skill, $this>
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class);
    }
}
