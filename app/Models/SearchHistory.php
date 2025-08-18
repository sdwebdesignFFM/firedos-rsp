<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SearchHistory extends Model
{
    use HasUlids;

    protected $fillable = [
        'user_id',
        'query',
        'filters',
        'result_count',
        'clicked_results',
        'name',
        'is_saved',
    ];

    protected $casts = [
        'filters' => 'array',
        'clicked_results' => 'array',
        'is_saved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Scope to get recent searches for a user
     */
    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
    
    /**
     * Scope to get recent unique searches
     */
    public function scopeRecentUnique($query, int $limit = 20)
    {
        return $query->orderBy('created_at', 'desc')
            ->limit($limit * 2) // Get more to account for duplicates
            ->get()
            ->unique('query')
            ->take($limit)
            ->pluck('query');
    }
    
    /**
     * Scope to get popular searches
     */
    public function scopePopular($query, int $limit = 10)
    {
        return $query->select('query')
            ->selectRaw('COUNT(*) as search_count')
            ->groupBy('query')
            ->orderBy('search_count', 'desc')
            ->limit($limit);
    }
    
    /**
     * Scope to get saved searches only
     */
    public function scopeSaved($query)
    {
        return $query->where('is_saved', true);
    }
    
    /**
     * Scope to get history (non-saved) searches only
     */
    public function scopeHistory($query)
    {
        return $query->where('is_saved', false);
    }
}
