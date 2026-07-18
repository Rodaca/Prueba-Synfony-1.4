<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">
            <?php echo $form->getObject()->isNew() ? 'Registrar Nueva Cita' : 'Editar Cita' ?>
          </h4>
        </div>
        <div class="card-body">
          <form action="<?php echo url_for('cita/'.($form->getObject()->isNew() ? 'create' : 'update').(!$form->getObject()->isNew() ? '?id='.$form->getObject()->getId() : '')) ?>" method="post">
            <?php if (!$form->getObject()->isNew()): ?>
              <input type="hidden" name="sf_method" value="put" />
            <?php endif; ?>

            <?php echo $form->renderHiddenFields(false) ?>

            <div class="mb-3">
              <?php echo $form['paciente_id']->renderLabel('Paciente', ['class' => 'form-label fw-bold']) ?>
              <?php echo $form['paciente_id']->render(array(
                'class' => 'form-select'
              )) ?>
              <div class="form-text text-muted">Seleccione el paciente de la cita.</div>
              <?php echo $form['paciente_id']->renderError() ?>
            </div>

            <div class="mb-3">
              <?php echo $form['doctor_id']->renderLabel('Doctor', ['class' => 'form-label fw-bold']) ?>
              <?php echo $form['doctor_id']->render(array(
                'class' => 'form-select'
              )) ?>
              <div class="form-text text-muted">Seleccione el doctor asignado.</div>
              <?php echo $form['doctor_id']->renderError() ?>
            </div>

            <div class="mb-3">
              <?php echo $form['sala_id']->renderLabel('Sala', ['class' => 'form-label fw-bold']) ?>
              <?php echo $form['sala_id']->render(array(
                'class' => 'form-select'
              )) ?>
              <div class="form-text text-muted">Seleccione la sala donde se atenderá la cita.</div>
              <?php echo $form['sala_id']->renderError() ?>
            </div>


            <div class="mb-3">
              <?php echo $form['fecha']->renderLabel('Fecha', ['class' => 'form-label fw-bold']) ?>
              <div class="d-flex gap-2">
                <?php echo $form['fecha']->render(['class' => 'form-select']) ?>
              </div>
              <div class="form-text text-muted">Ingrese la fecha de la cita.</div>
              <?php echo $form['fecha']->renderError() ?>
            </div>
            <div class="mb-3">
              <?php echo $form['hora']->renderLabel('Hora', ['class' => 'form-label fw-bold']) ?>
              <div class="d-flex gap-2">
                <?php echo $form['hora']->render(['class' => 'form-select']) ?>
              </div>
              <div class="form-text text-muted">Ingrese la hora de la cita.</div>
              <?php echo $form['hora']->renderError() ?>
            </div>

            <div class="d-flex justify-content-between mt-4">
              <a href="<?php echo url_for('cita/index') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Regresar
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i>
                <?php echo $form->getObject()->isNew() ? 'Guardar Cita' : 'Actualizar Cita' ?>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
