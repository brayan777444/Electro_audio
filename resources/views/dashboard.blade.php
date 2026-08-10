<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - ElectroAudio</title>

    <!-- ENLACE ESTÁTICO DIRECTO SIN VITE NI ARCHIVOS JS -->
<link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
</head>
<body>

<!-- AQUÍ LLAMAS AL MENÚ GLOBAL -->
@include('navbar')

<!-- CONTENIDO PRINCIPAL DEL INICIO -->
<div class="container">

    <!-- HERO / BIENVENIDA -->
    <div class="hero-box">
        @auth
            @if(Auth::user()->idRol === 1)
                <span class="role-badge badge-admin">Perfil Administrador</span>
            @elseif(Auth::user()->idRol === 2)
                <span class="role-badge badge-vendedor">Perfil Vendedor</span>
            @else
                <span class="role-badge badge-cliente">Perfil Cliente</span>
            @endif
        @endauth

        <h1>¡Bienvenido a ElectroAudio!</h1>
        <p>Tu tienda de confianza en instrumentos y equipos de sonido profesional.</p>
    </div>

    <!-- SECCIÓN 1: PRODUCTOS EN DESCUENTO (CARGADOS DINÁMICAMENTE) -->
    <div class="section-wrapper">
        <h2 class="section-title">🔥 Ofertas Destacadas</h2>
        <div class="products-grid">
            
            @forelse($ofertas as $prod)
                <div class="product-card">
                    @if($prod->descuento > 0)
                        <span class="badge-discount">-{{ $prod->descuento }}%</span>
                    @endif
                    <img src="https://via.placeholder.com/300x180?text={{ urlencode($prod->nombre_producto) }}" alt="{{ $prod->nombre_producto }}" class="product-img">
                    <div class="product-title">{{ $prod->nombre_producto }}</div>
                    <div class="price-box">
                        <span class="new-price">Bs. {{ $prod->precio_descuento }}</span>
                    </div>
                    <button class="btn-cart">🛒 Agregar al Carrito</button>

                    @auth
                        @if(in_array(Auth::user()->idRol, [1, 2]))
                            <a href="{{ route('inventario.index') }}" class="btn-edit">✏️ Gestionar en Inventario</a>
                        @endif
                    @endauth
                </div>
            @empty
                <p style="text-align: center; color: #666; grid-column: span 4; padding: 20px;">No hay productos en descuento registrados actualmente.</p>
            @endforelse

        </div>
    </div>

    <!-- SECCIÓN 2: GRANDES GRUPOS DE BOLIVIA -->
    <div class="section-wrapper">
        <h2 class="section-title">🇧🇴 Grandes Iconos de la Música Boliviana</h2>
        <div class="history-grid">

            <!-- 1. Los Kjarkas -->
            <div class="history-card">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/videoseries?list=RDEMs_x-q_m2kZk2S_Y-w2a_4w" allowfullscreen></iframe>
                </div>
                <div class="history-content">
                    <h3 class="history-title">Los Kjarkas</h3>
                    <p class="history-text">
                        Fundados en 1965 en Capinota (Cochabamba) por los hermanos Hermosa. Revolucionaron la música andina introduciendo composiciones poéticas e instrumentos autóctonos que trascendieron fronteras internacionales.
                    </p>
                    <div class="hits-title">Éxitos Destacados:</div>
                    <ul class="hits-list">
                        <li>Llorando se fue</li>
                        <li>Wayayay</li>
                        <li>Ave de cristal</li>
                    </ul>
                </div>
            </div>

            <!-- 2. Kala Marka -->
            <div class="history-card">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/videoseries?list=RDEMaG2hR91GzJ3Kj_YxXyW-QA" allowfullscreen></iframe>
                </div>
                <div class="history-content">
                    <h3 class="history-title">Kala Marka</h3>
                    <p class="history-text">
                        Nacidos en La Paz en 1984 bajo la dirección de Hugo Gutiérrez y Rodolfo Choque. Se caracterizan por fusionar instrumentos originarios andinos con elementos contemporáneos y puestas en escena ceremoniales.
                    </p>
                    <div class="hits-title">Éxitos Destacados:</div>
                    <ul class="hits-list">
                        <li>Cuando florezca el chuño</li>
                        <li>Aguas claras</li>
                        <li>Solo por ti</li>
                    </ul>
                </div>
            </div>

            <!-- 3. Proyección -->
            <div class="history-card">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/videoseries?list=RDEMRz0Xw2N-A3wzE5z5PZ4WfA" allowfullscreen></iframe>
                </div>
                <div class="history-content">
                    <h3 class="history-title">Proyección</h3>
                    <p class="history-text">
                        Surgidos en Cochabamba a finales de los años 70. Reconocidos como exponentes fundamentales del folklore romántico boliviano por sus refinadas armonías vocales y canciones apasionadas.
                    </p>
                    <div class="hits-title">Éxitos Destacados:</div>
                    <ul class="hits-list">
                        <li>Se secretamente</li>
                        <li>El rayo</li>
                        <li>Paloma del alma mía</li>
                    </ul>
                </div>
            </div>

            <!-- 4. Chila Jatun -->
            <div class="history-card">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/videoseries?list=RDEMX_X4N_1zM_x7zP5W4z_Q6w" allowfullscreen></iframe>
                </div>
                <div class="history-content">
                    <h3 class="history-title">Chila Jatun</h3>
                    <p class="history-text">
                        Agrupación de Cochabamba conformada por la nueva generación de la familia Hermosa. Representan la continuidad y modernización del folklore con propuestas frescas y gran energía escénica.
                    </p>
                    <div class="hits-title">Éxitos Destacados:</div>
                    <ul class="hits-list">
                        <li>Boquita de miel</li>
                        <li>Bella mujer</li>
                        <li>Y se fue</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- ENLACE A TU SCRIPT EXTERNO INDEPENDIENTE -->
  <script src="{{ secure_asset('js/main.js') }}"></script>

</body>
</html>