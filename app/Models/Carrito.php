<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carrito';
    protected $primaryKey = 'idCarrito';
    public $timestamps = false; // Si tu tabla no tiene created_at / updated_at

    protected $fillable = [
        'idUsuario',
        'idProducto',
        'cantidad',
    ];

    /**
     * Relación con el modelo Producto
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idProducto', 'idProducto');
    }
}