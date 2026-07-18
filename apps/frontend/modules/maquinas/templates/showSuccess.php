<h2>Detalles</h2>

<div class="card mt-3">
  <div class="card-header bg-info text-white">
    <?php echo strtoupper($registro['prodcuto']); ?>
  </div>
  <div class="card-body">
    <p><strong>Expediente:</strong> <?php echo $registro['expediente']; ?></p>
    <p><strong>Registro sanitario:</strong> <?php echo $registro['registro_sanitario']; ?></p>
    <p><strong>Estado:</strong> <?php echo $registro['estado_registro']; ?></p>
    <p><strong>Fecha vencimiento:</strong> <?php echo $registro['fecha_vencimiento']; ?></p>
    <p><strong>Grupo:</strong> <?php echo $registro['grupo']; ?></p>
    <p><strong>Presentación:</strong> <?php echo $registro['presentacion_comercial']; ?></p>
    <p><strong>Usos:</strong> <?php echo $registro['usos']; ?></p>
    <p><strong>Titular:</strong> <?php echo $registro['titular']; ?> (<?php echo $registro['pais_titular']; ?>)</p>
    <p><strong>Rol:</strong> <?php echo $registro['rol']; ?> - <?php echo $registro['nombre_rol']; ?></p>
    <p><strong>Modalidad:</strong> <?php echo $registro['modalidad']; ?></p>
    <?php echo link_to('Volver al listado', 'maquinas/index', array('class' => 'btn btn-secondary')) ?>
  </div>
</div>
