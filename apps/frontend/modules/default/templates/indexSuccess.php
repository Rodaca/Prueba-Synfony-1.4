<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
          <h3>Panel Principal</h3>
        </div>
        <div class="card-body">
          <div class="alert alert-success">
            Bienvenido, <?php echo $sf_user->getGuardUser()->getUsername() ?> 👋
          </div>

          <p class="lead text-center mb-4">
            Selecciona una sección para comenzar:
          </p>

          <div class="row text-center">
            <div class="col-md-4 mb-3">
              <a href="<?php echo url_for('paciente/index') ?>" class="btn btn-outline-primary w-100">
                <i class="bi bi-person-lines-fill"></i> Pacientes
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="<?php echo url_for('doctor/index') ?>" class="btn btn-outline-success w-100">
                <i class="bi bi-person-badge"></i> Doctores
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="<?php echo url_for('salas/index') ?>" class="btn btn-outline-info w-100">
                <i class="bi bi-building"></i> Salas
              </a>
            </div>
          </div>

          <div class="row text-center">
            <div class="col-md-6 mb-3">
              <a href="<?php echo url_for('maquinas/index') ?>" class="btn btn-outline-warning w-100">
                <i class="bi bi-cpu"></i> Máquinas
              </a>
            </div>
            <div class="col-md-6 mb-3">
              <a href="<?php echo url_for('cita/index') ?>" class="btn btn-outline-danger w-100">
                <i class="bi bi-calendar-check"></i> Citas
              </a>
            </div>
          </div>
        </div>
        <div class="card-footer text-center">
          <a href="<?php echo url_for('sf_guard_signout') ?>" class="btn btn-secondary">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container mt-5">
  <div class="alert alert-success">
    Bienvenido, <?php echo $sf_user->getGuardUser()->getUsername() ?> 👋
  </div>
</div>