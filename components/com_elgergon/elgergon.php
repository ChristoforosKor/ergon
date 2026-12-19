<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/

defined( '_JEXEC' ) or die( 'Restricted access' );
use \Joomla\CMS\Form\Form;
 JLog::addLogger(array());     



$app = JFactory::getApplication();
if($app->getUserState("com_elgergon.user_id") == null)
{
    $user = JFactory::getUser();
    $user_id = $user->get('id');
    $groups = $user->groups;
    $app->setUserState( "com_elgergon.user_id", $user_id );
    $app->setUserState( "com_elgergon.user_groups", $groups );
}
JLoader::register('CommonUtils', JPATH_COMPONENT_SITE . '/libraries/joomla/commonutils.php');
JLoader::register('Utils', JPATH_COMPONENT_SITE . '/utils.php');
JTable::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/');
JForm::addFieldPath(JPATH_COMPONENT_ADMINISTRATOR . '/models/fields');
Form::addFormPath(JPATH_COMPONENT_ADMINISTRATOR . '/models/forms');
$input = JFactory::getApplication()->input;
$basicData = Utils::getBasicStateData($input);
$controllerName = $basicData['controller'];
date_default_timezone_set("Europe/Athens");
if ($basicData['controller'] == 'itemcontrollerview' ) 
{
    require JPATH_COMPONENT_SITE . '/libraries/joomla/controllers/' . $controllerName . '.php';
    $controllerClass = $basicData['controller'];
}
else
{
    require JPATH_COMPONENT_SITE . '/controllers/' . $controllerName . '.php';
    $controllerClass = Utils::COMPONENT_NAME . 'Controller' . $controllerName ;
}

$controller = new $controllerClass();
$controller->execute();
$controller->redirect();

