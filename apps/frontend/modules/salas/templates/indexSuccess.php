<h2>Salas</h2>

<div class="mb-3">
  <?php echo link_to('Registrar Sala', 'salas/new', array('class' => 'btn btn-success')) ?>
</div>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Numero</th>
      <th>Nombre</th>
      <th>Especialidad</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($salas as $sala): ?>
      <tr>
        <td><?php echo $sala->getId() ?></td>
        <td><?php echo $sala->getNumero() ?></td>
        <td><?php echo $sala->getNombre() ?></td>
        <td><?php echo $sala->getEspecialidad() ?></td>
        <td>
          <?php echo link_to('Ver', 'salas/show?id='.$sala->getId(), array('class' => 'btn btn-info btn-sm')) ?>
          <?php echo link_to('Editar', 'salas/edit?id='.$sala->getId(), array('class' => 'btn btn-warning btn-sm')) ?>
          <?php echo link_to('Eliminar', 'salas/delete?id='.$sala->getId(), array(
            'method'  => 'delete',
            'confirm' => '¿Seguro que deseas eliminar esta sala?',
            'class'   => 'btn btn-danger btn-sm'
          )) ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>