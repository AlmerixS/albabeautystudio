<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
class Cita extends Model
{
     public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
    
}
