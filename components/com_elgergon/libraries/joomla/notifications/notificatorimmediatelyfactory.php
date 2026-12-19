<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Notiifcations base class.
  * @package e-logism.libraries.joomla
  * @subpackage notifications
  * @author Christoforos J. Korifidis.
  * 
  */



class NotificatorImmediatelyFactory
{ 
    public static function getNotificator($idProjectProjectState, $db = null, $mailer = null)
    {
        if($db == null) $db = JFactory::getDbo ();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('idProjectStep, ps.idStepType')->from('#__elg_ergon_projects_projectsstates pst')->innerJoin('#__elg_ergon_projectsteps ps on pst.idProjectStep = ps.id')->where('pst.id=' . $idProjectProjectState);
        $step = $db->loadObject();
        if($step == null) return;
        $basePath = dirname(__FILE__);
        if(file_exists( $basePath. '/notificatorimmediatelyst' . $step->idProjectStep . '.php'))
        {
            include_once $basePath . '/notificatorimmediatelyst' . $step->idProjectStep . '.php';
            $class = 'NotificatorImmediatelySt' .$step->idProjectStep;
        }
        elseif($step->idStepType == 2)
        {
            include_once $basePath . '/notificatorimmediatelyimplementation.php';
            $class = 'NotificatorImmediatelyImplementation';
        }
        else
        {
            include_once $basePath . '/notificatorimmediately.php';
            $class = 'NotificatorImmediately';
        }
        
        $instance = new $class($idProjectProjectState, $db, $mailer);
        return $instance;
    }
    
    
    public static function getNotificatorByidStep($idStep, $db = null, $mailer = null)
    {
        $basePath = dirname(__FILE__);
        if(file_exists( $basePath. '/notificatorimmediatelyst' . $idStep . '.php'))
        {
            include_once $basePath . '/notificatorimmediatelyst' . $idStep . '.php';
            $class = 'NotificatorImmediatelySt' .$idStep;
        }
        else
        {
            include_once $basePath . '/notificatorimmediately.php';
            $class = 'NotificatorImmediately';
        }
        
        $instance = new $class($idProjectProjectState, $db, $mailer);
        return $instance;
    }
}