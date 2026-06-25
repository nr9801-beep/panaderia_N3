<div class="collapse navbar-collapse" id="sidenav-collapse-main">
    <!-- Collapse header -->
    <div class="navbar-collapse-header d-md-none">
        <div class="row">
            <div class="col-6 collapse-brand">
                <a href="#">
                    <img src="{{ asset('img/brand/blue.png') }}">
                </a>
            </div>
            <div class="col-6 collapse-close">
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#sidenav-collapse-main"
                    aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle sidenav">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
    <!-- Navigation -->
    <ul class="navbar-nav">
        <li class="nav-item {{ Request::route()->named('dashboard') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('dashboard') ? 'active' : '' }}"
                href="{{ route('dashboard') }}" wire:navigate>
                <i class="ni ni-tv-2 text-primary"></i> Dashboard
            </a>
        </li>
    </ul>
    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Panel de Administración</h6>
    <ul class="navbar-nav">
        <li class="nav-item {{ Request::route()->named('ejemplo.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('ejemplo.index') ? 'active' : '' }}"
                href="{{ route('ejemplo.index') }}" wire:navigate>
                <i class="fas fa-book text-purple"></i> Ejemplo
            </a>
        </li>
    </ul>
    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Otras Acciones</h6>
    <!-- Navigation -->
    <ul class="navbar-nav mb-md-3">
        <li class="nav-item {{ Request::route()->named('profile.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('profile.index') ? 'active' : '' }}"
                href="{{ route('profile.index') }}" wire:navigate>
                <i class="fas fa-user text-blue"></i> Perfil
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}"
                onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt text-gray"></i> Cerrar Sesión
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>

    <!-- Estos son los que se estan creando actualmente -->
    <hr class="my-3">
    <h6 class="navbar-heading text-muted">Ejemplo_2</h6>
        <ul class="navbar-nav mb-md-3">
            <!-- apartado de empleado -->
            <li class=" nav-item {{ request::route()->named('employees.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('employees.index') ? 'active' : ''}}"
                href="{{ route('employees.index') }}" wire:navigate>
                    <i class="fas fa-users text-blue"></i> Empleados
                </a>
            </li>
        </ul>
        <!--apartado de tipo de usuario -->
        {{-- <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('user-types.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('user-types.index') ? 'active' : ''}}"
                href="{{ route('user-types.index') }}" wire:navigate>
                    <i class="fas fa-list text-blue"></i> Tipo de Usuario
                </a>
            </li>
        </ul> --}}
        {{-- apartado de Proveedor --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('suppliers.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('suppliers.index') ? 'active' : ''}}"
                href="{{ route('suppliers.index') }}" wire:navigate>
                    <i class="fas fa-truck text-yellow"></i> Proveedores
                </a>
            </li>
        </ul>
        {{-- apartado de unidad de media --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('unit-measures.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('unit-measures.index') ? 'active' : ''}}"
                href="{{ route('unit-measures.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Unidad de Medida
                </a>
            </li>
        </ul>
        {{-- apartado de recetas --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('recipes.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('recipes.index') ? 'active' : ''}}"
                href="{{ route('recipes.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Recetas
                </a>
            </li>
        </ul>
        {{-- apartado de ingredientes --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('ingredients.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('ingredients.index') ? 'active' : ''}}"
                href="{{ route('ingredients.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Ingredientes
                </a>
            </li>
        </ul>
        {{-- apartado de productos --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('products.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('products.index') ? 'active' : ''}}"
                href="{{ route('products.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Productos
                </a>
            </li>
        </ul>
        {{-- apartado de compras --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('purchases.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('purchases.index') ? 'active' : ''}}"
                href="{{ route('purchases.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Compras
                </a>
            </li>
        </ul>
        {{-- apartado de detalles de compras --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('purchase-details.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('purchase-details.index') ? 'active' : ''}}"
                href="{{ route('purchase-details.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> detalles de compras
                </a>
            </li>
        </ul>
        {{-- apartado de Ingredientes por Receta --}}
        <ul class="navbar-nav mb-md-3">
            <li class=" nav-item {{ request::route()->named('recipe-ingredients.index') ? 'active' : ''}}">
                <a class="nav-link {{ request::route()->named('recipe-ingredients.index') ? 'active' : ''}}"
                href="{{ route('recipe-ingredients.index') }}" wire:navigate>
                    <i class="fas fa-truck text-blue"></i> Ingredientes por Receta
                </a>
            </li>
        </ul>



    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Ejemplos</h6>
    <!-- Navigation -->
    <ul class="navbar-nav mb-md-3">
        <li class="nav-item {{ Request::route()->named('categories.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('categories.index') ? 'active' : '' }}"
                href="{{ route('categories.index') }}" wire:navigate>
                <i class="fas fa-tags text-yellow"></i> Categories (Normal)
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('posts.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('posts.index') ? 'active' : '' }}"
                href="{{ route('posts.index') }}" wire:navigate>
                <i class="fas fa-newspaper text-green"></i> Posts (Relacionado)
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('animals.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('animals.index') ? 'active' : '' }}"
                href="{{ route('animals.index') }}" wire:navigate>
                <i class="fas fa-dove text-orange"></i> Animals (Imagenes)
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('students.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('students.index') ? 'active' : '' }}"
                href="{{ route('students.index') }}" wire:navigate>
                <i class="fas fa-dove text-orange"></i> Estudiantes
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('carrers.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('carrers.index') ? 'active' : '' }}"
                href="{{ route('carrers.index') }}" wire:navigate>
                <i class="fas fa-dove text-orange"></i> Carreras
            </a>
        </li>
    </ul>
</div>
