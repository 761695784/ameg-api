<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = ['title', 'short_description', 'description'];

    protected $fillable = [
        'title', 'slug', 'icon', 'short_description', 'description', 'order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function realisations(): BelongsToMany
    {
        return $this->belongsToMany(Realisation::class);
    }
}
