<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudo extends Model
{
    protected $fillable = [
        'data',
        'assunto',
        'minutos',
        'anotacao',
    ];
}
