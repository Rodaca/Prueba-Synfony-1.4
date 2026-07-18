<?php

/**
 * Cita form.
 *
 * @package    symfony
 * @subpackage form
 * @author     Your name here
 * @version    SVN: $Id: sfDoctrineFormTemplate.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class CitaForm extends BaseCitaForm
{
  public function configure()
  {
    unset($this['created_at'], $this['updated_at']); // si existen

    // Paciente: mostrar nombre completo
    $this->widgetSchema['paciente_id'] = new sfWidgetFormDoctrineChoice([
      'model'     => 'Paciente',
      'add_empty' => false,
      'method'    => 'getNombreCompleto'
    ]);

    // Doctor: mostrar nombre completo
    $this->widgetSchema['doctor_id'] = new sfWidgetFormDoctrineChoice([
      'model'     => 'Doctor',
      'add_empty' => false,
      'method'    => 'getNombreCompleto'
    ]);

    // Sala: mostrar número y nombre
    $this->widgetSchema['sala_id'] = new sfWidgetFormDoctrineChoice([
      'model'     => 'Sala',
      'add_empty' => false,
      'method'    => 'getDescripcion'
    ]);

    $this->widgetSchema['fecha'] = new sfWidgetFormDate();
    $this->widgetSchema['hora']  = new sfWidgetFormTime();
  }
}

