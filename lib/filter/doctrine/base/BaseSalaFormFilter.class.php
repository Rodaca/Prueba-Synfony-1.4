<?php

/**
 * Sala filter form base class.
 *
 * @package    symfony
 * @subpackage filter
 * @author     Your name here
 * @version    SVN: $Id: sfDoctrineFormFilterGeneratedTemplate.php 29570 2010-05-21 14:49:47Z Kris.Wallsmith $
 */
abstract class BaseSalaFormFilter extends BaseFormFilterDoctrine
{
  public function setup()
  {
    $this->setWidgets(array(
      'numero'       => new sfWidgetFormFilterInput(),
      'nombre'       => new sfWidgetFormFilterInput(),
      'especialidad' => new sfWidgetFormFilterInput(),
    ));

    $this->setValidators(array(
      'numero'       => new sfValidatorSchemaFilter('text', new sfValidatorInteger(array('required' => false))),
      'nombre'       => new sfValidatorPass(array('required' => false)),
      'especialidad' => new sfValidatorPass(array('required' => false)),
    ));

    $this->widgetSchema->setNameFormat('sala_filters[%s]');

    $this->errorSchema = new sfValidatorErrorSchema($this->validatorSchema);

    $this->setupInheritance();

    parent::setup();
  }

  public function getModelName()
  {
    return 'Sala';
  }

  public function getFields()
  {
    return array(
      'id'           => 'Number',
      'numero'       => 'Number',
      'nombre'       => 'Text',
      'especialidad' => 'Text',
    );
  }
}
