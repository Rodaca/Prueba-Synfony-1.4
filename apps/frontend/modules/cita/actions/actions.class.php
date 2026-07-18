<?php

/**
 * cita actions.
 *
 * @package    symfony
 * @subpackage cita
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class citaActions extends sfActions
{
  public function executeShow(sfWebRequest $request)
  {
    $this->cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));
    $this->forward404Unless($this->cita);
  }

  public function executeIndex(sfWebRequest $request)
  {
    // Listado de todas las citas
    $this->citas = Doctrine::getTable('Cita')->findAll();
  }

  public function executeNew(sfWebRequest $request)
  {
    $this->form = new CitaForm();
  }

  public function executeCreate(sfWebRequest $request)
  {
    $this->form = new CitaForm();
    $this->form->bind($request->getParameter($this->form->getName()));

    if ($this->form->isValid()) {
      $this->form->save();
      $this->getUser()->setFlash('notice', 'Cita creada correctamente.');
      return $this->redirect('cita/index');
    }

    $this->setTemplate('new');
  }

  public function executeEdit(sfWebRequest $request)
  {
    $this->cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));
    $this->forward404Unless($this->cita);

    $this->form = new CitaForm($this->cita);
  }

  public function executeUpdate(sfWebRequest $request)
  {
    $this->cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));
    $this->forward404Unless($this->cita);

    $this->form = new CitaForm($this->cita);
    $this->form->bind($request->getParameter($this->form->getName()));

    if ($this->form->isValid()) {
      $this->form->save();
      $this->getUser()->setFlash('notice', 'Cita actualizada correctamente.');
      return $this->redirect('cita/index');
    }

    $this->setTemplate('edit');
  }

  public function executeDelete(sfWebRequest $request)
  {
    $cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));
    $this->forward404Unless($cita);

    $cita->delete();
    $this->getUser()->setFlash('notice', 'Cita eliminada correctamente.');
    return $this->redirect('cita/index');
  }

  public function executePrint(sfWebRequest $request)
  {
    $cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));
    $this->forward404Unless($cita);

    // Autoloader de Composer (Twig y dompdf)
    require_once sfConfig::get('sf_root_dir') . '/vendor/autoload.php';

    // Configurar Twig
    $loader = new \Twig\Loader\FilesystemLoader(sfConfig::get('sf_app_dir') . '/modules/cita/templates');
    $twig   = new \Twig\Environment($loader);

    // Renderizar plantilla
    $html = $twig->render('pdf.html.twig', array('cita' => $cita));

    // Generar PDF con dompdf
    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Mostrar PDF en navegador
    $dompdf->stream("cita_" . $cita->getId() . ".pdf", array("Attachment" => false));

    return sfView::NONE;
  }
}
