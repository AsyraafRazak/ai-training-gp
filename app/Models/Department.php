<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function faqs()
    {
        return $this->hasMany(FAQ::class);
    }

    public function activeFaqs()
    {
        return $this->hasMany(FAQ::class)->where('is_active', true);
    }
}
