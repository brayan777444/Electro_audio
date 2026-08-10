<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Perfil - ElectroAudio</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 340px; text-align: center; }
        .card h3 { margin-top: 0; color: #333; }
        .options { margin: 20px 0; text-align: left; background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #e9ecef; }
        .options label { display: block; margin-bottom: 10px; font-weight: bold; cursor: pointer; color: #495057; }
        .btn { width: 100%; padding: 10px; background-color: #007bff; border: none; color: white; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn:hover { background-color: #0069d9; }
    </style>
</head>
<body>

<div class="card">
    <h3>Verificación de Perfil</h3>
    <p style="font-size: 14px; color: #6c757d;">Selecciona con qué perfil deseas ingresar al sistema:</p>

    <form method="POST" action="{{ route('auth.confirm-role') }}">
        @csrf

        <div class="options">
            <label>
                <input type="radio" name="tipo_acceso" value="1" required> Administrador
            </label>
            <label style="margin-bottom: 0;">
                <input type="radio" name="tipo_acceso" value="2" required> Vendedor
            </label>
        </div>

        <button type="submit" class="btn">Confirmar e Ingresar</button>
    </form>
</div>

</body>
</html>