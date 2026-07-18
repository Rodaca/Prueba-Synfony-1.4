<?php

require_once(dirname(__FILE__).'/config/ProjectConfiguration.class.php');
$configuration = ProjectConfiguration::getApplicationConfiguration('frontend', 'dev', true);
sfContext::createInstance($configuration);

$user = new sfGuardUser();
$user->setUsername('admin');
$user->setPassword('admin'); // se encripta automáticamente
$user->setIsSuperAdmin(true);
$user->setEmailAddress('admin@example.com');
$user->save();

echo "Usuario admin creado correctamente\n";
