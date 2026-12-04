<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Translation extends Model
{
    protected $fillable = [
        'translatable_type', 'translatable_id', 'field', 'locale',
        'value', 'source_hash', 'is_manual',
    ];

    protected $casts = ['is_manual' => 'boolean'];

    public static function hash(string $text): string
    {
        return sha1($text);
    }

    /** Évite d'envoyer à DeepL des valeurs sans mots (ex: "230", "50 Hz"). */
    public static function isTranslatable(mixed $text): bool
    {
        return is_string($text) && preg_match('/\p{L}{3,}/u', $text) === 1;
    }

    public function translatable(): MorphTo
    {
        return $this->morphTo();
    }
}
