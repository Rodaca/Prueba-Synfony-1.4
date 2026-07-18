<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form action="<?php echo url_for('salas/'.($form->getObject()->isNew() ? 'create' : 'update').(!$form->getObject()->isNew() ? '?id='.$form->getObject()->getId() : '')) ?>" method="post">
        <?php if (!$form->getObject()->isNew()): ?>
          <input type="hidden" name="sf_method" value="put" />
        <?php endif; ?>

        <form action="<?php echo url_for('salas/'.($form->getObject()->isNew() ? 'create' : 'update').(!$form->getObject()->isNew() ? '?id='.$form->getObject()->getId() : '')) ?>" method="post">
        <?php if (!$form->getObject()->isNew()): ?>
          <input type="hidden" name="sf_method" value="put" />
        <?php endif; ?>

        <?php echo $form->renderHiddenFields(false) ?>

        <div class="mb-3">
          <?php echo $form['numero']->renderLabel(null, ['class' => 'form-label']) ?>
          <?php echo $form['numero']->render(['class' => 'form-control']) ?>
          <?php echo $form['numero']->renderError() ?>
        </div>

        <div class="mb-3">
          <?php echo $form['nombre']->renderLabel(null, ['class' => 'form-label']) ?>
          <?php echo $form['nombre']->render(['class' => 'form-control']) ?>
          <?php echo $form['nombre']->renderError() ?>
        </div>

        <div class="mb-3">
          <?php echo $form['especialidad']->renderLabel(null, ['class' => 'form-label']) ?>
          <?php echo $form['especialidad']->render(['class' => 'form-control']) ?>
          <?php echo $form['especialidad']->renderError() ?>
        </div>

        <button type="submit" class="btn btn-primary">
          <?php echo $form->getObject()->isNew() ? 'Guardar Sala' : 'Actualizar Sala' ?>
        </button>
        <a href="<?php echo url_for('salas/index') ?>" class="btn btn-secondary">
          Regresar
        </a>
      </form>
    </div>
  </div>
</div>