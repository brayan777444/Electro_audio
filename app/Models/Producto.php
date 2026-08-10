<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $primaryKey = 'idProducto';
    
    // Evita que Eloquent busque created_at y updated_at
    public $timestamps = false;

    protected $fillable = [
        'idSubcategoriaInstrumental',
        'imagen',
        'nombre_producto',
        'marca',
        'descuento',
        'precio_descuento',
        'stock_inicial',
        'descripcion'
    ];
}