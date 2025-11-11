<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LastOpened extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_id',
        'stopped_at'
    ];

    // In LastOpened model
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
