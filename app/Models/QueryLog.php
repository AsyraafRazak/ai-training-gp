<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueryLog extends Model
{
    protected $fillable = [
        'user_query',
        'response',
        'response_type',
        'language',
        'faq_id',
        'session_id',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function faq()
    {
        return $this->belongsTo(FAQ::class);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('response_type', $type);
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }
}
