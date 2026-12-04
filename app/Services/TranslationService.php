<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TranslationService
{
    /**
     * @param  array<string,string>  $texts  [clé => texte français]
     * @return array<string,string>          [clé => texte traduit]
     */
    public function translateBatch(array $texts, string $locale): array
    {
        $target = config("translation.deepl.target_lang.$locale");
        $result = [];
        $chunk = [];
        $size = 0;

        $flush = function () use (&$chunk, &$size, &$result, $target) {
            if (! $chunk) {
                return;
            }

            $response = Http::withHeaders([
                'Authorization' => 'DeepL-Auth-Key ' . config('translation.deepl.key'),
            ])
                ->timeout(90)
                ->retry(3, 2000)
                ->post(config('translation.deepl.url'), array_filter([
                    'text' => array_values($chunk),
                    'source_lang' => 'FR',
                    'target_lang' => $target,
                    'preserve_formatting' => true,
                    'glossary_id' => config('translation.deepl.glossary_id'),
                ]))
                ->throw();

            foreach (array_keys($chunk) as $i => $key) {
                $result[$key] = $response->json("translations.$i.text");
            }

            $chunk = [];
            $size = 0;
        };

        foreach ($texts as $key => $text) {
            $len = strlen($text);

            // DeepL : 50 textes et ~128 Ko max par requête, on reste en dessous
            if ($chunk && (count($chunk) >= 40 || $size + $len > 100000)) {
                $flush();
            }

            $chunk[$key] = $text;
            $size += $len;
        }

        $flush();

        return $result;
    }
}
