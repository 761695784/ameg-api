<?php

namespace App\Models\Concerns;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasTranslations
{
    /**
     * Langue du contenu demandée par la requête (?lang=en).
     * On n'utilise PAS app()->getLocale() car ton APP_LOCALE est "en".
     */
    public static function contentLocale(): string
    {
        return app()->bound('content.locale')
            ? app('content.locale')
            : config('translation.source_locale');
    }

    protected static function bootHasTranslations(): void
    {
        // Charge automatiquement les traductions de la langue demandée (pas de N+1)
        static::addGlobalScope('withTranslations', function (Builder $query) {
            $locale = static::contentLocale();

            if ($locale !== config('translation.source_locale')) {
                $query->with(['translations' => fn ($q) => $q->where('locale', $locale)]);
            }
        });
    }

    public function initializeHasTranslations(): void
    {
        $this->makeHidden('translations'); // ne pas polluer le JSON de l'API
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function translate(string $field, ?string $locale = null): ?string
    {
        $original = $this->getAttribute($field);
        $locale ??= static::contentLocale();

        if ($original === null || $locale === config('translation.source_locale')) {
            return $original;
        }

        $translation = $this->relationLoaded('translations')
            ? $this->translations->first(fn ($t) => $t->field === $field && $t->locale === $locale)
            : $this->translations()->where('field', $field)->where('locale', $locale)->first();

        // On sert la traduction si elle est corrigée à la main, ou si le français n'a pas changé depuis
        if ($translation && ($translation->is_manual || $translation->source_hash === Translation::hash($original))) {
            return $translation->value;
        }

        return $original; // repli sur le français
    }

    /** Remplace les champs traduisibles dans le JSON, y compris pour les relations imbriquées. */
    public function attributesToArray(): array
    {
        $attributes = parent::attributesToArray();

        if (static::contentLocale() === config('translation.source_locale')) {
            return $attributes;
        }

        foreach ($this->translatable as $field) {
            if (array_key_exists($field, $attributes)) {
                $attributes[$field] = $this->translate($field);
            }
        }

        return $attributes;
    }
}
