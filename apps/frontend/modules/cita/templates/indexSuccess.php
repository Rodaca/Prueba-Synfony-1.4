<h2>Listado de Citas</h2>

<div class="mb-3">
  <?php echo link_to('Registrar Cita', 'cita/new', array('class' => 'btn btn-success')) ?>
</div>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Paciente</th>
      <th>Doctor</th>
      <th>Sala</th>
      <th>Fecha</th>
      <th>Hora</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($citas as $cita): ?>
      <tr>
        <td><?php echo $cita->getId() ?></td>
        <td><?php echo $cita->getPaciente()->getNombre() ?></td>
        <td><?php echo $cita->getDoctor()->getApellido() ?></td>
        <td><?php echo $cita->getSala()->getNombre() ?></td>
        <td><?php echo $cita->getFecha() ?></td>
        <td><?php echo $cita->getHora() ?></td>
        <td>
          <?php echo link_to('Ver', 'cita/show?id=' . $cita->getId(), array('class' => 'btn btn-info btn-sm')) ?>
          <?php echo link_to('Editar', 'cita/edit?id=' . $cita->getId(), array('class' => 'btn btn-warning btn-sm')) ?>
          <?php echo link_to('Eliminar', 'cita/delete?id=' . $cita->getId(), array(
            'method' => 'delete',
            'confirm' => '¿Seguro que deseas eliminar esta cita?',
            'class' => 'btn btn-danger btn-sm'
          )) ?>
          <a href="<?php echo url_for('cita/print?id=' . $cita->getId()) ?>" class="btn btn-secondary btn-sm">
            Imprimir PDF
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>