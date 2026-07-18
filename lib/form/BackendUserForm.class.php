<?php
class BackendUserForm extends sfGuardUserForm
{
  public function configure()
  {
    parent::configure();

    unset(
      $this['algorithm'],
      $this['salt'],
      $this['is_super_admin'],
      $this['last_login'],
      $this['groups_list'],
      $this['permissions_list'],
      $this['created_at'],
      $this['updated_at']
    );

    $this->widgetSchema['is_active'] = new sfWidgetFormInputHidden();
    $this->validatorSchema['is_active'] = new sfValidatorPass();

    // email_address se queda tal cual lo trae sfGuardUserForm (required + unique)
  }

  public function save($con = null)
  {
    $user = parent::save($con);

    if ($this->getValue('password'))
    {
      $user->setPassword($this->getValue('password'));
      $user->save($con);
    }

    return $user;
  }
}