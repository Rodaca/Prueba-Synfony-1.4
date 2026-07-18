<h2>Listado de Pacientes</h2>

<div class="mb-3">
  <?php echo link_to('Registrar Paciente', 'paciente/new', array('class' => 'btn btn-success')) ?>
</div>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Documento</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($pacientes as $paciente): ?>
      <tr>
        <td><?php echo $paciente->getId() ?></td>
        <td><?php echo $paciente->getNombre() ?></td>
        <td><?php echo $paciente->getApellido() ?></td>
        <td><?php echo $paciente->getDocumento() ?></td>
        <td>
          <?php echo link_to('Ver', 'paciente/show?id='.$paciente->getId(), array('class' => 'btn btn-info btn-sm')) ?>
          <?php echo link_to('Editar', 'paciente/edit?id='.$paciente->getId(), array('class' => 'btn btn-warning btn-sm')) ?>
          <?php echo link_to('Eliminar', 'paciente/delete?id='.$paciente->getId(), array(
            'method' => 'delete',
            'confirm' => '¿Seguro que deseas eliminar este paciente?',
            'class' => 'btn btn-danger btn-sm'
          )) ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
