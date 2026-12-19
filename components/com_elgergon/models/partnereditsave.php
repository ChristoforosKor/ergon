<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
// require 'datautils.php';
    
 require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 /**
  * Job deal save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPartnerEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       $res = $this->tables['partner']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['partner']->getErrors());
       }      
    }
}
?>