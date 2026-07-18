<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
          <h3>Iniciar sesión</h3>
        </div>
        <div class="card-body">
          <form action="<?php echo url_for('default_login') ?>" method="post">
            <div class="form-group mb-3">
              <?php echo $form['username']->renderLabel('Usuario', ['class' => 'form-label']) ?>
              <?php echo $form['username']->render(['class' => 'form-control']) ?>
            </div>

            <div class="form-group mb-3">
              <?php echo $form['password']->renderLabel('Contraseña', ['class' => 'form-label']) ?>
              <?php echo $form['password']->render(['class' => 'form-control']) ?>
            </div>

            <div class="form-check mb-3">
              <?php echo $form['remember']->render(['class' => 'form-check-input']) ?>
              <?php echo $form['remember']->renderLabel('Recordarme', ['class' => 'form-check-label']) ?>
            </div>

            <!-- Campo oculto con CSRF token -->
            <?php echo $form->renderHiddenFields() ?>

            <div class="d-flex justify-content-between mt-3">
              <button type="submit" class="btn btn-primary me-2 flex-fill">Entrar</button>
              
            </div>
          </form>
          
          <?php if ($sf_user->hasFlash('error')): ?>
            <div class="alert alert-danger mt-3">
              <?php echo $sf_user->getFlash('error') ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
