<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable =['nombre','precio','foto','estatus'];

    //un Producto aparece en muchos PedidosDetalle
    public function pedidodetalle()
    {
        return $this ->hasMany(PedidoDetalle::class);
    }
}
