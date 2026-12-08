<li class="side-menus {{ Request::is('home') ? 'active' : '' }}">
    @auth
        {{-- BOTÓN DE INICIO PARA TODOS LOS ROLES --}}
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="bi bi-house-door-fill text-primary"></i>
            <span class="text-dark font-weight-bold">Inicio</span>
        </a>

        @role('Super Usuario')
            <a class="nav-link" href="{{ route('cobranza') }}">
                <i class="bi bi-people-fill"></i><span class="text-dark" onclick="usuarios()">Creditos</span>
            </a>
            <a class="nav-link" href="{{ route('inventarios') }}">
                <i class="bi bi-file-person"></i><span class="text-dark" onclick="consultar_estadistica()">Inventario</span>
            </a>
            <a class="nav-link" href="{{ route('locales') }}">
                <i class="bi bi-people-fill"></i><span class="text-dark" onclick="usuarios()">Locales</span>
            </a>
            <a class="nav-link" href="{{ route('marca') }}">
                <i class="bi bi-file-person"></i><span class="text-dark" onclick="consultar_estadistica()">Marcas</span>
            </a>
            <a class="nav-link" href="{{ route('proveedores.index') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Proveedores</span>
            </a>
            <a class="nav-link" href="{{ route('reportes.index') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Reportes</span>
            </a>
            <a class="nav-link" href="{{ route('roles') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Roles</span>
            </a>
            <a class="nav-link" href="{{ route('usuarios') }}">
                <i class="bi bi-people-fill"></i><span class="text-dark" onclick="usuarios()">Usuarios</span>
            </a>
        @endrole

        @role('Administrador')
            <a class="nav-link" href="{{ route('inventarios') }}">
                <i class="bi bi-file-person"></i><span class="text-dark" onclick="consultar_estadistica()">Inventario</span>
            </a>
            <a class="nav-link" href="{{ route('locales') }}">
                <i class="bi bi-people-fill"></i><span class="text-dark" onclick="usuarios()">Locales</span>
            </a>
            <a class="nav-link" href="{{ route('marca') }}">
                <i class="bi bi-file-person"></i><span class="text-dark" onclick="consultar_estadistica()">Marcas</span>
            </a>
            <a class="nav-link" href="{{ route('proveedores.index') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Proveedores</span>
            </a>
            <a class="nav-link" href="{{ route('reportes.index') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Reportes</span>
            </a>
            <a class="nav-link" href="{{ route('roles') }}">
                <i class="bi bi-person-lines-fill"></i><span class="text-dark" onclick="roles()">Roles</span>
            </a>
            <a class="nav-link" href="{{ route('usuarios') }}">
                <i class="bi bi-people-fill"></i><span class="text-dark" onclick="usuarios()">Usuarios</span>
            </a>
        @endrole

        @role('Vendedor')
            <a class="nav-link" href="{{ route('inventarios') }}">
                <i class="bi bi-file-person"></i><span class="text-dark" onclick="consultar_estadistica()">Inventario</span>
            </a>
        @endrole
    @endauth
</li>