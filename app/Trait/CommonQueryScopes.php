<?php

namespace App\Trait;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    public function scopeFilterByDate(Builder $query, ?string $from = null, ?string $to = null): Builder
    {
        if ($from) { $query->where('date', '>=', $from); }
        if ($to)   { $query->where('date', '<=', $to); }
        return $query;
    }

    public function scopeSearchByTitle(Builder $query, ?string $term): Builder
    {
        if ($term) { $query->where('title', 'like', "%{$term}%"); }
        return $query;
    }
}
