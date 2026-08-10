<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accesorios - ElectroAudio</title>
    <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
</head>
<body>

<!-- AQUÍ LLAMAS AL MENÚ GLOBAL -->
@include('navbar')

<div class="container">
    <div class="hero-box">
        <h1>Accesorios</h1>
        <p>Accesorios para instrumentos musicales.</p>
    </div>

    <!-- Barra de Acciones: Buscador y Botón de Administrador -->
    <div class="actions-bar" style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0; gap: 15px; flex-wrap: wrap;">
        
        <!-- Formulario de Búsqueda -->
        <form action="{{ route('productos.accesorios') }}" method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, marca o descripción..." style="flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 0.95rem;">
            <button type="submit" style="padding: 10px 20px; background-color: #333; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">Buscar</button>
        </form>

        <!-- Botón Agregar Producto (Visible SOLO para administradores autenticados) -->
       @auth
    @if(auth()->user()->idRol === 1)
        <a href="{{ route('productos.create', ['subcategoria' => 9]) }}" style="padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-flex; align-items: center; gap: 5px;">
    ➕ Agregar Producto
</a>
    @endif
@endauth
    </div>

    <!-- Grilla de Productos -->
    <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        @forelse($productos as $prod)
            <div class="product-card" style="border: 1px solid #ddd; border-radius: 8px; padding: 15px; background: #fff; display: flex; flex-direction: column; justify-content: space-between;">
                
                <div>
                    <!-- Imagen del producto -->
                    <img src="{{ asset($prod->imagen ? 'storage/' . $prod->imagen : 'https://via.placeholder.com/300x180?text=ElectroAudio') }}" alt="{{ $prod->nombre_producto }}" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                    
                    <!-- Nombre y Marca -->
                    <div style="font-weight: bold; font-size: 1.1rem; margin-top: 10px; color: #333;">{{ $prod->nombre_producto }}</div>
                    <p style="font-size: 0.9rem; color: #666; margin: 5px 0;"><strong>Marca:</strong> {{ $prod->marca }}</p>
                    <p style="font-size: 0.85rem; color: #555; margin: 5px 0;">{{ $prod->descripcion }}</p>
                </div>

                <div>
                    <!-- Precio -->
                    <div style="margin: 10px 0;">
                        <span style="font-size: 1.2rem; font-weight: bold; color: #007bff;">Bs. {{ number_format($prod->precio_descuento, 2) }}</span>
                    </div>

                    <!-- Botón Agregar al Carrito -->
     <!-- Botón Agregar al Carrito -->
<<form action="{{ route('carrito.agregar', $prod->idProducto) }}" method="POST">
    @csrf
    <button type="submit" style="width: 100%; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-bottom: 8px; font-weight: 500;">
        🛒 Agregar al Carrito
    </button>
</form>
                    <!-- Botones de Gestión (Editar y Eliminar - Exclusivos para Admin) -->
                 @auth
    @if(auth()->user()->idRol === 1)
        <div style="display: flex; gap: 5px; border-top: 1px solid #eee; padding-top: 8px; margin-top: 5px;">
            <a href="{{ route('productos.edit', $prod->idProducto) }}" style="flex: 1; text-align: center; padding: 6px; background-color: #ffc107; color: #000; text-decoration: none; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">✏️ Editar</a>
            
            <form action="{{ route('productos.destroy', $prod->idProducto) }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                @csrf
                @method('DELETE')
                <button type="submit" style="width: 100%; padding: 6px; background-color: #dc3545; color: white; border: none; border-radius: 4px; font-size: 0.85rem; font-weight: bold; cursor: pointer;">🗑️ Eliminar</button>
            </form>
        </div>
    @endif
@endauth
                </div>

            </div>
        @empty
            <p style="text-align: center; width: 100%; grid-column: 1 / -1; padding: 40px; color: #666;">No hay productos registrados en esta categoría todavía.</p>
        @endforelse
    </div>
</div>
  <script src="{{ secure_asset('js/main.js') }}"></script>

</body>
</html>