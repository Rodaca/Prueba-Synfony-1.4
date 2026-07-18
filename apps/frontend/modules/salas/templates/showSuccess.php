<h2>Detalle del Doctor</h2>

<div class="card" style="max-width: 500px;">
  <div class="card-body">
    <h5 class="card-title"><?php echo $sala->getNumero().' '.$sala->getNombre() ?></h5>
    <p class="card-text"><strong>Especialidad:</strong> <?php echo $sala->getEspecialidad() ?></p>
  </div>
  <div class="card-footer">
    <?php echo link_to('Volver al listado', 'salas/index', array('class' => 'btn btn-secondary')) ?>
    <?php echo link_to('Editar', 'salas/edit?id='.$sala->getId(), array('class' => 'btn btn-warning')) ?>
    <?php echo link_to('Eliminar', 'salas/delete?id='.$sala->getId(), array(
      'method'  => 'delete',
      'confirm' => '¿Seguro que deseas eliminar este sala?',
      'class'   => 'btn btn-danger'
    )) ?>
  </div>
</div>
