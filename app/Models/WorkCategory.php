<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class WorkCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (WorkCategory $category) {
            $category->slug = static::uniqueSlug($category->name);
        });

        static::updating(function (WorkCategory $category) {
            if ($category->isDirty('name')) {
                $category->slug = static::uniqueSlug($category->name, $category->id);
            }
        });
    }

    private static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $base = $slug;
        $n = 2;

        $query = static::withoutTrashed()->where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $base . '-' . $n;
            $query = static::withoutTrashed()->where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            $n++;
        }

        return $slug;
    }

    public function bills()
    {
        return $this->hasMany(bill::class, 'work_category_id');
    }

    public function contractors()
    {
        return $this->belongsToMany(Party::class, 'bills', 'work_category_id', 'party_id')
            ->where('parties.type', 'contractor')
            ->whereNull('bills.deleted_at')
            ->distinct();
    }
}
