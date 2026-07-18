<!DOCTYPE html>
<html lang="es">

<head>
  <?php include_http_metas() ?>
  <?php include_metas() ?>
  <?php include_title() ?>
  <link rel="shortcut icon" href="/favicon.ico" />
  <?php include_stylesheets() ?>
  <?php include_javascripts() ?>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">
  <main class="flex-grow-1">

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container-fluid">
        <a class="navbar-brand m-0" href="<?php echo url_for('@homepage') ?>" id="nav-brand-hospital">Hospital</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHospital" aria-controls="navbarHospital" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarHospital">
          <!-- Menú central -->
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('inicio/index') ?>">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('paciente/index') ?>">Paciente</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('doctor/index') ?>">Doctor</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('salas/index') ?>">Salas</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('maquinas/index') ?>">Máquinas</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo url_for('cita/index') ?>">Citas</a></li>
          </ul>

          <!-- Menú derecho: login/logout -->
          <ul class="navbar-nav ms-auto">
            <?php if ($sf_user->isAuthenticated()): ?>
              <li class="nav-item">
                <span class="navbar-text me-3">
                  <?php echo strtoupper($sf_user->getGuardUser()->getUsername()); ?>
                </span>
              </li>
              <li class="nav-item d-flex align-items-center gap-2">
                <a href="<?php echo url_for('crear_usuario') ?>" class="btn btn-outline-success">
                  <i class="bi bi-person-plus"></i> Crear usuario
                </a>
                <a href="<?php echo url_for('sf_guard_signout') ?>" class="btn btn-outline-secondary">
                  <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                </a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo url_for('default/login') ?>">Iniciar sesión</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Contenido dinámico -->
    <div class="container mt-4">
      <?php echo $sf_content ?>
    </div>
  </main>
  <footer class="bg-dark text-white text-center py-5 mt-4">
    <div class="container">
      <h3 class="mb-0">Gestor de Citas</h3>
    </div>
  </footer>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>