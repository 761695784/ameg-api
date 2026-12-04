<?php

namespace App\Console\Commands;

use App\Models\Translation;
use App\Services\TranslationService;
use Illuminate\Console\Command;

class TranslateContent extends Command
{
    protected $signature = 'translate:content {--locale=en : Langue cible} {--dry-run : Affiche le volume sans traduire}';

    protected $description = 'Traduit via DeepL le contenu de la base qui manque ou qui a changé';

    public function handle(TranslationService $service): int
    {
        $locale = $this->option('locale');

        if (! in_array($locale, config('translation.locales'), true) || $locale === config('translation.source_locale')) {
            $this->error("Langue cible invalide : {$locale}");

            return self::FAILURE;
        }

        // 1. Repérer tout ce qui est à traduire
        $pending = [];

        foreach (config('translation.models') as $class) {
            $class::withoutGlobalScopes()
                ->with(['translations' => fn ($q) => $q->where('locale', $locale)])
                ->chunkById(200, function ($models) use (&$pending) {
                    foreach ($models as $model) {
                        foreach ($model->translatable as $field) {
                            $text = $model->getAttribute($field);

                            if (! Translation::isTranslatable($text)) {
                                continue;
                            }

                            $hash = Translation::hash($text);
                            $existing = $model->translations->firstWhere('field', $field);

                            // À jour, ou corrigé à la main : on ne touche pas
                            if ($existing && ($existing->is_manual || $existing->source_hash === $hash)) {
                                continue;
                            }

                            $pending[] = [
                                'type' => $model->getMorphClass(),
                                'id' => $model->getKey(),
                                'field' => $field,
                                'text' => $text,
                                'hash' => $hash,
                            ];
                        }
                    }
                });
        }

        if (! $pending) {
            $this->info('Rien à traduire, tout est à jour.');

            return self::SUCCESS;
        }

        // 2. Dédoublonner : un même texte (ex: "Puissance") n'est traduit qu'une fois
        $byHash = collect($pending)->groupBy('hash');

        $known = Translation::where('locale', $locale)
            ->whereIn('source_hash', $byHash->keys()->all())
            ->orderByDesc('is_manual')
            ->get()
            ->unique('source_hash')
            ->pluck('value', 'source_hash');

        $toTranslate = [];
        foreach ($byHash as $hash => $rows) {
            if (! $known->has($hash)) {
                $toTranslate[$hash] = $rows->first()['text'];
            }
        }

        $chars = array_sum(array_map('mb_strlen', $toTranslate));
        $this->info(count($pending) . ' champs à traduire — ' . count($toTranslate) . " textes uniques ({$chars} caractères envoyés à DeepL).");

        if ($this->option('dry-run')) {
            return self::SUCCESS;
        }

        // 3. Traduire
        $translated = $service->translateBatch($toTranslate, $locale);
        $all = $known->all() + $translated;

        // 4. Enregistrer
        $now = now();
        $rows = [];

        foreach ($pending as $p) {
            $rows[] = [
                'translatable_type' => $p['type'],
                'translatable_id' => $p['id'],
                'field' => $p['field'],
                'locale' => $locale,
                'value' => $all[$p['hash']],
                'source_hash' => $p['hash'],
                'is_manual' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            Translation::upsert(
                $chunk,
                ['translatable_type', 'translatable_id', 'field', 'locale'],
                ['value', 'source_hash', 'is_manual', 'updated_at']
            );
        }

        $this->info(count($rows) . ' traductions enregistrées.');

        return self::SUCCESS;
    }
}
