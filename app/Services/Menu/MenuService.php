<?php

namespace App\Services\Menu;

use App\Models\Modulo;

class MenuService 
{
    
    public function mostrarModulos()
    {
        $modulos = Modulo::with(['modulosHijos' => function ($query) {
            $query->where('estado', true)
            ->where('es_visible', true)
            ->orderBy('orden', 'asc');
        }])
        ->where('tipo_modulo',1)
        ->where('estado', true)
        ->where('es_visible', true)
        ->orderBy('orden', 'asc')
        ->get();


        return $modulos;
    }
}
