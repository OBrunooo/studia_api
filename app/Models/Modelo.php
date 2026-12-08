<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{
    protected $table = "modelos";

    protected $fillable = [
        "id",
        "nome"
    ];

    public const MODELO_DEFAULT = 1;
}
