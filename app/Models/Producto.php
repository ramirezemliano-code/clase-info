<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['nombre','precio','foto','estatus'];
    //un producto aparece en muchos PedidosDetalle
    public function pedidos()
    {
      return $this->hasMany(Pedido::class);
    }
}
