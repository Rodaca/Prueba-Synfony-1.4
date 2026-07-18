<h2>Máquinas </h2>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<div class="row">
  <!-- Columna izquierda: Máquinas guardadas -->
  <div class="col-md-6">
    <h3>Máquinas guardadas</h3>
    <?php if (count($maquinas) > 0): ?>
      <table class="table table-striped table-bordered">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Accion</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($maquinas as $maquina): ?>
            <tr>
              <td><?php echo $maquina->getId() ?></td>
              <td><?php echo $maquina->getNombre() ?></td>
              <td><?php echo $maquina->getTipo() ?></td>
              <td>
                <?php echo link_to('Eliminar', 'maquinas/delete?id=' . $maquina->getId(), array(
                  'method' => 'delete',
                  'confirm' => '¿Seguro que deseas eliminar esta máquina?',
                  'class' => 'btn btn-danger btn-sm'
                )) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No hay máquinas guardadas en la base de datos.</p>
    <?php endif; ?>
  </div>

  <!-- Columna derecha: Resultados API -->
  <div class="col-md-6">
    <h3>Resultados API</h3>
    <form method="get" action="<?php echo url_for('maquinas/index') ?>">
      <input type="text" name="q" placeholder="Buscar producto..." class="form-control" />
      <button type="submit" class="btn btn-primary mt-2">Buscar</button>
    </form>

    <?php if (!empty($registros)): ?>
      <table id="tablaApi" class="table table-striped table-bordered mt-3">
        <thead class="table-dark">
          <tr>
            <th>Producto</th>
            <th>Grupo</th>
            <th>Accion</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($registros as $registro): ?>
            <tr>
              <td><?php echo strtoupper($registro['prodcuto']); ?></td>
              <td><?php echo strtoupper($registro['grupo']); ?></td>
              <td>
                <div class="d-flex">
                  <form method="post" action="<?php echo url_for('maquinas/guardar') ?>">
                    <input type="hidden" name="nombre" value="<?php echo $registro['prodcuto']; ?>">
                    <input type="hidden" name="tipo" value="<?php echo $registro['grupo']; ?>">
                    <button type="submit" class="btn btn-success btn-sm">Guardar</button>
                  </form>
                  <?php echo link_to('Ver', 'maquinas/show?expediente=' . $registro['expediente'], array('class' => 'btn btn-info btn-sm')) ?>
                  
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <script>
        $(document).ready(function() {
          $('#tablaApi').DataTable({
            "pageLength": 10, //recordar que en la api esta limitado a 50 
            "lengthChange": false,
            "searching": true,
            "columnDefs": [{
                "orderable": true,
                "targets": [0, 1]
              },
              {
                "orderable": false,
                "targets": [2]
              }
            ],
            "language": {
              "search": "Filtrar:",
              "paginate": {
                "previous": "Anterior",
                "next": "Siguiente",
              },
              "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            }
          });
        });
      </script>
    <?php else: ?>
      <p>No se encontraron resultados.</p>
    <?php endif; ?>
  </div>
</div>