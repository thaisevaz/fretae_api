<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorista extends Model
{
    use HasFactory;

      protected $fillable = [
        'nome',
        'cpf',
        'idade',
        'sexo',
        'data_nascimento',
        'email',
        'telefone',
    ];
     
    protected $casts = [
        'idade' => 'integer',
        'data_nascimento' => 'date',
    ];
}
