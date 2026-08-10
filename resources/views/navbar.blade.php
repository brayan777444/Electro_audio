<!-- NAVEGADOR PRINCIPAL COMPARTIDO -->
<nav class="navbar">
    <div class="nav-header">

    <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <a href="{{ route('dashboard') }}" class="brand">ElectroAudio</a>
    </div>

    <ul class="nav-links" id="navLinks">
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
        <li>
            <a href="{{ route('carrito.index') }}">🛒 Carrito 
                @auth
                    <span style="background: red; color: white; padding: 2px 6px; border-radius: 50%; font-size: 11px;">
                        {{ \App\Models\Carrito::where('idUsuario', Auth::id())->sum('cantidad') }}
                    </span>
                @endauth
            </a>
        </li>

        @auth
            @if (in_array(Auth::user()->idRol, [1, 2]))
                <li><a href="{{ route('ventas.historial') }}">Historial de Ventas</a></li>
            @endif
        @endauth

        @auth
            @if (Auth::user()->idRol === 1)
                <li><a href="{{ route('inventario.index') }}">Inventario</a></li>
                <li><a href="{{ route('proveedores.index') }}">Proveedores</a></li>
            @endif
        @endauth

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