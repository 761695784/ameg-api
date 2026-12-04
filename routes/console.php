<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Traduction automatique du contenu (DeepL)
|--------------------------------------------------------------------------
| Toutes les heures : traduit uniquement ce qui est nouveau ou modifié
| (produits importés, fiches corrigées...). Si rien n'a changé, aucun
| caractère n'est envoyé à DeepL. Nécessite la tâche Cron Hostinger :
|   * * * * * /opt/alt/php84/usr/bin/php ~/domains/api.ameginternational.com/ameg-api/artisan schedule:run
*/
Schedule::command('translate:content --locale=en')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground();
