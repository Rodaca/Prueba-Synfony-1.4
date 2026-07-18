<?php

/**
 * maquinas actions.
 *
 * @package    symfony
 * @subpackage maquinas
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class maquinasActions extends sfActions
{
  public function executeIndex(sfWebRequest $request)
  {
    $this->maquinas = Doctrine::getTable('Maquina')->findAll();
    $search = strtoupper(trim($request->getParameter('q')));
    $this->registros = [];
    if ($search !== "") {
      $where = urlencode("upper(prodcuto) like '%" . $search . "%'");
      $url = "https://www.datos.gov.co/resource/y4qt-w6tk.json?\$where=" . $where . "&\$limit=50";
      $context = stream_context_create([
        "ssl" => [
          "verify_peer" => false,
          "verify_peer_name" => false,
        ]
      ]);
      $json = file_get_contents($url, false, $context);
      $data = json_decode($json, true);
      if (is_array($data)) {
        $this->registros = $data;
      }
    }
  }
  public function executeShow(sfWebRequest $request)
  {
    $expediente = $request->getParameter('expediente');
    $where = urlencode("expediente='" . $expediente . "'");
    $url = "https://www.datos.gov.co/resource/y4qt-w6tk.json?\$where=" . $where . "&\$limit=1";
    $context = stream_context_create([
      "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false,
      ]
    ]);
    $json = file_get_contents($url, false, $context);
    $data = json_decode($json, true);
    // Pasar el registro a la vista
    if (is_array($data) && count($data) > 0) {
      $this->registro = $data[0];
    } else {
      $this->registro = null;
    }
  }

  # Eliminar 
  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();

    $maquina = Doctrine::getTable('Maquina')->find($request->getParameter('id'));
    $this->forward404Unless($maquina);

    $maquina->delete();

    $this->redirect('maquinas/index');
  }

  #guardar / crear
  public function executeGuardar(sfWebRequest $request)
  {
    // Recibimos los datos desde el formulario
    $nombre = $request->getParameter('nombre');
    $tipo   = $request->getParameter('tipo');

    // Creamos nueva entidad Maquina
    $maquina = new Maquina();
    $maquina->setNombre($nombre);
    $maquina->setTipo($tipo);
    $maquina->save();

    // Redirigimos de nuevo al listado
    $this->redirect('maquinas/index');
  }
}
