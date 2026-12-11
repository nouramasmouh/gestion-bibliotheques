<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exemplaire extends Model
{
    protected $table = 'exemplaires';

    public $timestamps = false;

    protected $fillable = ['CodeBarre', 'Etat', 'bibliotheque_id'];

    public function bibliotheque(): BelongsTo
    {
        return $this->belongsTo(Bibliotheque::class, 'bibliotheque_id');
    }
}