<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - ElectroAudio</title>
  <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
</head>
<body>

<!-- AQUÍ LLAMAS AL MENÚ GLOBAL -->
@include('navbar')

<div class="container" style="margin-top: 40px; max-width: 1000px;">
    <h1>🛍️ Tu Carrito de Compras</h1>
   
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($carrito) && $carrito->count() > 0)
        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background-color: #007bff; color: white; text-align: left;">
                    <th style="padding: 12px; text-align: center;">Imagen</th>
                    <th style="padding: 12px;">Producto & Descripción</th>
                    <th style="padding: 12px;">Marca</th>
                    <th style="padding: 12px; text-align: center;">Cantidad</th>
                    <th style="padding: 12px;">Subtotal</th>
                    <th style="padding: 12px; text-align: center;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @php $totalGeneral = 0; @endphp
                @foreach($carrito as $item)
                    @php 
                        $subtotal = ($item->producto->precio_descuento ?? 0) * $item->cantidad;
                        $totalGeneral += $subtotal;
                    @endphp
                    <tr style="border-bottom: 1px solid #eee;">
                        <!-- Imagen -->
                        <td style="padding: 12px; text-align: center;">
                            @if(!empty($item->producto->imagen))
                                <img src="{{ asset('storage/' . $item->producto->imagen) }}" alt="Imagen" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                            @else
                                <span style="color: #999; font-size: 0.8rem;">Sin imagen</span>
                            @endif
                        </td>

                        <!-- Nombre y Descripción -->
                        <td style="padding: 12px;">
                            <strong style="font-size: 1rem; color: #333;">{{ $item->producto->nombre_producto ?? 'Producto' }}</strong>
                            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: #666;">{{ Str::limit($item->producto->descripcion ?? '', 60) }}</p>
                        </td>

                        <!-- Marca -->
                        <td style="padding: 12px; color: #555;">{{ $item->producto->marca ?? '-' }}</td>

                        <!-- Cantidad con botones de incremento / decremento -->
                        <td style="padding: 12px; text-align: center;">
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: #f8f9fa; padding: 4px 8px; border-radius: 6px; border: 1px solid #ddd;">
                                <!-- Botón Decrementar (-) -->
                                <form action="{{ route('carrito.actualizar', $item->idCarrito) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="accion" value="decrementar">
                                    <button type="submit" style="background: #e2e6ea; border: none; width: 24px; height: 24px; border-radius: 4px; cursor: pointer; font-weight: bold; color: #333;">-</button>
                                </form>

                                <span style="font-weight: bold; min-width: 20px; text-align: center;">{{ $item->cantidad }}</span>

                                <!-- Botón Incrementar (+) -->
                                <form action="{{ route('carrito.actualizar', $item->idCarrito) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="accion" value="incrementar">
                                    <button type="submit" style="background: #e2e6ea; border: none; width: 24px; height: 24px; border-radius: 4px; cursor: pointer; font-weight: bold; color: #333;">+</button>
                                </form>
                            </div>
                        </td>

                        <!-- Subtotal -->
                        <td style="padding: 12px; color: #28a745; font-weight: bold;">Bs. {{ number_format($subtotal, 2) }}</td>

                        <!-- Botón Quitar -->
                        <td style="padding: 12px; text-align: center;">
                            <form action="{{ route('carrito.eliminar', $item->idCarrito) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 0.85rem;">
                                    🗑️ Quitar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TOTAL Y ACCIONES FINALES -->
        <div style="margin-top: 25px; background: white; padding: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; color: #333;">Total a Pagar: <span style="color: #28a745;">Bs. {{ number_format($totalGeneral, 2) }}</span></h3>
            
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('dashboard') }}" style="background: #6c757d; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                    ❌ Cancelar
                </a>
                <button onclick="alert('Funcionalidad de pago por QR en proceso.');" style="background: #28a745; color: white; border: none; padding: 10px 18px; border-radius: 5px; font-weight: bold; cursor: pointer;">
                    📱 Pagar por QR
                </button>
            </div>
        </div>

    @else
        <p style="text-align: center; padding: 40px; color: #666; background: white; border-radius: 8px;">Tu carrito está vacío actualmente.</p>
    @endif
</div>

  <script src="{{ secure_asset('js/main.js') }}"></script>
</body>
</html>