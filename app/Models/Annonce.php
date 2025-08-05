<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasFactory;


      protected $fillable = [
        'reference',
        'titre',
        'description',
        'prix',
        'ville',
        'quartier',
        'nombreChambres',
        'nombreSallesDeBain',
        'surface',
        'typede_bien_id',
        'user_id',
        'etat',
        'nouvelleConstruction',
        'sanitaire',
        'meublee',
        'datePublication',
        'longitude',
        'latitude',
        'surfaceTerrain',
        'nombreEtages',
        'nombrePieces',
        'photoprincipale',
        'visiteVideo',
    ];

    public function photos()
{
    return $this->hasMany(PhotosAnnonce::class);
}

    public function typeDeBien()
    {
        return $this->belongsTo(TypedeBien::class, 'typede_bien_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


     // 💰 Formatage du prix (facultatif)
    public function getPrixFormatAttribute()
    {
        return number_format($this->attributes['prix'] ?? 0, 0, ',', ' ') . ' F CFA';
    }

    // 🧭 Coordonnées GPS combinées (optionnel)
    public function getCoordonneesAttribute()
    {
        return ($this->attributes['latitude'] ?? '') . ', ' . ($this->attributes['longitude'] ?? '');
    }


      // 📅 Optionnel : scope pour annonces disponibles
    public function scopeDisponibles($query)
    {
        return $query->where('etat', 'disponible');
    }
}
