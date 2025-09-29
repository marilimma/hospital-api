<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Model
{
    use HasApiTokens;

    // informar explicitamente a tabela
    protected $table = 'usuarios';

    protected $fillable = [
        'nome', 'email', 'password', 'cep', 'logradouro', 'numero', 'cidade', 'estado'
    ];

    protected $hidden = [
        'password'
    ];
}
