<?php

/**
 * paciente actions.
 *
 * @package    symfony
 * @subpackage paciente
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class pacienteActions extends sfActions
{
  public function executeIndex(sfWebRequest $request)
  {
    $this->pacientes = Doctrine::getTable('Paciente')->findAll();
  }
  #crear
  public function executeNew(sfWebRequest $request)
  {
    $this->form = new PacienteForm();
  }
  public function executeCreate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST));

    $this->form = new PacienteForm();
    $this->processForm($request, $this->form);

    $this->setTemplate('new');
  }
  protected function processForm(sfWebRequest $request, sfForm $form)
  {
    $form->bind($request->getParameter($form->getName()), $request->getFiles($form->getName()));
    if ($form->isValid()) {
      $paciente = $form->save();
      $this->redirect('paciente/index');
    }
  }
  #eliminar
  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();

    $paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));
    $this->forward404Unless($paciente);

    $paciente->delete();

    $this->redirect('paciente/index');
  }
  #editar
  public function executeEdit(sfWebRequest $request)
  {
    $paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));
    $this->forward404Unless($paciente);
    $this->form = new PacienteForm($paciente);
  }
  public function executeUpdate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST) || $request->isMethod(sfRequest::PUT));
    $paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));
    $this->forward404Unless($paciente);
    $this->form = new PacienteForm($paciente);
    $this->processForm($request, $this->form);
    $this->setTemplate('edit');
  }
  #ver, el boton que esta en acciones
  public function executeShow(sfWebRequest $request)
  {
    $this->paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));
    $this->forward404Unless($this->paciente);
  }
}
