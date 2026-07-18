<?php

/**
 * doctor actions.
 *
 * @package    symfony
 * @subpackage doctor
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class doctorActions extends sfActions
{
  /**
   * Executes index action
   *
   * @param sfRequest $request A request object
   */
  public function executeIndex(sfWebRequest $request)
  {
    $this->doctores = Doctrine::getTable('Doctor')->findAll();

    $especialidad = $request->getParameter('especialidad');

    // Obtener especialidades únicas
    $this->especialidades = Doctrine_Query::create()
      ->select('d.especialidad')
      ->from('Doctor d')
      ->groupBy('d.especialidad')
      ->orderBy('d.especialidad ASC') 
      ->execute();

    // Filtrar doctores según la especialidad seleccionada
    if ($especialidad) {
      $this->doctores = Doctrine::getTable('Doctor')
        ->createQuery('d')
        ->where('d.especialidad = ?', $especialidad)
        ->execute();
    } else {
      $this->doctores = Doctrine::getTable('Doctor')->findAll();
    }
  }


  #crear
  public function executeNew(sfWebRequest $request)
  {
    $this->form = new DoctorForm();
  }

  public function executeCreate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST));

    $this->form = new DoctorForm();
    $this->processForm($request, $this->form);

    $this->setTemplate('new');
  }

  protected function processForm(sfWebRequest $request, sfForm $form)
  {
    $form->bind($request->getParameter($form->getName()), $request->getFiles($form->getName()));
    if ($form->isValid()) {
      $doctor = $form->save();
      $this->redirect('doctor/index');
    }
  }

  #eliminar
  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();

    $doctor = Doctrine::getTable('Doctor')->find($request->getParameter('id'));
    $this->forward404Unless($doctor);

    $doctor->delete();

    $this->redirect('doctor/index');
  }

  #editar
  public function executeEdit(sfWebRequest $request)
  {
    $doctor = Doctrine::getTable('Doctor')->find($request->getParameter('id'));
    $this->forward404Unless($doctor);

    $this->form = new DoctorForm($doctor);
  }

  public function executeUpdate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST) || $request->isMethod(sfRequest::PUT));

    $doctor = Doctrine::getTable('Doctor')->find($request->getParameter('id'));
    $this->forward404Unless($doctor);

    $this->form = new DoctorForm($doctor);
    $this->processForm($request, $this->form);

    $this->setTemplate('edit');
  }

  #ver
  public function executeShow(sfWebRequest $request)
  {
    $this->doctor = Doctrine::getTable('Doctor')->find($request->getParameter('id'));
    $this->forward404Unless($this->doctor);
  }
}
