<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotosAnnonce extends Model
{
    use HasFactory;

    protected $fillable = [
        'chemin', // chemin du fichier ou URL
        'annonce_id', // ID de l'annonce associée
    ];

    public function annonce()
    {
        return $this->belongsTo(Annonce::class);
    }
}
