<?php

namespace App\Models;

use App\Models\Concerns\HasSlugFromTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Certificate extends Model
{
    use HasFactory, HasTranslations, HasSlugFromTitle, SoftDeletes;

    protected $guarded = ['id'];

    protected string $slugSource = 'name';

    public array $translatable = ['name', 'description', 'issued_by'];

    protected $casts = [
        'issued_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
