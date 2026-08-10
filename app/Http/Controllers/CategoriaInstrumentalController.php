<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CategoriaInstrumentalController
{
    private function mostrarProductosPorSubcategoria(Request $request, $idSubcategoria, $vista)
    {
        $query = Producto::where('idSubcategoriaInstrumental', $idSubcategoria);

        // Si se envió un término de búsqueda, filtramos por nombre, marca o descripción
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nombre_producto', 'LIKE', "%{$search}%")
                  ->orWhere('marca', 'LIKE', "%{$search}%")
                  ->orWhere('descripcion', 'LIKE', "%{$search}%");
            });
        }

        $productos = $query->get();
        return view("categorias_instrumentos.{$vista}", compact('productos'));
    }

    public function parlantes(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 1, 'parlantes'); }
    public function pedales(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 2, 'pedales'); }
    public function guitarras(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 3, 'guitarras'); }
    public function teclados(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 4, 'teclados'); }
    public function bajos(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 5, 'bajos'); }
    public function electricas(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 6, 'electricas'); }
    public function microfonos(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 7, 'microfono'); }
    public function interfaces(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 8, 'interfaces'); }
    public function accesorios(Request $request) { return $this->mostrarProductosPorSubcategoria($request, 9, 'accesorios'); }
}