<?php

/**
 * SalaMaquina filter form base class.
 *
 * @package    symfony
 * @subpackage filter
 * @author     Your name here
 * @version    SVN: $Id: sfDoctrineFormFilterGeneratedTemplate.php 29570 2010-05-21 14:49:47Z Kris.Wallsmith $
 */
abstract class BaseSalaMaquinaFormFilter extends BaseFormFilterDoctrine
{
  public function setup()
  {
    $this->setWidgets(array(
      'sala_id'    => new sfWidgetFormFilterInput(),
      'maquina_id' => new sfWidgetFormFilterInput(),
    ));

    $this->setValidators(array(
      'sala_id'    => new sfValidatorSchemaFilter('text', new sfValidatorInteger(array('required' => false))),
      'maquina_id' => new sfValidatorSchemaFilter('text', new sfValidatorInteger(array('required' => false))),
    ));

    $this->widgetSchema->setNameFormat('sala_maquina_filters[%s]');

    $this->errorSchema = new sfValidatorErrorSchema($this->validatorSchema);

    $this->setupInheritance();

    parent::setup();
  }

  public function getModelName()
  {
    return 'SalaMaquina';
  }

  public function getFields()
  {
    return array(
      'id'         => 'Number',
      'sala_id'    => 'Number',
      'maquina_id' => 'Number',
    );
  }
}
