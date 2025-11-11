<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'image'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function decks()
    {
        return $this->hasMany(Deck::class);
    }

    public function foreignMaterials()
    {
        return $this->hasMany(Material::class, 'flanguage_id');
    }

    public function motherMaterials()
    {
        return $this->hasMany(Material::class, 'mlanguage_id');
    }

    // app/Models/Language.php
    public function speakers()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('proficiency')
            ->withTimestamps();
    }

    public function nativeSpeakers()
    {
        return $this->hasMany(User::class, 'language_id');
    }

}

