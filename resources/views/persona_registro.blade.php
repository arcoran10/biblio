<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Biblioteca - Registro Usuario</title>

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
    if (isset($mensaje)) {
        echo $mensaje . '<BR>';
    ?>
        <form action="/" method="get">
            <input type="submit" value="Volver" name="volver">
        </form>
    <?php
    } else {
    ?>
        <form action="personal_registrar" method="post">
            {{ csrf_field() }}
            DNI: <input type="text" name="dni" id=""><br>
            Nombre: <input type="text" name="nombre"><br>
            Apellidos: <input type="text" name="apellidos" id=""><br>
            Email: <input type="text" name="email" id=""><br>
            Edad: <input type="number" name="edad" id=""><br>
            Dirección: <input type="text" name="direccion" id=""><br>
            Población: <input type="text" name="poblacion"><br>
            Teléfono: <input type="number" name="telefono"><br>
            Contraseña: <input type="password" name="contrasenia" id=""><br>
            <input type="submit" value="Aceptar" name="aceptar">
            <input type="submit" value="Cancelar" name="cancelar">
        </form>
        <br>
    <?php
    }
    ?>
</body>
<footer>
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

</body>

</html>
</footer>

</html>