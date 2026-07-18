<h2>Nomina de doctores</h2>
<div class="row mb-4 ">
  <div class="col-md-3">
    <?php echo link_to('Registrar Doctores', 'doctor/new', array('class' => 'btn btn-success')) ?>
  </div>
  <div class="col-md-6">
    <form method="get" action="<?php echo url_for('doctor/index') ?>" class="row g-3 mb-4 align-items-center">
      <div class="col-auto">
        <label for="especialidad" class="col-form-label fw-bold">Filtrar por especialidad:</label>
      </div>
      <div class="col-auto">
        <select name="especialidad" id="especialidad" class="form-select">
          <option value="">-- Todas --</option>
          <?php foreach ($especialidades as $esp): ?>
            <option value="<?php echo $esp->getEspecialidad() ?>"
              <?php echo ($sf_request->getParameter('especialidad') == $esp->getEspecialidad()) ? 'selected' : '' ?>>
              <?php echo $esp->getEspecialidad() ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-funnel"></i> Filtrar
        </button>
      </div>
    </form>
  </div>
</div>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Especialidad</th>
      <th>Documento</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($doctores as $doctor): ?>
      <tr>
        <td><?php echo $doctor->getId() ?></td>
        <td><?php echo $doctor->getNombre() ?></td>
        <td><?php echo $doctor->getApellido() ?></td>
        <td><?php echo $doctor->getEspecialidad() ?></td>
        <td><?php echo $doctor->getDocumento() ?></td>
        <td>
          <?php echo link_to('Ver', 'doctor/show?id=' . $doctor->getId(), array('class' => 'btn btn-info btn-sm')) ?>
          <?php echo link_to('Editar', 'doctor/edit?id=' . $doctor->getId(), array('class' => 'btn btn-warning btn-sm')) ?>
          <?php echo link_to('Eliminar', 'doctor/delete?id=' . $doctor->getId(), array(
            'method' => 'delete',
            'confirm' => '¿Seguro que deseas eliminar este doctor?',
            'class' => 'btn btn-danger btn-sm'
          )) ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>