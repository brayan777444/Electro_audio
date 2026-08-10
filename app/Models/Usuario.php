<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'idRol',
    ];

    protected $hidden = [
        'password',
    ];

    // <-- AGREGA ESTE MÉTODO -->
    public function getAuthPassword()
    {
        return $this->password;
    }

    public function rol()
    {
        return $this->belongsTo(RolUsuario::class, 'idRol', 'idRol');
    }
}