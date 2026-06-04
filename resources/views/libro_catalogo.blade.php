<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo de Libros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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

<body>
  <?php $persona = session()->get('persona'); ?>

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


  <main class="container my-4">
    <h2 class="mb-3">Catálogo de Libros</h2>
    <div class="row">

      <!-- Filtros -->

      <aside class="col-md-3">
        <form action="catalogo_filtros_libros" method="POST">
          {{ csrf_field() }}
          <div class="card p-3">
            <h5>Filtrar</h5>
            <label>Género</label>
            <select class="form-select mb-2" name="filtro_libro_genero" id="genero">
              <option></option>
              <option value="Aventura">Aventura</option>
              <option value="Fantasía">Fantasía</option>
              <option value="Ficción">Ficción</option>
              <option value="Misterio">Misterio</option>
              <option value="Terror">Terror</option>
            </select>
            <label>Subgénero</label>
            <select class="form-select mb-2" name="filtro_libro_subgenero" id="subgenero">
              <option></option>
              <option>Policíaco</option>
              <option>Exploración</option>
            </select>

            <script>
              document.getElementById("genero").addEventListener("change", function () {
              const subgenero = document.getElementById("subgenero");

              // Limpiar opciones
              subgenero.innerHTML = "";

              const genero = this.value;

              let opciones = [];

              if (genero === "Ficción") {
                  opciones = ["Novela", "Ciencia Ficción"];
              } else if (genero === "Fantasía") {
                  opciones = ["Épica", "Urbana"];
              } else if (genero === "Terror") {
                  opciones = ["Psicológico", "Sobrenatural"];
              } else if (genero === "Misterio") {
                  opciones = ["Policíaco", "Exploración"];
              } else if (genero === "Aventura") {
                  opciones = ["Exploración", "Supervivencia"];
              }

    // opción vacía inicial
    let defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "";
    subgenero.appendChild(defaultOption);

    // añadir opciones
    opciones.forEach(function (op) {
        let option = document.createElement("option");
        option.value = op;
        option.textContent = op;
        subgenero.appendChild(option);
    });
});
</script>

            <label>Formato</label>
            <select class="form-select mb-2" name="filtro_libro_formato">
              <option></option>
              <option>Físico</option>
              <option>Digital</option>
            </select>
            <label>Estado</label>
            <select class="form-select mb-2" name="filtro_libro_estado">
              <option></option>
              <option>Disponible</option>
              <option>Prestado</option>
            </select>
            <label>Valoración mínima</label>
            <input type="range" class="form-range" min="0" max="10" name="filtro_libro_valoracion">

          </div>

      </aside>


      <!-- Catálogo -->
      <section class="col-md-9">
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Buscar por título, autor o ISBN" name="filtro_libro_busquedaLibre">
          <button class="btn btn-primary"><i class="bi bi-search"></i></button>
          </form>
        </div>

        <!-- Libro ejemplo -->
        <?php foreach ($catTodosLib as $libro): ?>
          <div class="card mb-3 libro-card">
            <div class="card-body d-flex">
              <img src="img/libro1.jpg" alt="Libro" class="me-3">
              <div>
                <h5><?= $libro->titulo ?></h5>
                <p><strong>Autor:</strong> <?= $libro->autor ?></p>
                <p><strong>Editorial:</strong> <?= $libro->editorial ?></p>
                <p><strong>Formato:</strong> <?= $libro->formato ?></p>
                <p><strong>Género:</strong> <?= $libro->genero ?></p>
                <p><strong>Subgénero:</strong> <?= $libro->subgenero ?></p>
                <p><strong>Prestamos:</strong> <?= $libro->prestamos ?></p>
                <p><strong>Valoración:</strong> <?= $libro->valoracion ?></p>
                <p><strong>Estado:</strong> <?= $libro->estado ?></p>

                <?php
                if ($persona) { ?>
                  <form action="libro_proceso" method="POST">
                    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="isbn" value="<?= $libro->isbn ?>">

                    <?php if ($libro->estado === 'Disponible'): ?>
                      <button type="submit" name="accion" value="prestar" class="btn btn-sm btn-outline-primary">Prestar</button>
                    <?php endif; ?>
                  </form>
                <?php } ?>


              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </section>
    </div>
     <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


  <!-- Ventana Modal BOOTSTRAP 5 -- INICIO SESION  -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header" style="background:#0b3d91;color:white">
          <h5 class="modal-title">
            <i class="bi bi-person-lock me-1"></i> Acceso a la biblioteca
          </h5>
          <button type="button" class="btn-close btn-close-white"
            data-bs-dismiss="modal"></button>
        </div>

        <form action="persona_comprobar" method="POST">
          @csrf

          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Usuario</label>
              <input type="text" name="dni"
                class="form-control"
                placeholder="Introduce tu usuario"
                required>
            </div>

            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="contrasenia"
                class="form-control"
                placeholder="Contraseña"
                required>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button"
              class="btn btn-outline-secondary"
              data-bs-dismiss="modal">
              Cancelar
            </button>

            <button type="submit" class="btn btn-primary">
              Entrar
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- Ventana Modal BOOTSTRAP 5 -- REGISTRO USUARIO NUEVO  -->
  <!-- ================= MODAL REGISTRO ================= -->
  <div class="modal fade" id="registroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">

        <div class="modal-header" style="background:#0b3d91;color:white">
          <h5 class="modal-title">
            <i class="bi bi-person-plus-fill me-1"></i> Registro de usuario
          </h5>
          <button type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="modal"></button>
        </div>

        <form method="POST" action="persona_registrar">
          @csrf

          <div class="modal-body">

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nombre</label>
                <input type="text"
                  name="nombre"
                  class="form-control"
                  required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Apellidos</label>
                <input type="text"
                  name="apellidos"
                  class="form-control"
                  required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email"
                name="email"
                class="form-control"
                required>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">DNI</label>
                <input type="text"
                  name="dni"
                  class="form-control"
                  required>
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Edad</label>
                <input type="number"
                  name="edad"
                  class="form-control"
                  required>
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="tel"
                  name="telefono"
                  class="form-control"
                  required>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Dirección</label>
                  <input type="text"
                    name="direccion"
                    class="form-control"
                    required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Población</label>
                  <input type="text"
                    name="poblacion"
                    class="form-control"
                    required>
                </div>


              </div>


              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Contraseña</label>
                  <input type="password"
                    name="contrasenia"
                    class="form-control"
                    required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Confirmar contraseña</label>
                  <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>
                </div>
              </div>

              <div class="form-text">
                La contraseña debe tener al menos 8 caracteres.
              </div>

            </div>

            <div class="modal-footer">
              <button type="button"
                class="btn btn-outline-secondary"
                data-bs-dismiss="modal">
                Cancelar
              </button>

              <button type="submit" class="btn btn-primary">
                Crear cuenta
              </button>
            </div>
        </form>

      </div>
    </div>
  </div>
  </main>

  <footer>
    <div class="container text-center">© 2025 Biblioteca Online</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>