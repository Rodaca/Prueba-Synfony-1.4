<?php

/**
 * salas actions.
 *
 * @package    symfony
 * @subpackage salas
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class salasActions extends sfActions
{
  # Listar salas
  public function executeIndex(sfWebRequest $request)
  {
    $this->salas = Doctrine::getTable('Sala')->findAll();
  }

  # Crear nueva sala
  public function executeNew(sfWebRequest $request)
  {
    $this->form = new SalaForm();
  }

  public function executeCreate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST));

    $this->form = new SalaForm();
    $this->processForm($request, $this->form);

    $this->setTemplate('new');
  }

  # Procesar formulario
  protected function processForm(sfWebRequest $request, sfForm $form)
  {
    $form->bind($request->getParameter($form->getName()), $request->getFiles($form->getName()));
    if ($form->isValid())
    {
      $sala = $form->save();
      $this->redirect('salas/index'); 
    }
  }

  # Eliminar sala
  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();

    $sala = Doctrine::getTable('Sala')->find($request->getParameter('id'));
    $this->forward404Unless($sala);

    $sala->delete();

    $this->redirect('salas/index');
  }

  # Editar sala
  public function executeEdit(sfWebRequest $request)
  {
    $sala = Doctrine::getTable('Sala')->find($request->getParameter('id'));
    $this->forward404Unless($sala);

    $this->form = new SalaForm($sala);
  }

  public function executeUpdate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST) || $request->isMethod(sfRequest::PUT));

    $sala = Doctrine::getTable('Sala')->find($request->getParameter('id'));
    $this->forward404Unless($sala);

    $this->form = new SalaForm($sala);
    $this->processForm($request, $this->form);

    $this->setTemplate('edit');
  }

  # Ver sala
  public function executeShow(sfWebRequest $request)
  {
    $this->sala = Doctrine::getTable('Sala')->find($request->getParameter('id'));
    $this->forward404Unless($this->sala);
  }
}





  



