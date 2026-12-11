<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bibliotheque extends Model
{
    protected $table = 'bibliotheques';

    public $timestamps = false;

    protected $fillable = ['Nom', 'description'];

    public function exemplaires(): HasMany
    {
        return $this->hasMany(Exemplaire::class, 'bibliotheque_id');
    }
}