<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --azul-oscuro: #0b3d91;
            /* color principal */
            --blanco: #ffffff;
        }

        body {
            background-color: #f8f9fa;
            color: #222;
        }

        /* Navbar personalizado */
        .navbar-custom {
            background-color: var(--azul-oscuro);
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: var(--blanco);
        }

        .navbar-custom .nav-link:hover {
            color: #cfe0ff;
        }

        /* Header / Hero */
        .hero {
            background: linear-gradient(90deg, rgba(11, 61, 145, 0.95), rgba(7, 38, 95, 0.9));
            color: var(--blanco);
            padding: 3rem 1rem;
            border-radius: .5rem;
            margin-bottom: 1.5rem;
        }

        .card-small-icon {
            font-size: 1.25rem;
        }

        /* Eventos (galería de imagenes) */
        .event-placeholder {
            background-color: #e9ecef;
            border: 2px dashed #dee2e6;
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            border-radius: .375rem;
        }

        footer {
            background-color: #0b2f6e;
            color: #e9f2ff;
            padding: 1.5rem 0;
            margin-top: 2rem;
        }

        .popular-badge {
            background-color: #ffe9a8;
            color: #7b5200;
        }

        /* Responsive tweaks */
        @media (max-width: 767px) {
            .hero {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body class="bg-light">

    <?php
    $persona = session()->get('persona');
    ?>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="bi bi-journal-bookmark-fill me-2" style="font-size:1.35rem"></i>
                <span class="fw-bold">Biblioteca Online</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link text-white" href="/">Inicio</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">
                            Catálogo
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <form action="catalogo_mostrar_libros" method="POST" class="m-0">
                                    {{ csrf_field() }}
                                    <button type="submit" class="dropdown-item" name="mostrar_catalogo_libro">
                                        Libros
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link text-white" href="/eventos">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="/contacto">Contacto</a></li>
                    <li>
                        <?php
                        if ($persona && $persona->rol === 'Administrador') {
                        ?>
                    <li class="nav-item">
                        <form action="{{ url('libro_comprobar') }}" method="post" class="d-inline">
                            {{ csrf_field() }}
                            <button type="submit" class="nav-link btn btn-link text-warning fw-bold"> Gestión libros - Administrador </button>
                        </form>
                    </li>
                <?php
                        }
                ?>
                </li>
                </ul>

                <div class="d-flex">

                    <?php
                    if (!$persona) { ?>
                        <!-- Abre Ventana Modal Bootstrap 5 -- REGISTRO USUARIO NUEVO -->
                        <a href="#" class="btn btn-outline-light btn-sm me-2" data-bs-toggle="modal" data-bs-target="#registroModal">
                            <i class="bi bi-person-plus"></i> Registrarse</a>

                        <!-- Abre Ventana Modal Bootstrap 5 -- INICIO SESION -->
                        <a href="#" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</a>
                </div>
            <?php } else { ?>

                <!-- PERFIL USUARIO  --  Modificaciones de datos -- Historial de préstamos -->
                <form action="persona_editar" method="POST" class="d-inline">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm me-2" name="editar">
                        <i class="bi bi-person-plus"></i> <?php echo $persona->nombre . ' ' . $persona->apellidos; ?> -- Mi cuenta</button>
                </form>


                <!-- CIERRA SESION -->
                <span class="fw-bold">
                </span>
                <form action="cerrar_sesion" method="POST" class="d-inline">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <button type="submit" class="btn btn-light btn-sm me-1"> Cerrar sesión</button>
                </form>

            <?php } ?>

            </div>
        </div>
    </nav>

    <div class="container my-4">

        <h2 class="mb-4">Administración de Libros</h2>

        <!-- BUSCADOR -->
        <div class="card mb-4">
            <div class="card-body">

                <form method="POST" action="{{ route('libro.buscar') }}" class="d-flex gap-2">
                    @csrf

                    <input type="text"
                        name="isbn_buscar"
                        class="form-control"
                        placeholder="Buscar por ISBN">

                    <button class="btn btn-primary" name="buscar">
                        Buscar
                    </button>
                </form>

            </div>
        </div>


<!-- CREAR LIBRO -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Crear libro
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('libro.crear') }}">
                    @csrf

                    <div class="row">

                        <div class="col-md-4 mb-2">
                            <input name="isbn" class="form-control" placeholder="ISBN">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="titulo" class="form-control" placeholder="Título">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="autor" class="form-control" placeholder="Autor">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="editorial" class="form-control" placeholder="Editorial">
                        </div>

                        <div class="col-md-4 mb-2">

                            <select name="formato" class="form-control">

                                <option value="">Selecciona formato</option>

                                <option value="Digital">Digital</option>
                                <option value="Físico">Físico</option>

                            </select>

                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="publicacion_anio" type="number" class="form-control" placeholder="Año publicación">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="edicion_anio" type="number" class="form-control" placeholder="Año edición">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="edicion_numero" type="number" class="form-control" placeholder="Número edición">
                        </div>

                        <div class="col-md-4 mb-2">

                            <select name="genero"
                                id="genero"
                                class="form-control"
                                onchange="cargarSubgeneros()">

                                <option value="">Selecciona género</option>

                                <option value="Ficción">Ficción</option>
                                <option value="Fantasía">Fantasía</option>
                                <option value="Terror">Terror</option>
                                <option value="Misterio">Misterio</option>
                                <option value="Aventura">Aventura</option>

                            </select>

                        </div>


<!-- SUBGENERO -->
                        <div class="col-md-4 mb-2">

                            <select name="subgenero"
                                id="subgenero"
                                class="form-control">

                                <option value="">Selecciona subgénero</option>

                            </select>

                        </div>


                        <script>
                            function cargarSubgeneros() {

                                let genero = document.getElementById("genero").value;

                                let subgenero = document.getElementById("subgenero");

                                subgenero.innerHTML = "";

                                let opciones = [];

                                if (genero == "Ficción") {
                                    opciones = ["Selecciona subgénero", "Novela", "Ciencia Ficción"];
                                }

                                if (genero == "Fantasía") {
                                    opciones = ["Selecciona subgénero", "Épica", "Urbana"];
                                }

                                if (genero == "Terror") {
                                    opciones = ["Selecciona subgénero", "Psicológico", "Sobrenatural"];
                                }

                                if (genero == "Misterio") {
                                    opciones = ["Selecciona subgénero", "Policíaco", "Thriller"];
                                }

                                if (genero == "Aventura") {
                                    opciones = ["Selecciona subgénero", "Exploración", "Supervivencia"];
                                }

                                for (let i = 0; i < opciones.length; i++) {

                                    let option = document.createElement("option");

                                    option.value = opciones[i];
                                    option.text = opciones[i];

                                    subgenero.appendChild(option);
                                }
                            }
                        </script>


                    </div>

                    <button class="btn btn-success mt-2">
                        Crear libro
                    </button>

                </form>

            </div>
        </div>


<!-- EDITAR LIBRO -->
        @if(isset($libroBuscado))

        <div class="card mb-4">
            <div class="card-header bg-warning">
                Editar libro
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('libro.editar') }}">
                    @csrf

                    <input type="hidden" name="isbn" value="{{ $libroBuscado->isbn }}">

                    <div class="row">

                        <div class="col-md-4 mb-2">
                            <input name="titulo" class="form-control" value="{{ $libroBuscado->titulo }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="autor" class="form-control" value="{{ $libroBuscado->autor }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="editorial" class="form-control" value="{{ $libroBuscado->editorial }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="formato" class="form-control" value="{{ $libroBuscado->formato }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="publicacion_anio" type="number" class="form-control" value="{{ $libroBuscado->publicacion_anio }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="edicion_anio" type="number" class="form-control" value="{{ $libroBuscado->edicion_anio }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="edicion_numero" type="number" class="form-control" value="{{ $libroBuscado->edicion_numero }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="genero" class="form-control" value="{{ $libroBuscado->genero }}">
                        </div>

                        <div class="col-md-4 mb-2">
                            <input name="subgenero" class="form-control" value="{{ $libroBuscado->subgenero }}">
                        </div>

                    </div>

                    <button class="btn btn-warning">
                        Modificar
                    </button>
                </form>

<!-- ELIMINAR -->
                <form method="POST" action="libro_eliminar" class="mt-2">
                    @csrf

                    <input type="hidden" name="isbn" value="{{ $libroBuscado->isbn }}">

                    <button class="btn btn-danger">
                        Eliminar libro
                    </button>
                </form>

            </div>
        </div>

        @endif


<!-- LISTADO -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                Lista de libros
            </div>

            <div class="card-body">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($books as $book)

                        <tr>
                            <td>{{ $book->isbn }}</td>
                            <td>{{ $book->titulo }}</td>
                            <td>{{ $book->autor }}</td>
                            <td>{{ $book->estado }}</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>

    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold">Biblioteca Online</h6>
                    <p class="small mb-0">Dirección · Tel: 000 000 000 · correo@biblioteca.local</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <small>© 2025 Biblioteca Online — Todos los derechos reservados</small>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>