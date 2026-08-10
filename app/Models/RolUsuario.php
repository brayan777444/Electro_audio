<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolUsuario extends Model
{
    protected $table = 'rolesusuario';
    protected $primaryKey = 'idRol';
    public $timestamps = false;

    protected $fillable = ['nombreRol'];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'idRol', 'idRol');
    }
}