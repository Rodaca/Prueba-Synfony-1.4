<form action="<?php echo url_for('crear_usuario') ?>" method="post">
  <div class="mb-3">
    <label class="form-label">Usuario</label>
    <?php echo $form['username']->render(['class' => 'form-control']) ?>
    <?php if ($form['username']->hasError()): ?>
      <div class="text-danger small"><?php echo $form['username']->getError() ?></div>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Correo electrónico</label>
    <?php echo $form['email_address']->render(['class' => 'form-control']) ?>
    <?php if ($form['email_address']->hasError()): ?>
      <div class="text-danger small"><?php echo $form['email_address']->getError() ?></div>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Contraseña</label>
    <?php echo $form['password']->render(['class' => 'form-control']) ?>
    <?php if ($form['password']->hasError()): ?>
      <div class="text-danger small"><?php echo $form['password']->getError() ?></div>
    <?php endif; ?>
  </div>

  <?php echo $form->renderHiddenFields() ?>

  <button type="submit" class="btn btn-success w-100 mt-3">
    <i class="bi bi-check-circle"></i> Guardar
  </button>
</form>