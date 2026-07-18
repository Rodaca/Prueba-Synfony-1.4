<h2>Detalle de la Cita</h2>

<div class="card" style="max-width: 600px;">
  <div class="card-body">
    <h5 class="card-title">
      <?php echo $cita->getPaciente()->getNombre().' con '.$cita->getDoctor()->getNombre() ?>
    </h5>
    <p class="card-text"><strong>Sala:</strong> <?php echo $cita->getSala()->getNombre() ?></p>
    <p class="card-text"><strong>Fecha:</strong> <?php echo $cita->getFecha() ?></p>
    <p class="card-text"><strong>Hora:</strong> <?php echo $cita->getHora() ?></p>
  </div>
  <div class="card-footer">
    <?php echo link_to('Volver al listado', 'cita/index', array('class' => 'btn btn-secondary')) ?>
    <?php echo link_to('Editar', 'cita/edit?id='.$cita->getId(), array('class' => 'btn btn-warning')) ?>
    <?php echo link_to('Eliminar', 'cita/delete?id='.$cita->getId(), array(
      'method'  => 'delete',
      'confirm' => '¿Seguro que deseas eliminar esta cita?',
      'class'   => 'btn btn-danger'
    )) ?>
  </div>
</div>
