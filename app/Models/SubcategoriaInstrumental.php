<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubcategoriaInstrumental extends Model
{
    protected $table = 'subcategoriainstrumental';
    protected $primaryKey = 'idSubcategoriaInstrumental';
    public $timestamps = false; // O true según tu base de datos

    protected $fillable = [
        // Agrega aquí los campos de tu tabla si es necesario
    ];
}