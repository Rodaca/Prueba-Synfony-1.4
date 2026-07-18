<h2>Detalle del Paciente</h2>

<div class="card" style="max-width: 500px;">
  <div class="card-body">
    <h5 class="card-title"><?php echo $paciente->getNombre().' '.$paciente->getApellido() ?></h5>
    <p class="card-text"><strong>Documento:</strong> <?php echo $paciente->getDocumento() ?></p>
  </div>
  <div class="card-footer">
    <?php echo link_to('Volver al listado', 'paciente/index', array('class' => 'btn btn-secondary')) ?>
    <?php echo link_to('Editar', 'paciente/edit?id='.$paciente->getId(), array('class' => 'btn btn-warning')) ?>
    <?php echo link_to('Eliminar', 'paciente/delete?id='.$paciente->getId(), array(
      'method'  => 'delete',
      'confirm' => '¿Seguro que deseas eliminar este paciente?',
      'class'   => 'btn btn-danger'
    )) ?>
  </div>
</div>
