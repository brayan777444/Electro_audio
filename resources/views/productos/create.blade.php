<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto - ElectroAudio</title>
  <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

<!-- NAVEGADOR PRINCIPAL -->
@include('navbar')

<div class="container" style="max-width: 650px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">📦 Agregar Nuevo Producto</h2>

    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

        <!-- Subcategoría (Oculta o seleccionable según la categoría desde donde vengas) -->
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Categoría / Subcategoría:</label>
            <select name="idSubcategoriaInstrumental" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
    <option value="">Seleccione...</option>
    @foreach($subcategorias as $sub)
        <option value="{{ $sub->idSubcategoriaInstrumental }}" 
            {{ (isset($subcategoriaSugerida) && $subcategoriaSugerida == $sub->idSubcategoriaInstrumental) ? 'selected' : '' }}>
            {{ $sub->nombre_subcategoria }}
        </option>
    @endforeach
</select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Nombre del Producto:</label>
            <input type="text" name="nombre_producto" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Marca:</label>
            <input type="text" name="marca" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Precio (Bs.):</label>
            <input type="number" step="0.01" name="precio_descuento" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Stock Inicial:</label>
            <input type="number" name="stock_inicial" min="0" required value="1" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Imagen:</label>
            <input type="file" name="imagen" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Descripción:</label>
            <textarea name="descripcion" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;"></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="javascript:history.back()" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 6px;">Cancelar</a>
            <button type="submit" style="padding: 10px 25px; background-color: #28a745; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Guardar Producto</button>
        </div>
    </form>
</div>

</body>
</html>