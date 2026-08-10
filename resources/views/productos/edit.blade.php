<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - ElectroAudio</title>
   <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

<!-- NAVEGADOR PRINCIPAL -->
<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">ElectroAudio</a>

    <ul class="nav-links">
        <!-- 1. BASE / CLIENTES (Visible para todos) -->
        <li><a href="{{ route('dashboard') }}">Inicio</a></li>

        <li class="dropdown">
            <a href="#">Productos ▾</a>
            <ul class="dropdown-menu">
                <li><a href="{{ route('productos.parlantes') }}">Parlantes</a></li>
                <li><a href="{{ route('productos.pedales') }}">Pedales</a></li>
                <li><a href="{{ route('productos.guitarras') }}">Instrumentos de Guitarra</a></li>
                <li><a href="{{ route('productos.teclados') }}">Instrumentos de Teclado</a></li>
                <li><a href="{{ route('productos.bajos') }}">Instrumentos de Bajo</a></li>
                <li><a href="{{ route('productos.electricas') }}">Instrumentos de Guitarra Eléctrica</a></li>
                <li><a href="{{ route('productos.microfonos') }}">Micrófonos</a></li>
                <li><a href="{{ route('productos.interfaces') }}">Interfaces de Audio</a></li>
                <li><a href="{{ route('productos.accesorios') }}">Accesorios</a></li>
            </ul>
        </li>

        <li><a href="#">Servicios</a></li>
        <li><a href="#">🛒 Agregar Carrito</a></li>

        <!-- 2. MÓDULO VENDEDOR Y ADMIN (idRol = 2 o 1) -->
        @auth
            @if (in_array(Auth::user()->idRol, [1, 2]))
                <li><a href="{{ route('ventas.historial') }}">Historial de Ventas</a></li>
            @endif
        @endauth

        <!-- 3. MÓDULO EXCLUSIVO ADMIN (idRol = 1) -->
        @auth
            @if (Auth::user()->idRol === 1)
                <li><a href="{{ route('inventario.index') }}">Inventario</a></li>
                <li><a href="{{ route('proveedores.index') }}">Proveedores</a></li>
            @endif
        @endauth

        <!-- 4. AUTENTICACIÓN Y ESTADO DE SESIÓN -->
        @guest
            <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
        @endguest

        @auth
            <li class="user-info">
                <span>Hola, <strong>{{ Auth::user()->nombre }}</strong></span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Cerrar Sesión</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>

<div class="container" style="max-width: 650px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">✏️ Editar Producto</h2>

    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.update', $producto->idProducto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Categoría / Subcategoría:</label>
            <select name="idSubcategoriaInstrumental" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                <option value="">Seleccione...</option>
                @foreach($subcategorias as $sub)
                    <option value="{{ $sub->idSubcategoriaInstrumental }}" {{ $producto->idSubcategoriaInstrumental == $sub->idSubcategoriaInstrumental ? 'selected' : '' }}>
                        {{ $sub->nombre_subcategoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Nombre del Producto:</label>
            <input type="text" name="nombre_producto" value="{{ old('nombre_producto', $producto->nombre_producto) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Marca:</label>
            <input type="text" name="marca" value="{{ old('marca', $producto->marca) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Precio (Bs.):</label>
            <input type="number" step="0.01" name="precio_descuento" value="{{ old('precio_descuento', $producto->precio_descuento) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Stock Inicial:</label>
            <input type="number" name="stock_inicial" min="0" value="{{ old('stock_inicial', $producto->stock_inicial) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Imagen Actual:</label>
            @if($producto->imagen)
                <div style="margin-bottom: 8px;">
                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen del producto" style="width: 100px; height: 100px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                </div>
            @else
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 8px;">No hay imagen cargada.</p>
            @endif
            <input type="file" name="imagen" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Descripción:</label>
            <textarea name="descripcion" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="javascript:history.back()" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 6px;">Cancelar</a>
            <button type="submit" style="padding: 10px 25px; background-color: #ffc107; color: #000; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Actualizar Producto</button>
        </div>
    </form>
</div>

</body>
</html>