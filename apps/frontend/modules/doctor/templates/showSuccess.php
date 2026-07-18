<h2>Detalle del Doctor</h2>

<div class="card" style="max-width: 500px;">
  <div class="card-body">
    <h5 class="card-title"><?php echo $doctor->getNombre().' '.$doctor->getApellido() ?></h5>
    <p class="card-text"><strong>Documento:</strong> <?php echo $doctor->getDocumento() ?></p>
  </div>
  <div class="card-footer">
    <?php echo link_to('Volver al listado', 'doctor/index', array('class' => 'btn btn-secondary')) ?>
    <?php echo link_to('Editar', 'doctor/edit?id='.$doctor->getId(), array('class' => 'btn btn-warning')) ?>
    <?php echo link_to('Eliminar', 'doctor/delete?id='.$doctor->getId(), array(
      'method'  => 'delete',
      'confirm' => '¿Seguro que deseas eliminar este doctor?',
      'class'   => 'btn btn-danger'
    )) ?>
  </div>
</div>
