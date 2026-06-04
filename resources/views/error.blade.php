<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
   <div class="d-flex justify-content-center align-items-center vh-100">

    <div class="text-center">

        <h1 class="display-3 text-danger fw-bold">
            ERROR
        </h1>

        <p class="fs-3 mt-3">
            {{ $mensaje }}
        </p>

        <a href="javascript:history.back()" class="btn btn-primary mt-3">
            Volver
        </a>

    </div>

</div>
</body>

</html>