<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'flanguage_word',
        'mlanguage_word',
        'example'
    ];

    // Relationship with Material
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    // Helper method to get translation pair
    public function getTranslation(): array
    {
        return [
            'foreign' => $this->foreign_word,
            'native' => $this->mlang_word
        ];
    }
}