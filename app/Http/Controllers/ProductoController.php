<?php

namespace App\Http\Controllers;



use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\SubcategoriaInstrumental;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    // Mostrar formulario de creación
    public function create(Request $request)
{
    $subcategoriaSugerida = $request->get('subcategoria');
    $subcategorias = SubcategoriaInstrumental::all();
    
    return view('productos.create', compact('subcategorias', 'subcategoriaSugerida'));
}

    // Guardar el producto (vinculado a su categoría/subcategoría)
    public function store(Request $request)
    {
        $request->validate([
            'idSubcategoriaInstrumental' => 'required|exists:subcategoriainstrumental,idSubcategoriaInstrumental',
            'nombre_producto'           => 'required|string|max:100',
            'marca'                     => 'required|string|max:50',
            'precio_descuento'          => 'required|numeric|min:0',
            'stock_inicial'             => 'required|integer|min:0',
            'descripcion'               => 'nullable|string',
            'imagen'                    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create([
            'idSubcategoriaInstrumental' => $request->idSubcategoriaInstrumental,
            'imagen'                     => $imagenPath,
            'nombre_producto'            => $request->nombre_producto,
            'marca'                      => $request->marca,
            'descuento'                  => 0,
            'precio_descuento'           => $request->precio_descuento,
            'stock_inicial'              => $request->stock_inicial,
            'descripcion'                => $request->descripcion,
        ]);

       // Redirección dinámica según la subcategoría seleccionada al guardar
    $subcatId = (int) $request->idSubcategoriaInstrumental;

    return match($subcatId) {
        1 => redirect()->route('productos.parlantes')->with('success', '¡Producto creado con éxito!'),
        2 => redirect()->route('productos.pedales')->with('success', '¡Producto creado con éxito!'),
        3 => redirect()->route('productos.guitarras')->with('success', '¡Producto creado con éxito!'),
        4 => redirect()->route('productos.teclados')->with('success', '¡Producto creado con éxito!'),
        5 => redirect()->route('productos.bajos')->with('success', '¡Producto creado con éxito!'),
        6 => redirect()->route('productos.electricas')->with('success', '¡Producto creado con éxito!'),
        7 => redirect()->route('productos.microfonos')->with('success', '¡Producto creado con éxito!'),
        8 => redirect()->route('productos.interfaces')->with('success', '¡Producto creado con éxito!'),
        9 => redirect()->route('productos.accesorios')->with('success', '¡Producto creado con éxito!'),
        default => redirect()->route('dashboard')->with('success', '¡Producto creado con éxito!'),
    };
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $subcategorias = SubcategoriaInstrumental::all();
        return view('productos.edit', compact('producto', 'subcategorias'));
    }

    // Actualizar producto
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

       $producto->update([
            'nombre_producto'  => $request->nombre_producto,
            'marca'            => $request->marca,
            'precio_descuento' => $request->precio_descuento,
            'stock_inicial'    => $request->stock_inicial,
            'descripcion'      => $request->descripcion,
        ]);

        // Redirección dinámica tras actualizar
        $subcatId = (int) $producto->idSubcategoriaInstrumental;

        return match($subcatId) {
            1 => redirect()->route('productos.parlantes')->with('success', '¡Producto actualizado correctamente!'),
            2 => redirect()->route('productos.pedales')->with('success', '¡Producto actualizado correctamente!'),
            3 => redirect()->route('productos.guitarras')->with('success', '¡Producto actualizado correctamente!'),
            4 => redirect()->route('productos.teclados')->with('success', '¡Producto actualizado correctamente!'),
            5 => redirect()->route('productos.bajos')->with('success', '¡Producto actualizado correctamente!'),
            6 => redirect()->route('productos.electricas')->with('success', '¡Producto actualizado correctamente!'),
            7 => redirect()->route('productos.microfonos')->with('success', '¡Producto actualizado correctamente!'),
            8 => redirect()->route('productos.interfaces')->with('success', '¡Producto actualizado correctamente!'),
            9 => redirect()->route('productos.accesorios')->with('success', '¡Producto actualizado correctamente!'),
            default => redirect()->route('dashboard')->with('success', '¡Producto actualizado correctamente!'),
        };

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $producto->imagen = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update([
            'nombre_producto'  => $request->nombre_producto,
            'marca'            => $request->marca,
            'precio_descuento' => $request->precio_descuento,
            'stock_inicial'    => $request->stock_inicial,
            'descripcion'      => $request->descripcion,
        ]);

        return redirect()->back()->with('success', '¡Producto actualizado correctamente!');
    }

    // Eliminar producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $producto->delete();

        return redirect()->back()->with('success', '¡Producto eliminado con éxito!');
    }
}