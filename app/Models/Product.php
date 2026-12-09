<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'admin_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeFullTextSearchDescription(Builder $query, string $search): Builder
    {
        return $query
            ->select(['id', 'name', 'description', 'price'])
            ->selectRaw(
                "ts_rank(description_search, plainto_tsquery('english', ?)) AS relevance",
                [$search]
            )
            ->whereRaw(
                "description_search @@ plainto_tsquery('english', ?)",
                [$search]
            )
            ->orderByDesc('relevance')
            ->limit(5);
    }

    public function scopeSemanticSearch(Builder $query, array $embedding): Builder
    {
        return $query
            ->whereNotNull('embedding')
            ->orderByRaw('embedding <=> ?::vector', [json_encode($embedding, JSON_THROW_ON_ERROR)])
            ->limit(5);
    }
}
