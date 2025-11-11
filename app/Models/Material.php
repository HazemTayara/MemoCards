<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'flanguage_id',
        'mlanguage_id',
        'name',
        'duration',
        'rate',
        'photo',
        'level',
        'type',
        'video_id',
        'text'
    ];

    protected $casts = [
        'rate' => 'integer',
        'duration' => 'integer',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function foreignLanguage()
    {
        return $this->belongsTo(Language::class, 'flanguage_id');
    }

    public function motherLanguage()
    {
        return $this->belongsTo(Language::class, 'mlanguage_id');
    }

    public function material_cards()
    {
        return $this->hasMany(MaterialCard::class);
    }

}