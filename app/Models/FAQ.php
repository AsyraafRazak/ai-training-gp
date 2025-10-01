<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    protected $fillable = [
        'department_id',
        'question',
        'answer',
        'language',
        'is_active',
        'usage_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'usage_count' => 'integer',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function queryLogs()
    {
        return $this->hasMany(QueryLog::class);
    }

    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }
}
