<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Biblioteca Online - Inicio</title>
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

  <?php
  $persona = session()->get('persona');

  use App\Models\Libro;

  // ejecutane al cargar la página
  $top5valorados = Libro::orderByDesc('valoracion')->limit(5)->get();
  $top5prestados = Libro::orderByDesc('prestamos')->limit(5)->get();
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

  <!-- CONTAINER PRINCIPAL -->
  <main class="container my-4">

    <!-- HERO -->
    <section id="inicio" class="hero">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h1 class="display-6 fw-bold">Tu biblioteca online: libros y actividades</h1>
            <p class="lead">Accede al catálogo, consulta recomendaciones personalizadas, reserva títulos y participa en nuestros eventos culturales. Navega libremente; para alquilar tendrás que iniciar sesión.</p>

            <!-- Buscador dentro del section #inicio -->
            <form action="catalogo_filtros_libros" method="POST" class="d-flex ms-1" role="search" style="max-width:260px;">
              {{ csrf_field() }}
              <input class="form-control form-control-sm" type="search" placeholder="Buscar libros" aria-label="Buscar" name="filtro_libro_busquedaLibre">
              <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            </form>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <div class="d-inline-block text-center p-2 rounded" style="background: rgba(255,255,255,0.06);">
              <i class="bi bi-book-half" style="font-size:2rem;color:#fff"></i>
              <div class="small text-white-50">Catálogo actualizado</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- LAYOUT 3 COLS (3 - 6 - 3) -->

    <section class="row gx-4">

      <!-- IZQUIERDA (3) - Recomendaciones -->
      <aside class="col-md-3">
        <!-- ----------------------------------------------------------------------------------------------- -->
        <?php if ($persona) { ?>
          <div class="card mb-4 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-stars me-1"></i> Recomendaciones</h5>
              <p class="small text-muted">Basadas en tus préstamos.</p>

              <h2>LIBROS</h2>

              <?php foreach ($librosRecomendados as $libro) { ?>

                Título: <?= $libro->titulo ?><br>
                Autor: <?= $libro->autor ?><br>
                Género: <?= $libro->genero ?><br>
                Valoración: <?= $libro->valoracion ?><br>
                <hr>

              <?php } ?>

              <form action="catalogo_mostrar_libros" method="POST" class="m-0">
                {{ csrf_field() }}
                <button type="submit" class="btn btn-sm btn-outline-primary" name="mostrar_catalogo_libro">
                  Ver catálogo de Libros
                </button>
              </form>

            </div>

          </div>
          </div>

          <!-- Info rápida / ayuda -->
          <div class="card mb-4">
            <div class="card-body small">
              <strong>Nota:</strong> El sistema de recomendaciones se activará cuando el usuario haga alquileres.
            </div>
          </div>
          <!-- ----------------------------------------------------------------------------------------------- -->
        <?php } else { ?>
          <!-- Mini perfil / acceso rapido -->
          <!-- Info rápida / ayuda -->
          <div class="card mb-4">
            <div class="card-body small">
              <strong>Nota:</strong> El sistema de recomendaciones se activará cuando el usuario haga alquileres.
            </div>
          </div>
        <?php } ?>
        </div>
        </div>

        </div>

        </div>
        </div>

        <hr>
        <?php if (!$persona) { ?>
        <div class="card">
          <div class="card-body text-center small">
            <i class="bi bi-person-circle" style="font-size:2rem"></i>
            <div class="mt-2">¿Tienes cuenta?</div>
            <div class="mt-2">
              <!-- Abre Ventana Modal Bootstrap 5 -- INICIO DE SESION -->
              <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</a>

              <!-- Abre Ventana Modal Bootstrap 5 -- REGISTRO USUARIO NUEVO -->
              <a href="#registro" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#registroModal">Registrarse</a>
            </div>
          </div>
        </div>
        </div>
        <?php } ?>



        <!-- ----------------------------------------------------------------------------------------------- -->
      </aside>


      <!-- CENTRO (6) - Descripción y Eventos -->
      <section class="col-md-6">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h3>Sobre nuestra biblioteca</h3>
            <p>La Biblioteca Online nace para facilitar el acceso a libros y recursos multimedia. Nuestro catálogo incluye tanto novedades como clásicos. Contamos con servicios de préstamo, actividades culturales (clubes de lectura, talleres) y secciones infantiles.</p>

            <h5 class="mt-4">Cómo funciona (resumen)</h5>
            <ol>
              <li>Explora el catálogo desde la sección <strong>Catálogo</strong>.</li>
              <li>Si quieres alquilar, regístrate e inicia sesión.</li>
              <li>Puedes reservar títulos y recibir recomendaciones personalizadas.</li>
            </ol>

            <hr>

            <h4 id="eventos" class="mt-3">Eventos y actividades</h4>
            <p class="small text-muted">A continuación hay un espacio para imágenes de eventos (clubes de lectura, ludoteca, presentaciones...). Añade tus imágenes cuando las tengas.</p>

            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <div class="event-placeholder">Imagen evento 1 (subir)</div>
              </div>
              <div class="col-12 col-sm-6">
                <div class="event-placeholder">Imagen evento 2 (subir)</div>
              </div>
              <div class="col-12 col-sm-6">
                <div class="event-placeholder">Imagen evento 3 (subir)</div>
              </div>
              <div class="col-12 col-sm-6">
                <div class="event-placeholder">Imagen evento 4 (subir)</div>
              </div>
            </div>

            <div class="mt-3 text-end">
              <a href="eventos.html" class="btn btn-primary btn-sm">Ver más</a>
            </div>
          </div>
        </div>

        <!-- Zona destacada - llamada a la acción para registrarse/iniciar sesion antes de alquilar -->
        <?php if (!$persona) { ?>
          <div class="alert alert-primary d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size:1.25rem"></i>
            <div>
              <!-- Abre Ventana Modal Bootstrap 5 - REGISTRO USUARIO NUEVO -->
              Para alquilar libros debes <a href="#" class="fw-bold" data-bs-toggle="modal" data-bs-target="#registroModal">registrarte</a> o
              <!-- Abre Ventana Modal Bootstrap 5 - INICIO DE SESION -->
              <a href="#" class="fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                </i> Iniciar sesión</a>. Por ahora puedes explorar el catálogo sin cuenta.
            </div>
          </div>
        <?php } ?>
      </section>

      <!-- DERECHA (3) - Más populares -->
      <aside class="col-md-3">
        <div class="card mb-4 shadow-sm">



          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-fire me-1"></i> Más populares</h5>
            <p class="small text-muted mb-2">Títulos más prestados.</p>

            <ul class="list-group list-group-flush">
              <?php foreach ($top5prestados as $libro): ?>
                <li class="list-group-item d-flex justify-content-between align-items-start">
                  <div>
                    <div class="fw-semibold"><?= $libro->titulo ?></div>
                    <div class="small text-muted">Autor: <?= $libro->autor ?></div>
                  </div>
                  <span class="badge rounded-pill popular-badge"><?= $libro->prestamos ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <div class="mt-3 text-center">
              <form action="catalogo_mostrar_libros" method="POST" class="m-0">
                {{ csrf_field() }}
                <button type="submit" class="btn btn-primary btn-sm" name="mostrar_catalogo_libro">
                  Ver catálogo completo
                </button>
              </form>
            </div>
          </div>
        </div>


      </aside>

    </section>

  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h6 class="fw-bold">Biblioteca Online</h6>
          <p class="small mb-0">Dirección ficticia · Tel: 000 000 000 · correo@biblioteca.local</p>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <small>© 2025 Biblioteca Online — Todos los derechos reservados</small>
        </div>
      </div>
    </div>
  </footer>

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
    </div> El registro no fue insertado: 22001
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

</body>

</html>