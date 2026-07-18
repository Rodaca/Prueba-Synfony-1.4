
<?php

/**
 * salas actions.
 *
 * @package    symfony
 * @subpackage salas
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class defaultActions extends sfActions
{
  public function executeLogin(sfWebRequest $request)
  {
    $this->form = new sfGuardFormSignin();
    if ($request->isMethod(sfRequest::POST)) {
      $this->form->bind($request->getParameter($this->form->getName()));
      if ($this->form->isValid()) {
        $values = $this->form->getValues();
        $user = Doctrine::getTable('sfGuardUser')->findOneByUsername($values['username']);

        if ($user) {
          $this->getUser()->signIn($user, isset($values['remember']) ? $values['remember'] : false);
          return $this->redirect('@homepage');
        } else {
          $this->getUser()->setFlash('error', 'Usuario no encontrado.');
        }
      } else {
        $this->getUser()->setFlash('error', 'Credenciales inválidas.');
      }
    }
  }
  public function executeLogout(sfWebRequest $request)
  {
    $this->getUser()->signOut();
    return $this->redirect('@default_login');
  }
  public function executeCrearUsuario(sfWebRequest $request)
  {
    $this->form = new BackendUserForm();
    if ($request->isMethod(sfRequest::POST)) {
      $this->form->bind($request->getParameter($this->form->getName()));
      if ($this->form->isValid()) {
        $user = $this->form->save();
        $user->setIsActive(true);
        $user->save();

        $this->getUser()->setFlash('notice', 'Usuario creado correctamente.');
        return $this->redirect('@homepage');
      } else {
        $this->getUser()->setFlash('error', 'Revisa los campos, hay errores.');
      }
    }
    return sfView::SUCCESS;
  }
}
