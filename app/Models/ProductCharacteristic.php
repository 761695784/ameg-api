<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCharacteristic extends Model
{
    use HasTranslations;

    public array $translatable = ['groupe', 'caracteristique', 'valeur'];

    protected $fillable = ['product_id', 'groupe', 'caracteristique', 'valeur', 'unite', 'order'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
