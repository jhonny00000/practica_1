<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categoria extends Model

{
  //
    protected $fillable = ['nombre_categoria', 'descripcion_categoria', ];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_categoria');
    }  //
}
